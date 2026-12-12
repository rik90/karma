<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<!-- KPI Overview Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
  <!-- Revenue Card -->
  <div class="bg-white p-5 rounded-xl border border-karma-border shadow-xs flex items-center justify-between">
    <div>
      <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Sales</div>
      <div class="text-2xl font-bold text-gray-900 mt-1">₹<?= number_format($stats['total_revenue'], 2) ?></div>
      <div class="text-xs text-emerald-600 mt-1 font-medium flex items-center gap-1">
        <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
        <span>Live from dkarma_db</span>
      </div>
    </div>
    <div class="w-12 h-12 rounded-xl bg-red-50 text-karma-crimson flex items-center justify-center">
      <i data-lucide="indian-rupee" class="w-6 h-6"></i>
    </div>
  </div>

  <!-- Orders Card -->
  <div class="bg-white p-5 rounded-xl border border-karma-border shadow-xs flex items-center justify-between">
    <div>
      <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Orders</div>
      <div class="text-2xl font-bold text-gray-900 mt-1"><?= $stats['total_orders'] ?></div>
      <div class="text-xs text-amber-600 mt-1 font-medium">
        <?= $stats['pending_orders'] ?> Pending / Confirmed
      </div>
    </div>
    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
      <i data-lucide="shopping-bag" class="w-6 h-6"></i>
    </div>
  </div>

  <!-- Custom Enquiries Card -->
  <div class="bg-white p-5 rounded-xl border border-karma-border shadow-xs flex items-center justify-between">
    <div>
      <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Custom Enquiries</div>
      <div class="text-2xl font-bold text-gray-900 mt-1"><?= $stats['pending_custom_lists'] ?></div>
      <div class="text-xs text-karma-crimson mt-1 font-medium">
        Awaiting Executive Call
      </div>
    </div>
    <div class="w-12 h-12 rounded-xl bg-rose-50 text-karma-crimson flex items-center justify-center">
      <i data-lucide="phone-call" class="w-6 h-6"></i>
    </div>
  </div>

  <!-- Catalog Items Card -->
  <div class="bg-white p-5 rounded-xl border border-karma-border shadow-xs flex items-center justify-between">
    <div>
      <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Active Catalog</div>
      <div class="text-2xl font-bold text-gray-900 mt-1"><?= $stats['active_pujas'] ?> Pujas</div>
      <div class="text-xs text-gray-500 mt-1">
        + <?= $stats['active_samagri'] ?> Add-on Essentials
      </div>
    </div>
    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
      <i data-lucide="package" class="w-6 h-6"></i>
    </div>
  </div>
</div>

