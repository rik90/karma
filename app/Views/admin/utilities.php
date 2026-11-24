<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Cultural Utilities & Content CMS</h2>
    <p class="text-xs text-gray-500 mt-0.5">Manage daily Bengali Panjika (পঞ্জিকা), 12-Rashi Horoscope (রাশিফল), and Bengali Calendar festivals for the top utility cards in the mobile app.</p>
  </div>
</div>

<!-- Tabs Navigation -->
<div class="flex border-b border-gray-200 mb-6 gap-6">
  <button onclick="switchTab('panjika')" id="tab-btn-panjika" class="pb-3 text-sm font-semibold border-b-2 border-karma-crimson text-karma-crimson transition flex items-center gap-2">
    <i data-lucide="book-open" class="w-4 h-4"></i>
    <span>Daily Panjika (পঞ্জিকা)</span>
  </button>
  <button onclick="switchTab('horoscope')" id="tab-btn-horoscope" class="pb-3 text-sm font-semibold border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition flex items-center gap-2">
    <i data-lucide="compass" class="w-4 h-4"></i>
    <span>Daily Horoscope (রাশিফল)</span>
  </button>
  <button onclick="switchTab('calendar')" id="tab-btn-calendar" class="pb-3 text-sm font-semibold border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition flex items-center gap-2">
    <i data-lucide="calendar" class="w-4 h-4"></i>
    <span>Bengali Calendar & Festivals</span>
  </button>
</div>

<!-- Tab 1: Panjika -->
<div id="tab-panjika" class="space-y-4">
  <div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
      <span class="font-semibold text-sm text-gray-900">Panjika Entries</span>
      <span class="text-xs text-gray-400">Serving `GET /api/v1/utilities/panjika/today`</span>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-gray-50/75 border-b border-gray-200 text-gray-600 uppercase font-semibold">
          <tr>
            <th class="py-3 px-4">Date</th>
            <th class="py-3 px-4">Tithi & Paksha</th>
            <th class="py-3 px-4">Nakshatra</th>
            <th class="py-3 px-4">Sunrise / Sunset</th>
            <th class="py-3 px-4">Auspicious Times & Events</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php if (empty($panjika)): ?>
            <tr><td colspan="5" class="py-6 text-center text-gray-400">No panjika entries found.</td></tr>
          <?php else: ?>
            <?php foreach ($panjika as $p): ?>
              <tr class="hover:bg-gray-50/50">
                <td class="py-3.5 px-4 font-mono font-medium text-gray-900 whitespace-nowrap"><?= esc($p['entry_date']) ?></td>
                <td class="py-3.5 px-4">
                  <div class="font-semibold text-gray-900"><?= esc($p['tithi_en']) ?> (<?= esc($p['paksha_en']) ?>)</div>
                  <div class="text-karma-crimson bn-font font-medium"><?= esc($p['tithi_bn']) ?> (<?= esc($p['paksha_bn']) ?>)</div>
                </td>
                <td class="py-3.5 px-4">
                  <div class="font-medium text-gray-800"><?= esc($p['nakshatra_en']) ?></div>
                  <div class="text-gray-500 bn-font"><?= esc($p['nakshatra_bn']) ?></div>
                </td>
                <td class="py-3.5 px-4 font-mono text-gray-700">
                  <div>↑ <?= esc($p['sunrise_time']) ?></div>
                  <div>↓ <?= esc($p['sunset_time']) ?></div>
                </td>
                <td class="py-3.5 px-4">
                  <div class="text-emerald-700 font-medium">Amrita: <?= esc($p['amrita_yoga_en']) ?></div>
                  <div class="text-xs text-gray-600 mt-0.5"><?= esc($p['auspicious_events_en']) ?></div>
                  <div class="text-xs text-karma-crimson bn-font"><?= esc($p['auspicious_events_bn']) ?></div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Tab 2: Horoscope -->
