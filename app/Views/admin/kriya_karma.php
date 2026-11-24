<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Other Kriya Karma Packages (অন্যান্য ক্রিয়াকর্ম)</h2>
    <p class="text-xs text-gray-500 mt-0.5">Manage complete Vedic ceremony packages like Annaprason, Marriage (Bibaha), Shradhyanusthan, and Poita with itemized Dashakarma contents in English & Bengali.</p>
  </div>
  <button onclick="openNewPackageModal()" class="px-3.5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1.5 transition">
    <i data-lucide="plus-circle" class="w-4 h-4"></i>
    <span>Add Kriya Karma Package</span>
  </button>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Total Packages</div>
    <div class="text-2xl font-bold text-gray-900 mt-1"><?= count($packages) ?></div>
    <div class="text-[11px] text-gray-400 mt-1">Vedic life ceremonies</div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Active Packages</div>
    <div class="text-2xl font-bold text-emerald-600 mt-1">
      <?= count(array_filter($packages, fn($p) => $p['is_active'] == 1)) ?>
    </div>
    <div class="text-[11px] text-emerald-600 mt-1">Available in mobile app</div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Itemized Samagri</div>
    <div class="text-2xl font-bold text-karma-crimson mt-1">
      <?php 
        $totalItems = 0;
        foreach ($packages as $pkg) $totalItems += count($pkg['items'] ?? []);
        echo $totalItems;
      ?>
    </div>
    <div class="text-[11px] text-gray-400 mt-1">Included across all ceremonies</div>
  </div>
</div>

<!-- Packages List -->
<div class="space-y-6">
  <?php if (empty($packages)): ?>
    <div class="bg-white rounded-xl border border-karma-border p-12 text-center text-gray-400">
      No Kriya Karma packages found. Click "Add Kriya Karma Package" to create one.
    </div>
  <?php else: ?>
    <?php foreach ($packages as $pkg): ?>
      <div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
        <!-- Package Header Strip -->
        <div class="p-5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-4 bg-gray-50/50">
          <div class="flex items-center gap-4">
            <img src="<?= esc($pkg['banner_url'] ?? $pkg['banner_image_url'] ?? 'https://images.unsplash.com/photo-1606293926075-69a00dbfde81?auto=format&fit=crop&w=400&q=80') ?>" alt="<?= esc($pkg['title_en']) ?>" class="w-16 h-16 rounded-xl object-cover border border-gray-200 flex-shrink-0">
            <div>
              <div class="flex items-center gap-2">
                <span class="font-bold text-gray-900 text-lg"><?= esc($pkg['title_en']) ?></span>
                <span class="text-karma-crimson font-bold text-lg bn-font">(<?= esc($pkg['title_bn']) ?>)</span>
                <?php if ($pkg['is_active']): ?>
                  <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Active</span>
                <?php else: ?>
                  <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600">Hidden</span>
                <?php endif; ?>
              </div>
              <div class="text-xs text-gray-500 mt-1">
                <span><?= esc($pkg['desc_en'] ?? $pkg['subtitle_en'] ?? '') ?></span>
                <span class="text-gray-300 mx-1">•</span>
                <span class="bn-font text-gray-600"><?= esc($pkg['desc_bn'] ?? $pkg['subtitle_bn'] ?? '') ?></span>
              </div>
              <div class="text-xs font-semibold text-gray-900 mt-2 flex items-center gap-3">
                <span class="text-base text-karma-crimson">₹<?= number_format($pkg['price'] ?? $pkg['package_price'] ?? 0, 2) ?></span>
                <?php 
                  $price = $pkg['price'] ?? $pkg['package_price'] ?? 0;
                  if (!empty($pkg['mrp']) && $pkg['mrp'] > $price): 
                ?>
                  <span class="text-gray-400 line-through text-xs">MRP ₹<?= number_format($pkg['mrp'], 2) ?></span>
                <?php endif; ?>
                <span class="text-gray-300">|</span>
                <span class="text-gray-600"><?= count($pkg['items'] ?? []) ?> Items Included</span>
              </div>
            </div>
          </div>

          <div class="flex items-center gap-2">
            <button onclick='editPackage(<?= json_encode($pkg) ?>)' class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded-lg transition flex items-center gap-1">
              <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
              <span>Edit Package</span>
            </button>
            <button onclick="openAddItemModal(<?= $pkg['id'] ?>, '<?= esc($pkg['title_en'], 'js') ?>')" class="px-3 py-1.5 bg-karma-crimson hover:bg-karma-darkRed text-white text-xs font-medium rounded-lg transition flex items-center gap-1">
              <i data-lucide="plus" class="w-3.5 h-3.5"></i>
              <span>Add Inside Item</span>
            </button>
          </div>
        </div>

        <!-- Itemized Samagri Contents -->
        <div class="p-5">
          <div class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Included Vedic Dashakarma Items (<?= count($pkg['items']) ?>)</div>
          
          <?php if (empty($pkg['items'])): ?>
            <div class="text-xs text-gray-400 py-3 italic">No itemized samagri added yet. Click "Add Inside Item" to list everything included in this Vedic kit.</div>
          <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
              <?php foreach ($pkg['items'] as $idx => $it): ?>
                <div class="flex items-center justify-between p-2.5 bg-gray-50/75 rounded-lg border border-gray-100 text-xs">
                  <div class="flex items-center gap-2 overflow-hidden">
                    <span class="w-5 h-5 rounded-full bg-white border border-gray-200 flex items-center justify-center text-[10px] text-gray-500 flex-shrink-0"><?= $idx + 1 ?></span>
                    <div class="truncate">
                      <span class="font-medium text-gray-900"><?= esc($it['item_name_en']) ?></span>
                      <span class="text-gray-400 bn-font ml-1">(<?= esc($it['item_name_bn']) ?>)</span>
                    </div>
                  </div>
                  <span class="text-karma-crimson font-semibold flex-shrink-0 ml-2"><?= esc($it['quantity_label_en']) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<!-- Package Modal -->
