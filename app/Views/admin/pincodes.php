<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<?php
  $totalCount  = count($pincodes);
  $activeCount = count(array_filter($pincodes, fn($p) => (int)$p['is_active'] === 1));
  $freeCount   = count(array_filter($pincodes, fn($p) => (float)$p['delivery_charge'] <= 0));
  $paidCharges = array_map(fn($p) => (float)$p['delivery_charge'], array_filter($pincodes, fn($p) => (float)$p['delivery_charge'] > 0));
  $minCharge   = !empty($paidCharges) ? min($paidCharges) : 0;
  $maxCharge   = !empty($paidCharges) ? max($paidCharges) : 0;
?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Pincodes &amp; Delivery Amounts</h2>
    <p class="text-xs text-gray-500 mt-0.5">Manage serviceable pincodes, custom delivery charges (₹), free-delivery thresholds, and delivery timelines directly.</p>
  </div>
  <div class="flex items-center gap-2">
    <button type="button" id="bulkUpdateBtn" onclick="openBulkModal()" disabled class="px-3.5 py-2 bg-gray-900 hover:bg-black disabled:opacity-40 disabled:cursor-not-allowed text-white rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1.5 transition">
      <i data-lucide="indian-rupee" class="w-4 h-4"></i>
      <span>Bulk Update Fee (<span id="selectedCountBadge">0</span>)</span>
    </button>
    <button type="button" onclick="openPincodeModal()" class="px-3.5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1.5 transition">
      <i data-lucide="plus-circle" class="w-4 h-4"></i>
      <span>Add Pincode</span>
    </button>
  </div>
</div>

<!-- Summary KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Total Zones</div>
    <div class="text-2xl font-bold text-gray-900 mt-1"><?= $totalCount ?></div>
    <div class="text-[11px] text-gray-400 mt-1"><?= count($cities) ?> cities covered</div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Active Serviceable</div>
    <div class="text-2xl font-bold text-emerald-600 mt-1"><?= $activeCount ?></div>
    <div class="text-[11px] text-emerald-600 mt-1"><?= $totalCount - $activeCount ?> paused / inactive</div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Free Delivery Zones</div>
    <div class="text-2xl font-bold text-karma-crimson mt-1"><?= $freeCount ?></div>
    <div class="text-[11px] text-gray-400 mt-1">₹0.00 base delivery fee</div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Paid Delivery Range</div>
    <div class="text-2xl font-bold text-gray-900 mt-1">
      <?php if (!empty($paidCharges)): ?>
        ₹<?= number_format($minCharge, 0) ?><?= $maxCharge > $minCharge ? ' – ₹' . number_format($maxCharge, 0) : '' ?>
      <?php else: ?>
        ₹0
      <?php endif; ?>
    </div>
    <div class="text-[11px] text-gray-400 mt-1">Fallback default: ₹<?= number_format($storeDefaults['base_delivery_fee'], 2) ?></div>
  </div>
</div>

