<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Master Items & Categories Management</h2>
    <p class="text-xs text-gray-500 mt-0.5">Manage the master catalog of all Dashakarma products and their categories in English & Bengali.</p>
  </div>
  <div class="flex items-center gap-2">
    <button onclick="openNewCategoryModal()" class="px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1.5 transition">
      <i data-lucide="folder-plus" class="w-4 h-4 text-karma-crimson"></i>
      <span>Add Category</span>
    </button>
    <button onclick="openNewModal()" class="px-3.5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1.5 transition">
      <i data-lucide="plus-circle" class="w-4 h-4"></i>
      <span>Add Samagri Item</span>
    </button>
  </div>
</div>

<!-- Tabs Navigation -->
<div class="flex border-b border-gray-200 mb-6 gap-6">
  <button onclick="switchTab('items')" id="tab-btn-items" class="pb-3 text-sm font-semibold border-b-2 border-karma-crimson text-karma-crimson transition flex items-center gap-2">
    <i data-lucide="package" class="w-4 h-4"></i>
    <span>Master Items & Products (<?= count($items) ?>)</span>
  </button>
  <button onclick="switchTab('categories')" id="tab-btn-categories" class="pb-3 text-sm font-semibold border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition flex items-center gap-2">
    <i data-lucide="folder" class="w-4 h-4"></i>
    <span>Samagri Categories (<?= count($categories) ?>)</span>
  </button>
</div>

