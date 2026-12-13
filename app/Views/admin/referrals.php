<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<?php
  $totalCodes       = count($referrals);
  $activeCodes      = count(array_filter($referrals, fn($r) => (int)$r['is_active'] === 1));
  $totalRedemptions = array_sum(array_map(fn($r) => (int)$r['used_count'], $referrals));
  $totalSales       = array_sum(array_map(fn($r) => (float)$r['total_sales_generated'], $referrals));
  $totalCommission  = array_sum(array_map(fn($r) => (float)$r['total_commission_earned'], $referrals));
?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Referral &amp; Customer Discount Codes</h2>
    <p class="text-xs text-gray-500 mt-0.5">Create Purohit / Partner referral codes (e.g. UST001) giving customers a percentage or fixed discount while tracking Purohit commissions.</p>
  </div>
  <button type="button" onclick="openReferralModal()" class="px-3.5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1.5 transition">
    <i data-lucide="plus-circle" class="w-4 h-4"></i>
    <span>Create Referral Code</span>
  </button>
</div>

<!-- KPI Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Active Codes</div>
    <div class="text-2xl font-bold text-gray-900 mt-1"><?= $activeCodes ?> <span class="text-xs font-normal text-gray-400">/ <?= $totalCodes ?></span></div>
    <div class="text-[11px] text-gray-400 mt-1">Purohit &amp; partner codes</div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Total Redemptions</div>
    <div class="text-2xl font-bold text-karma-crimson mt-1"><?= $totalRedemptions ?></div>
    <div class="text-[11px] text-gray-400 mt-1">Orders using referral codes</div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Referral Sales</div>
    <div class="text-2xl font-bold text-emerald-600 mt-1">₹<?= number_format($totalSales, 2) ?></div>
    <div class="text-[11px] text-emerald-600 mt-1">Revenue driven by referrals</div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Commission Accrued</div>
    <div class="text-2xl font-bold text-indigo-600 mt-1">₹<?= number_format($totalCommission, 2) ?></div>
    <div class="text-[11px] text-gray-400 mt-1">Payable to Purohits / Partners</div>
  </div>
</div>