<!-- Pincodes & Delivery Fees Table -->
<div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
  <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-3">
      <input type="text" id="pincodeSearch" onkeyup="filterPincodes()" placeholder="Search pincode, area (EN/BN) or city..." class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs w-64 focus:outline-hidden focus:border-karma-crimson">
      <select id="cityFilter" onchange="filterPincodes()" class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-hidden focus:border-karma-crimson">
        <option value="">All Cities (<?= count($cities) ?>)</option>
        <?php foreach ($cities as $city): ?>
          <option value="<?= esc(strtolower($city)) ?>"><?= esc($city) ?></option>
        <?php endforeach; ?>
      </select>
      <select id="statusFilter" onchange="filterPincodes()" class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-hidden focus:border-karma-crimson">
        <option value="">All Status</option>
        <option value="1">Active Only</option>
        <option value="0">Inactive Only</option>
      </select>
    </div>
    <div class="text-xs text-gray-500" id="pincodeCountDisplay">Showing <?= $totalCount ?> pincodes</div>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs" id="pincodesTable">
      <thead class="bg-gray-50/75 border-b border-gray-200 text-gray-600 uppercase font-semibold">
        <tr>
          <th class="py-3 px-4 w-10">
            <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)" class="rounded border-gray-300 text-karma-crimson focus:ring-karma-crimson">
          </th>
          <th class="py-3 px-4">Pincode</th>
          <th class="py-3 px-4">Area &amp; City</th>
          <th class="py-3 px-4">Delivery Amount</th>
          <th class="py-3 px-4">Free Delivery Above</th>
          <th class="py-3 px-4">Delivery SLA</th>
          <th class="py-3 px-4">Status</th>
          <th class="py-3 px-4 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php if (empty($pincodes)): ?>
          <tr>
            <td colspan="8" class="py-10 text-center text-gray-400">
              No pincodes configured yet. Click "Add Pincode" to add delivery zones and fees.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($pincodes as $pin): ?>
            <?php
              $charge    = (float)$pin['delivery_charge'];
              $threshold = (float)$pin['min_order_free_delivery'];
              $isActive  = (int)$pin['is_active'] === 1;
            ?>
            <tr class="hover:bg-gray-50/60 transition pincode-row"
                data-pincode="<?= esc(strtolower($pin['pincode'])) ?>"
                data-area-en="<?= esc(strtolower($pin['area_name_en'])) ?>"
                data-area-bn="<?= esc(mb_strtolower($pin['area_name_bn'])) ?>"
                data-city="<?= esc(strtolower($pin['city'])) ?>"
                data-status="<?= $isActive ? '1' : '0' ?>">
              <td class="py-3.5 px-4">
                <input type="checkbox" value="<?= (int)$pin['id'] ?>" onchange="updateSelectionCount()" class="row-checkbox rounded border-gray-300 text-karma-crimson focus:ring-karma-crimson">
              </td>
              <td class="py-3.5 px-4">
                <span class="inline-block px-2.5 py-1 bg-gray-100 border border-gray-200 rounded-md font-mono font-bold text-gray-900 text-sm">
                  <?= esc($pin['pincode']) ?>
                </span>
              </td>
              <td class="py-3.5 px-4">
                <div class="font-semibold text-gray-900 text-sm"><?= esc($pin['area_name_en']) ?></div>
                <div class="text-karma-crimson font-medium bn-font text-xs"><?= esc($pin['area_name_bn']) ?></div>
                <div class="text-[11px] text-gray-500 mt-0.5"><?= esc($pin['city']) ?></div>
              </td>
              <td class="py-3.5 px-4">
                <?php if ($charge <= 0): ?>
                  <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    ₹0.00 (Free)
                  </span>
                <?php else: ?>
                  <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-karma-crimson border border-karma-roseBorder">
                    ₹<?= number_format($charge, 2) ?>
                  </span>
                <?php endif; ?>
              </td>
              <td class="py-3.5 px-4">
                <?php if ($threshold > 0): ?>
                  <span class="font-semibold text-gray-800">₹<?= number_format($threshold, 2) ?>+</span>
                  <div class="text-[10px] text-gray-400">Free above this cart value</div>
                <?php else: ?>
                  <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-gray-100 text-gray-600">Always Charge Fee</span>
                <?php endif; ?>
              </td>
              <td class="py-3.5 px-4 text-gray-700 font-medium">
                <?= (int)$pin['estimated_days_min'] ?> – <?= (int)$pin['estimated_days_max'] ?> days
              </td>
              <td class="py-3.5 px-4">
                <button type="button" onclick="togglePincodeStatus(<?= (int)$pin['id'] ?>, <?= $isActive ? 0 : 1 ?>)" title="Click to toggle status"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold transition <?= $isActive ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' ?>">
                  <span class="w-1.5 h-1.5 rounded-full <?= $isActive ? 'bg-emerald-500' : 'bg-gray-400' ?>"></span>
                  <span><?= $isActive ? 'Active' : 'Inactive' ?></span>
                </button>
              </td>
              <td class="py-3.5 px-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <button type="button" onclick='editPincode(<?= json_encode($pin, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="px-2.5 py-1 text-gray-600 hover:text-karma-crimson hover:bg-gray-100 rounded transition font-medium">
                    Edit
                  </button>
                  <button type="button" onclick="deletePincode(<?= (int)$pin['id'] ?>, '<?= esc($pin['pincode']) ?>')" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition" title="Delete Pincode">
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