<!-- Main 2-Column Dashboard Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  
  <!-- Left Column: Recent Orders (2 spans) -->
  <div class="lg:col-span-2 bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
      <div class="font-bold text-gray-900 flex items-center gap-2">
        <i data-lucide="clock" class="w-4 h-4 text-karma-crimson"></i>
        <span>Recent Orders</span>
      </div>
      <a href="<?= site_url('admin/orders') ?>" class="text-xs text-karma-crimson hover:underline font-medium">View All &rarr;</a>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
          <tr>
            <th class="px-5 py-3 font-semibold">Order #</th>
            <th class="px-5 py-3 font-semibold">Customer</th>
            <th class="px-5 py-3 font-semibold">Amount</th>
            <th class="px-5 py-3 font-semibold">Status</th>
            <th class="px-5 py-3 font-semibold text-right">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php if (empty($recentOrders)): ?>
            <tr>
              <td colspan="5" class="px-5 py-8 text-center text-gray-400">No orders placed yet</td>
            </tr>
          <?php else: ?>
            <?php foreach ($recentOrders as $order): ?>
              <tr class="hover:bg-gray-50/50 transition">
                <td class="px-5 py-3.5 font-mono text-xs font-semibold text-gray-900"><?= esc($order['order_number']) ?></td>
                <td class="px-5 py-3.5">
                  <div class="font-medium text-gray-800"><?= esc($order['customer_name']) ?></div>
                  <div class="text-xs text-gray-400"><?= esc($order['customer_phone']) ?></div>
                </td>
                <td class="px-5 py-3.5 font-semibold text-gray-900">₹<?= number_format($order['grand_total'], 2) ?></td>
                <td class="px-5 py-3.5">
                  <?php
                    $statusStyles = [
                      'pending'          => 'bg-amber-100 text-amber-800',
                      'confirmed'        => 'bg-blue-100 text-blue-800',
                      'packing_samagri'  => 'bg-purple-100 text-purple-800',
                      'out_for_delivery' => 'bg-indigo-100 text-indigo-800',
                      'delivered'        => 'bg-emerald-100 text-emerald-800',
                      'cancelled'        => 'bg-red-100 text-red-800',
                    ];
                    $badgeStyle = $statusStyles[$order['order_status']] ?? 'bg-gray-100 text-gray-800';
                  ?>
                  <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold <?= $badgeStyle ?>">
                    <?= ucwords(str_replace('_', ' ', $order['order_status'])) ?>
                  </span>
                </td>
                <td class="px-5 py-3.5 text-right">
                  <a href="<?= site_url('admin/orders') ?>" class="text-xs text-gray-600 hover:text-karma-crimson font-medium">Manage &rarr;</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Right Column: Pending Custom Lists & Quick Actions (1 span) -->
  <div class="space-y-6">
    
    <!-- Pending Custom Enquiries -->
    <div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
      <div class="p-5 border-b border-gray-100 flex items-center justify-between">
        <div class="font-bold text-gray-900 flex items-center gap-2">
          <i data-lucide="phone-call" class="w-4 h-4 text-karma-crimson"></i>
          <span>Pending Custom Enquiries</span>
        </div>
        <a href="<?= site_url('admin/custom-lists') ?>" class="text-xs text-karma-crimson hover:underline font-medium">All Enquiries &rarr;</a>
      </div>

      <div class="p-4 space-y-3">
        <?php if (empty($pendingLists)): ?>
          <div class="text-center py-6 text-xs text-gray-400">
            No pending custom enquiries at this moment.
          </div>
        <?php else: ?>
          <?php foreach ($pendingLists as $cl): ?>
            <div class="p-3 bg-gray-50 rounded-lg border border-gray-200/60 flex items-center justify-between">
              <div>
                <div class="text-xs font-bold text-gray-900"><?= esc($cl['customer_name']) ?></div>
                <div class="text-[11px] text-gray-500">Pincode: <?= esc($cl['delivery_pincode']) ?> | <?= esc($cl['customer_phone']) ?></div>
              </div>
              <a href="<?= site_url('admin/custom-lists') ?>" class="px-2.5 py-1.5 bg-karma-crimson text-white rounded text-xs font-medium hover:bg-karma-darkRed transition shadow-xs">
                Review &amp; Call
              </a>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Quick Links -->
    <div class="bg-white rounded-xl border border-karma-border shadow-xs p-5">
      <div class="font-bold text-gray-900 mb-4 flex items-center gap-2">
        <i data-lucide="sparkles" class="w-4 h-4 text-karma-crimson"></i>
        <span>Catalog Actions</span>
      </div>
      <div class="grid grid-cols-2 gap-3 text-xs">
        <a href="<?= site_url('admin/pujas') ?>" class="p-3 bg-gray-50 hover:bg-red-50/50 rounded-lg border border-gray-200 hover:border-karma-roseBorder transition text-center font-medium text-gray-800">
          <i data-lucide="box" class="w-5 h-5 mx-auto mb-1 text-karma-crimson"></i>
          <span>Edit Puja Kits</span>
        </a>
        <a href="<?= site_url('admin/samagri') ?>" class="p-3 bg-gray-50 hover:bg-red-50/50 rounded-lg border border-gray-200 hover:border-karma-roseBorder transition text-center font-medium text-gray-800">
          <i data-lucide="layers" class="w-5 h-5 mx-auto mb-1 text-karma-crimson"></i>
          <span>Add-on Stock</span>
        </a>
        <a href="<?= site_url('admin/translations') ?>" class="p-3 bg-gray-50 hover:bg-red-50/50 rounded-lg border border-gray-200 hover:border-karma-roseBorder transition text-center font-medium text-gray-800">
          <i data-lucide="languages" class="w-5 h-5 mx-auto mb-1 text-karma-crimson"></i>
          <span>Bilingual CMS</span>
        </a>
        <a href="<?= site_url('admin/utilities') ?>" class="p-3 bg-gray-50 hover:bg-red-50/50 rounded-lg border border-gray-200 hover:border-karma-roseBorder transition text-center font-medium text-gray-800">
          <i data-lucide="calendar" class="w-5 h-5 mx-auto mb-1 text-karma-crimson"></i>
          <span>Daily Panjika</span>
        </a>
      </div>
    </div>

  </div>
</div>

<?= $this->endSection() ?>