<!-- Referrals Table -->
<div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
  <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-3">
      <input type="text" id="refSearch" onkeyup="filterReferrals()" placeholder="Search code, Purohit name, phone..." class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs w-64 focus:outline-hidden focus:border-karma-crimson">
      <select id="typeFilter" onchange="filterReferrals()" class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-hidden focus:border-karma-crimson">
        <option value="">All Types</option>
        <option value="purohit">Purohit</option>
        <option value="partner">Partner</option>
        <option value="promo">Promo</option>
      </select>
    </div>
    <div class="text-xs text-gray-500" id="refCountDisplay">Showing <?= $totalCodes ?> codes</div>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs" id="referralsTable">
      <thead class="bg-gray-50/75 border-b border-gray-200 text-gray-600 uppercase font-semibold">
        <tr>
          <th class="py-3 px-4">Referral Code</th>
          <th class="py-3 px-4">Owner / Purohit</th>
          <th class="py-3 px-4">Customer Discount</th>
          <th class="py-3 px-4">Purohit Commission</th>
          <th class="py-3 px-4">Performance</th>
          <th class="py-3 px-4">Status</th>
          <th class="py-3 px-4 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php if (empty($referrals)): ?>
          <tr>
            <td colspan="7" class="py-10 text-center text-gray-400">No referral codes created yet. Click "Create Referral Code" to add one.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($referrals as $ref): ?>
            <?php $isActive = (int)$ref['is_active'] === 1; ?>
            <tr class="hover:bg-gray-50/60 transition ref-row"
                data-code="<?= esc(strtolower($ref['code'])) ?>"
                data-owner="<?= esc(strtolower($ref['owner_name'])) ?>"
                data-phone="<?= esc(strtolower($ref['owner_phone'] ?? '')) ?>"
                data-type="<?= esc($ref['owner_type']) ?>">
              <td class="py-3.5 px-4">
                <span class="inline-block px-3 py-1 bg-rose-50 border border-karma-roseBorder text-karma-crimson font-mono font-bold text-sm rounded-md tracking-wider">
                  <?= esc($ref['code']) ?>
                </span>
                <div class="text-[10px] uppercase font-semibold text-gray-400 mt-1"><?= esc($ref['owner_type']) ?></div>
              </td>
              <td class="py-3.5 px-4">
                <div class="font-semibold text-gray-900 text-sm"><?= esc($ref['owner_name']) ?></div>
                <?php if (!empty($ref['owner_phone'])): ?>
                  <div class="text-[11px] text-gray-500 font-mono"><?= esc($ref['owner_phone']) ?></div>
                <?php endif; ?>
                <?php if (!empty($ref['bank_account_number'])): ?>
                  <div class="text-[10px] text-gray-500 mt-0.5">
                    <?= esc($ref['bank_name'] ?? 'Bank') ?> &bull; A/C: <span class="font-mono"><?= esc($ref['bank_account_number']) ?></span>
                    <?= !empty($ref['bank_ifsc']) ? ' (' . esc($ref['bank_ifsc']) . ')' : '' ?>
                  </div>
                <?php endif; ?>
                <?php if (!empty($ref['upi_or_bank'])): ?>
                  <div class="text-[10px] text-gray-400 mt-0.5">UPI: <?= esc($ref['upi_or_bank']) ?></div>
                <?php endif; ?>
              </td>
              <td class="py-3.5 px-4">
                <?php if ($ref['discount_type'] === 'percentage'): ?>
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <?= number_format((float)$ref['discount_value'], 0) ?>% OFF
                  </span>
                  <?php if (!empty($ref['max_discount_amount'])): ?>
                    <div class="text-[10px] text-gray-400 mt-0.5">Max ₹<?= number_format((float)$ref['max_discount_amount'], 0) ?> • Min Order ₹<?= number_format((float)$ref['min_order_amount'], 0) ?></div>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    ₹<?= number_format((float)$ref['discount_value'], 0) ?> FLAT OFF
                  </span>
                  <div class="text-[10px] text-gray-400 mt-0.5">Min Order ₹<?= number_format((float)$ref['min_order_amount'], 0) ?></div>
                <?php endif; ?>
              </td>
              <td class="py-3.5 px-4">
                <?php if ((float)$ref['commission_percent'] > 0): ?>
                  <span class="font-bold text-indigo-700"><?= number_format((float)$ref['commission_percent'], 1) ?>%</span>
                  <div class="text-[10px] text-gray-400">Earned on order subtotal</div>
                <?php else: ?>
                  <span class="text-gray-400">0% (Promo only)</span>
                <?php endif; ?>
              </td>
              <td class="py-3.5 px-4">
                <div class="font-semibold text-gray-900"><?= (int)$ref['used_count'] ?> uses</div>
                <div class="text-[11px] text-gray-500">Sales: ₹<?= number_format((float)$ref['total_sales_generated'], 2) ?></div>
                <div class="text-[11px] text-indigo-600 font-medium">Comm: ₹<?= number_format((float)$ref['total_commission_earned'], 2) ?></div>
              </td>
              <td class="py-3.5 px-4">
                <button type="button" onclick="toggleReferralStatus(<?= (int)$ref['id'] ?>, <?= $isActive ? 0 : 1 ?>)"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold transition <?= $isActive ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' ?>">
                  <span class="w-1.5 h-1.5 rounded-full <?= $isActive ? 'bg-emerald-500' : 'bg-gray-400' ?>"></span>
                  <span><?= $isActive ? 'Active' : 'Paused' ?></span>
                </button>
              </td>
              <td class="py-3.5 px-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <button type="button" onclick='editReferral(<?= json_encode($ref, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="px-2.5 py-1 text-gray-600 hover:text-karma-crimson hover:bg-gray-100 rounded transition font-medium">
                    Edit
                  </button>
                  <button type="button" onclick="deleteReferral(<?= (int)$ref['id'] ?>, '<?= esc($ref['code']) ?>')" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition" title="Delete Code">
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal: Add / Edit Referral Code -->
<div id="referralModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-lg w-full shadow-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h3 id="refModalTitle" class="text-base font-bold text-gray-900">Create Referral Code</h3>
      <button type="button" onclick="closeReferralModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="referralForm" onsubmit="saveReferral(event)" class="p-6 space-y-4 text-xs">
      <input type="hidden" id="ref_id">

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Referral Code (e.g. UST001) *</label>
          <input type="text" id="ref_code" maxlength="20" required oninput="this.value=this.value.toUpperCase().replace(/\s+/g,'')" class="w-full px-3 py-2 border border-gray-300 rounded-lg font-mono font-bold uppercase focus:border-karma-crimson focus:outline-hidden" placeholder="UST001">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Account Type</label>
          <select id="ref_owner_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden">
            <option value="purohit">Purohit Affiliate</option>
            <option value="partner">Partner</option>
            <option value="promo">Store Promo Code</option>
          </select>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Purohit / Owner Name *</label>
          <input type="text" id="ref_owner_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden" placeholder="Pandit Umesh Chakraborty">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Phone Number</label>
          <input type="text" id="ref_owner_phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden" placeholder="+91 98300 11223">
        </div>
      </div>

      <div class="bg-blue-50/50 p-3.5 rounded-lg border border-blue-100 space-y-2.5">
        <div class="font-bold text-gray-800 text-[11px] uppercase tracking-wider">Purohit / Partner Bank &amp; Payout Details</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Account Holder Name</label>
            <input type="text" id="ref_bank_holder" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden" placeholder="Umesh Chakraborty">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Bank Name</label>
            <input type="text" id="ref_bank_name" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden" placeholder="State Bank of India">
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Account Number</label>
            <input type="text" id="ref_bank_account" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white font-mono focus:border-karma-crimson focus:outline-hidden" placeholder="123456789012">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">IFSC Code</label>
            <input type="text" id="ref_bank_ifsc" oninput="this.value=this.value.toUpperCase()" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white font-mono uppercase focus:border-karma-crimson focus:outline-hidden" placeholder="SBIN0001234">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">UPI ID (optional)</label>
            <input type="text" id="ref_upi" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden" placeholder="umesh@okicici">
          </div>
        </div>
      </div>

      <div class="bg-gray-50 p-3.5 rounded-lg border border-gray-200 space-y-3">
        <div class="font-bold text-gray-800 text-[11px] uppercase tracking-wider">Customer Discount &amp; Purohit Commission</div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Customer Discount Type *</label>
            <select id="ref_discount_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden">
              <option value="percentage">Percentage (%)</option>
              <option value="fixed">Fixed Amount (₹)</option>
            </select>
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Discount Value *</label>
            <input type="number" step="0.01" min="0" id="ref_discount_value" required class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white font-semibold focus:border-karma-crimson focus:outline-hidden" placeholder="10">
          </div>
        </div>

        <div class="grid grid-cols-3 gap-3">
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Min Order (₹)</label>
            <input type="number" step="0.01" min="0" id="ref_min_order" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Max Discount (₹)</label>
            <input type="number" step="0.01" min="0" id="ref_max_discount" placeholder="Optional" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Purohit Comm (%)</label>
            <input type="number" step="0.1" min="0" max="100" id="ref_commission" value="5" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white font-semibold focus:border-karma-crimson focus:outline-hidden">
          </div>
        </div>
      </div>

      <div>
        <label class="flex items-center gap-2 cursor-pointer font-medium text-gray-700">
          <input type="checkbox" id="ref_active" checked class="rounded border-gray-300 text-karma-crimson focus:ring-karma-crimson">
          <span>Active (Usable at Customer Checkout)</span>
        </label>
      </div>

      <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="closeReferralModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg font-semibold shadow-xs">Save Referral Code</button>
      </div>
    </form>
  </div>
