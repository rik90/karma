<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminCustomListController extends BaseApiController
{
    /**
     * GET /api/v1/admin/custom-lists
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

        return $this->respondSuccess($lists, 'Custom lists retrieved');
    }

    /**
     * GET /api/v1/admin/custom-lists/:id
     */
    public function show($id = null)
    {
        if (!$id) return $this->respondError('Custom list ID required', 400);

        $db = \Config\Database::connect();
        $list = $db->table('custom_lists')->where('id', (int)$id)->get()->getRowArray();
        if (!$list) return $this->respondError('Custom list not found', 404);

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

        return $this->respondSuccess($list, 'Custom list loaded');
    }

    /**
     * POST /api/v1/admin/custom-lists/:id/quote
     * Build itemized quotation for customer handwritten list
     */
    public function saveQuote($id = null)
    {
        if (!$id) return $this->respondError('Custom list ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $items = $input['items'] ?? [];
        $deliveryFee = (float)($input['delivery_fee'] ?? 0.00);
        $adminNotes  = trim($input['admin_notes'] ?? '');

        if (empty($items) || !is_array($items)) {
            return $this->respondError('At least one quote line item is required', 422);
        }

        $db = \Config\Database::connect();
        $list = $db->table('custom_lists')->where('id', (int)$id)->get()->getRowArray();
        if (!$list) return $this->respondError('Custom list not found', 404);

        // Clear existing quote items
        $db->table('custom_list_quote_items')->where('custom_list_id', $list['id'])->delete();

        $subtotal = 0.00;
        $savedItems = [];
        $sortOrder = 1;

        foreach ($items as $item) {
            $nameEn    = trim($item['item_name_en'] ?? '');
            $nameBn    = trim($item['item_name_bn'] ?? '');
            $qty       = max(0.1, (float)($item['quantity'] ?? 1.0));
            $unitPrice = max(0.0, (float)($item['unit_price'] ?? 0.0));
            $unitLabelEn = trim($item['unit_label_en'] ?? 'pack');
            $unitLabelBn = trim($item['unit_label_bn'] ?? 'প্যাক');

            if (empty($nameEn)) continue;

            $lineTotal = round($qty * $unitPrice, 2);
            $subtotal += $lineTotal;

            $row = [
                'custom_list_id' => $list['id'],
                'item_name_en'   => $nameEn,
                'item_name_bn'   => $nameBn ?: $nameEn,
                'quantity'       => $qty,
                'unit_label_en'  => $unitLabelEn,
                'unit_label_bn'  => $unitLabelBn,
                'unit_price'     => $unitPrice,
                'total_price'    => $lineTotal,
                'sort_order'     => $sortOrder++,
                'created_at'     => date('Y-m-d H:i:s'),
            ];

            $db->table('custom_list_quote_items')->insert($row);
            $row['id'] = $db->insertID();
            $savedItems[] = $row;
        }

        $grandTotal = $subtotal + $deliveryFee;

        // Update master list status & totals
        $authAdmin = $this->getAuthAdmin();
        $adminId   = $authAdmin ? $authAdmin['admin_id'] : null;

        $db->table('custom_lists')->where('id', $list['id'])->update([
            'status'               => 'quoted',
            'admin_notes'          => $adminNotes,
            'quote_subtotal'       => round($subtotal, 2),
            'quote_delivery_fee'   => round($deliveryFee, 2),
            'quote_total'          => round($grandTotal, 2),
            'quote_expires_at'     => date('Y-m-d H:i:s', strtotime('+48 hours')),
            'reviewed_by_admin_id' => $adminId,
            'reviewed_at'          => date('Y-m-d H:i:s'),
            'updated_at'           => date('Y-m-d H:i:s'),
        ]);

        return $this->respondSuccess([
            'custom_list_id' => $list['id'],
            'status'         => 'quoted',
            'quote_subtotal' => round($subtotal, 2),
            'delivery_fee'   => round($deliveryFee, 2),
            'quote_total'    => round($grandTotal, 2),
            'items'          => $savedItems,
        ], 'Quotation generated and sent to customer');
    }

    /**
     * POST /api/v1/admin/custom-lists/:id/convert-to-order
     * Convert an approved custom list quote into an active confirmed order
     */
    public function convertToOrder($id = null)
    {
        if (!$id) return $this->respondError('Custom list ID required', 400);

        $db = \Config\Database::connect();
        $list = $db->table('custom_lists')->where('id', (int)$id)->get()->getRowArray();
        if (!$list) return $this->respondError('Custom list not found', 404);

        if (!in_array($list['status'], ['quoted', 'approved'])) {
            return $this->respondError('Cannot convert list: quotation must be prepared first', 400);
        }

        $orderNumber = 'KM-CL-' . date('Ymd') . '-' . mt_rand(100, 999);
        $orderData = [
            'order_number'          => $orderNumber,
            'user_id'               => $list['user_id'],
            'custom_list_id'        => $list['id'],
            'customer_name'         => $list['customer_name'],
            'customer_phone'        => $list['customer_phone'],
            'delivery_address'      => "Pincode: {$list['delivery_pincode']}",
            'delivery_pincode'      => $list['delivery_pincode'],
            'delivery_city'         => 'Kolkata',
            'subtotal'              => (float)($list['quote_subtotal'] ?? 0),
            'delivery_fee'          => (float)($list['quote_delivery_fee'] ?? 0),
            'grand_total'           => (float)($list['quote_total'] ?? 0),
            'payment_method'        => 'cod',
            'payment_status'        => 'pending',
            'order_status'          => 'confirmed',
            'estimated_delivery_at' => date('Y-m-d H:i:s', strtotime('+2 days')),
            'customer_notes'        => $list['customer_notes'],
            'created_at'            => date('Y-m-d H:i:s'),
            'updated_at'            => date('Y-m-d H:i:s'),
        ];

        $db->table('orders')->insert($orderData);
        $orderId = $db->insertID();

        // Transfer quote items into order items
        $quoteItems = $db->table('custom_list_quote_items')->where('custom_list_id', $list['id'])->get()->getResultArray();
        foreach ($quoteItems as $qi) {
            $db->table('order_items')->insert([
                'order_id'        => $orderId,
                'item_type'       => 'custom_list_quote',
                'reference_id'    => $qi['id'],
                'item_name_en'    => $qi['item_name_en'],
                'item_name_bn'    => $qi['item_name_bn'],
                'unit_price'      => $qi['unit_price'],
                'quantity'        => $qi['quantity'],
                'unit_label_en'   => $qi['unit_label_en'],
                'unit_label_bn'   => $qi['unit_label_bn'],
                'subtotal_price'  => $qi['total_price'],
                'created_at'      => date('Y-m-d H:i:s'),
            ]);
        }

        // Update list status to converted
        $db->table('custom_lists')->where('id', $list['id'])->update([
            'status'     => 'converted_to_order',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->respondSuccess([
            'order_id'     => $orderId,
            'order_number' => $orderNumber,
            'grand_total'  => (float)$orderData['grand_total'],
        ], 'Custom list converted into order');
    }
}