<!-- Modal: Add / Edit Pincode -->
<div id="pincodeModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-lg w-full shadow-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h3 id="pincodeModalTitle" class="text-base font-bold text-gray-900">Add Delivery Pincode</h3>
      <button type="button" onclick="closePincodeModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="pincodeForm" onsubmit="savePincode(event)" class="p-6 space-y-4 text-xs">
      <input type="hidden" id="pin_id">

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Pincode (6 digits) *</label>
          <input type="text" id="pin_code" pattern="[0-9]{6}" maxlength="6" required class="w-full px-3 py-2 border border-gray-300 rounded-lg font-mono focus:border-karma-crimson focus:outline-hidden" placeholder="700001">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">City / District *</label>
          <input type="text" id="pin_city" value="Kolkata" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden" placeholder="Kolkata">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Area Name (English) *</label>
          <input type="text" id="pin_area_en" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden" placeholder="e.g. Ballygunge">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Area Name (Bengali বাংলা) *</label>
          <input type="text" id="pin_area_bn" required class="w-full px-3 py-2 border border-gray-300 rounded-lg bn-font focus:border-karma-crimson focus:outline-hidden" placeholder="যেমন: বালিগঞ্জ">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-gray-50 p-3.5 rounded-lg border border-gray-200">
        <div>
          <label class="block font-semibold text-gray-800 mb-1">Delivery Amount (₹) *</label>
          <input type="number" step="0.01" min="0" id="pin_charge" required class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white font-semibold focus:border-karma-crimson focus:outline-hidden" placeholder="49.00">
          <div class="text-[10px] text-gray-400 mt-1">Enter 0 for free delivery</div>
        </div>
        <div>
          <label class="block font-semibold text-gray-800 mb-1">Free Delivery Above (₹)</label>
          <input type="number" step="0.01" min="0" id="pin_free_min" required class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden" placeholder="999.00">
          <div class="text-[10px] text-gray-400 mt-1">Set 0 to always charge delivery fee</div>
        </div>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Min Delivery Days</label>
          <input type="number" min="1" max="30" id="pin_days_min" value="2" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Max Delivery Days</label>
          <input type="number" min="1" max="30" id="pin_days_max" value="3" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden">
        </div>
      </div>

      <div class="pt-1">
        <label class="flex items-center gap-2 cursor-pointer font-medium text-gray-700">
          <input type="checkbox" id="pin_active" checked class="rounded border-gray-300 text-karma-crimson focus:ring-karma-crimson">
          <span>Active (Serviceable in Mobile App)</span>
        </label>
      </div>

      <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="closePincodeModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg font-semibold shadow-xs">Save Pincode</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Bulk Update Delivery Amount -->
