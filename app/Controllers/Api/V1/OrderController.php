<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;

class OrderController extends BaseApiController
{
    /**
     * POST /api/v1/coupons/validate
     */
    public function validateCoupon()
    {
        $code     = trim($this->request->getPost('code') ?? $this->request->getVar('code') ?? '');
        $subtotal = (float)($this->request->getPost('subtotal') ?? $this->request->getVar('subtotal') ?? 0);

        if (empty($code)) {
            return $this->respondError('Coupon code is required', 400);
        }

        $db = \Config\Database::connect();
        $coupon = $db->table('coupons')
            ->where('code', $code)
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if (!$coupon) {
            return $this->respondError('Invalid or inactive coupon code', 404);
        }

        $now = date('Y-m-d H:i:s');
        if ($coupon['starts_at'] && $coupon['starts_at'] > $now) {
            return $this->respondError('This coupon is not active yet', 400);
        }
        if ($coupon['expires_at'] && $coupon['expires_at'] < $now) {
            return $this->respondError('This coupon has expired', 400);
        }

        if ($subtotal < (float)$coupon['min_order_amount']) {
            return $this->respondError("Minimum order amount of Rs. {$coupon['min_order_amount']} required to use this coupon", 400);
        }

        // Calculate discount
        $discountAmount = 0.00;
        if ($coupon['discount_type'] === 'fixed') {
            $discountAmount = (float)$coupon['discount_value'];
        } else {
            $discountAmount = ($subtotal * (float)$coupon['discount_value']) / 100.0;
            if ($coupon['max_discount_amount'] && $discountAmount > (float)$coupon['max_discount_amount']) {
                $discountAmount = (float)$coupon['max_discount_amount'];
            }
        }

        $discountAmount = min($discountAmount, $subtotal);

        return $this->respondSuccess([
            'valid'           => true,
            'code'            => $coupon['code'],
            'discount_type'   => $coupon['discount_type'],
            'discount_amount' => round($discountAmount, 2),
            'new_total'       => round($subtotal - $discountAmount, 2)
        ], 'Coupon applied successfully');
    }

    /**
     * POST /api/v1/orders
     * Places customer order with mixed cart items
     */
    public function create()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $customerName  = trim($input['customer_name'] ?? '');
        $customerPhone = trim($input['customer_phone'] ?? '');
        $address       = trim($input['delivery_address'] ?? '');
        $pincode       = trim($input['delivery_pincode'] ?? '');
        $landmark      = trim($input['delivery_landmark'] ?? '');
        $city          = trim($input['delivery_city'] ?? 'Kolkata');
        $paymentMethod = in_array($input['payment_method'] ?? '', ['cod', 'razorpay', 'phonepe']) ? $input['payment_method'] : 'cod';
        $couponCode    = trim($input['coupon_code'] ?? '');
        $referralCode  = trim($input['referral_code'] ?? '');
        $customerNotes = trim($input['customer_notes'] ?? '');
        $items         = $input['items'] ?? [];

        if (empty($customerName) || empty($customerPhone) || empty($address) || empty($pincode)) {
            return $this->respondError('Name, mobile number, delivery address, and pincode are required', 422);
        }

        if (empty($items) || !is_array($items)) {
            return $this->respondError('Order must contain at least one item', 422);
        }

        // Pincode serviceability & delivery fee lookup
        $pincodeRow = $db->table('pincodes')->where('pincode', $pincode)->where('is_active', 1)->get()->getRowArray();
        $deliveryFee = 49.00;
        $freeDeliveryThreshold = 999.00;
        $etaDaysMin = 2;
        $etaDaysMax = 3;

        if ($pincodeRow) {
            $deliveryFee = (float)$pincodeRow['delivery_charge'];
            $freeDeliveryThreshold = (float)$pincodeRow['min_order_free_delivery'];
            $etaDaysMin = (int)$pincodeRow['estimated_days_min'];
            $etaDaysMax = (int)$pincodeRow['estimated_days_max'];
        }

