<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invoice #<?= esc($order['order_number']) ?> — Karma (কর্মা)</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>?v=2">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>?v=2">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('favicon.png') ?>?v=2">
  <link rel="apple-touch-icon" href="<?= base_url('images/karma-logo.png') ?>">
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            karma: { crimson: '#D61F3C', dark: '#0B0B0B' }
          },
          fontFamily: {
            sans: ['Inter', 'Noto Sans Bengali', 'sans-serif'],
            bengali: ['Noto Sans Bengali', 'sans-serif']
          }
        }
      }
    }
  </script>
  
  <style>
    body { font-family: 'Inter', 'Noto Sans Bengali', sans-serif; }
    .bn-font { font-family: 'Noto Sans Bengali', sans-serif; }
    @media print {
      .no-print { display: none !important; }
      body { background: white !important; padding: 0 !important; }
      .print-shadow-none { box-shadow: none !important; border: 1px solid #e5e7eb !important; }
    }
  </style>
</head>
<body class="bg-gray-100 p-4 md:p-8 text-gray-900 text-xs">

  <!-- Action Bar -->
  <div class="max-w-3xl mx-auto mb-4 flex items-center justify-between no-print">
    <a href="javascript:history.back()" class="text-gray-600 hover:text-gray-900 flex items-center gap-1 font-medium">
      &larr; Back to Orders
    </a>
    <button onclick="window.print()" class="px-4 py-2 bg-karma-crimson hover:bg-karma-crimson/90 text-white font-semibold rounded-lg shadow-sm flex items-center gap-2">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
      <span>Print Packing Slip & Invoice</span>
    </button>
  </div>

  <!-- Printable Invoice Document -->
  <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg border border-gray-200 p-8 print-shadow-none">
    
    <!-- Header -->
    <div class="flex items-start justify-between border-b border-gray-200 pb-6 mb-6">
      <div class="flex items-center gap-3">
        <img src="<?= base_url('images/karma-logo.png') ?>" alt="Karma কর্মা" class="w-12 h-12 rounded-xl shadow-xs flex-shrink-0 object-contain">
        <div>
          <div class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-1.5">
            <span>Karma</span>
            <span class="text-karma-crimson bn-font">(কর্মা)</span>
          </div>
          <div class="text-gray-500 text-[11px] font-medium">Dashakarma Puja Kit & Samagri Delivery</div>
          <div class="text-gray-400 text-[10px]">Kolkata, West Bengal • Support: +91 99320 76247</div>
        </div>
      </div>
      <div class="text-right">
        <div class="text-base font-bold text-gray-900 uppercase">Tax Invoice & Packing Slip</div>
        <div class="font-mono font-semibold text-karma-crimson text-sm mt-0.5">#<?= esc($order['order_number']) ?></div>
        <div class="text-gray-500 text-[11px] mt-1">Date: <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></div>
      </div>
    </div>

    <!-- Customer & Order Meta -->
    <div class="grid grid-cols-2 gap-6 mb-6 bg-gray-50 p-4 rounded-lg border border-gray-100">
      <div>
        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Delivering To</div>
        <div class="font-bold text-gray-900 text-sm"><?= esc($order['customer_name']) ?></div>
        <div class="text-gray-600 mt-0.5 font-medium"><?= esc($order['customer_phone']) ?></div>
        <div class="text-gray-700 mt-1 whitespace-pre-line leading-relaxed">
          <?= esc($order['delivery_address'] ?? $order['shipping_address'] ?? '') ?>
          <?php if (!empty($order['delivery_landmark'] ?? $order['shipping_landmark'] ?? '')): ?>
            <br><span class="text-gray-500">Landmark: <?= esc($order['delivery_landmark'] ?? $order['shipping_landmark']) ?></span>
          <?php endif; ?>
          <br><?= esc($order['delivery_city'] ?? $order['shipping_city'] ?? '') ?> - <strong><?= esc($order['delivery_pincode'] ?? $order['shipping_pincode'] ?? '') ?></strong>
        </div>
      </div>
      <div>
        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Order Details</div>
        <div class="space-y-1">
          <div class="flex justify-between">
            <span class="text-gray-500">Payment Mode:</span>
            <span class="font-semibold text-gray-900 uppercase">PREPAID <?= esc($order['payment_method']) ?> (<?= esc($order['payment_status']) ?>)</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-500">Order Status:</span>
            <span class="font-semibold text-karma-crimson uppercase"><?= str_replace('_', ' ', esc($order['order_status'])) ?></span>
          </div>
          <?php if (!empty($order['referral_code'])): ?>
            <div class="flex justify-between">
              <span class="text-gray-500">Referral Code:</span>
              <span class="font-mono font-bold text-gray-900"><?= esc($order['referral_code']) ?></span>
            </div>
          <?php endif; ?>
          <?php if (!empty($order['customer_notes'] ?? $order['delivery_notes'] ?? '')): ?>
            <div class="mt-2 pt-2 border-t border-gray-200 text-[11px]">
              <span class="font-semibold text-gray-700">Customer Note:</span>
              <p class="text-gray-600 italic mt-0.5"><?= esc($order['customer_notes'] ?? $order['delivery_notes']) ?></p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Itemized Table -->
    <div class="mb-6">
      <table class="w-full text-left text-xs border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 border-b border-gray-200 text-gray-700 font-bold uppercase text-[10px]">
          <tr>
            <th class="py-2.5 px-3">#</th>
            <th class="py-2.5 px-3">Item / Package Description</th>
            <th class="py-2.5 px-3 text-center">Qty</th>
            <th class="py-2.5 px-3 text-right">Unit Price</th>
            <th class="py-2.5 px-3 text-right">Total</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php foreach ($order['items'] as $idx => $it): ?>
            <tr>
              <td class="py-3 px-3 text-gray-400 text-center font-mono"><?= $idx + 1 ?></td>
              <td class="py-3 px-3">
                <div class="font-bold text-gray-900"><?= esc($it['item_name_en'] ?? $it['title_en'] ?? '') ?></div>
                <div class="text-karma-crimson font-medium text-[11px] bn-font"><?= esc($it['item_name_bn'] ?? $it['title_bn'] ?? '') ?></div>
              </td>
              <td class="py-3 px-3 text-center font-semibold text-gray-900"><?= $it['quantity'] ?> <?= esc($it['unit_label_en'] ?? '') ?></td>
              <td class="py-3 px-3 text-right font-mono text-gray-700">₹<?= number_format((float)$it['unit_price'], 2) ?></td>
              <td class="py-3 px-3 text-right font-mono font-bold text-gray-900">₹<?= number_format((float)($it['subtotal_price'] ?? $it['total_price'] ?? 0), 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Totals -->
    <div class="flex justify-end mb-8">
      <div class="w-64 space-y-1.5 text-xs">
        <div class="flex justify-between text-gray-600">
          <span>Subtotal:</span>
          <span class="font-mono">₹<?= number_format((float)($order['subtotal'] ?? $order['subtotal_amount'] ?? 0), 2) ?></span>
        </div>
        <div class="flex justify-between text-gray-600">
          <span>Delivery Fee:</span>
          <span class="font-mono">₹<?= number_format((float)$order['delivery_fee'], 2) ?></span>
        </div>
        <?php if ((float)$order['discount_amount'] > 0): ?>
          <div class="flex justify-between text-emerald-600 font-medium">
            <span>Discount <?= !empty($order['referral_code']) ? '(' . esc($order['referral_code']) . ')' : '' ?>:</span>
            <span class="font-mono">-₹<?= number_format((float)$order['discount_amount'], 2) ?></span>
          </div>
        <?php endif; ?>
        <div class="border-t-2 border-gray-900 pt-2 flex justify-between text-base font-bold text-gray-900">
          <span>Grand Total:</span>
          <span class="text-karma-crimson font-mono">₹<?= number_format($order['grand_total'], 2) ?></span>
        </div>
      </div>
    </div>

    <!-- Packaging & Dispatch Checklist -->
    <div class="border-t border-dashed border-gray-300 pt-4 mt-6 text-[11px] text-gray-500 flex items-center justify-between">
      <div class="flex items-center gap-6">
        <label class="flex items-center gap-1.5"><input type="checkbox" class="rounded"> Verified Dashakarma Items</label>
        <label class="flex items-center gap-1.5"><input type="checkbox" class="rounded"> Box Sealed with Karma Seal</label>
        <label class="flex items-center gap-1.5"><input type="checkbox" class="rounded"> Invoice Enclosed</label>
      </div>
      <div>
        <span>Packed By: ________________</span>
      </div>
    </div>

    <div class="mt-6 text-center text-[10px] text-gray-400">
      Thank you for choosing Karma (কর্মা) for your auspicious ceremony! • karmaonline.in
    </div>

  </div>

</body>
</html>