<div id="bulkModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-md w-full shadow-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h3 class="text-base font-bold text-gray-900">Bulk Update Delivery Amount</h3>
      <button type="button" onclick="closeBulkModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="bulkForm" onsubmit="submitBulkUpdate(event)" class="p-6 space-y-4 text-xs">
      <div class="p-3 bg-rose-50 border border-karma-roseBorder rounded-lg text-karma-crimson font-semibold">
        Updating <span id="bulkSelectedText">0</span> selected pincode zone(s).
      </div>

      <div>
        <label class="block font-semibold text-gray-700 mb-1">New Delivery Amount (₹) *</label>
        <input type="number" step="0.01" min="0" id="bulk_charge" required class="w-full px-3 py-2 border border-gray-300 rounded-lg font-semibold focus:border-karma-crimson focus:outline-hidden" placeholder="e.g. 49.00">
      </div>

      <div>
        <label class="block font-semibold text-gray-700 mb-1">Free Delivery Above (₹) (optional)</label>
        <input type="number" step="0.01" min="0" id="bulk_free_min" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden" placeholder="Leave blank to keep existing per-pincode limit">
      </div>

      <div>
        <label class="block font-semibold text-gray-700 mb-1">Serviceability Status</label>
        <select id="bulk_active" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden">
          <option value="">Keep Unchanged</option>
          <option value="1">Set All Active</option>
          <option value="0">Set All Inactive</option>
        </select>
      </div>

      <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="closeBulkModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg font-semibold shadow-xs">Apply to Selected</button>
      </div>
    </form>
  </div>
</div>

<script>
function getSelectedIds() {
  return Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb => parseInt(cb.value, 10));
}

function updateSelectionCount() {
  const ids = getSelectedIds();
  document.getElementById('selectedCountBadge').textContent = ids.length;
  document.getElementById('bulkUpdateBtn').disabled = ids.length === 0;
}

function toggleSelectAll(master) {
  const visibleRows = Array.from(document.querySelectorAll('#pincodesTable .pincode-row'))
    .filter(r => r.style.display !== 'none');
  visibleRows.forEach(r => {
    const cb = r.querySelector('.row-checkbox');
    if (cb) cb.checked = master.checked;
  });
  updateSelectionCount();
}

function filterPincodes() {
  const query  = document.getElementById('pincodeSearch').value.trim().toLowerCase();
  const city   = document.getElementById('cityFilter').value;
  const status = document.getElementById('statusFilter').value;
  const rows   = document.querySelectorAll('#pincodesTable .pincode-row');
  let visible  = 0;

  rows.forEach(r => {
    const pin    = r.getAttribute('data-pincode') || '';
    const areaEn = r.getAttribute('data-area-en') || '';
    const areaBn = r.getAttribute('data-area-bn') || '';
    const rowCity = r.getAttribute('data-city') || '';
    const rowStatus = r.getAttribute('data-status') || '';

    const textMatch   = !query || pin.includes(query) || areaEn.includes(query) || areaBn.includes(query) || rowCity.includes(query);
    const cityMatch   = !city || rowCity === city;
    const statusMatch = !status || rowStatus === status;

    if (textMatch && cityMatch && statusMatch) {
      r.style.display = '';
      visible++;
    } else {
      r.style.display = 'none';
    }
  });

  document.getElementById('pincodeCountDisplay').textContent = 'Showing ' + visible + ' pincodes';
}

function openPincodeModal() {
  document.getElementById('pincodeModalTitle').textContent = 'Add Delivery Pincode';
  document.getElementById('pincodeForm').reset();
  document.getElementById('pin_id').value = '';
  document.getElementById('pin_city').value = 'Kolkata';
  document.getElementById('pin_charge').value = '<?= number_format($storeDefaults['base_delivery_fee'], 2, '.', '') ?>';
  document.getElementById('pin_free_min').value = '<?= number_format($storeDefaults['min_order_free_delivery'], 2, '.', '') ?>';
  document.getElementById('pin_days_min').value = '2';
  document.getElementById('pin_days_max').value = '3';
  document.getElementById('pin_active').checked = true;
  document.getElementById('pincodeModal').classList.remove('hidden');
}

function editPincode(pin) {
  document.getElementById('pincodeModalTitle').textContent = 'Edit Pincode: ' + pin.pincode;
  document.getElementById('pin_id').value = pin.id;
  document.getElementById('pin_code').value = pin.pincode || '';
  document.getElementById('pin_city').value = pin.city || 'Kolkata';
  document.getElementById('pin_area_en').value = pin.area_name_en || '';
  document.getElementById('pin_area_bn').value = pin.area_name_bn || '';
  document.getElementById('pin_charge').value = pin.delivery_charge ?? '0.00';
  document.getElementById('pin_free_min').value = pin.min_order_free_delivery ?? '999.00';
  document.getElementById('pin_days_min').value = pin.estimated_days_min || 2;
  document.getElementById('pin_days_max').value = pin.estimated_days_max || 3;
  document.getElementById('pin_active').checked = parseInt(pin.is_active, 10) === 1;
  document.getElementById('pincodeModal').classList.remove('hidden');
}

