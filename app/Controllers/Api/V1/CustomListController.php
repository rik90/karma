<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;

class CustomListController extends BaseApiController
{
    /**
     * GET /api/v1/custom-lists/occasions
     * Dynamic options for "Select Occasion" dropdown in Upload Custom Kriya Karma List sheet.
     */
    public function occasions()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $occasions = [];

        $kriya = $db->table('kriya_karma_packages')
            ->select('slug, title_en, title_bn')
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($kriya as $k) {
            $occasions[] = [
                'key'      => $k['slug'],
                'type'     => 'kriya_karma',
                'label_en' => $k['title_en'],
                'label_bn' => $k['title_bn'],
                'label'    => ($lang === 'bn') ? $k['title_bn'] : $k['title_en'],
            ];
        }

        $pujas = $db->table('pujas')
            ->select('slug, name_en, name_bn')
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($pujas as $p) {
            $occasions[] = [
                'key'      => $p['slug'],
                'type'     => 'puja',
                'label_en' => $p['name_en'],
                'label_bn' => $p['name_bn'],
                'label'    => ($lang === 'bn') ? $p['name_bn'] : $p['name_en'],
            ];
        }

        $occasions[] = [
            'key'      => 'other',
            'type'     => 'custom',
            'label_en' => 'Other Puja / Custom Ritual',
            'label_bn' => 'অন্যান্য পূজা / নিজস্ব অনুষ্ঠান',
            'label'    => ($lang === 'bn') ? 'অন্যান্য পূজা / নিজস্ব অনুষ্ঠান' : 'Other Puja / Custom Ritual',
        ];

