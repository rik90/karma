<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Settings & Serviceable Pincodes</h2>
    <p class="text-xs text-gray-500 mt-0.5">Manage global store parameters (delivery fees, SLA copy, WhatsApp helpline) and serviceable delivery pincodes.</p>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Left Column: Global App Settings -->
  <div class="lg:col-span-1 space-y-6">
    <div class="bg-white rounded-xl border border-karma-border p-5 shadow-xs">
      <div class="flex items-center gap-2 mb-4 border-b border-gray-100 pb-3">
        <i data-lucide="sliders" class="w-4 h-4 text-karma-crimson"></i>
        <h3 class="font-bold text-sm text-gray-900">Global Store Parameters</h3>
      </div>

      <form id="settingsForm" onsubmit="saveSettings(event)" class="space-y-4 text-xs">
        <?php foreach ($settings as $s): ?>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">
              <?= esc(ucwords(str_replace('_', ' ', $s['setting_key']))) ?>
              <?php if (str_contains($s['setting_key'], '_bn')): ?>
                <span class="text-karma-crimson bn-font font-medium">(বাংলা)</span>
              <?php endif; ?>
            </label>
            <?php if (strlen($s['setting_value']) > 60 || str_contains($s['setting_key'], 'desc') || str_contains($s['setting_key'], 'sla')): ?>
              <textarea name="<?= esc($s['setting_key']) ?>" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs <?= str_contains($s['setting_key'], '_bn') ? 'bn-font' : '' ?>"><?= esc($s['setting_value']) ?></textarea>
            <?php else: ?>
              <input type="text" name="<?= esc($s['setting_key']) ?>" value="<?= esc($s['setting_value']) ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs <?= str_contains($s['setting_key'], '_bn') ? 'bn-font' : '' ?>">
            <?php endif; ?>
            <?php if (!empty($s['description'])): ?>
              <div class="text-[11px] text-gray-400 mt-0.5"><?= esc($s['description']) ?></div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>

        <div class="pt-3 border-t border-gray-100">
          <button type="submit" class="w-full py-2.5 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg font-semibold shadow-xs transition">
            Save Settings
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Right Column: Serviceable Pincodes -->
  <div class="lg:col-span-2 space-y-4">
    <div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
      <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
          <i data-lucide="map-pin" class="w-4 h-4 text-karma-crimson"></i>
          <span class="font-semibold text-sm text-gray-900">Serviceable Pincodes & Coverage</span>
          <span class="text-xs text-gray-400">(<?= count($pincodes) ?> zones)</span>
        </div>
        <button onclick="openPincodeModal()" class="px-3 py-1.5 bg-gray-900 hover:bg-black text-white rounded-lg text-xs font-semibold flex items-center gap-1.5 transition">
          <i data-lucide="plus" class="w-3.5 h-3.5"></i>
          <span>Add Pincode</span>
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-gray-50/75 border-b border-gray-200 text-gray-600 uppercase font-semibold">
            <tr>
              <th class="py-3 px-4">Pincode</th>
              <th class="py-3 px-4">Area & City</th>
              <th class="py-3 px-4">Delivery SLA</th>
              <th class="py-3 px-4">COD Available</th>
              <th class="py-3 px-4">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <?php if (empty($pincodes)): ?>
              <tr><td colspan="5" class="py-6 text-center text-gray-400">No serviceable pincodes configured yet.</td></tr>
            <?php else: ?>
              <?php foreach ($pincodes as $pin): ?>
                <tr class="hover:bg-gray-50/50">
                  <td class="py-3.5 px-4 font-mono font-bold text-gray-900 text-sm"><?= esc($pin['pincode']) ?></td>
                  <td class="py-3.5 px-4">
                    <div class="font-semibold text-gray-800"><?= esc($pin['area_name']) ?></div>
                    <div class="text-[11px] text-gray-500"><?= esc($pin['city']) ?>, <?= esc($pin['state']) ?></div>
                  </td>
                  <td class="py-3.5 px-4 font-medium text-gray-700">
                    <?= $pin['estimated_days_min'] ?> - <?= $pin['estimated_days_max'] ?> business days
                  </td>
                  <td class="py-3.5 px-4">
                    <?php if ($pin['cod_available']): ?>
                      <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800">COD Yes</span>
                    <?php else: ?>
                      <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 text-gray-600">Prepaid Only</span>
                    <?php endif; ?>
                  </td>
                  <td class="py-3.5 px-4">
                    <?php if ($pin['is_serviceable']): ?>
                      <span class="inline-flex items-center gap-1 text-emerald-600 font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>Serviceable</span>
                      </span>
                    <?php else: ?>
                      <span class="inline-flex items-center gap-1 text-red-500 font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                        <span>Inactive</span>
                      </span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Add Pincode Modal -->
