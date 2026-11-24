<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Bilingual Localization CMS (বাংলা & English)</h2>
    <p class="text-xs text-gray-500 mt-0.5">Manage all dynamic UI strings served to the Flutter mobile app via <code>GET /api/v1/i18n/en</code> and <code>GET /api/v1/i18n/bn</code>.</p>
  </div>
  <button onclick="openNewModal()" class="px-3.5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1.5 transition">
    <i data-lucide="plus-circle" class="w-4 h-4"></i>
    <span>Add Translation Key</span>
  </button>
</div>

<!-- Stats Cards -->
<?php
  $namespaces = array_unique(array_column($translations, 'namespace'));
  $totalKeys = count($translations);
  $missingBn = count(array_filter($translations, fn($t) => empty(trim($t['bn']))));
?>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Total Translation Keys</div>
    <div class="text-2xl font-bold text-gray-900 mt-1"><?= $totalKeys ?></div>
    <div class="text-[11px] text-gray-400 mt-1">Across <?= count($namespaces) ?> namespaces</div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Bengali Coverage</div>
    <div class="text-2xl font-bold text-emerald-600 mt-1">
      <?= $totalKeys > 0 ? round((($totalKeys - $missingBn) / $totalKeys) * 100) : 100 ?>%
    </div>
    <div class="text-[11px] text-emerald-600 mt-1"><?= $totalKeys - $missingBn ?> of <?= $totalKeys ?> strings localized</div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Missing Bengali</div>
    <div class="text-2xl font-bold <?= $missingBn > 0 ? 'text-amber-600' : 'text-gray-400' ?> mt-1"><?= $missingBn ?></div>
    <div class="text-[11px] text-gray-400 mt-1">Keys needing Bengali translation</div>
  </div>
</div>

<!-- Search & Filter Bar -->
<div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden mb-6">
  <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-3">
      <select id="namespaceFilter" onchange="filterTranslations()" class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-hidden focus:border-karma-crimson">
        <option value="">All Namespaces (<?= count($namespaces) ?>)</option>
        <?php foreach ($namespaces as $ns): ?>
          <option value="<?= esc($ns) ?>"><?= esc($ns) ?></option>
        <?php endforeach; ?>
      </select>
      <input type="text" id="transSearch" onkeyup="filterTranslations()" placeholder="Search key, English, or Bengali text..." class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs w-72 focus:outline-hidden focus:border-karma-crimson">
    </div>
    <div class="text-xs text-gray-500" id="filterCount">Showing all <?= $totalKeys ?> keys</div>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs" id="transTable">
      <thead class="bg-gray-50/75 border-b border-gray-200 text-gray-600 uppercase font-semibold">
        <tr>
          <th class="py-3 px-4 w-1/4">Translation Key & Namespace</th>
          <th class="py-3 px-4 w-1/3">English Value (`en`)</th>
          <th class="py-3 px-4 w-1/3">Bengali Value (`bn` বাংলা)</th>
          <th class="py-3 px-4 text-right">Action</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php foreach ($translations as $tr): ?>
          <tr class="hover:bg-gray-50/50 transition trans-row" data-namespace="<?= esc($tr['namespace']) ?>">
            <td class="py-3 px-4 align-top">
              <div class="font-mono font-semibold text-gray-900 text-xs trans-key"><?= esc($tr['key']) ?></div>
              <span class="inline-block px-1.5 py-0.5 rounded text-[10px] bg-gray-100 text-gray-600 mt-1 uppercase"><?= esc($tr['namespace']) ?></span>
            </td>
            <td class="py-3 px-4 align-top text-gray-800 text-xs trans-en">
              <?= esc($tr['en']) ?>
            </td>
            <td class="py-3 px-4 align-top text-karma-crimson font-medium text-xs bn-font trans-bn">
              <?php if (empty(trim($tr['bn']))): ?>
                <span class="text-amber-500 italic font-sans text-[11px]">[Missing Bengali Translation]</span>
              <?php else: ?>
                <?= esc($tr['bn']) ?>
              <?php endif; ?>
            </td>
            <td class="py-3 px-4 align-top text-right">
              <button onclick='editTranslation(<?= json_encode($tr) ?>)' class="px-2.5 py-1 text-gray-600 hover:text-karma-crimson hover:bg-gray-100 rounded transition font-medium">
                Edit
              </button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Edit / Create Modal -->