</div>

<script>
function filterReferrals() {
  const query = document.getElementById('refSearch').value.trim().toLowerCase();
  const type  = document.getElementById('typeFilter').value;
  const rows  = document.querySelectorAll('#referralsTable .ref-row');
  let visible = 0;

  rows.forEach(r => {
    const code  = r.getAttribute('data-code') || '';
    const owner = r.getAttribute('data-owner') || '';
    const phone = r.getAttribute('data-phone') || '';
    const rType = r.getAttribute('data-type') || '';

    const textMatch = !query || code.includes(query) || owner.includes(query) || phone.includes(query);
    const typeMatch = !type || rType === type;

    if (textMatch && typeMatch) {
      r.style.display = '';
      visible++;
    } else {
      r.style.display = 'none';
    }
  });

  document.getElementById('refCountDisplay').textContent = 'Showing ' + visible + ' codes';
}

function openReferralModal() {
  document.getElementById('refModalTitle').textContent = 'Create Referral Code';
  document.getElementById('referralForm').reset();
  document.getElementById('ref_id').value = '';
  document.getElementById('ref_min_order').value = '499';
  document.getElementById('ref_commission').value = '5';
  document.getElementById('ref_active').checked = true;
  document.getElementById('referralModal').classList.remove('hidden');
}