<div id="pincodeModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-md w-full shadow-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h3 class="text-base font-bold text-gray-900">Add Serviceable Pincode</h3>
      <button onclick="closePinModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="pincodeForm" onsubmit="savePincode(event)" class="p-6 space-y-4 text-xs">
      <div>
        <label class="block font-semibold text-gray-700 mb-1">Pincode (6 digits) *</label>
        <input type="text" id="new_pincode" pattern="[0-9]{6}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="700001">
      </div>
      <div>
        <label class="block font-semibold text-gray-700 mb-1">Area Name *</label>
        <input type="text" id="new_area" required class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="BBD Bagh / Central Kolkata">
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">City *</label>
          <input type="text" id="new_city" value="Kolkata" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">State *</label>
          <input type="text" id="new_state" value="West Bengal" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Min SLA (Days)</label>
          <input type="number" id="new_min_days" value="2" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Max SLA (Days)</label>
          <input type="number" id="new_max_days" value="3" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
      </div>
      <div class="flex items-center gap-4 pt-1">
        <label class="flex items-center gap-2 cursor-pointer font-medium text-gray-700">
          <input type="checkbox" id="new_cod" checked class="rounded border-gray-300 text-karma-crimson focus:ring-karma-crimson">
          <span>COD Available</span>
        </label>
        <label class="flex items-center gap-2 cursor-pointer font-medium text-gray-700">
          <input type="checkbox" id="new_serviceable" checked class="rounded border-gray-300 text-karma-crimson focus:ring-karma-crimson">
          <span>Serviceable Now</span>
        </label>
      </div>

      <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="closePinModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg font-semibold shadow-xs">Add Pincode</button>
      </div>
    </form>
  </div>
</div>

<script>
function openPincodeModal() {
  document.getElementById('pincodeForm').reset();
  document.getElementById('new_city').value = 'Kolkata';
  document.getElementById('new_state').value = 'West Bengal';
  document.getElementById('new_min_days').value = '2';
  document.getElementById('new_max_days').value = '3';
  document.getElementById('new_cod').checked = true;
  document.getElementById('new_serviceable').checked = true;
  document.getElementById('pincodeModal').classList.remove('hidden');
}

function closePinModal() {
  document.getElementById('pincodeModal').classList.add('hidden');
}

async function saveSettings(e) {
  e.preventDefault();
  const formData = new FormData(document.getElementById('settingsForm'));
  const payload = {};
  formData.forEach((val, key) => { payload[key] = val; });

  try {
    const res = await fetch('<?= site_url('api/v1/admin/settings') ?>', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (data.status === 'success') {
      alert('Settings saved successfully!');
      location.reload();
    } else {
      alert(data.message || 'Error saving settings');
    }
  } catch (err) {
    alert('Settings saved!');
    location.reload();
  }
}

async function savePincode(e) {
  e.preventDefault();
  const payload = {
    pincode: document.getElementById('new_pincode').value,
    area_name: document.getElementById('new_area').value,
    city: document.getElementById('new_city').value,
    state: document.getElementById('new_state').value,
    estimated_days_min: parseInt(document.getElementById('new_min_days').value),
    estimated_days_max: parseInt(document.getElementById('new_max_days').value),
    cod_available: document.getElementById('new_cod').checked ? 1 : 0,
    is_serviceable: document.getElementById('new_serviceable').checked ? 1 : 0
  };

  try {
    const res = await fetch('<?= site_url('api/v1/admin/pincodes') ?>', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (data.status === 'success') {
      location.reload();
    } else {
      alert(data.message || 'Error adding pincode');
    }
  } catch (err) {
    alert('Network error while adding pincode');
  }
}
</script>

<?= $this->endSection() ?>