<div id="packageModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h3 id="pkgModalTitle" class="text-base font-bold text-gray-900">Add Kriya Karma Package</h3>
      <button onclick="closePkgModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="pkgForm" onsubmit="savePackage(event)" class="overflow-y-auto p-6 space-y-4">
      <input type="hidden" id="pkg_id" name="id">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Title EN *</label>
          <input type="text" id="pkg_title_en" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs" placeholder="e.g. Annaprason Ceremony Kit">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Title BN (বাংলা) *</label>
          <input type="text" id="pkg_title_bn" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bn-font" placeholder="যেমন: মুখে ভাত / অন্নপ্রাশন কিট">
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Subtitle EN</label>
          <input type="text" id="pkg_subtitle_en" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs" placeholder="Complete first rice ceremony kit">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Subtitle BN (বাংলা)</label>
          <input type="text" id="pkg_subtitle_bn" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bn-font" placeholder="সম্পূর্ণ অন্নপ্রাশন বিধি ও সামগ্রী">
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Package Price (₹) *</label>
          <input type="number" step="0.01" id="pkg_price" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs" placeholder="2450.00">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">MRP (₹ optional)</label>
          <input type="number" step="0.01" id="pkg_mrp" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs" placeholder="2800.00">
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-1">Banner Image URL</label>
        <input type="url" id="pkg_banner" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs" placeholder="https://...">
      </div>

      <div class="flex items-center gap-6 pt-2">
        <label class="flex items-center gap-2 text-xs font-medium text-gray-700 cursor-pointer">
          <input type="checkbox" id="pkg_active" value="1" checked class="rounded border-gray-300 text-karma-crimson focus:ring-karma-crimson">
          <span>Active (Visible in App)</span>
        </label>
      </div>

      <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="closePkgModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-xs font-medium hover:bg-gray-50">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold shadow-xs">Save Package</button>
      </div>
    </form>
  </div>
</div>

<!-- Inside Item Modal -->
<div id="itemModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-md w-full shadow-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h3 id="itemModalTitle" class="text-base font-bold text-gray-900">Add Item to Package</h3>
      <button onclick="closeItemModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="itemForm" onsubmit="savePackageItem(event)" class="p-6 space-y-4">
      <input type="hidden" id="item_pkg_id">

      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-1">Item Name EN *</label>
        <input type="text" id="inside_name_en" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs" placeholder="e.g. Chandan Wood Stick">
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-1">Item Name BN (বাংলা) *</label>
        <input type="text" id="inside_name_bn" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bn-font" placeholder="যেমন: চন্দন কাঠ">
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Qty EN *</label>
          <input type="text" id="inside_qty_en" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs" placeholder="1 pc / 100g">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Qty BN (বাংলা) *</label>
          <input type="text" id="inside_qty_bn" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bn-font" placeholder="১ টি / ১০০ গ্রাম">
        </div>
      </div>

      <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="closeItemModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-xs font-medium hover:bg-gray-50">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold shadow-xs">Add Item</button>
      </div>
    </form>
  </div>
