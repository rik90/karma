<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Prepaid Order Fulfillment Center</h2>
    <p class="text-xs text-gray-500 mt-0.5">Manage prepaid app orders (Puja Kits, Kriya Karma &amp; Samagri), filter by pincode for dispatch, and print packing slips.</p>
  </div>

  <div class="flex flex-wrap items-center gap-2">
    <!-- Pincode Filter -->
    <select onchange="filterByPincode(this.value)" class="px-3 py-1.5 bg-white border border-karma-border rounded-lg text-xs font-medium text-gray-700 focus:outline-hidden focus:border-karma-crimson">
      <option value="">All Pincodes</option>
      <?php foreach ($orderPincodes as $pin): ?>
        <option value="<?= esc($pin) ?>" <?= ($currentPincode ?? '') === $pin ? 'selected' : '' ?>>Pincode: <?= esc($pin) ?></option>
      <?php endforeach; ?>
    </select>

    <!-- Status Filters -->
    <div class="flex items-center gap-1.5 bg-white p-1 rounded-lg border border-karma-border text-xs font-medium overflow-x-auto">
      <?php $pinQuery = !empty($currentPincode) ? '&pincode=' . urlencode($currentPincode) : ''; ?>
      <a href="<?= site_url('admin/orders') . (!empty($currentPincode) ? '?pincode=' . urlencode($currentPincode) : '') ?>" class="px-3 py-1.5 rounded-md transition <?= empty($currentStatus) ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">All</a>
      <a href="<?= site_url('admin/orders?status=pending' . $pinQuery) ?>" class="px-3 py-1.5 rounded-md transition <?= $currentStatus === 'pending' ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">Pending Pay</a>
      <a href="<?= site_url('admin/orders?status=confirmed' . $pinQuery) ?>" class="px-3 py-1.5 rounded-md transition <?= $currentStatus === 'confirmed' ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">Confirmed</a>
      <a href="<?= site_url('admin/orders?status=packing_samagri' . $pinQuery) ?>" class="px-3 py-1.5 rounded-md transition <?= $currentStatus === 'packing_samagri' ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">Packing</a>
      <a href="<?= site_url('admin/orders?status=out_for_delivery' . $pinQuery) ?>" class="px-3 py-1.5 rounded-md transition <?= $currentStatus === 'out_for_delivery' ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">Out for Delivery</a>
      <a href="<?= site_url('admin/orders?status=delivered' . $pinQuery) ?>" class="px-3 py-1.5 rounded-md transition <?= $currentStatus === 'delivered' ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">Delivered</a>
      <a href="<?= site_url('admin/orders?status=cancelled' . $pinQuery) ?>" class="px-3 py-1.5 rounded-md transition <?= $currentStatus === 'cancelled' ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">Cancelled</a>
    </div>
  </div>
</div>

<?php if (empty($orders)): ?>
  <div class="bg-white rounded-xl border border-karma-border p-12 text-center">
    <div class="w-16 h-16 rounded-full bg-gray-50 text-gray-400 flex items-center justify-center mx-auto mb-3">
      <i data-lucide="shopping-bag" class="w-8 h-8"></i>
    </div>
    <div class="text-sm font-semibold text-gray-700">No Prepaid Orders Found</div>
    <div class="text-xs text-gray-400 mt-1">Direct online orders placed from the Karma mobile app will appear here. Handwritten photo enquiries appear in Custom Enquiries.</div>
  </div>