function closePincodeModal() {
  document.getElementById('pincodeModal').classList.add('hidden');
}

async function savePincode(e) {
  e.preventDefault();
  const id = document.getElementById('pin_id').value;
  const payload = {
    pincode: document.getElementById('pin_code').value.trim(),
    city: document.getElementById('pin_city').value.trim(),
    area_name_en: document.getElementById('pin_area_en').value.trim(),
    area_name_bn: document.getElementById('pin_area_bn').value.trim(),
    delivery_charge: parseFloat(document.getElementById('pin_charge').value),
    min_order_free_delivery: parseFloat(document.getElementById('pin_free_min').value),
    estimated_days_min: parseInt(document.getElementById('pin_days_min').value, 10),
    estimated_days_max: parseInt(document.getElementById('pin_days_max').value, 10),
    is_active: document.getElementById('pin_active').checked ? 1 : 0
  };

  const url = id
    ? '<?= site_url('api/v1/admin/pincodes') ?>/' + id
    : '<?= site_url('api/v1/admin/pincodes') ?>';
  const method = id ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method: method,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (res.ok && (data.success || data.status === 'success')) {
      location.reload();
    } else {
      alert(data.message || 'Error saving pincode');
    }
  } catch (err) {
    alert('Network error while saving pincode');
  }
}

async function togglePincodeStatus(id, nextState) {
  try {
    const res = await fetch('<?= site_url('api/v1/admin/pincodes') ?>/' + id, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ is_active: nextState })
    });
    const data = await res.json();
    if (res.ok && (data.success || data.status === 'success')) {
      location.reload();
    } else {
      alert(data.message || 'Failed to update status');
    }
  } catch (err) {
    alert('Network error while updating status');
  }
}

async function deletePincode(id, code) {
  if (!confirm('Delete pincode ' + code + '? Customers in this pincode will no longer see it as serviceable.')) return;
  try {
    const res = await fetch('<?= site_url('api/v1/admin/pincodes') ?>/' + id, {
      method: 'DELETE'
    });
    const data = await res.json();
    if (res.ok && (data.success || data.status === 'success')) {
      location.reload();
    } else {
      alert(data.message || 'Error deleting pincode');
    }
  } catch (err) {
    alert('Network error while deleting pincode');
  }
}

function openBulkModal() {
  const ids = getSelectedIds();
  if (ids.length === 0) return;
  document.getElementById('bulkForm').reset();
  document.getElementById('bulkSelectedText').textContent = ids.length;
  document.getElementById('bulkModal').classList.remove('hidden');
}

function closeBulkModal() {
  document.getElementById('bulkModal').classList.add('hidden');
}

async function submitBulkUpdate(e) {
  e.preventDefault();
  const ids = getSelectedIds();
  const freeMinVal = document.getElementById('bulk_free_min').value;
  const activeVal  = document.getElementById('bulk_active').value;

  const payload = {
    ids: ids,
    delivery_charge: parseFloat(document.getElementById('bulk_charge').value),
    min_order_free_delivery: freeMinVal !== '' ? parseFloat(freeMinVal) : null,
    is_active: activeVal !== '' ? parseInt(activeVal, 10) : null
  };

  try {
    const res = await fetch('<?= site_url('api/v1/admin/pincodes/bulk-delivery') ?>', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (res.ok && (data.success || data.status === 'success')) {
      location.reload();
    } else {
      alert(data.message || 'Error updating delivery fees');
    }
  } catch (err) {
    alert('Network error during bulk update');
  }
}
</script>

<?= $this->endSection() ?>