<!-- TAB 1: MASTER ITEMS -->
<div id="tab-items" class="space-y-6">
  <!-- Summary Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
      <div class="text-xs text-gray-500 uppercase font-semibold">Total Items</div>
      <div class="text-2xl font-bold text-gray-900 mt-1"><?= count($items) ?></div>
      <div class="text-[11px] text-gray-400 mt-1">Across all categories</div>
    </div>
    <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
      <div class="text-xs text-gray-500 uppercase font-semibold">Active in App</div>
      <div class="text-2xl font-bold text-emerald-600 mt-1">
        <?= count(array_filter($items, fn($i) => $i['is_active'] == 1)) ?>
      </div>
      <div class="text-[11px] text-emerald-600 mt-1">Available in catalog</div>
    </div>
    <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
      <div class="text-xs text-gray-500 uppercase font-semibold">Categories</div>
      <div class="text-2xl font-bold text-karma-crimson mt-1"><?= count($categories) ?></div>
      <div class="text-[11px] text-gray-400 mt-1">Product groupings</div>
    </div>
    <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
      <div class="text-xs text-gray-500 uppercase font-semibold">Low Stock (&le; 10)</div>
      <div class="text-2xl font-bold text-amber-600 mt-1">
        <?= count(array_filter($items, fn($i) => $i['stock_qty'] <= 10)) ?>
      </div>
      <div class="text-[11px] text-amber-600 mt-1">Needs replenishment</div>
    </div>
  </div>

  <!-- Items Table -->
  <div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-3">
        <select id="categoryFilter" onchange="filterTable()" class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-hidden focus:border-karma-crimson">
          <option value="">All Categories (<?= count($categories) ?>)</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= esc($cat['name_en']) ?>"><?= esc($cat['name_en']) ?></option>
          <?php endforeach; ?>
        </select>
        <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Search in English or Bengali..." class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs w-64 focus:outline-hidden focus:border-karma-crimson">
      </div>
      <div class="text-xs text-gray-500" id="itemCountDisplay">Showing <?= count($items) ?> items</div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs" id="samagriTable">
        <thead class="bg-gray-50/75 border-b border-gray-200 text-gray-600 uppercase font-semibold">
          <tr>
            <th class="py-3 px-4">Item Details</th>
            <th class="py-3 px-4">Category</th>
            <th class="py-3 px-4">Price / Unit</th>
            <th class="py-3 px-4">Qty Rules (Step/Min/Max)</th>
            <th class="py-3 px-4">Stock</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php if (empty($items)): ?>
            <tr>
              <td colspan="7" class="py-8 text-center text-gray-400">No samagri items found. Click "Add Samagri Item" to create one.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($items as $item): ?>
              <tr class="hover:bg-gray-50/50 transition item-row" data-category="<?= esc($item['category_name_en'] ?? '') ?>">
                <td class="py-3.5 px-4">
                  <div class="flex items-center gap-3">
                    <img src="<?= esc($item['image_url']) ?>" alt="<?= esc($item['name_en']) ?>" class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0" onerror="this.src='https://images.unsplash.com/photo-1606293926075-69a00dbfde81?auto=format&fit=crop&w=200&q=80'">
                    <div>
                      <div class="font-semibold text-gray-900 text-sm item-name-en"><?= esc($item['name_en']) ?></div>
                      <div class="text-karma-crimson font-medium bn-font text-xs item-name-bn"><?= esc($item['name_bn']) ?></div>
                      <?php if (!empty($item['desc_en'])): ?>
                        <div class="text-[11px] text-gray-400 line-clamp-1 mt-0.5"><?= esc($item['desc_en']) ?></div>
                      <?php endif; ?>
                    </div>
                  </div>
                </td>
                <td class="py-3.5 px-4">
                  <?php if (!empty($item['category_name_en'])): ?>
                    <span class="inline-block px-2 py-0.5 bg-gray-100 text-gray-700 rounded text-[11px] font-medium">
                      <?= esc($item['category_name_en']) ?>
                      <span class="text-gray-400 bn-font">(<?= esc($item['category_name_bn']) ?>)</span>
                    </span>
                  <?php else: ?>
                    <span class="text-gray-400 text-[11px] italic">Uncategorized</span>
                  <?php endif; ?>
                </td>
                <td class="py-3.5 px-4">
                  <div class="font-bold text-gray-900 text-sm">₹<?= number_format($item['unit_price'], 2) ?></div>
                  <div class="text-[11px] text-gray-500">per <?= esc($item['unit_label_en']) ?> <span class="bn-font">(<?= esc($item['unit_label_bn']) ?>)</span></div>
                  <?php if (!empty($item['mrp']) && $item['mrp'] > $item['unit_price']): ?>
                    <div class="text-[10px] text-gray-400 line-through">MRP ₹<?= number_format($item['mrp'], 2) ?></div>
                  <?php endif; ?>
                </td>
                <td class="py-3.5 px-4 text-gray-600">
                  <div>Step: <strong><?= $item['step_qty'] ?> <?= esc($item['qty_suffix_en']) ?></strong></div>
                  <div class="text-[11px] text-gray-400">Min: <?= $item['min_qty'] ?> | Max: <?= $item['max_qty'] ?> | Def: <?= $item['default_qty'] ?></div>
                </td>
                <td class="py-3.5 px-4">
                  <?php if ($item['stock_qty'] <= 5): ?>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-700">
                      <?= $item['stock_qty'] ?> left
                    </span>
                  <?php elseif ($item['stock_qty'] <= 15): ?>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-700">
                      <?= $item['stock_qty'] ?> left
                    </span>
                  <?php else: ?>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">
                      <?= $item['stock_qty'] ?> in stock
                    </span>
                  <?php endif; ?>
                </td>
                <td class="py-3.5 px-4">
                  <?php if ($item['is_active']): ?>
                    <span class="inline-flex items-center gap-1 text-emerald-600 font-medium">
                      <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                      <span>Active</span>
                    </span>
                  <?php else: ?>
                    <span class="inline-flex items-center gap-1 text-gray-400 font-medium">
                      <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                      <span>Hidden</span>
                    </span>
                  <?php endif; ?>
                </td>
                <td class="py-3.5 px-4 text-right">
                  <div class="flex items-center justify-end gap-2">
                    <button onclick='editItem(<?= json_encode($item) ?>)' class="px-2.5 py-1 text-gray-600 hover:text-karma-crimson hover:bg-gray-100 rounded transition font-medium">
                      Edit
                    </button>
                    <button onclick="deleteItem(<?= $item['id'] ?>)" class="p-1 text-gray-400 hover:text-red-600 rounded transition" title="Delete Item">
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
</div>

