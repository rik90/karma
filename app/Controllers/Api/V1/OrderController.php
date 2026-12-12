<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;

class OrderController extends BaseApiController
{
    /**
     * Shared cart item resolver & subtotal calculation.
     */
    private function resolveLineItems($db, array $items): array
    {
        $subtotal = 0.00;
        $processedItems = [];

        foreach ($items as $item) {
            $itemType    = $item['item_type'] ?? '';
            $referenceId = (int)($item['reference_id'] ?? 0);
            $qty         = max(1, (float)($item['quantity'] ?? 1));

            $nameEn      = '';
            $nameBn      = '';
            $unitPrice   = 0.00;
            $unitLabelEn = 'pack';
            $unitLabelBn = 'প্যাক';

            if ($itemType === 'puja_kit_variant') {
                $variant = $db->table('puja_variants as pv')
                    ->select('pv.*, p.name_en as puja_name_en, p.name_bn as puja_name_bn')
                    ->join('pujas as p', 'p.id = pv.puja_id')
                    ->where('pv.id', $referenceId)
                    ->get()
                    ->getRowArray();

                if (!$variant) {
                    continue;
                }
                $nameEn    = "{$variant['puja_name_en']} ({$variant['tier_name_en']})";
                $nameBn    = "{$variant['puja_name_bn']} ({$variant['tier_name_bn']})";
                $unitPrice = (float)$variant['price'];
            } elseif ($itemType === 'addon_samagri') {
                $samagri = $db->table('samagri_items')->where('id', $referenceId)->get()->getRowArray();
                if (!$samagri) {
                    continue;
                }
                $nameEn      = $samagri['name_en'];
                $nameBn      = $samagri['name_bn'];
                $unitPrice   = (float)$samagri['unit_price'];
                $unitLabelEn = $samagri['unit_label_en'];
                $unitLabelBn = $samagri['unit_label_bn'];
            } elseif ($itemType === 'kriya_karma_package') {
                $pkg = $db->table('kriya_karma_packages')->where('id', $referenceId)->get()->getRowArray();
                if (!$pkg) {
                    continue;
                }
                $nameEn    = $pkg['title_en'];
                $nameBn    = $pkg['title_bn'];
                $unitPrice = (float)$pkg['price'];
            } else {
                continue;
            }

            $lineTotal = round($unitPrice * $qty, 2);
            $subtotal += $lineTotal;

            $processedItems[] = [
                'item_type'      => $itemType,
                'reference_id'   => $referenceId,
                'item_name_en'   => $nameEn,
                'item_name_bn'   => $nameBn,
                'unit_price'     => $unitPrice,
                'quantity'       => $qty,
                'unit_label_en'  => $unitLabelEn,
                'unit_label_bn'  => $unitLabelBn,
                'subtotal_price' => $lineTotal,
                'snapshot_data'  => json_encode($item),
            ];
        }

        return ['items' => $processedItems, 'subtotal' => round($subtotal, 2)];
    }

    /**
     * Shared pincode lookup & delivery fee calculation.
     */
    private function resolvePincodePricing($db, string $pincode, float $subtotal): array
    {
        $pinRow = $db->table('pincodes')
            ->where('pincode', trim($pincode))
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if (!$pinRow) {
            return ['serviceable' => false];
        }

        $baseCharge = (float)$pinRow['delivery_charge'];
        $threshold  = (float)$pinRow['min_order_free_delivery'];
        $fee        = ($threshold > 0 && $subtotal >= $threshold) ? 0.00 : $baseCharge;

        return [
            'serviceable'             => true,
            'pincode'                 => $pinRow['pincode'],
            'area_name_en'            => $pinRow['area_name_en'],
            'area_name_bn'            => $pinRow['area_name_bn'],
            'city'                    => $pinRow['city'],
            'base_delivery_charge'    => round($baseCharge, 2),
            'min_order_free_delivery' => round($threshold, 2),
            'delivery_fee'            => round($fee, 2),
            'estimated_days_min'      => (int)$pinRow['estimated_days_min'],
            'estimated_days_max'      => (int)$pinRow['estimated_days_max'],
        ];
    }