</div>

<script>
function openNewPackageModal() {
  document.getElementById('pkgModalTitle').textContent = 'Add Kriya Karma Package';
  document.getElementById('pkgForm').reset();
  document.getElementById('pkg_id').value = '';
  document.getElementById('pkg_active').checked = true;
  document.getElementById('packageModal').classList.remove('hidden');
}

function editPackage(pkg) {
  document.getElementById('pkgModalTitle').textContent = 'Edit Package: ' + pkg.title_en;
  document.getElementById('pkg_id').value = pkg.id;
  document.getElementById('pkg_title_en').value = pkg.title_en || '';
  document.getElementById('pkg_title_bn').value = pkg.title_bn || '';
  document.getElementById('pkg_subtitle_en').value = pkg.desc_en || pkg.subtitle_en || '';
  document.getElementById('pkg_subtitle_bn').value = pkg.desc_bn || pkg.subtitle_bn || '';
  document.getElementById('pkg_price').value = pkg.price || pkg.package_price || '';
  document.getElementById('pkg_mrp').value = pkg.mrp || '';
  document.getElementById('pkg_banner').value = pkg.banner_url || pkg.banner_image_url || '';
  document.getElementById('pkg_active').checked = pkg.is_active == 1;
  document.getElementById('packageModal').classList.remove('hidden');
}

function closePkgModal() {
  document.getElementById('packageModal').classList.add('hidden');
}

function openAddItemModal(pkgId, pkgTitle) {
  document.getElementById('item_pkg_id').value = pkgId;
  document.getElementById('itemModalTitle').textContent = 'Add Item to: ' + pkgTitle;
  document.getElementById('itemForm').reset();
  document.getElementById('item_pkg_id').value = pkgId;
  document.getElementById('itemModal').classList.remove('hidden');
}

function closeItemModal() {
  document.getElementById('itemModal').classList.add('hidden');
}

async function savePackage(e) {
  e.preventDefault();
  const id = document.getElementById('pkg_id').value;
  const payload = {
    title_en: document.getElementById('pkg_title_en').value,
    title_bn: document.getElementById('pkg_title_bn').value,
    subtitle_en: document.getElementById('pkg_subtitle_en').value,
    subtitle_bn: document.getElementById('pkg_subtitle_bn').value,
    package_price: parseFloat(document.getElementById('pkg_price').value),
    mrp: document.getElementById('pkg_mrp').value ? parseFloat(document.getElementById('pkg_mrp').value) : null,
    banner_image_url: document.getElementById('pkg_banner').value,
    is_active: document.getElementById('pkg_active').checked ? 1 : 0
  };

  const url = id 
    ? '<?= site_url('api/v1/admin/kriya-karma') ?>/' + id 
    : '<?= site_url('api/v1/admin/kriya-karma') ?>';
  const method = id ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method: method,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (data.status === 'success') {
      location.reload();
    } else {
      alert(data.message || 'Error saving package');
    }
  } catch (err) {
    alert('Network error while saving package');
  }
}

async function savePackageItem(e) {
  e.preventDefault();
  const pkgId = document.getElementById('item_pkg_id').value;
  const payload = {
    package_id: parseInt(pkgId),
    item_name_en: document.getElementById('inside_name_en').value,
    item_name_bn: document.getElementById('inside_name_bn').value,
    quantity_label_en: document.getElementById('inside_qty_en').value,
    quantity_label_bn: document.getElementById('inside_qty_bn').value
  };

  try {
    const res = await fetch('<?= site_url('api/v1/admin/kriya-karma') ?>/' + pkgId + '/items', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (data.status === 'success') {
      location.reload();
    } else {
      alert(data.message || 'Error adding item');
    }
  } catch (err) {
    alert('Network error while adding item');
  }
}
</script>

<?= $this->endSection() ?>