<div id="tab-horoscope" class="hidden space-y-4">
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php foreach ($horoscope as $h): ?>
      <div class="bg-white rounded-xl border border-karma-border p-4 shadow-xs">
        <div class="flex items-center justify-between border-b border-gray-100 pb-2 mb-2">
          <div class="flex items-center gap-2">
            <span class="font-bold text-gray-900"><?= esc($h['rashi_name_en']) ?></span>
            <span class="text-karma-crimson font-bold bn-font">(<?= esc($h['rashi_name_bn']) ?>)</span>
          </div>
          <span class="text-[11px] font-mono text-gray-400"><?= esc($h['entry_date']) ?></span>
        </div>
        <div class="text-xs text-gray-700 mb-1.5"><?= esc($h['prediction_en']) ?></div>
        <div class="text-xs text-gray-600 bn-font mb-3"><?= esc($h['prediction_bn']) ?></div>
        <div class="flex items-center justify-between text-[11px] bg-gray-50 p-2 rounded border border-gray-100">
          <div>Lucky Color: <strong class="text-gray-900"><?= esc($h['lucky_color_en']) ?></strong> <span class="bn-font">(<?= esc($h['lucky_color_bn']) ?>)</span></div>
          <div>Lucky No: <strong class="text-karma-crimson"><?= esc($h['lucky_number']) ?></strong></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Tab 3: Calendar -->
<div id="tab-calendar" class="hidden space-y-4">
  <div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
      <span class="font-semibold text-sm text-gray-900">Upcoming Bengali Calendar Events & Major Pujas</span>
      <span class="text-xs text-gray-400">Serving `GET /api/v1/utilities/calendar/:year/:month`</span>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-gray-50/75 border-b border-gray-200 text-gray-600 uppercase font-semibold">
          <tr>
            <th class="py-3 px-4">Event Date</th>
            <th class="py-3 px-4">Event Name EN</th>
            <th class="py-3 px-4">Event Name BN (বাংলা)</th>
            <th class="py-3 px-4">Type</th>
            <th class="py-3 px-4">Description</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php foreach ($events as $ev): ?>
            <tr class="hover:bg-gray-50/50">
              <td class="py-3.5 px-4 font-mono font-medium text-gray-900 whitespace-nowrap"><?= esc($ev['event_date']) ?></td>
              <td class="py-3.5 px-4 font-semibold text-gray-900"><?= esc($ev['event_name_en']) ?></td>
              <td class="py-3.5 px-4 font-bold text-karma-crimson bn-font"><?= esc($ev['event_name_bn']) ?></td>
              <td class="py-3.5 px-4">
                <?php if ($ev['is_major_puja']): ?>
                  <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 uppercase">Major Puja</span>
                <?php elseif ($ev['is_holiday']): ?>
                  <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 uppercase">Holiday</span>
                <?php else: ?>
                  <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-700 uppercase">Observance</span>
                <?php endif; ?>
              </td>
              <td class="py-3.5 px-4 text-gray-600">
                <div><?= esc($ev['desc_en']) ?></div>
                <div class="text-[11px] text-gray-500 bn-font"><?= esc($ev['desc_bn']) ?></div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function switchTab(tab) {
  ['panjika', 'horoscope', 'calendar'].forEach(t => {
    document.getElementById('tab-' + t).classList.add('hidden');
    document.getElementById('tab-btn-' + t).classList.remove('border-karma-crimson', 'text-karma-crimson');
    document.getElementById('tab-btn-' + t).classList.add('border-transparent', 'text-gray-500');
  });

  document.getElementById('tab-' + tab).classList.remove('hidden');
  document.getElementById('tab-btn-' + tab).classList.remove('border-transparent', 'text-gray-500');
  document.getElementById('tab-btn-' + tab).classList.add('border-karma-crimson', 'text-karma-crimson');
}
</script>

<?= $this->endSection() ?>