    /**
     * Unified Referral Code & Coupon resolver.
     * Checks `referral_codes` (e.g. UST001) first, then falls back to `coupons`.
     */
    private function resolveDiscountCode($db, string $rawCode, float $subtotal): array
    {
        $code = strtoupper(trim($rawCode));
        if ($code === '') {
            return ['valid' => false, 'error' => 'Referral or discount code is required'];
        }

        // 1. Check Referral Codes table (Purohit / Affiliate / Promo codes)
        $referral = $db->table('referral_codes')
            ->where('code', $code)
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if ($referral) {
            $minOrder = (float)$referral['min_order_amount'];
            if ($subtotal < $minOrder) {
                return [
                    'valid' => false,
                    'error' => "Minimum order amount of Rs. {$minOrder} required to apply referral code {$code}",
                ];
            }

            $discount = 0.00;
            if ($referral['discount_type'] === 'fixed') {
                $discount = (float)$referral['discount_value'];
            } else {
                $discount = ($subtotal * (float)$referral['discount_value']) / 100.0;
                if ($referral['max_discount_amount'] !== null && (float)$referral['max_discount_amount'] > 0) {
                    $discount = min($discount, (float)$referral['max_discount_amount']);
                }
            }
            $discount = round(min($discount, $subtotal), 2);
            $commission = round(($subtotal * (float)$referral['commission_percent']) / 100.0, 2);

            return [
                'valid'             => true,
                'source'            => 'referral',
                'referral_id'       => (int)$referral['id'],
                'coupon_id'         => null,
                'code'              => $referral['code'],
                'owner_name'        => $referral['owner_name'],
                'owner_type'        => $referral['owner_type'],
                'discount_type'     => $referral['discount_type'],
                'discount_value'    => (float)$referral['discount_value'],
                'discount_amount'   => $discount,
                'commission_amount' => $commission,
            ];
        }

        // 2. Fallback to Coupons table
        $coupon = $db->table('coupons')
            ->where('code', $code)
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if (!$coupon) {
            return ['valid' => false, 'error' => 'Invalid or inactive referral/coupon code'];
        }

        $now = date('Y-m-d H:i:s');
        if ($coupon['starts_at'] && $coupon['starts_at'] > $now) {
            return ['valid' => false, 'error' => 'This code is not active yet'];
        }
        if ($coupon['expires_at'] && $coupon['expires_at'] < $now) {
            return ['valid' => false, 'error' => 'This code has expired'];
        }
        if ($subtotal < (float)$coupon['min_order_amount']) {
            return ['valid' => false, 'error' => "Minimum order amount of Rs. {$coupon['min_order_amount']} required to use this code"];
        }

        $discount = 0.00;
        if ($coupon['discount_type'] === 'fixed') {
            $discount = (float)$coupon['discount_value'];
        } else {
            $discount = ($subtotal * (float)$coupon['discount_value']) / 100.0;
            if ($coupon['max_discount_amount']) {
                $discount = min($discount, (float)$coupon['max_discount_amount']);
            }
        }
        $discount = round(min($discount, $subtotal), 2);

        return [
            'valid'             => true,
            'source'            => 'coupon',
            'referral_id'       => null,
            'coupon_id'         => (int)$coupon['id'],
            'code'              => $coupon['code'],
            'owner_name'        => null,
            'owner_type'        => 'promo',
            'discount_type'     => $coupon['discount_type'],
            'discount_value'    => (float)$coupon['discount_value'],
            'discount_amount'   => $discount,
            'commission_amount' => 0.00,
        ];
    }

    /**
     * POST /api/v1/coupons/validate & POST /api/v1/referral-codes/validate
     */
    public function validateCoupon()
    {
        $input    = $this->request->getJSON(true) ?? $this->request->getPost();
        $code     = trim((string)($input['code'] ?? $input['referral_code'] ?? $this->request->getVar('code') ?? ''));
        $subtotal = (float)($input['subtotal'] ?? $this->request->getVar('subtotal') ?? 0);

        $db = \Config\Database::connect();
        $resolved = $this->resolveDiscountCode($db, $code, $subtotal);

        if (!$resolved['valid']) {
            return $this->respondError($resolved['error'], 400);
        }

        return $this->respondSuccess([
            'valid'           => true,
            'source'          => $resolved['source'],
            'code'            => $resolved['code'],
            'owner_name'      => $resolved['owner_name'],
            'discount_type'   => $resolved['discount_type'],
            'discount_value'  => $resolved['discount_value'],
            'discount_amount' => $resolved['discount_amount'],
            'new_total'       => round(max(0.0, $subtotal - $resolved['discount_amount']), 2),
        ], 'Referral/discount code applied successfully');
    }

