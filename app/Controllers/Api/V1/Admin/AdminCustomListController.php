<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminCustomListController extends BaseApiController
{
    private array $validEnquiryStatuses = ['submitted', 'reviewing', 'quoted', 'approved', 'rejected'];

    /**
     * GET /api/v1/admin/custom-lists
     * Lists Custom Dashakarma Enquiries (strictly separated from Orders).
     */
    public function index()
    {
        $status = $this->request->getGet('status');
        $db = \Config\Database::connect();

        $builder = $db->table('custom_lists')->where('deleted_at', null)->orderBy('id', 'DESC');
        if ($status) {
            $builder->where('status', $status);
        }

        $lists = $builder->get()->getResultArray();
        foreach ($lists as &$list) {
            $list['attachments'] = $db->table('custom_list_attachments')
                ->where('custom_list_id', $list['id'])
                ->orderBy('sort_order', 'ASC')
                ->get()
                ->getResultArray();
        }

        return $this->respondSuccess($lists, 'Custom enquiries retrieved');
    }

    /**
     * GET /api/v1/admin/custom-lists/:id
     */
    public function show($id = null)
    {
        if (!$id) {
            return $this->respondError('Enquiry ID required', 400);
        }

        $db = \Config\Database::connect();
        $list = $db->table('custom_lists')->where('id', (int)$id)->where('deleted_at', null)->get()->getRowArray();
        if (!$list) {
            return $this->respondError('Custom enquiry not found', 404);
        }

        $list['attachments'] = $db->table('custom_list_attachments')
            ->where('custom_list_id', $list['id'])
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $list['quote_items'] = $db->table('custom_list_quote_items')
            ->where('custom_list_id', $list['id'])
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        return $this->respondSuccess($list, 'Custom enquiry loaded');
    }

    /**
     * POST /api/v1/admin/custom-lists/:id/quote
     * Saves executive availability, pricing breakdown, call notes, and callback status.
     */
    public function saveQuote($id = null)
    {
        if (!$id) {
            return $this->respondError('Enquiry ID required', 400);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $items = $input['items'] ?? [];
        $deliveryFee = (float)($input['delivery_fee'] ?? 0.00);
        $adminNotes  = trim((string)($input['admin_notes'] ?? ''));
        $nextStatus  = trim((string)($input['status'] ?? 'quoted'));

        if (!in_array($nextStatus, $this->validEnquiryStatuses, true)) {
            $nextStatus = 'quoted';
        }

        if (empty($items) || !is_array($items)) {
            return $this->respondError('At least one availability/price item is required', 422);
        }

        $db = \Config\Database::connect();
        $list = $db->table('custom_lists')->where('id', (int)$id)->where('deleted_at', null)->get()->getRowArray();
        if (!$list) {
            return $this->respondError('Custom enquiry not found', 404);
        }

        $db->table('custom_list_quote_items')->where('custom_list_id', $list['id'])->delete();

        $subtotal = 0.00;
        $savedItems = [];
        $sortOrder = 1;
        $validAvailability = ['available', 'out_of_stock', 'substitute'];

        foreach ($items as $item) {
            $nameEn       = trim((string)($item['item_name_en'] ?? ''));
            $nameBn       = trim((string)($item['item_name_bn'] ?? ''));
            $qty          = max(0.1, (float)($item['quantity'] ?? 1.0));
            $unitPrice    = max(0.0, (float)($item['unit_price'] ?? 0.0));
            $unitLabelEn  = trim((string)($item['unit_label_en'] ?? 'pack'));
            $unitLabelBn  = trim((string)($item['unit_label_bn'] ?? 'প্যাক'));
            $availability = trim((string)($item['availability_status'] ?? 'available'));
            if (!in_array($availability, $validAvailability, true)) {
                $availability = 'available';
            }

            if ($nameEn === '') {
                continue;
            }

            $lineTotal = ($availability === 'out_of_stock') ? 0.00 : round($qty * $unitPrice, 2);
            $subtotal += $lineTotal;

            $row = [
                'custom_list_id'      => $list['id'],
                'item_name_en'        => $nameEn,
                'item_name_bn'        => $nameBn ?: $nameEn,
                'quantity'            => $qty,
                'unit_label_en'       => $unitLabelEn,
                'unit_label_bn'       => $unitLabelBn,
                'availability_status' => $availability,
                'unit_price'          => $unitPrice,
                'total_price'         => $lineTotal,
                'sort_order'          => $sortOrder++,
                'created_at'          => date('Y-m-d H:i:s'),
            ];

            $db->table('custom_list_quote_items')->insert($row);
            $row['id'] = $db->insertID();
            $savedItems[] = $row;
        }

        $grandTotal = $subtotal + max(0.0, $deliveryFee);
        $now = date('Y-m-d H:i:s');

        $authAdmin = $this->getAuthAdmin();
        $adminId   = $authAdmin ? $authAdmin['admin_id'] : (session()->get('admin_id') ?: null);

        $updateData = [
            'status'               => $nextStatus,
            'admin_notes'          => $adminNotes,
            'quote_subtotal'       => round($subtotal, 2),
            'quote_delivery_fee'   => round(max(0.0, $deliveryFee), 2),
            'quote_total'          => round($grandTotal, 2),
            'quote_expires_at'     => date('Y-m-d H:i:s', strtotime('+48 hours')),
            'reviewed_by_admin_id' => $adminId,
            'reviewed_at'          => $now,
            'updated_at'           => $now,
        ];

        if (in_array($nextStatus, ['quoted', 'approved'], true) && empty($list['contacted_at'])) {
            $updateData['contacted_at'] = $now;
        }

        $db->table('custom_lists')->where('id', $list['id'])->update($updateData);

        return $this->respondSuccess([
            'custom_list_id' => $list['id'],
            'status'         => $nextStatus,
            'quote_subtotal' => round($subtotal, 2),
            'delivery_fee'   => round(max(0.0, $deliveryFee), 2),
            'quote_total'    => round($grandTotal, 2),
            'items'          => $savedItems,
        ], 'Enquiry availability & price estimate saved');
    }

    /**
     * PUT /api/v1/admin/custom-lists/:id/status
     * Updates executive callback status & notes without mixing into Orders.
     */
    public function updateStatus($id = null)
    {
        if (!$id) {
            return $this->respondError('Enquiry ID required', 400);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $status = trim((string)($input['status'] ?? ''));
        if (!in_array($status, $this->validEnquiryStatuses, true)) {
            return $this->respondError('Invalid enquiry status', 422);
        }

        $db = \Config\Database::connect();
        $list = $db->table('custom_lists')->where('id', (int)$id)->where('deleted_at', null)->get()->getRowArray();
        if (!$list) {
            return $this->respondError('Custom enquiry not found', 404);
        }

        $now = date('Y-m-d H:i:s');
        $authAdmin = $this->getAuthAdmin();
        $adminId   = $authAdmin ? $authAdmin['admin_id'] : (session()->get('admin_id') ?: null);

        $update = [
            'status'               => $status,
            'reviewed_by_admin_id' => $adminId,
            'reviewed_at'          => $now,
            'updated_at'           => $now,
        ];

        if (isset($input['admin_notes'])) {
            $update['admin_notes'] = trim((string)$input['admin_notes']);
        }
        if (in_array($status, ['quoted', 'approved', 'rejected'], true) && empty($list['contacted_at'])) {
            $update['contacted_at'] = $now;
        }

        $db->table('custom_lists')->where('id', $list['id'])->update($update);

        return $this->respondSuccess([
            'custom_list_id' => $list['id'],
            'status'         => $status,
        ], 'Enquiry status updated');
    }

    /**
     * DELETE /api/v1/admin/custom-lists/:id
     */
    public function delete($id = null)
    {
        if (!$id) {
            return $this->respondError('Enquiry ID required', 400);
        }

        $db = \Config\Database::connect();
        $list = $db->table('custom_lists')->where('id', (int)$id)->where('deleted_at', null)->get()->getRowArray();
        if (!$list) {
            return $this->respondError('Custom enquiry not found', 404);
        }

        $db->table('custom_lists')->where('id', $list['id'])->update([
            'deleted_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->respondSuccess(['id' => (int)$id], 'Custom enquiry removed');
    }
}