<!-- TAB 2: SAMAGRI CATEGORIES -->
<div id="tab-categories" class="hidden space-y-6">
  <div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
      <div>
        <h3 class="font-bold text-sm text-gray-900">All Samagri Categories</h3>
        <p class="text-xs text-gray-400 mt-0.5">Organize items into categories for mobile app navigation and browsing.</p>
      </div>
      <button onclick="openNewCategoryModal()" class="px-3 py-1.5 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold flex items-center gap-1.5 transition">
        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
        <span>Add Category</span>
      </button>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-gray-50/75 border-b border-gray-200 text-gray-600 uppercase font-semibold">
          <tr>
            <th class="py-3 px-4">Category Name</th>
            <th class="py-3 px-4">Slug</th>
            <th class="py-3 px-4">Items Count</th>
            <th class="py-3 px-4">Sort Order</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php if (empty($categories)): ?>
            <tr>
              <td colspan="6" class="py-8 text-center text-gray-400">No categories found. Click "Add Category" to create one.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($categories as $cat): ?>
              <tr class="hover:bg-gray-50/50 transition">
                <td class="py-3.5 px-4">
                  <div class="flex items-center gap-3">
                    <?php if (!empty($cat['icon_url'])): ?>
                      <img src="<?= esc($cat['icon_url']) ?>" class="w-8 h-8 rounded object-cover border border-gray-200" onerror="this.style.display='none'">
                    <?php else: ?>
                      <div class="w-8 h-8 rounded bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-400">
                        <i data-lucide="folder" class="w-4 h-4"></i>
                      </div>
                    <?php endif; ?>
                    <div>
                      <span class="font-bold text-gray-900 text-sm"><?= esc($cat['name_en']) ?></span>
                      <span class="text-karma-crimson font-medium text-xs bn-font ml-1">(<?= esc($cat['name_bn']) ?>)</span>
                    </div>
                  </div>
                </td>
                <td class="py-3.5 px-4 font-mono text-gray-500 text-[11px]"><?= esc($cat['slug']) ?></td>
                <td class="py-3.5 px-4">
                  <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-700">
                    <?= $cat['item_count'] ?? 0 ?> items
                  </span>
                </td>
                <td class="py-3.5 px-4 font-mono text-gray-700"><?= $cat['sort_order'] ?></td>
                <td class="py-3.5 px-4">
                  <?php if ($cat['is_active']): ?>
                    <span class="inline-flex items-center gap-1 text-emerald-600 font-medium">
                      <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                      <span>Active</span>
                    </span>
                  <?php else: ?>
                    <span class="inline-flex items-center gap-1 text-gray-400 font-medium">
                      <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                      <span>Hidden</span>
                    </span>
                  <?php endif; ?>
                </td>
                <td class="py-3.5 px-4 text-right">
                  <div class="flex items-center justify-end gap-2">
                    <button onclick='editCategory(<?= json_encode($cat) ?>)' class="px-2.5 py-1 text-gray-600 hover:text-karma-crimson hover:bg-gray-100 rounded transition font-medium">
                      Edit
                    </button>
                    <button onclick="deleteCategory(<?= $cat['id'] ?>)" class="p-1 text-gray-400 hover:text-red-600 rounded transition" title="Delete Category">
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
</div>