    /**
     * POST /api/v1/orders/quote-summary
     * Live checkout summary: returns subtotal, pincode delivery fee, referral discount, and grand total.
     */
    public function quoteSummary()
    {
        $lang  = $this->getLanguage();
        $db    = \Config\Database::connect();
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $pincode = trim((string)($input['delivery_pincode'] ?? $input['pincode'] ?? ''));
        $code    = trim((string)($input['referral_code'] ?? $input['coupon_code'] ?? ''));
        $items   = $input['items'] ?? [];

        if (empty($items) || !is_array($items)) {
            $subtotal = max(0.0, (float)($input['subtotal'] ?? 0));
        } else {
            $resolvedItems = $this->resolveLineItems($db, $items);
            $subtotal      = $resolvedItems['subtotal'];
        }

        $deliveryFee = 0.00;
        $serviceable = false;
        $pinInfo     = ['serviceable' => false];

        if ($pincode !== '') {
            $pinInfo     = $this->resolvePincodePricing($db, $pincode, $subtotal);
            $serviceable = $pinInfo['serviceable'];
            if ($serviceable) {
                $deliveryFee = $pinInfo['delivery_fee'];
            }
        }

        $discountAmount = 0.00;
        $discountInfo   = null;
        if ($code !== '') {
            $discountInfo = $this->resolveDiscountCode($db, $code, $subtotal);
            if ($discountInfo['valid']) {
                $discountAmount = $discountInfo['discount_amount'];
            }
        }

        $grandTotal = round(max(0.00, $subtotal + $deliveryFee - $discountAmount), 2);

        $etaMessage = null;
        if ($serviceable) {
            $etaMessage = ($lang === 'bn')
                ? "আমরা {$pinInfo['estimated_days_min']} থেকে {$pinInfo['estimated_days_max']} দিনের মধ্যে ডেলিভারি করব।"
                : "Estimated delivery within {$pinInfo['estimated_days_min']} to {$pinInfo['estimated_days_max']} days.";
        }

        return $this->respondSuccess([
            'serviceable'             => $serviceable,
            'pincode'                 => $pincode,
            'area_name_en'            => $pinInfo['area_name_en'] ?? null,
            'area_name_bn'            => $pinInfo['area_name_bn'] ?? null,
            'city'                    => $pinInfo['city'] ?? null,
            'eta_message'             => $etaMessage,
            'subtotal'                => round($subtotal, 2),
            'delivery_fee'            => round($deliveryFee, 2),
            'base_delivery_charge'    => $pinInfo['base_delivery_charge'] ?? null,
            'min_order_free_delivery' => $pinInfo['min_order_free_delivery'] ?? null,
            'discount_applied'        => $discountInfo ? $discountInfo['valid'] : false,
            'discount_amount'         => round($discountAmount, 2),
            'discount_error'          => ($discountInfo && !$discountInfo['valid']) ? $discountInfo['error'] : null,
            'grand_total'             => $grandTotal,
            'prepaid_only'            => true,
        ], 'Order summary calculated');
    }

    /**
     * POST /api/v1/orders
     * Places guest/customer prepaid order with pincode delivery fee & referral discount.
     */
    public function create()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $customerName     = trim((string)($input['customer_name'] ?? ''));
        $customerPhone    = trim((string)($input['customer_phone'] ?? ''));
        $address          = trim((string)($input['delivery_address'] ?? ''));
        $pincode          = trim((string)($input['delivery_pincode'] ?? ''));
        $landmark         = trim((string)($input['delivery_landmark'] ?? ''));
        $city             = trim((string)($input['delivery_city'] ?? ''));
        $rawMethod        = strtolower(trim((string)($input['payment_method'] ?? 'razorpay')));
        $couponCode       = trim((string)($input['coupon_code'] ?? ''));
        $referralCode     = trim((string)($input['referral_code'] ?? ''));
        $customerNotes    = trim((string)($input['customer_notes'] ?? ''));
        $gatewayOrderId   = trim((string)($input['gateway_order_id'] ?? ''));
        $gatewayPaymentId = trim((string)($input['gateway_payment_id'] ?? ''));
        $items            = $input['items'] ?? [];

