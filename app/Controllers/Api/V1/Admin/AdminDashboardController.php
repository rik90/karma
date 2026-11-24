<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminDashboardController extends BaseApiController
{
    /**
     * GET /api/v1/admin/dashboard/stats
     */
    public function stats()
    {
        $db = \Config\Database::connect();

        // Total orders & revenue
        $orderStats = $db->table('orders')
            ->select('COUNT(*) as total_orders, COALESCE(SUM(grand_total), 0) as total_revenue')
            ->where('deleted_at', null)
            ->get()
            ->getRowArray();

        // Orders by status
        $statusCounts = $db->table('orders')
            ->select('order_status, COUNT(*) as count')
            ->where('deleted_at', null)
            ->groupBy('order_status')
            ->get()
            ->getResultArray();

        $statusMap = [
            'pending'          => 0,
            'confirmed'        => 0,
            'packing_samagri'  => 0,
            'out_for_delivery' => 0,
            'delivered'        => 0,
            'cancelled'        => 0,
        ];
        foreach ($statusCounts as $sc) {
            $statusMap[$sc['order_status']] = (int)$sc['count'];
        }

        // Custom Lists stats
        $customListsCount = $db->table('custom_lists')
            ->where('status', 'submitted')
            ->where('deleted_at', null)
            ->countAllResults();

        // Catalog count
        $pujasCount   = $db->table('pujas')->where('is_active', 1)->countAllResults();
        $samagriCount = $db->table('samagri_items')->where('is_active', 1)->countAllResults();

        // Recent 5 orders
        $recentOrders = $db->table('orders')
            ->where('deleted_at', null)
            ->orderBy('id', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // Pending custom lists
        $pendingLists = $db->table('custom_lists')
            ->where('status', 'submitted')
            ->where('deleted_at', null)
            ->orderBy('id', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        return $this->respondSuccess([
            'total_revenue'         => (float)$orderStats['total_revenue'],
            'total_orders'          => (int)$orderStats['total_orders'],
            'pending_orders'        => $statusMap['pending'] + $statusMap['confirmed'],
            'packing_orders'        => $statusMap['packing_samagri'],
            'out_for_delivery'      => $statusMap['out_for_delivery'],
            'delivered_orders'      => $statusMap['delivered'],
            'cancelled_orders'      => $statusMap['cancelled'],
            'pending_custom_lists'  => $customListsCount,
            'active_pujas'          => $pujasCount,
            'active_samagri'        => $samagriCount,
            'recent_orders'         => $recentOrders,
            'pending_lists'         => $pendingLists,
        ], 'Dashboard statistics retrieved');
    }
}