function editReferral(ref) {
  document.getElementById('refModalTitle').textContent = 'Edit Referral: ' + ref.code;
  document.getElementById('ref_id').value = ref.id;
  document.getElementById('ref_code').value = ref.code || '';
  document.getElementById('ref_owner_type').value = ref.owner_type || 'purohit';
  document.getElementById('ref_owner_name').value = ref.owner_name || '';
  document.getElementById('ref_owner_phone').value = ref.owner_phone || '';
  document.getElementById('ref_upi').value = ref.upi_or_bank || '';
  document.getElementById('ref_bank_holder').value = ref.bank_account_holder || '';
  document.getElementById('ref_bank_name').value = ref.bank_name || '';
  document.getElementById('ref_bank_account').value = ref.bank_account_number || '';
  document.getElementById('ref_bank_ifsc').value = ref.bank_ifsc || '';
  document.getElementById('ref_discount_type').value = ref.discount_type || 'percentage';
  document.getElementById('ref_discount_value').value = ref.discount_value ?? '0';
  document.getElementById('ref_min_order').value = ref.min_order_amount ?? '0';
  document.getElementById('ref_max_discount').value = ref.max_discount_amount ?? '';
  document.getElementById('ref_commission').value = ref.commission_percent ?? '0';
  document.getElementById('ref_active').checked = parseInt(ref.is_active, 10) === 1;
  document.getElementById('referralModal').classList.remove('hidden');
}

function closeReferralModal() {
  document.getElementById('referralModal').classList.add('hidden');
}

async function saveReferral(e) {
  e.preventDefault();
  const id = document.getElementById('ref_id').value;
  const maxDisc = document.getElementById('ref_max_discount').value;

  const payload = {
    code: document.getElementById('ref_code').value.trim().toUpperCase(),
    owner_type: document.getElementById('ref_owner_type').value,
    owner_name: document.getElementById('ref_owner_name').value.trim(),
    owner_phone: document.getElementById('ref_owner_phone').value.trim(),
    upi_or_bank: document.getElementById('ref_upi').value.trim(),
    bank_account_holder: document.getElementById('ref_bank_holder').value.trim(),
    bank_name: document.getElementById('ref_bank_name').value.trim(),
    bank_account_number: document.getElementById('ref_bank_account').value.trim(),
    bank_ifsc: document.getElementById('ref_bank_ifsc').value.trim().toUpperCase(),
    discount_type: document.getElementById('ref_discount_type').value,
    discount_value: parseFloat(document.getElementById('ref_discount_value').value) || 0,
    min_order_amount: parseFloat(document.getElementById('ref_min_order').value) || 0,
    max_discount_amount: maxDisc !== '' ? parseFloat(maxDisc) : null,
    commission_percent: parseFloat(document.getElementById('ref_commission').value) || 0,
    is_active: document.getElementById('ref_active').checked ? 1 : 0
  };

  const url = id
    ? '<?= site_url('api/v1/admin/referrals') ?>/' + id
    : '<?= site_url('api/v1/admin/referrals') ?>';
  const method = id ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method: method,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (res.ok && data.success) {
      location.reload();
    } else {
      alert(data.message || 'Error saving referral code');
    }
  } catch (err) {
    alert('Network error while saving referral code');
  }
}

async function toggleReferralStatus(id, nextState) {
  try {
    const res = await fetch('<?= site_url('api/v1/admin/referrals') ?>/' + id, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ is_active: nextState })
    });
    const data = await res.json();
    if (res.ok && data.success) {
      location.reload();
    } else {
      alert(data.message || 'Failed to update status');
    }
  } catch (err) {
    alert('Network error');
  }
}

async function deleteReferral(id, code) {
  if (!confirm('Delete referral code ' + code + '?')) return;
  try {
    const res = await fetch('<?= site_url('api/v1/admin/referrals') ?>/' + id, {
      method: 'DELETE'
    });
    const data = await res.json();
    if (res.ok && data.success) {
      location.reload();
    } else {
      alert(data.message || 'Error deleting referral code');
    }
  } catch (err) {
    alert('Network error');
  }
}
</script>

<?= $this->endSection() ?>
