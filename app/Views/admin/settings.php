<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Store Settings</h2>
    <p class="text-xs text-gray-500 mt-0.5">Manage global store parameters (SLA copy, fallback delivery fee, support phone/WhatsApp, maintenance mode).</p>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Left Column: Global App Settings -->
  <div class="lg:col-span-2">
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
          <button type="submit" class="px-6 py-2.5 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg font-semibold shadow-xs transition">
            Save Settings
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Right Column: Quick Link to Pincodes & Delivery Fees Module -->
  <div class="lg:col-span-1 space-y-4">
    <div class="bg-white rounded-xl border border-karma-border p-5 shadow-xs">
      <div class="flex items-center gap-2 mb-3 border-b border-gray-100 pb-3">
        <i data-lucide="map-pin" class="w-4 h-4 text-karma-crimson"></i>
        <h3 class="font-bold text-sm text-gray-900">Pincodes &amp; Delivery Amounts</h3>
      </div>

      <p class="text-xs text-gray-500 leading-relaxed mb-4">
        Delivery fees and pincode serviceability are managed in the dedicated <strong>Pincodes &amp; Delivery</strong> module. You can configure exact per-pincode delivery charges and free-delivery limits there.
      </p>

      <?php
        $activePins = count(array_filter($pincodes, fn($p) => (int)$p['is_active'] === 1));
      ?>
      <div class="bg-gray-50 border border-gray-200 rounded-lg p-3.5 mb-4 space-y-2 text-xs">
        <div class="flex justify-between">
          <span class="text-gray-500">Configured Pincodes:</span>
          <span class="font-bold text-gray-900"><?= count($pincodes) ?></span>
        </div>
        <div class="flex justify-between">
          <span class="text-gray-500">Active Serviceable:</span>
          <span class="font-bold text-emerald-600"><?= $activePins ?></span>
        </div>
      </div>

      <a href="<?= site_url('admin/pincodes') ?>" class="w-full py-2.5 px-4 bg-gray-900 hover:bg-black text-white rounded-lg text-xs font-semibold flex items-center justify-center gap-2 transition">
        <span>Open Pincodes &amp; Delivery Manager</span>
        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
      </a>
    </div>
  </div>
</div>

<script>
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
    if (res.ok && (data.success || data.status === 'success')) {
      alert('Settings saved successfully!');
      location.reload();
    } else {
      alert(data.message || 'Error saving settings');
    }
  } catch (err) {
    alert('Network error while saving settings');
  }
}
</script>

<?= $this->endSection() ?>