<div id="transModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-lg w-full shadow-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h3 id="modalTitle" class="text-base font-bold text-gray-900">Edit Translation</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="transForm" onsubmit="saveTranslation(event)" class="p-6 space-y-4">
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Namespace *</label>
          <input type="text" id="modal_namespace" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs" placeholder="e.g. common, puja, cart">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Key *</label>
          <input type="text" id="modal_key" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs font-mono" placeholder="e.g. btn_select_puja">
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-1">English String (`en`) *</label>
        <textarea id="modal_en" required rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs" placeholder="Select Your Puja Kit"></textarea>
      </div>

      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-1">Bengali String (`bn` বাংলা) *</label>
        <textarea id="modal_bn" required rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bn-font text-karma-crimson" placeholder="আপনার পূজার কিট নির্বাচন করুন"></textarea>
      </div>

      <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="closeModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-xs font-medium hover:bg-gray-50">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold shadow-xs">Save Translation</button>
      </div>
    </form>
  </div>
</div>

<script>
function filterTranslations() {
  const ns = document.getElementById('namespaceFilter').value.toLowerCase();
  const query = document.getElementById('transSearch').value.toLowerCase();
  const rows = document.querySelectorAll('#transTable .trans-row');
  let visible = 0;

  rows.forEach(r => {
    const rowNs = r.getAttribute('data-namespace').toLowerCase();
    const key = r.querySelector('.trans-key')?.textContent.toLowerCase() || '';
    const en = r.querySelector('.trans-en')?.textContent.toLowerCase() || '';
    const bn = r.querySelector('.trans-bn')?.textContent.toLowerCase() || '';

    const nsMatch = !ns || rowNs === ns;
    const textMatch = !query || key.includes(query) || en.includes(query) || bn.includes(query);

    if (nsMatch && textMatch) {
      r.style.display = '';
      visible++;
    } else {
      r.style.display = 'none';
    }
  });

  document.getElementById('filterCount').textContent = 'Showing ' + visible + ' keys';
}

function openNewModal() {
  document.getElementById('modalTitle').textContent = 'Add Translation Key';
  document.getElementById('transForm').reset();
  document.getElementById('modal_key').readOnly = false;
  document.getElementById('transModal').classList.remove('hidden');
}

function editTranslation(tr) {
  document.getElementById('modalTitle').textContent = 'Edit Key: ' + tr.key;
  document.getElementById('modal_namespace').value = tr.namespace;
  document.getElementById('modal_key').value = tr.key;
  document.getElementById('modal_key').readOnly = true;
  document.getElementById('modal_en').value = tr.en;
  document.getElementById('modal_bn').value = tr.bn;
  document.getElementById('transModal').classList.remove('hidden');
}

function closeModal() {
  document.getElementById('transModal').classList.add('hidden');
}

async function saveTranslation(e) {
  e.preventDefault();
  const payload = {
    namespace: document.getElementById('modal_namespace').value,
    key: document.getElementById('modal_key').value,
    en: document.getElementById('modal_en').value,
    bn: document.getElementById('modal_bn').value
  };

  try {
    const res = await fetch('<?= site_url('api/v1/admin/translations') ?>', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (data.status === 'success') {
      location.reload();
    } else {
      alert(data.message || 'Error saving translation');
    }
  } catch (err) {
    alert('Network error while saving translation');
  }
}
</script>

<?= $this->endSection() ?>