        if ($customerName === '' || $customerPhone === '' || $address === '' || $pincode === '') {
            return $this->respondError('Name, mobile number, delivery address, and pincode are required', 422);
        }

        if ($rawMethod === 'cod') {
            return $this->respondError('Cash on Delivery is not available. All orders are prepaid online only.', 422);
        }

        $paymentMethod = in_array($rawMethod, ['razorpay', 'phonepe', 'upi_qr'], true) ? $rawMethod : 'razorpay';

        if (empty($items) || !is_array($items)) {
            return $this->respondError('Order must contain at least one item', 422);
        }

        // Resolve cart items & subtotal
        $resolvedItems  = $this->resolveLineItems($db, $items);
        $processedItems = $resolvedItems['items'];
        $subtotal       = $resolvedItems['subtotal'];

        if (empty($processedItems)) {
            return $this->respondError('No valid items found in order payload', 422);
        }

        // Enforce serviceable pincode & compute delivery charge from admin-managed table
        $pinInfo = $this->resolvePincodePricing($db, $pincode, $subtotal);
        if (!$pinInfo['serviceable']) {
            $msg = ($lang === 'bn')
                ? "দুঃখিত, {$pincode} পিনকোডে আপাতত আমাদের ডেলিভারি উপলব্ধ নেই।"
                : "Sorry, delivery is currently not available for pincode {$pincode}.";
            return $this->respondError($msg, 422);
        }

        $deliveryFee = $pinInfo['delivery_fee'];
        $etaDaysMax  = $pinInfo['estimated_days_max'];
        if ($city === '') {
            $city = $pinInfo['city'] ?: 'Kolkata';
        }

        // Apply referral or coupon discount
        $codeToApply      = $referralCode !== '' ? $referralCode : $couponCode;
        $discountAmount   = 0.00;
        $commissionAmount = 0.00;
        $couponId         = null;
        $referralCodeId   = null;
        $appliedCodeStr   = null;

        if ($codeToApply !== '') {
            $resolved = $this->resolveDiscountCode($db, $codeToApply, $subtotal);
            if ($resolved['valid']) {
                $discountAmount   = $resolved['discount_amount'];
                $commissionAmount = $resolved['commission_amount'];
                $couponId         = $resolved['coupon_id'];
                $referralCodeId   = $resolved['referral_id'];
                $appliedCodeStr   = $resolved['code'];
            }
        }

        $grandTotal = round(max(0.00, $subtotal + $deliveryFee - $discountAmount), 2);
        $orderNumber = 'KM-' . date('Ymd') . '-' . mt_rand(1000, 9999);

        $authUser = $this->getAuthUser();
        $userId   = $authUser ? $authUser['user_id'] : null;

        $estimatedDeliveryDate = date('Y-m-d H:i:s', strtotime("+{$etaDaysMax} days"));
        $isPaid = $gatewayPaymentId !== '';

        $orderData = [
            'order_number'               => $orderNumber,
            'user_id'                    => $userId,
            'customer_name'              => $customerName,
            'customer_phone'             => $customerPhone,
            'delivery_address'           => $address,
            'delivery_landmark'          => $landmark,
            'delivery_city'              => $city,
            'delivery_pincode'           => $pincode,
            'subtotal'                   => round($subtotal, 2),
            'delivery_fee'               => round($deliveryFee, 2),
            'discount_amount'            => round($discountAmount, 2),
            'grand_total'                => $grandTotal,
            'coupon_id'                  => $couponId,
            'referral_code'              => $appliedCodeStr,
            'referral_code_id'           => $referralCodeId,
            'referral_commission_amount' => round($commissionAmount, 2),
            'payment_method'             => $paymentMethod,
            'payment_status'             => $isPaid ? 'paid' : 'pending',
            'gateway_order_id'           => $gatewayOrderId !== '' ? $gatewayOrderId : null,
            'gateway_payment_id'         => $isPaid ? $gatewayPaymentId : null,
            'paid_at'                    => $isPaid ? date('Y-m-d H:i:s') : null,
            'order_status'               => $isPaid ? 'confirmed' : 'pending',
            'estimated_delivery_at'      => $estimatedDeliveryDate,
            'customer_notes'             => $customerNotes,
            'created_at'                 => date('Y-m-d H:i:s'),
            'updated_at'                 => date('Y-m-d H:i:s'),
        ];