        // Process line items & compute subtotal
        $subtotal = 0.00;
        $processedItems = [];

        foreach ($items as $item) {
            $itemType    = $item['item_type'] ?? '';
            $referenceId = (int)($item['reference_id'] ?? 0);
            $qty         = max(1, (float)($item['quantity'] ?? 1));

            $nameEn = '';
            $nameBn = '';
            $unitPrice = 0.00;
            $unitLabelEn = 'pack';
            $unitLabelBn = 'প্যাক';

            if ($itemType === 'puja_kit_variant') {
                $variant = $db->table('puja_variants as pv')
                    ->select('pv.*, p.name_en as puja_name_en, p.name_bn as puja_name_bn')
                    ->join('pujas as p', 'p.id = pv.puja_id')
                    ->where('pv.id', $referenceId)
                    ->get()
                    ->getRowArray();

                if (!$variant) continue;
                $nameEn    = "{$variant['puja_name_en']} ({$variant['tier_name_en']})";
                $nameBn    = "{$variant['puja_name_bn']} ({$variant['tier_name_bn']})";
                $unitPrice = (float)$variant['price'];
            } elseif ($itemType === 'addon_samagri') {
                $samagri = $db->table('samagri_items')->where('id', $referenceId)->get()->getRowArray();
                if (!$samagri) continue;
                $nameEn      = $samagri['name_en'];
                $nameBn      = $samagri['name_bn'];
                $unitPrice   = (float)$samagri['unit_price'];
                $unitLabelEn = $samagri['unit_label_en'];
                $unitLabelBn = $samagri['unit_label_bn'];
            } elseif ($itemType === 'kriya_karma_package') {
                $pkg = $db->table('kriya_karma_packages')->where('id', $referenceId)->get()->getRowArray();
                if (!$pkg) continue;
                $nameEn    = $pkg['title_en'];
                $nameBn    = $pkg['title_bn'];
                $unitPrice = (float)$pkg['price'];
            } elseif ($itemType === 'custom_list_quote') {
                $customList = $db->table('custom_lists')->where('id', $referenceId)->get()->getRowArray();
                if (!$customList) continue;
                $nameEn    = "Custom Puja List Quote #{$customList['id']}";
                $nameBn    = "কাস্টম পূজা ফর্দ কোটেশন #{$customList['id']}";
                $unitPrice = (float)($customList['quote_subtotal'] ?? 0);
                $qty       = 1;
            } else {
                continue;
            }

            $lineTotal = $unitPrice * $qty;
            $subtotal += $lineTotal;

            $processedItems[] = [
                'item_type'       => $itemType,
                'reference_id'    => $referenceId,
                'item_name_en'    => $nameEn,
                'item_name_bn'    => $nameBn,
                'unit_price'      => $unitPrice,
                'quantity'        => $qty,
                'unit_label_en'   => $unitLabelEn,
                'unit_label_bn'   => $unitLabelBn,
                'subtotal_price'  => $lineTotal,
                'snapshot_data'   => json_encode($item)
            ];
        }

        if (empty($processedItems)) {
            return $this->respondError('No valid items found in order payload', 422);
        }

        // Delivery fee calculation
        if ($subtotal >= $freeDeliveryThreshold) {
            $deliveryFee = 0.00;
        }

        // Coupon calculation
        $discountAmount = 0.00;
        $couponId = null;
        if (!empty($couponCode)) {
            $coupon = $db->table('coupons')
                ->where('code', $couponCode)
                ->where('is_active', 1)
                ->get()
                ->getRowArray();

            if ($coupon && $subtotal >= (float)$coupon['min_order_amount']) {
                $couponId = $coupon['id'];
                if ($coupon['discount_type'] === 'fixed') {
                    $discountAmount = (float)$coupon['discount_value'];
                } else {
                    $discountAmount = ($subtotal * (float)$coupon['discount_value']) / 100.0;
                    if ($coupon['max_discount_amount']) {
                        $discountAmount = min($discountAmount, (float)$coupon['max_discount_amount']);
                    }
                }
                $discountAmount = min($discountAmount, $subtotal);
                // Increment used count
                $db->table('coupons')->where('id', $coupon['id'])->increment('used_count', 1);
            }
        }