<!-- Modal: Add/Edit Item -->
<div id="itemModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-2xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h3 id="modalTitle" class="text-base font-bold text-gray-900">Add New Samagri Item</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="itemForm" onsubmit="saveItem(event)" class="overflow-y-auto p-6 space-y-4">
      <input type="hidden" id="item_id" name="id">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">English Name *</label>
          <input type="text" id="name_en" name="name_en" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:border-karma-crimson focus:outline-hidden" placeholder="e.g. Pure Ghee">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Bengali Name (বাংলা) *</label>
          <input type="text" id="name_bn" name="name_bn" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bn-font focus:border-karma-crimson focus:outline-hidden" placeholder="যেমন: খাঁটি ঘি">
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <div class="flex items-center justify-between mb-1">
            <label class="text-xs font-semibold text-gray-700">Category</label>
            <button type="button" onclick="openNewCategoryModal()" class="text-[11px] text-karma-crimson hover:underline font-medium">+ New Category</button>
          </div>
          <select id="category_id" name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:border-karma-crimson focus:outline-hidden">
            <option value="">-- Select Category --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>"><?= esc($cat['name_en']) ?> (<?= esc($cat['name_bn']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Image URL</label>
          <input type="url" id="image_url" name="image_url" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:border-karma-crimson focus:outline-hidden" placeholder="https://...">
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Unit Price (₹) *</label>
          <input type="number" step="0.01" id="unit_price" name="unit_price" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:border-karma-crimson focus:outline-hidden" placeholder="400.00">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">MRP (₹ optional)</label>
          <input type="number" step="0.01" id="mrp" name="mrp" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:border-karma-crimson focus:outline-hidden" placeholder="450.00">
        </div>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div>
          <label class="block text-[11px] font-semibold text-gray-700 mb-1">Unit Label EN</label>
          <input type="text" id="unit_label_en" name="unit_label_en" value="kg" class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs" placeholder="kg">
        </div>
        <div>
          <label class="block text-[11px] font-semibold text-gray-700 mb-1">Unit Label BN</label>
          <input type="text" id="unit_label_bn" name="unit_label_bn" value="কেজি" class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs bn-font" placeholder="কেজি">
        </div>
        <div>
          <label class="block text-[11px] font-semibold text-gray-700 mb-1">Step Qty</label>
          <input type="number" id="step_qty" name="step_qty" value="1" min="1" class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs">
        </div>
        <div>
          <label class="block text-[11px] font-semibold text-gray-700 mb-1">Stock Qty</label>
          <input type="number" id="stock_qty" name="stock_qty" value="100" min="0" class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs">
        </div>
      </div>

      <div class="grid grid-cols-3 gap-3">
        <div>
          <label class="block text-[11px] font-semibold text-gray-700 mb-1">Default Qty</label>
          <input type="number" id="default_qty" name="default_qty" value="1" min="1" class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs">
        </div>
        <div>
          <label class="block text-[11px] font-semibold text-gray-700 mb-1">Min Qty</label>
          <input type="number" id="min_qty" name="min_qty" value="1" min="1" class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs">
        </div>
        <div>
          <label class="block text-[11px] font-semibold text-gray-700 mb-1">Max Qty</label>
          <input type="number" id="max_qty" name="max_qty" value="50" min="1" class="w-full px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs">
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">English Description</label>
          <textarea id="desc_en" name="desc_en" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:border-karma-crimson focus:outline-hidden" placeholder="Pure cow ghee for puja..."></textarea>
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Bengali Description (বাংলা)</label>
          <textarea id="desc_bn" name="desc_bn" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs bn-font focus:border-karma-crimson focus:outline-hidden" placeholder="পূজার জন্য বিশুদ্ধ গাওয়া ঘি..."></textarea>
        </div>
      </div>

      <div class="flex items-center gap-6 pt-2">
        <label class="flex items-center gap-2 text-xs font-medium text-gray-700 cursor-pointer">
          <input type="checkbox" id="is_active" name="is_active" value="1" checked class="rounded border-gray-300 text-karma-crimson focus:ring-karma-crimson">
          <span>Active (Visible in App)</span>
        </label>
        <label class="flex items-center gap-2 text-xs font-medium text-gray-700 cursor-pointer">
          <input type="checkbox" id="is_featured" name="is_featured" value="1" class="rounded border-gray-300 text-karma-crimson focus:ring-karma-crimson">
          <span>Featured Add-on</span>
        </label>
      </div>

      <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="closeModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-xs font-medium hover:bg-gray-50">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold shadow-xs">Save Item</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Add/Edit Category -->
<div id="categoryModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-md w-full shadow-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h3 id="catModalTitle" class="text-base font-bold text-gray-900">Add Samagri Category</h3>
      <button onclick="closeCategoryModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="categoryForm" onsubmit="saveCategory(event)" class="p-6 space-y-4 text-xs">
      <input type="hidden" id="cat_id" name="id">

      <div>
        <label class="block font-semibold text-gray-700 mb-1">Category Name (English) *</label>
        <input type="text" id="cat_name_en" required placeholder="e.g. Dhoop, Deep & Camphor" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
      </div>

      <div>
        <label class="block font-semibold text-gray-700 mb-1">Category Name (Bengali বাংলা) *</label>
        <input type="text" id="cat_name_bn" required placeholder="যেমন: ধূপ, দীপ ও কর্পূর" class="w-full px-3 py-2 border border-gray-300 rounded-lg bn-font">
      </div>

      <div>
        <label class="block font-semibold text-gray-700 mb-1">Icon URL (optional)</label>
        <input type="url" id="cat_icon_url" placeholder="https://..." class="w-full px-3 py-2 border border-gray-300 rounded-lg">
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Sort Order</label>
          <input type="number" id="cat_sort_order" value="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        <div class="flex items-center pt-5">
          <label class="flex items-center gap-2 cursor-pointer font-medium text-gray-700">
            <input type="checkbox" id="cat_is_active" checked class="rounded border-gray-300 text-karma-crimson focus:ring-karma-crimson">
            <span>Active</span>
          </label>
        </div>
      </div>

      <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="closeCategoryModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg font-semibold shadow-xs">Save Category</button>
      </div>
    </form>
  </div>
