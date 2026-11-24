<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminOrderController extends BaseApiController
{
    /**
     * GET /api/v1/admin/orders
     */
    public function index()
    {
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');

        $db = \Config\Database::connect();
        $builder = $db->table('orders')->where('deleted_at', null)->orderBy('id', 'DESC');

        if ($status) {
            $builder->where('order_status', $status);
        }

        if ($search) {
            $builder->groupStart()
                ->like('order_number', $search)
                ->orLike('customer_name', $search)
                ->orLike('customer_phone', $search)
                ->groupEnd();
        }

        $orders = $builder->get()->getResultArray();
        foreach ($orders as &$order) {
            $order['items'] = $db->table('order_items')->where('order_id', $order['id'])->get()->getResultArray();
        }

        return $this->respondSuccess($orders, 'Orders loaded');
    }

    /**
     * GET /api/v1/admin/orders/:id
     */
    public function show($id = null)
    {
        if (!$id) return $this->respondError('Order ID required', 400);

        $db = \Config\Database::connect();
        $order = $db->table('orders')->where('id', (int)$id)->get()->getRowArray();
        if (!$order) return $this->respondError('Order not found', 404);

        $order['items'] = $db->table('order_items')->where('order_id', $order['id'])->get()->getResultArray();
        $order['status_history'] = $db->table('order_status_history')
            ->where('order_id', $order['id'])
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return $this->respondSuccess($order, 'Order details loaded');
    }

    /**
     * PUT /api/v1/admin/orders/:id/status
     * Transitions fulfillment status (pending, confirmed, packing_samagri, out_for_delivery, delivered, cancelled)
     */
    public function updateStatus($id = null)
    {
        if (!$id) return $this->respondError('Order ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $newStatus = trim($input['status'] ?? '');
        $remarks   = trim($input['remarks'] ?? '');

        $validStatuses = ['pending', 'confirmed', 'packing_samagri', 'out_for_delivery', 'delivered', 'cancelled'];
        if (!in_array($newStatus, $validStatuses)) {
            return $this->respondError('Invalid order status', 422);
        }

        $db = \Config\Database::connect();
        $order = $db->table('orders')->where('id', (int)$id)->get()->getRowArray();
        if (!$order) return $this->respondError('Order not found', 404);

        $authAdmin = $this->getAuthAdmin();
        $adminId   = $authAdmin ? $authAdmin['admin_id'] : (session()->get('admin_id') ?: null);

        $updateData = [
            'order_status' => $newStatus,
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        if ($newStatus === 'delivered') {
            $updateData['delivered_at'] = date('Y-m-d H:i:s');
            $updateData['payment_status'] = 'paid';
        } elseif ($newStatus === 'cancelled') {
            $updateData['cancelled_at'] = date('Y-m-d H:i:s');
            $updateData['cancellation_reason'] = $remarks;
        }

        $db->table('orders')->where('id', $order['id'])->update($updateData);

        // Record in status history audit
        $db->table('order_status_history')->insert([
            'order_id'            => $order['id'],
            'from_status'         => $order['order_status'],
            'to_status'           => $newStatus,
            'remarks'             => $remarks ?: "Status updated to {$newStatus}",
            'changed_by_admin_id' => $adminId,
            'created_at'          => date('Y-m-d H:i:s'),
        ]);

        return $this->respondSuccess([
            'order_id'    => $order['id'],
            'prev_status' => $order['order_status'],
            'new_status'  => $newStatus,
        ], "Order status updated to {$newStatus}");
    }

    /**
     * GET /api/v1/admin/orders/:id/invoice
     * Renders printable HTML invoice & packing slip
     */
    public function invoice($id = null)
    {
        $db = \Config\Database::connect();
        $order = $db->table('orders')->where('id', (int)$id)->get()->getRowArray();
        if (!$order) return $this->respondError('Order not found', 404);

        $order['items'] = $db->table('order_items')->where('order_id', $order['id'])->get()->getResultArray();

        return view('admin/invoice', ['order' => $order]);
    }
}