        $grandTotal = max(0.00, $subtotal + $deliveryFee - $discountAmount);

        // Generate unique order number (e.g. KM-20261124-7842)
        $orderNumber = 'KM-' . date('Ymd') . '-' . mt_rand(1000, 9999);

        // Authenticated customer lookup
        $authUser = $this->getAuthUser();
        $userId   = $authUser ? $authUser['user_id'] : null;

        $estimatedDeliveryDate = date('Y-m-d H:i:s', strtotime("+{$etaDaysMax} days"));

        $orderData = [
            'order_number'          => $orderNumber,
            'user_id'               => $userId,
            'customer_name'         => $customerName,
            'customer_phone'        => $customerPhone,
            'delivery_address'      => $address,
            'delivery_landmark'     => $landmark,
            'delivery_city'         => $city,
            'delivery_pincode'      => $pincode,
            'subtotal'              => round($subtotal, 2),
            'delivery_fee'          => round($deliveryFee, 2),
            'discount_amount'       => round($discountAmount, 2),
            'grand_total'           => round($grandTotal, 2),
            'coupon_id'             => $couponId,
            'referral_code'         => $referralCode ?: null,
            'payment_method'        => $paymentMethod,
            'payment_status'        => ($paymentMethod === 'cod') ? 'pending' : 'authorized',
            'order_status'          => 'confirmed',
            'estimated_delivery_at' => $estimatedDeliveryDate,
            'customer_notes'        => $customerNotes,
            'created_at'            => date('Y-m-d H:i:s'),
            'updated_at'            => date('Y-m-d H:i:s'),
        ];

        $db->table('orders')->insert($orderData);
        $orderId = $db->insertID();

        // Insert line items
        foreach ($processedItems as &$pItem) {
            $pItem['order_id'] = $orderId;
            $db->table('order_items')->insert($pItem);
        }

        // Insert status history
        $db->table('order_status_history')->insert([
            'order_id'    => $orderId,
            'from_status' => null,
            'to_status'   => 'confirmed',
            'remarks'     => 'Order placed successfully by customer',
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        $successMsg = ($lang === 'bn')
            ? "আপনার অর্ডার #{$orderNumber} সফলভাবে গ্রহণ করা হয়েছে। আমরা ২ থেকে ৩ দিনের মধ্যে আপনার দ্বারে খাঁটি পূজা কিট পৌঁছে দিতে প্রস্তুত।"
            : "Your order #{$orderNumber} has been placed. We are ready to deliver your Trusted Puja Kit within 2 to 3 days.";

        return $this->respondSuccess([
            'order_id'              => $orderId,
            'order_number'          => $orderNumber,
            'order_status'          => 'confirmed',
            'subtotal'              => round($subtotal, 2),
            'delivery_fee'          => round($deliveryFee, 2),
            'discount_amount'       => round($discountAmount, 2),
            'grand_total'           => round($grandTotal, 2),
            'estimated_delivery_at' => $estimatedDeliveryDate,
            'items_count'           => count($processedItems),
        ], $successMsg, null, 201);
    }

    /**
     * GET /api/v1/orders
     */
    public function index()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();
        $builder = $db->table('orders')->where('deleted_at', null)->orderBy('id', 'DESC');

        $authUser = $this->getAuthUser();
        $phone    = $this->request->getGet('phone');

        if ($authUser) {
            $builder->where('user_id', $authUser['user_id']);
        } elseif ($phone) {
            $builder->where('customer_phone', trim($phone));
        } else {
            return $this->respondError('Authentication or phone number required to view orders', 400);
        }

        $orders = $builder->get()->getResultArray();
        foreach ($orders as &$order) {
            $items = $db->table('order_items')->where('order_id', $order['id'])->get()->getResultArray();
            $order['items'] = $this->formatBilingualRows($items, ['item_name', 'unit_label'], $lang);
        }

        return $this->respondSuccess($orders, 'Orders retrieved');
    }