</div>

<script>
function switchTab(tab) {
  ['items', 'categories'].forEach(t => {
    document.getElementById('tab-' + t).classList.add('hidden');
    document.getElementById('tab-btn-' + t).classList.remove('border-karma-crimson', 'text-karma-crimson');
    document.getElementById('tab-btn-' + t).classList.add('border-transparent', 'text-gray-500');
  });

  document.getElementById('tab-' + tab).classList.remove('hidden');
  document.getElementById('tab-btn-' + tab).classList.remove('border-transparent', 'text-gray-500');
  document.getElementById('tab-btn-' + tab).classList.add('border-karma-crimson', 'text-karma-crimson');
}

function filterTable() {
  const cat = document.getElementById('categoryFilter').value.toLowerCase();
  const query = document.getElementById('searchInput').value.toLowerCase();
  const rows = document.querySelectorAll('#samagriTable .item-row');
  let visible = 0;

  rows.forEach(r => {
    const rowCat = (r.getAttribute('data-category') || '').toLowerCase();
    const en = r.querySelector('.item-name-en')?.textContent.toLowerCase() || '';
    const bn = r.querySelector('.item-name-bn')?.textContent.toLowerCase() || '';

    const catMatch = !cat || rowCat.includes(cat);
    const textMatch = !query || en.includes(query) || bn.includes(query);

    if (catMatch && textMatch) {
      r.style.display = '';
      visible++;
    } else {
      r.style.display = 'none';
    }
  });

  document.getElementById('itemCountDisplay').textContent = 'Showing ' + visible + ' items';
}

function openNewModal() {
  document.getElementById('modalTitle').textContent = 'Add New Samagri Item';
  document.getElementById('itemForm').reset();
  document.getElementById('item_id').value = '';
  document.getElementById('is_active').checked = true;
  document.getElementById('itemModal').classList.remove('hidden');
}

function editItem(item) {
  document.getElementById('modalTitle').textContent = 'Edit Samagri: ' + item.name_en;
  document.getElementById('item_id').value = item.id;
  document.getElementById('name_en').value = item.name_en || '';
  document.getElementById('name_bn').value = item.name_bn || '';
  document.getElementById('category_id').value = item.category_id || '';
  document.getElementById('image_url').value = item.image_url || '';
  document.getElementById('unit_price').value = item.unit_price || '';
  document.getElementById('mrp').value = item.mrp || '';
  document.getElementById('unit_label_en').value = item.unit_label_en || 'kg';
  document.getElementById('unit_label_bn').value = item.unit_label_bn || 'কেজি';
  document.getElementById('step_qty').value = item.step_qty || 1;
  document.getElementById('stock_qty').value = item.stock_qty || 100;
  document.getElementById('default_qty').value = item.default_qty || 1;
  document.getElementById('min_qty').value = item.min_qty || 1;
  document.getElementById('max_qty').value = item.max_qty || 50;
  document.getElementById('desc_en').value = item.desc_en || '';
  document.getElementById('desc_bn').value = item.desc_bn || '';
  document.getElementById('is_active').checked = item.is_active == 1;
  document.getElementById('is_featured').checked = item.is_featured == 1;
  document.getElementById('itemModal').classList.remove('hidden');
}

function closeModal() {
  document.getElementById('itemModal').classList.add('hidden');
}

