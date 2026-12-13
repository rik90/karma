<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Static Menu &amp; Policy Pages (EN &amp; বাংলা)</h2>
    <p class="text-xs text-gray-500 mt-0.5">Manage informational pages shown in the mobile app Side-Menu (About Us, Privacy Policy, Terms, Delivery Policy) and website footer.</p>
  </div>
  <button type="button" onclick="openPageModal()" class="px-3.5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1.5 transition">
    <i data-lucide="plus-circle" class="w-4 h-4"></i>
    <span>Add Static Page</span>
  </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
  <?php foreach ($pages as $pg): ?>
    <div class="bg-white rounded-xl border border-karma-border p-5 shadow-xs flex flex-col justify-between">
      <div>
        <div class="flex items-start justify-between gap-3 mb-2">
          <div>
            <h3 class="font-bold text-gray-900 text-base"><?= esc($pg['title_en']) ?> <span class="text-karma-crimson bn-font text-sm">(<?= esc($pg['title_bn']) ?>)</span></h3>
            <div class="text-[11px] text-gray-400 font-mono">/<?= esc($pg['slug']) ?> &bull; Sort: <?= (int)$pg['sort_order'] ?></div>
          </div>
          <div class="flex items-center gap-1.5">
            <?php if ((int)$pg['show_in_menu'] === 1): ?>
              <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] font-semibold">In Menu</span>
            <?php endif; ?>
            <span class="px-2 py-0.5 rounded text-[10px] font-semibold <?= (int)$pg['is_active'] === 1 ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' ?>">
              <?= (int)$pg['is_active'] === 1 ? 'Active' : 'Hidden' ?>
            </span>
          </div>
        </div>
        <p class="text-xs text-gray-600 line-clamp-3 mt-2"><?= esc($pg['content_en']) ?></p>
        <p class="text-xs text-gray-500 bn-font line-clamp-2 mt-1"><?= esc($pg['content_bn']) ?></p>
      </div>

      <div class="pt-4 mt-4 border-t border-gray-100 flex items-center justify-end gap-2">
        <button type="button" onclick='editPage(<?= json_encode($pg, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded text-xs font-semibold transition">
          Edit Content
        </button>
        <button type="button" onclick="deletePage(<?= (int)$pg['id'] ?>)" class="p-1.5 text-gray-400 hover:text-red-600 rounded transition">
          <i data-lucide="trash-2" class="w-4 h-4"></i>
        </button>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Modal: Add / Edit Page -->
<div id="pageModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-2xl w-full shadow-2xl border border-gray-200 overflow-hidden max-h-[90vh] flex flex-col">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h3 id="pageModalTitle" class="text-base font-bold text-gray-900">Edit Static Page</h3>
      <button type="button" onclick="closePageModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="pageForm" onsubmit="savePage(event)" class="p-6 space-y-4 text-xs overflow-y-auto">
      <input type="hidden" id="pg_id">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Slug *</label>
          <input type="text" id="pg_slug" required class="w-full px-3 py-2 border border-gray-300 rounded-lg font-mono" placeholder="about-us">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Sort Order</label>
          <input type="number" id="pg_sort" value="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Title (English) *</label>
          <input type="text" id="pg_title_en" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Title (Bengali বাংলা) *</label>
          <input type="text" id="pg_title_bn" required class="w-full px-3 py-2 border border-gray-300 rounded-lg bn-font">
        </div>
      </div>

      <div>
        <label class="block font-semibold text-gray-700 mb-1">Content (English) *</label>
        <textarea id="pg_content_en" rows="4" required class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
      </div>
      <div>
        <label class="block font-semibold text-gray-700 mb-1">Content (Bengali বাংলা) *</label>
        <textarea id="pg_content_bn" rows="4" required class="w-full px-3 py-2 border border-gray-300 rounded-lg bn-font"></textarea>
      </div>

      <div class="flex items-center gap-6">
        <label class="flex items-center gap-2 cursor-pointer font-medium text-gray-700">
          <input type="checkbox" id="pg_menu" checked class="rounded border-gray-300 text-karma-crimson">
          <span>Show in App Side-Menu</span>
        </label>
        <label class="flex items-center gap-2 cursor-pointer font-medium text-gray-700">
          <input type="checkbox" id="pg_active" checked class="rounded border-gray-300 text-karma-crimson">
          <span>Active</span>
        </label>
      </div>

      <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="closePageModal()" class="px-4 py-2 border border-gray-300 rounded-lg font-medium">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg font-semibold">Save Page</button>
      </div>
    </form>
  </div>
</div>

<script>
function openPageModal() {
  document.getElementById('pageModalTitle').textContent = 'Add Static Page';
  document.getElementById('pageForm').reset();
  document.getElementById('pg_id').value = '';
  document.getElementById('pg_menu').checked = true;
  document.getElementById('pg_active').checked = true;
  document.getElementById('pageModal').classList.remove('hidden');
}
function editPage(pg) {
  document.getElementById('pageModalTitle').textContent = 'Edit Page: ' + pg.title_en;
  document.getElementById('pg_id').value = pg.id;
  document.getElementById('pg_slug').value = pg.slug;
  document.getElementById('pg_sort').value = pg.sort_order || 1;
  document.getElementById('pg_title_en').value = pg.title_en || '';
  document.getElementById('pg_title_bn').value = pg.title_bn || '';
  document.getElementById('pg_content_en').value = pg.content_en || '';
  document.getElementById('pg_content_bn').value = pg.content_bn || '';
  document.getElementById('pg_menu').checked = parseInt(pg.show_in_menu, 10) === 1;
  document.getElementById('pg_active').checked = parseInt(pg.is_active, 10) === 1;
  document.getElementById('pageModal').classList.remove('hidden');
}
function closePageModal() { document.getElementById('pageModal').classList.add('hidden'); }

async function savePage(e) {
  e.preventDefault();
  const id = document.getElementById('pg_id').value;
  const payload = {
    slug: document.getElementById('pg_slug').value.trim(),
    sort_order: parseInt(document.getElementById('pg_sort').value, 10) || 0,
    title_en: document.getElementById('pg_title_en').value.trim(),
    title_bn: document.getElementById('pg_title_bn').value.trim(),
    content_en: document.getElementById('pg_content_en').value.trim(),
    content_bn: document.getElementById('pg_content_bn').value.trim(),
    show_in_menu: document.getElementById('pg_menu').checked ? 1 : 0,
    is_active: document.getElementById('pg_active').checked ? 1 : 0,
  };
  const url = id ? '<?= site_url('api/v1/admin/pages') ?>/' + id : '<?= site_url('api/v1/admin/pages') ?>';
  const res = await fetch(url, { method: id ? 'PUT' : 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
  const data = await res.json();
  if (res.ok && data.success) location.reload();
  else alert(data.message || 'Error saving page');
}

async function deletePage(id) {
  if (!confirm('Delete this static page?')) return;
  const res = await fetch('<?= site_url('api/v1/admin/pages') ?>/' + id, { method: 'DELETE' });
  const data = await res.json();
  if (res.ok && data.success) location.reload();
  else alert(data.message || 'Error deleting page');
}
</script>

<?= $this->endSection() ?>