    /**
     * GET /api/v1/orders/:orderNumber
     * Live order tracking timeline and details
     */
    public function show($orderNumber = null)
    {
        if (!$orderNumber) {
            return $this->respondError('Order number is required', 400);
        }

        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $order = $db->table('orders')
            ->where('order_number', trim($orderNumber))
            ->where('deleted_at', null)
            ->get()
            ->getRowArray();

        if (!$order) {
            return $this->respondError('Order not found', 404);
        }

        $items = $db->table('order_items')->where('order_id', $order['id'])->get()->getResultArray();
        $order['items'] = $this->formatBilingualRows($items, ['item_name', 'unit_label'], $lang);

        // Status history audit timeline
        $history = $db->table('order_status_history')
            ->where('order_id', $order['id'])
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $order['status_history'] = $history;

        // Visual tracking pipeline steps
        $steps = [
            ['key' => 'pending', 'label_en' => 'Order Received', 'label_bn' => 'অর্ডার গৃহীত'],
            ['key' => 'confirmed', 'label_en' => 'Order Confirmed', 'label_bn' => 'অর্ডার নিশ্চিত'],
            ['key' => 'packing_samagri', 'label_en' => 'Packing Samagri', 'label_bn' => 'সামগ্রী গোছানো হচ্ছে'],
            ['key' => 'out_for_delivery', 'label_en' => 'Out for Delivery', 'label_bn' => 'ডেলিভারির জন্য রওনা দিয়েছে'],
            ['key' => 'delivered', 'label_en' => 'Delivered at Doorstep', 'label_bn' => 'দ্বারে পৌঁছে দেওয়া হয়েছে'],
        ];

        $currentStatus = $order['order_status'];
        $statusKeys = array_column($steps, 'key');
        $currentIndex = array_search($currentStatus, $statusKeys);
        if ($currentIndex === false) $currentIndex = 0;

        foreach ($steps as $idx => &$st) {
            $st['label']     = ($lang === 'bn') ? $st['label_bn'] : $st['label_en'];
            $st['is_done']    = ($idx <= $currentIndex && $currentStatus !== 'cancelled');
            $st['is_current'] = ($idx === $currentIndex && $currentStatus !== 'cancelled');
        }

        $order['tracking_steps'] = $steps;

        return $this->respondSuccess($order, 'Order details retrieved');
    }

    /**
     * POST /api/v1/orders/:orderNumber/cancel
     */
    public function cancel($orderNumber = null)
    {
        if (!$orderNumber) {
            return $this->respondError('Order number required', 400);
        }

        $reason = $this->request->getPost('reason') ?? 'Cancelled by customer';
        $db = \Config\Database::connect();

        $order = $db->table('orders')->where('order_number', trim($orderNumber))->get()->getRowArray();
        if (!$order) {
            return $this->respondError('Order not found', 404);
        }

        if (in_array($order['order_status'], ['out_for_delivery', 'delivered', 'cancelled'])) {
            return $this->respondError('This order cannot be cancelled at this stage', 400);
        }

        $db->table('orders')->where('id', $order['id'])->update([
            'order_status'        => 'cancelled',
            'cancelled_at'        => date('Y-m-d H:i:s'),
            'cancellation_reason' => $reason,
            'updated_at'          => date('Y-m-d H:i:s'),
        ]);

        $db->table('order_status_history')->insert([
            'order_id'    => $order['id'],
            'from_status' => $order['order_status'],
            'to_status'   => 'cancelled',
            'remarks'     => $reason,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        return $this->respondSuccess(['order_number' => $orderNumber, 'status' => 'cancelled'], 'Order cancelled successfully');
    }
}