async function saveItem(e) {
  e.preventDefault();
  const id = document.getElementById('item_id').value;
  const payload = {
    name_en: document.getElementById('name_en').value,
    name_bn: document.getElementById('name_bn').value,
    category_id: document.getElementById('category_id').value,
    image_url: document.getElementById('image_url').value,
    unit_price: parseFloat(document.getElementById('unit_price').value),
    mrp: document.getElementById('mrp').value ? parseFloat(document.getElementById('mrp').value) : null,
    unit_label_en: document.getElementById('unit_label_en').value,
    unit_label_bn: document.getElementById('unit_label_bn').value,
    step_qty: parseInt(document.getElementById('step_qty').value),
    stock_qty: parseInt(document.getElementById('stock_qty').value),
    default_qty: parseInt(document.getElementById('default_qty').value),
    min_qty: parseInt(document.getElementById('min_qty').value),
    max_qty: parseInt(document.getElementById('max_qty').value),
    desc_en: document.getElementById('desc_en').value,
    desc_bn: document.getElementById('desc_bn').value,
    is_active: document.getElementById('is_active').checked ? 1 : 0,
    is_featured: document.getElementById('is_featured').checked ? 1 : 0
  };

  const url = id 
    ? '<?= site_url('api/v1/admin/samagri-items') ?>/' + id 
    : '<?= site_url('api/v1/admin/samagri-items') ?>';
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
      alert(data.message || 'Error saving samagri item');
    }
  } catch (err) {
    alert('Network error while saving');
  }
}

async function deleteItem(id) {
  if (!confirm('Are you sure you want to delete this samagri item?')) return;
  try {
    const res = await fetch('<?= site_url('api/v1/admin/samagri-items/') ?>' + id, {
      method: 'DELETE'
    });
    const data = await res.json();
    if (data.status === 'success') {
      location.reload();
    } else {
      alert(data.message || 'Error deleting item');
    }
  } catch (err) {
    alert('Network error');
  }
}

// Category Management Functions
function openNewCategoryModal() {
  document.getElementById('catModalTitle').textContent = 'Add Samagri Category';
  document.getElementById('categoryForm').reset();
  document.getElementById('cat_id').value = '';
  document.getElementById('cat_sort_order').value = <?= count($categories) + 1 ?>;
  document.getElementById('cat_is_active').checked = true;
  document.getElementById('categoryModal').classList.remove('hidden');
}

function editCategory(cat) {
  document.getElementById('catModalTitle').textContent = 'Edit Category: ' + cat.name_en;
  document.getElementById('cat_id').value = cat.id;
  document.getElementById('cat_name_en').value = cat.name_en || '';
  document.getElementById('cat_name_bn').value = cat.name_bn || '';
  document.getElementById('cat_icon_url').value = cat.icon_url || '';
  document.getElementById('cat_sort_order').value = cat.sort_order || 1;
  document.getElementById('cat_is_active').checked = cat.is_active == 1;
  document.getElementById('categoryModal').classList.remove('hidden');
}

function closeCategoryModal() {
  document.getElementById('categoryModal').classList.add('hidden');
}

async function saveCategory(e) {
  e.preventDefault();
  const id = document.getElementById('cat_id').value;
  const payload = {
    name_en: document.getElementById('cat_name_en').value,
    name_bn: document.getElementById('cat_name_bn').value,
    icon_url: document.getElementById('cat_icon_url').value,
    sort_order: parseInt(document.getElementById('cat_sort_order').value),
    is_active: document.getElementById('cat_is_active').checked ? 1 : 0
  };

  const url = id 
    ? '<?= site_url('api/v1/admin/samagri-categories') ?>/' + id 
    : '<?= site_url('api/v1/admin/samagri-categories') ?>';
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
      alert(data.message || 'Error saving category');
    }
  } catch (err) {
    alert('Network error while saving category');
  }
}

async function deleteCategory(id) {
  if (!confirm('Are you sure you want to delete this category? Any items under this category will become Uncategorized.')) return;
  try {
    const res = await fetch('<?= site_url('api/v1/admin/samagri-categories/') ?>' + id, {
      method: 'DELETE'
    });
    const data = await res.json();
    if (data.status === 'success') {
      location.reload();
    } else {
      alert(data.message || 'Error deleting category');
    }
  } catch (err) {
    alert('Network error');
  }
}
</script>

<?= $this->endSection() ?>