        return $this->respondSuccess($occasions, 'Occasions loaded');
    }

    /**
     * POST /api/v1/custom-lists
     * Upload handwritten / printed puja lists (multipart/form-data with multiple images/PDFs)
     */
    public function create()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $customerName  = trim($this->request->getPost('customer_name') ?? '');
        $customerPhone = trim($this->request->getPost('customer_phone') ?? '');
        $pincode       = trim($this->request->getPost('delivery_pincode') ?? '');
        $purpose       = trim((string)($this->request->getPost('purpose') ?? $this->request->getPost('occasion') ?? ''));
        $deliveryDate  = $this->request->getPost('preferred_delivery_date');
        $notes         = $this->request->getPost('customer_notes');

        if (empty($customerName) || empty($customerPhone) || empty($pincode)) {
            return $this->respondError('Name, phone number, and delivery pincode are required', 422);
        }

        // Check file uploads
        $files = $this->request->getFiles();
        $uploadedFiles = [];
        if (isset($files['files'])) {
            $fileList = is_array($files['files']) ? $files['files'] : [$files['files']];
            foreach ($fileList as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $uploadedFiles[] = $file;
                }
            }
        }

        if (empty($uploadedFiles)) {
            return $this->respondError('Please upload at least one image or PDF of your puja list', 422);
        }

        // Identify authenticated user if logged in
        $authUser = $this->getAuthUser();
        $userId = $authUser ? $authUser['user_id'] : null;

        // Insert master custom_lists enquiry record
        $listData = [
            'user_id'                 => $userId,
            'customer_name'           => $customerName,
            'customer_phone'          => $customerPhone,
            'delivery_pincode'        => $pincode,
            'purpose'                 => $purpose !== '' ? $purpose : null,
            'preferred_delivery_date' => !empty($deliveryDate) ? $deliveryDate : null,
            'customer_notes'          => $notes,
            'status'                  => 'submitted',
            'created_at'              => date('Y-m-d H:i:s'),
            'updated_at'              => date('Y-m-d H:i:s'),
        ];

        $db->table('custom_lists')->insert($listData);
        $customListId = $db->insertID();

        // Move and save attachments
        $uploadDir = FCPATH . 'uploads/custom_lists/' . date('Ym') . '/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $savedAttachments = [];
        $sortOrder = 1;
        foreach ($uploadedFiles as $file) {
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);

            $relativeUrl = base_url("uploads/custom_lists/" . date('Ym') . "/{$newName}");
            $filePath    = $uploadDir . $newName;

            $attachment = [
                'custom_list_id'    => $customListId,
                'file_url'          => $relativeUrl,
                'file_path'         => $filePath,
                'original_filename' => $file->getClientName(),
                'file_mime_type'    => $file->getClientMimeType(),
                'file_size_bytes'   => $file->getSize(),
                'sort_order'        => $sortOrder++,
                'created_at'        => date('Y-m-d H:i:s'),
            ];

            $db->table('custom_list_attachments')->insert($attachment);
            $attachment['id'] = $db->insertID();
            $savedAttachments[] = $attachment;
        }

        $successMsg = ($lang === 'bn')
            ? 'আপনার দশকর্মা ফর্দ সফলভাবে জমা নেওয়া হয়েছে। আমাদের প্রতিনিধি শীঘ্রই সামগ্রীর প্রাপ্যতা ও মূল্য জানিয়ে আপনার সাথে যোগাযোগ করবেন।'
            : 'Your Dashakarma enquiry has been received. Our executive will contact you shortly with item availability and price details.';

        return $this->respondSuccess([
            'custom_list_id'    => $customListId,
            'status'            => 'submitted',
            'purpose'           => $purpose !== '' ? $purpose : null,
            'customer_name'     => $customerName,
            'customer_phone'    => $customerPhone,
            'files_count'       => count($savedAttachments),
            'attachments'       => $savedAttachments,
        ], $successMsg, null, 201);
    }

    /**
     * GET /api/v1/custom-lists
     * Returns custom list submissions by authenticated user or phone
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('custom_lists')->where('deleted_at', null)->orderBy('id', 'DESC');

        $authUser = $this->getAuthUser();
        $phone = $this->request->getGet('phone');

        if ($authUser) {
            $builder->where('user_id', $authUser['user_id']);
        } elseif ($phone) {
            $builder->where('customer_phone', trim($phone));
        } else {
            return $this->respondError('Authentication or phone number required', 400);
        }

        $lists = $builder->get()->getResultArray();
        foreach ($lists as &$list) {
            $list['attachments'] = $db->table('custom_list_attachments')
                ->where('custom_list_id', $list['id'])
                ->orderBy('sort_order', 'ASC')
                ->get()
                ->getResultArray();
        }

        return $this->respondSuccess($lists, 'Custom lists loaded');
    }

    /**
     * GET /api/v1/custom-lists/:id
     * Returns single custom list with itemized quote breakdown
     */
    public function show($id = null)
    {
        if (!$id) {
            return $this->respondError('Custom list ID required', 400);
        }

        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $list = $db->table('custom_lists')
            ->where('id', (int)$id)
            ->where('deleted_at', null)
            ->get()
            ->getRowArray();

        if (!$list) {
            return $this->respondError('Custom list not found', 404);
        }

        $list['attachments'] = $db->table('custom_list_attachments')
            ->where('custom_list_id', $list['id'])
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $quoteItems = $db->table('custom_list_quote_items')
            ->where('custom_list_id', $list['id'])
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $list['quote_items'] = $this->formatBilingualRows($quoteItems, ['item_name', 'unit_label'], $lang);

        return $this->respondSuccess($list, 'Custom list details retrieved');
    }

    /**
     * POST /api/v1/custom-lists/:id/approve-quote
     * Customer approves price quotation
     */
    public function approveQuote($id = null)
    {
        if (!$id) {
            return $this->respondError('Custom list ID required', 400);
        }

        $db = \Config\Database::connect();
        $list = $db->table('custom_lists')->where('id', (int)$id)->get()->getRowArray();

        if (!$list) {
            return $this->respondError('Custom list not found', 404);
        }

        if ($list['status'] !== 'quoted') {
            return $this->respondError('List is not in quoted status', 400);
        }

        $db->table('custom_lists')
            ->where('id', $list['id'])
            ->update([
                'status'     => 'approved',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        return $this->respondSuccess([
            'custom_list_id' => $list['id'],
            'status'         => 'approved',
            'quote_total'    => (float)$list['quote_total']
        ], 'Quote approved successfully');
    }
}