        $db->table('orders')->insert($orderData);
        $orderId = $db->insertID();

        foreach ($processedItems as &$pItem) {
            $pItem['order_id'] = $orderId;
            $db->table('order_items')->insert($pItem);
        }

        if ($referralCodeId) {
            $db->table('referral_codes')
                ->where('id', $referralCodeId)
                ->set('used_count', 'used_count + 1', false)
                ->set('total_sales_generated', 'total_sales_generated + ' . round($grandTotal, 2), false)
                ->set('total_commission_earned', 'total_commission_earned + ' . round($commissionAmount, 2), false)
                ->update();
        } elseif ($couponId) {
            $db->table('coupons')->where('id', $couponId)->increment('used_count', 1);
        }

        $db->table('order_status_history')->insert([
            'order_id'    => $orderId,
            'from_status' => null,
            'to_status'   => $orderData['order_status'],
            'remarks'     => $isPaid ? 'Prepaid order placed and payment verified' : 'Prepaid order initiated (awaiting online payment)',
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        $successMsg = ($lang === 'bn')
            ? "আপনার প্রিপেইড অর্ডার #{$orderNumber} তৈরি হয়েছে। ডেলিভারি চার্জ সহ মোট মূল্য ₹{$grandTotal}।"
            : "Your prepaid order #{$orderNumber} has been created. Total payable including delivery fee: Rs.{$grandTotal}.";

        return $this->respondSuccess([
            'order_id'              => $orderId,
            'order_number'          => $orderNumber,
            'order_status'          => $orderData['order_status'],
            'payment_method'        => $paymentMethod,
            'payment_status'        => $orderData['payment_status'],
            'subtotal'              => round($subtotal, 2),
            'delivery_fee'          => round($deliveryFee, 2),
            'discount_amount'       => round($discountAmount, 2),
            'grand_total'           => $grandTotal,
            'referral_code'         => $appliedCodeStr,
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
            return $this->respondError('Phone number is required to view guest orders', 400);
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

        $history = $db->table('order_status_history')
            ->where('order_id', $order['id'])
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $order['status_history'] = $history;

        $steps = [
            ['key' => 'pending', 'label_en' => 'Payment Pending', 'label_bn' => 'পেমেন্ট অপেক্ষমাণ'],
            ['key' => 'confirmed', 'label_en' => 'Order Confirmed (Paid)', 'label_bn' => 'অর্ডার নিশ্চিত'],
            ['key' => 'packing_samagri', 'label_en' => 'Packing Samagri', 'label_bn' => 'সামগ্রী গোছানো হচ্ছে'],
            ['key' => 'out_for_delivery', 'label_en' => 'Out for Delivery', 'label_bn' => 'ডেলিভারির জন্য রওনা দিয়েছে'],
            ['key' => 'delivered', 'label_en' => 'Delivered at Doorstep', 'label_bn' => 'দ্বারে পৌঁছে দেওয়া হয়েছে'],
        ];

        $currentStatus = $order['order_status'];
        $statusKeys = array_column($steps, 'key');
        $currentIndex = array_search($currentStatus, $statusKeys);
        if ($currentIndex === false) {
            $currentIndex = 0;
        }

        foreach ($steps as $idx => &$st) {
            $st['label']      = ($lang === 'bn') ? $st['label_bn'] : $st['label_en'];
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

        if (in_array($order['order_status'], ['out_for_delivery', 'delivered', 'cancelled'], true)) {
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