<?php else: ?>
  <div class="space-y-4">
    <?php foreach ($orders as $order): ?>
      <div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">

        <!-- Header Strip -->
        <div class="p-4 bg-gray-50/70 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3 text-xs">
          <div class="flex flex-wrap items-center gap-3">
            <span class="font-mono font-bold text-gray-900 text-sm"><?= esc($order['order_number']) ?></span>
            <span class="text-gray-400">|</span>
            <span class="text-gray-500"><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></span>
            <span class="text-gray-400">|</span>
            <span class="px-2 py-0.5 rounded font-semibold text-[11px] <?= $order['payment_status'] === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?>">
              Prepaid (<?= strtoupper(esc($order['payment_method'])) ?> • <?= ucfirst(esc($order['payment_status'])) ?>)
            </span>
            <?php if (!empty($order['referral_code'])): ?>
              <span class="px-2 py-0.5 rounded bg-rose-50 border border-karma-roseBorder text-karma-crimson font-mono font-bold text-[11px]">
                Ref: <?= esc($order['referral_code']) ?>
              </span>
            <?php endif; ?>
          </div>

          <div class="flex items-center gap-3">
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
              <?php
                switch($order['order_status']) {
                  case 'pending': echo 'bg-amber-100 text-amber-800'; break;
                  case 'confirmed': echo 'bg-blue-100 text-blue-800'; break;
                  case 'packing_samagri': echo 'bg-purple-100 text-purple-800'; break;
                  case 'out_for_delivery': echo 'bg-indigo-100 text-indigo-800'; break;
                  case 'delivered': echo 'bg-emerald-100 text-emerald-800'; break;
                  case 'cancelled': echo 'bg-red-100 text-red-800'; break;
                  default: echo 'bg-gray-100 text-gray-800';
                }
              ?>">
              <?= esc(str_replace('_', ' ', $order['order_status'])) ?>
            </span>
            <a href="<?= site_url('api/v1/admin/orders/' . $order['id'] . '/invoice') ?>" target="_blank" class="px-2.5 py-1 bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 rounded text-xs font-medium flex items-center gap-1 transition shadow-2xs">
              <i data-lucide="printer" class="w-3.5 h-3.5 text-gray-500"></i>
              <span>Print Invoice</span>
            </a>
          </div>
        </div>

        <!-- Body: Delivery & Items Details -->
        <div class="p-5 grid grid-cols-1 lg:grid-cols-12 gap-6">

          <!-- Delivery Info (4 cols) -->
          <div class="lg:col-span-4 space-y-2 text-xs">
            <div class="font-bold text-gray-900 text-sm flex items-center gap-1.5">
              <i data-lucide="user" class="w-4 h-4 text-karma-crimson"></i>
              <span><?= esc($order['customer_name']) ?></span>
            </div>
            <div class="text-gray-600 flex items-center gap-1 font-mono">
              <i data-lucide="phone" class="w-3.5 h-3.5 text-gray-400"></i>
              <span><?= esc($order['customer_phone']) ?></span>
            </div>
            <div class="text-gray-600 flex items-start gap-1">
              <i data-lucide="map-pin" class="w-3.5 h-3.5 text-gray-400 flex-shrink-0 mt-0.5"></i>
              <div>
                <?= esc($order['delivery_address']) ?><br>
                <?= !empty($order['delivery_landmark']) ? 'Landmark: ' . esc($order['delivery_landmark']) . '<br>' : '' ?>
                <strong><?= esc($order['delivery_city']) ?> - <?= esc($order['delivery_pincode']) ?></strong>
              </div>
            </div>
            <?php if (!empty($order['customer_notes'])): ?>
              <div class="mt-2 p-2 bg-amber-50 text-amber-900 rounded text-[11px]">
                <strong>Note:</strong> <?= esc($order['customer_notes']) ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Line Items (5 cols) -->
          <div class="lg:col-span-5">
            <div class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Ordered Items (<?= count($order['items']) ?>)</div>
            <div class="space-y-1.5 divide-y divide-gray-100 text-xs">
              <?php foreach ($order['items'] as $item): ?>
                <div class="pt-1.5 flex items-center justify-between">
                  <div>
                    <span class="font-medium text-gray-800"><?= esc($item['item_name_en']) ?></span>
                    <span class="text-gray-400 text-[11px] block bn-font"><?= esc($item['item_name_bn']) ?></span>
                  </div>
                  <div class="text-right">
                    <span class="text-gray-500"><?= $item['quantity'] ?> <?= esc($item['unit_label_en']) ?> &times; ₹<?= number_format($item['unit_price'], 2) ?></span>
                    <div class="font-bold text-gray-900">₹<?= number_format($item['subtotal_price'], 2) ?></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Price Breakdown Summary -->
            <div class="mt-3 pt-3 border-t border-gray-200 text-xs space-y-1">
              <div class="flex justify-between text-gray-500">
                <span>Subtotal</span>
                <span>₹<?= number_format($order['subtotal'], 2) ?></span>
              </div>
              <div class="flex justify-between text-gray-500">
                <span>Delivery Fee (Pincode <?= esc($order['delivery_pincode']) ?>)</span>
                <span><?= $order['delivery_fee'] > 0 ? '₹' . number_format($order['delivery_fee'], 2) : '<span class="text-emerald-600 font-semibold">FREE</span>' ?></span>
              </div>
              <?php if ($order['discount_amount'] > 0): ?>
                <div class="flex justify-between text-emerald-600 font-medium">
                  <span>Discount <?= !empty($order['referral_code']) ? '(' . esc($order['referral_code']) . ')' : '' ?></span>
                  <span>-₹<?= number_format($order['discount_amount'], 2) ?></span>
                </div>
              <?php endif; ?>
              <?php if (!empty($order['referral_commission_amount']) && (float)$order['referral_commission_amount'] > 0): ?>
                <div class="flex justify-between text-indigo-600 font-medium text-[11px]">
                  <span>Purohit Commission Accrued</span>
                  <span>₹<?= number_format((float)$order['referral_commission_amount'], 2) ?></span>
                </div>
              <?php endif; ?>
              <div class="flex justify-between text-sm font-bold text-gray-900 pt-1 border-t border-gray-100">
                <span>Grand Total</span>
                <span class="text-karma-crimson">₹<?= number_format($order['grand_total'], 2) ?></span>
              </div>
            </div>
          </div>

          <!-- Status Transition Control (3 cols) -->
          <div class="lg:col-span-3 bg-gray-50/50 p-3.5 rounded-lg border border-gray-100 flex flex-col justify-between">
            <div>
              <div class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Fulfillment Action</div>
              <div class="text-xs text-gray-500 mb-3">Update this order's live status visible in the customer mobile app tracking screen.</div>
            </div>

            <div class="space-y-2">
              <?php if ($order['order_status'] === 'pending'): ?>
                <button onclick="updateOrderStatus(<?= $order['id'] ?>, 'confirmed')" class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs font-semibold shadow-xs transition">
                  Mark Paid &amp; Confirm
                </button>
              <?php elseif ($order['order_status'] === 'confirmed'): ?>
                <button onclick="updateOrderStatus(<?= $order['id'] ?>, 'packing_samagri')" class="w-full py-2 bg-purple-600 hover:bg-purple-700 text-white rounded text-xs font-semibold shadow-xs transition">
                  Start Packing Samagri
                </button>
              <?php elseif ($order['order_status'] === 'packing_samagri'): ?>
                <button onclick="updateOrderStatus(<?= $order['id'] ?>, 'out_for_delivery')" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded text-xs font-semibold shadow-xs transition">
                  Dispatch (Out for Delivery)
                </button>
              <?php elseif ($order['order_status'] === 'out_for_delivery'): ?>
                <button onclick="updateOrderStatus(<?= $order['id'] ?>, 'delivered')" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-semibold shadow-xs transition">
                  Mark Delivered
                </button>
              <?php elseif ($order['order_status'] === 'delivered'): ?>
                <div class="p-2 bg-emerald-50 text-emerald-800 rounded text-center text-xs font-bold">
                  Order Completed &amp; Delivered
                </div>
              <?php elseif ($order['order_status'] === 'cancelled'): ?>
                <div class="p-2 bg-red-50 text-red-800 rounded text-center text-xs font-bold">
                  Order Cancelled
                </div>
              <?php endif; ?>

              <?php if (!in_array($order['order_status'], ['delivered', 'cancelled'])): ?>
                <button onclick="cancelOrder(<?= $order['id'] ?>)" class="w-full py-1 text-gray-400 hover:text-red-600 text-[11px] transition">
                  Cancel Order
                </button>
              <?php endif; ?>
            </div>
          </div>

        </div>

      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<script>
  function filterByPincode(pincode) {
    const status = '<?= esc($currentStatus ?? '') ?>';
    const params = new URLSearchParams();
    if (status) params.set('status', status);
    if (pincode) params.set('pincode', pincode);
    const qs = params.toString();
    window.location.href = '<?= site_url('admin/orders') ?>' + (qs ? '?' + qs : '');
  }

  async function updateOrderStatus(orderId, status) {
    if (!confirm('Update order status to: ' + status + '?')) return;
    try {
      const resp = await fetch('<?= site_url('api/v1/admin/orders/') ?>' + orderId + '/status', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ status })
      });
      const data = await resp.json();
      if (data.success) {
        window.location.reload();
      } else {
        alert('Error: ' + data.message);
      }
    } catch (err) {
      alert('Failed: ' + err.message);
    }
  }

  async function cancelOrder(orderId) {
    const reason = prompt('Please enter cancellation reason:');
    if (!reason) return;
    try {
      const resp = await fetch('<?= site_url('api/v1/admin/orders/') ?>' + orderId + '/status', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ status: 'cancelled', remarks: reason })
      });
      const data = await resp.json();
      if (data.success) {
        window.location.reload();
      } else {
        alert('Error: ' + data.message);
      }
    } catch (err) {
      alert('Failed: ' + err.message);
    }
  }
</script>

<?= $this->endSection() ?>
