<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Puja Kits & Catalog Management</h2>
    <p class="text-xs text-gray-500 mt-0.5">Compose Puja Kits from Master Items, edit or remove inside-the-kit items, manage variant tiers, and assign suggested add-on items.</p>
  </div>
  <div class="flex items-center gap-2">
    <a href="<?= site_url('admin/samagri') ?>" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition">
      <i data-lucide="layers" class="w-4 h-4 text-karma-crimson"></i>
      <span>Manage Master Items (<?= count($samagriItems) ?>)</span>
    </a>
    <button onclick="document.getElementById('new-puja-modal').classList.remove('hidden')" class="px-3.5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1.5 transition">
      <i data-lucide="plus-circle" class="w-4 h-4"></i>
      <span>Add New Puja Kit</span>
    </button>
  </div>
</div>

<div class="space-y-6">
  <?php foreach ($pujas as $puja): ?>
    <div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
      
      <!-- Puja Master Strip -->
      <div class="p-5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-4 bg-gray-50/50">
        <div class="flex items-center gap-4">
          <img src="<?= esc(karma_asset_url($puja['icon_url'], 'images/puja_box.jpg')) ?>" alt="<?= esc($puja['name_en']) ?>" class="w-12 h-12 rounded-lg object-contain bg-gray-100 p-1.5 border border-gray-200 flex-shrink-0" onerror="this.src='<?= base_url('images/puja_box.jpg') ?>'">
          <div>
            <div class="flex items-center gap-2">
              <span class="font-bold text-gray-900 text-base"><?= esc($puja['name_en']) ?></span>
              <span class="text-karma-crimson font-bold text-base bn-font">(<?= esc($puja['name_bn']) ?>)</span>
              <?php if ($puja['is_featured']): ?>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 uppercase">Featured</span>
              <?php endif; ?>
              <?php if ($puja['is_active']): ?>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 uppercase">Active</span>
              <?php else: ?>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600 uppercase">Hidden</span>
              <?php endif; ?>
            </div>
            <div class="text-xs text-gray-500 mt-0.5">
              <span><?= esc($puja['short_desc_en']) ?></span>
              <span class="text-gray-300 mx-1">•</span>
              <span class="bn-font text-gray-600"><?= esc($puja['short_desc_bn']) ?></span>
            </div>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <?php
            $currentAddonIds = array_column($puja['suggested_addons'] ?? [], 'id');
          ?>
          <button onclick='openEditPujaModal(<?= json_encode($puja) ?>)' class="px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded-lg transition flex items-center gap-1" title="Edit Puja details">
            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
            <span>Edit Puja</span>
          </button>
          <button onclick='openAddonModal(<?= $puja['id'] ?>, "<?= esc($puja['name_en'], 'js') ?>", <?= json_encode($currentAddonIds) ?>)' class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-semibold rounded-lg transition flex items-center gap-1.5">
            <i data-lucide="sparkles" class="w-3.5 h-3.5 text-amber-600"></i>
            <span>Suggested Add-ons (<?= count($puja['suggested_addons'] ?? []) ?>)</span>
          </button>
          <button onclick="addVariantPrompt(<?= $puja['id'] ?>)" class="px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded-lg transition flex items-center gap-1">
            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
            <span>Add Variant</span>
          </button>
          <button onclick="deletePuja(<?= $puja['id'] ?>)" class="p-1.5 text-gray-400 hover:text-red-600 rounded hover:bg-red-50 transition" title="Delete Puja Kit">
            <i data-lucide="trash-2" class="w-4 h-4"></i>
          </button>
        </div>
      </div>

      <!-- Suggested Add-on Items Strip for this specific Puja Kit -->
      <div class="px-5 py-3 bg-amber-50/40 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2 text-xs">
        <div class="flex items-center gap-2">
          <span class="font-bold text-gray-700 flex items-center gap-1">
            <i data-lucide="shopping-bag" class="w-3.5 h-3.5 text-karma-crimson"></i>
            <span>Suggested Add-ons for <?= esc($puja['name_en']) ?> ("Do you need anything?"):</span>
          </span>
          <?php if (empty($puja['suggested_addons'])): ?>
            <span class="text-gray-400 italic">None assigned (falls back to default featured items)</span>
          <?php else: ?>
            <div class="flex items-center gap-1.5 flex-wrap">
              <?php foreach ($puja['suggested_addons'] as $addon): ?>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-white border border-amber-200 text-gray-800 text-[11px] shadow-2xs">
                  <span class="font-medium"><?= esc($addon['name_en']) ?></span>
                  <span class="text-karma-crimson font-bold">₹<?= number_format($addon['unit_price'], 0) ?></span>
                  <button onclick="removeAddonItem(<?= $puja['id'] ?>, <?= $addon['id'] ?>)" title="Remove suggestion" class="text-gray-400 hover:text-red-500 ml-0.5 font-bold">
                    &times;
                  </button>
                </span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        <button onclick='openAddonModal(<?= $puja['id'] ?>, "<?= esc($puja['name_en'], 'js') ?>", <?= json_encode($currentAddonIds) ?>)' class="text-karma-crimson hover:underline font-semibold text-[11px]">
          Edit Suggestions &rarr;
        </button>
      </div>

      <!-- Variants List -->
      <div class="p-5">
        <div class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Available Kit Tiers & Itemized Contents (<?= count($puja['variants']) ?>)</div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <?php foreach ($puja['variants'] as $v): ?>
            <div class="border border-gray-200 rounded-xl p-4 bg-gray-50/30 flex flex-col justify-between">
              <div>
                <div class="flex items-center justify-between mb-2">
                  <div class="flex items-center gap-2">
                    <span class="font-bold text-gray-900 text-sm"><?= esc($v['tier_name_en']) ?></span>
                    <span class="text-karma-crimson font-medium text-xs bn-font">(<?= esc($v['tier_name_bn']) ?>)</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <span class="font-bold text-karma-crimson text-sm">₹<?= number_format($v['price'], 2) ?></span>
                    <button onclick='openEditVariantModal(<?= json_encode($v) ?>)' title="Edit variant tier" class="text-gray-400 hover:text-gray-700">
                      <i data-lucide="edit-2" class="w-3.5 h-3.5"></i>
                    </button>
                    <button onclick="deleteVariant(<?= $v['id'] ?>)" title="Delete variant tier" class="text-gray-400 hover:text-red-600">
                      <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    </button>
                  </div>
                </div>
                <div class="text-xs text-gray-500 mb-3">
                  <?= esc($v['subtitle_en']) ?> <span class="text-gray-300 mx-1">•</span> <span class="bn-font"><?= esc($v['subtitle_bn']) ?></span>
                </div>

                <!-- Inside the Kit Item Badges -->
                <div class="text-[11px] font-semibold text-gray-600 uppercase tracking-wider mb-1.5 flex items-center justify-between">
                  <span>Inside the Kit (<?= count($v['items'] ?? []) ?> items):</span>
                  <button onclick="openAddItemModal(<?= $v['id'] ?>, '<?= esc($v['tier_name_en'], 'js') ?>')" class="text-karma-crimson hover:underline text-[11px] font-bold flex items-center gap-0.5">
                    <i data-lucide="plus-circle" class="w-3 h-3"></i>
                    <span>Pick Master Item</span>
                  </button>
                </div>
                <div class="max-h-52 overflow-y-auto space-y-1 bg-white p-2.5 rounded-lg border border-gray-200 text-xs">
                  <?php if (empty($v['items'])): ?>
                    <div class="text-gray-400 text-center py-3 italic">
                      No items inside this kit yet. Click "+ Pick Master Item" above.
                    </div>
                  <?php else: ?>
                    <?php foreach ($v['items'] as $item): ?>
                      <div class="flex items-center justify-between py-1.5 px-1 border-b border-gray-50 last:border-0 hover:bg-gray-50/75 rounded transition">
                        <div class="flex items-center gap-1.5 overflow-hidden flex-1 mr-2">
                          <?php if (!empty($item['item_id'])): ?>
                            <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0" title="Linked to Master Item #<?= $item['item_id'] ?>"></span>
                          <?php else: ?>
                            <span class="w-2 h-2 rounded-full bg-gray-300 flex-shrink-0" title="Custom Item"></span>
                          <?php endif; ?>
                          <span class="text-gray-800 font-medium truncate"><?= esc($item['item_name_en']) ?></span>
                          <span class="text-gray-400 bn-font truncate text-[11px]">(<?= esc($item['item_name_bn']) ?>)</span>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                          <span class="text-karma-crimson font-semibold text-[11px]"><?= esc($item['quantity_label_en']) ?></span>
                          <button onclick='openEditItemModal(<?= json_encode($item) ?>)' title="Edit item quantity" class="text-gray-400 hover:text-gray-700 p-0.5 transition">
                            <i data-lucide="edit-2" class="w-3 h-3"></i>
                          </button>
                          <button onclick="deleteItemFromKit(<?= $item['id'] ?>)" title="Remove item from kit" class="text-gray-400 hover:text-red-600 p-0.5 transition">
                            <i data-lucide="trash-2" class="w-3 h-3"></i>
                          </button>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </div>

              <!-- Stock & Quick Info -->
              <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                <span>Stock: <strong><?= $v['stock_qty'] ?> kits</strong></span>
                <span>Rating: <strong>★ <?= $v['rating_avg'] ?></strong> (<?= $v['review_count'] ?> reviews)</span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  <?php endforeach; ?>
</div>

<!-- Modal: Pick Item for Kit Variant -->
<div id="add-item-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl overflow-y-auto max-h-[90vh]">
    <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
      <div>
        <h3 id="addItemModalTitle" class="font-bold text-gray-900 text-base">Add Item to Kit Variant</h3>
        <p class="text-[11px] text-gray-500 mt-0.5">Select a product from the Master Items Catalog to include inside this variant.</p>
      </div>
      <button onclick="document.getElementById('add-item-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form onsubmit="saveItemToVariant(event)" class="space-y-4 text-xs">
      <input type="hidden" id="modal_variant_id">

      <div>
        <label class="block font-semibold text-gray-700 mb-1">Pick from Master Items / Products Catalog</label>
        <select id="master_item_select" onchange="onMasterItemPicked()" class="w-full border border-gray-300 rounded-lg p-2 text-xs focus:border-karma-crimson">
          <option value="">-- Choose Master Item / Product --</option>
          <?php foreach ($samagriItems as $mi): ?>
            <option value="<?= $mi['id'] ?>" 
                    data-en="<?= esc($mi['name_en']) ?>" 
                    data-bn="<?= esc($mi['name_bn']) ?>" 
                    data-unit-en="<?= esc($mi['unit_label_en']) ?>"
                    data-unit-bn="<?= esc($mi['unit_label_bn']) ?>"
                    data-price="<?= $mi['unit_price'] ?>">
              <?= esc($mi['name_en']) ?> (<?= esc($mi['name_bn']) ?>) — ₹<?= number_format($mi['unit_price'], 0) ?>/<?= esc($mi['unit_label_en']) ?>
            </option>
          <?php endforeach; ?>
          <option value="custom">-- Custom Item (Manual Entry) --</option>
        </select>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Item Name (EN) *</label>
          <input type="text" id="variant_item_name_en" required placeholder="e.g. Pure Cow Ghee" class="w-full border border-gray-200 rounded p-2 text-xs">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Item Name (BN বাংলা) *</label>
          <input type="text" id="variant_item_name_bn" required placeholder="যেমন: খাঁটি গাওয়া ঘি" class="w-full border border-gray-200 rounded p-2 text-xs bn-font">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Included Quantity Label (EN) *</label>
          <input type="text" id="variant_qty_en" required placeholder="e.g. 100 gm pouch / 1 pc" class="w-full border border-gray-200 rounded p-2 text-xs">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Included Quantity Label (BN) *</label>
          <input type="text" id="variant_qty_bn" required placeholder="যেমন: ১০০ গ্রাম পাউচ / ১ টি" class="w-full border border-gray-200 rounded p-2 text-xs bn-font">
        </div>
      </div>

      <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="document.getElementById('add-item-modal').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded text-xs font-semibold">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded text-xs font-semibold shadow-xs">Add Inside Kit</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Edit Item inside Kit Variant -->
<div id="edit-item-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl overflow-y-auto max-h-[90vh]">
    <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
      <div>
        <h3 class="font-bold text-gray-900 text-base">Edit Kit Item</h3>
        <p class="text-[11px] text-gray-500 mt-0.5">Modify item name, package quantity, or link to a master product.</p>
      </div>
      <button onclick="document.getElementById('edit-item-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form onsubmit="saveEditedItem(event)" class="space-y-4 text-xs">
      <input type="hidden" id="edit_item_id">

      <div>
        <label class="block font-semibold text-gray-700 mb-1">Linked Master Item</label>
        <select id="edit_master_item_select" onchange="onEditMasterItemPicked()" class="w-full border border-gray-300 rounded-lg p-2 text-xs focus:border-karma-crimson">
          <option value="">-- No Linked Master Item (Custom) --</option>
          <?php foreach ($samagriItems as $mi): ?>
            <option value="<?= $mi['id'] ?>" 
                    data-en="<?= esc($mi['name_en']) ?>" 
                    data-bn="<?= esc($mi['name_bn']) ?>">
              <?= esc($mi['name_en']) ?> (<?= esc($mi['name_bn']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Item Name (EN) *</label>
          <input type="text" id="edit_item_name_en" required class="w-full border border-gray-200 rounded p-2 text-xs">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Item Name (BN বাংলা) *</label>
          <input type="text" id="edit_item_name_bn" required class="w-full border border-gray-200 rounded p-2 text-xs bn-font">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Quantity Label (EN) *</label>
          <input type="text" id="edit_item_qty_en" required class="w-full border border-gray-200 rounded p-2 text-xs" placeholder="e.g. 100 gm pouch">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Quantity Label (BN বাংলা) *</label>
          <input type="text" id="edit_item_qty_bn" required class="w-full border border-gray-200 rounded p-2 text-xs bn-font" placeholder="যেমন: ১০০ গ্রাম পাউচ">
        </div>
      </div>

      <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="document.getElementById('edit-item-modal').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded text-xs font-semibold">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded text-xs font-semibold shadow-xs">Update Item</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Edit Variant Tier -->
<div id="edit-variant-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl overflow-y-auto max-h-[90vh]">
    <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
      <h3 class="font-bold text-gray-900 text-base">Edit Variant Tier</h3>
      <button onclick="document.getElementById('edit-variant-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form onsubmit="saveEditedVariant(event)" class="space-y-4 text-xs">
      <input type="hidden" id="edit_variant_id">

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Tier Name (EN) *</label>
          <input type="text" id="edit_tier_en" required class="w-full border border-gray-200 rounded p-2 text-xs">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Tier Name (BN) *</label>
          <input type="text" id="edit_tier_bn" required class="w-full border border-gray-200 rounded p-2 text-xs bn-font">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Price (₹) *</label>
          <input type="number" step="0.01" id="edit_variant_price" required class="w-full border border-gray-200 rounded p-2 text-xs">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Stock Qty (Kits)</label>
          <input type="number" id="edit_variant_stock" required class="w-full border border-gray-200 rounded p-2 text-xs">
        </div>
      </div>

      <div>
        <label class="block font-semibold text-gray-700 mb-1">Subtitle (EN)</label>
        <input type="text" id="edit_subtitle_en" class="w-full border border-gray-200 rounded p-2 text-xs">
      </div>
      <div>
        <label class="block font-semibold text-gray-700 mb-1">Subtitle (BN বাংলা)</label>
        <input type="text" id="edit_subtitle_bn" class="w-full border border-gray-200 rounded p-2 text-xs bn-font">
      </div>
      <div>
        <label class="block font-semibold text-gray-700 mb-1.5">Kit Box Image</label>
        <div class="flex items-center gap-3 p-2.5 bg-gray-50 border border-gray-200 rounded-lg">
          <img id="edit_box_image_preview" src="<?= base_url('images/puja_box.jpg') ?>" class="w-12 h-12 rounded-lg object-cover border border-gray-200 bg-white flex-shrink-0">
          <div class="flex-1 min-w-0">
            <input type="hidden" id="edit_box_image_url">
            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-gray-100 border border-gray-300 rounded-md font-semibold text-gray-700 cursor-pointer transition">
              <i data-lucide="upload" class="w-3.5 h-3.5 text-karma-crimson"></i>
              <span>Upload Box Image</span>
              <input type="file" accept="image/*" class="hidden" onchange="uploadKarmaImage(this, 'edit_box_image_url', 'edit_box_image_preview', 'variants')">
            </label>
            <div id="edit_box_image_url_status" class="text-[10px] text-gray-400 mt-1 truncate">PNG/JPG • Uploaded to server</div>
          </div>
        </div>
      </div>
      <div>
        <div class="flex items-center justify-between mb-1">
          <label class="block font-semibold text-gray-700">Carousel Gallery Images (optional)</label>
          <label class="inline-flex items-center gap-1 text-[11px] font-semibold text-karma-crimson hover:underline cursor-pointer">
            <i data-lucide="plus-circle" class="w-3 h-3"></i>
            <span>Upload Slide</span>
            <input type="file" accept="image/*" class="hidden" onchange="uploadGallerySlide(this)">
          </label>
        </div>
        <textarea id="edit_gallery_urls" rows="2" class="w-full border border-gray-200 rounded p-2 text-[11px] font-mono" placeholder="Uploaded slide paths appear here (one per line)"></textarea>
      </div>

      <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="document.getElementById('edit-variant-modal').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded text-xs font-semibold">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded text-xs font-semibold shadow-xs">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Edit Puja Kit Master -->
<div id="edit-puja-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl overflow-y-auto max-h-[90vh]">
    <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
      <h3 class="font-bold text-gray-900 text-base">Edit Puja Kit</h3>
      <button onclick="document.getElementById('edit-puja-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form onsubmit="saveEditedPuja(event)" class="space-y-4 text-xs">
      <input type="hidden" id="edit_puja_id">

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Puja Name (English) *</label>
          <input type="text" id="edit_puja_name_en" required class="w-full border border-gray-200 rounded p-2 text-xs">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">পূজার নাম (বাংলা) *</label>
          <input type="text" id="edit_puja_name_bn" required class="w-full border border-gray-200 rounded p-2 text-xs bn-font">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Short Description (English)</label>
          <input type="text" id="edit_puja_short_desc_en" class="w-full border border-gray-200 rounded p-2 text-xs">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">সংক্ষিপ্ত বিবরণ (বাংলা)</label>
          <input type="text" id="edit_puja_short_desc_bn" class="w-full border border-gray-200 rounded p-2 text-xs bn-font">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-start">
        <div class="sm:col-span-2">
          <label class="block font-semibold text-gray-700 mb-1.5">Puja Kit Icon / Image</label>
          <div class="flex items-center gap-3 p-2.5 bg-gray-50 border border-gray-200 rounded-lg">
            <img id="edit_puja_icon_preview" src="<?= base_url('images/puja_box.jpg') ?>" class="w-12 h-12 rounded-lg object-contain bg-white p-1 border border-gray-200 flex-shrink-0">
            <div class="flex-1 min-w-0">
              <input type="hidden" id="edit_puja_icon">
              <label class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-gray-100 border border-gray-300 rounded-md font-semibold text-gray-700 cursor-pointer transition">
                <i data-lucide="upload" class="w-3.5 h-3.5 text-karma-crimson"></i>
                <span>Upload Image</span>
                <input type="file" accept="image/*" class="hidden" onchange="uploadKarmaImage(this, 'edit_puja_icon', 'edit_puja_icon_preview', 'pujas')">
              </label>
              <div id="edit_puja_icon_status" class="text-[10px] text-gray-400 mt-1 truncate">PNG (transparent) or JPG</div>
            </div>
          </div>
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1.5">Sort Order</label>
          <input type="number" id="edit_puja_sort" class="w-full border border-gray-200 rounded-lg p-2.5 text-xs">
        </div>
      </div>

      <div class="flex items-center gap-6 pt-1">
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="checkbox" id="edit_puja_featured" class="rounded text-karma-crimson">
          <span class="font-medium text-gray-700">Featured Carousel</span>
        </label>
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="checkbox" id="edit_puja_active" class="rounded text-karma-crimson">
          <span class="font-medium text-gray-700">Active (Visible in App)</span>
        </label>
      </div>

      <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="document.getElementById('edit-puja-modal').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded text-xs font-semibold">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded text-xs font-semibold shadow-xs">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Manage Suggested Add-ons per Puja Kit -->
<div id="addons-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl overflow-y-auto max-h-[90vh]">
    <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-3">
      <div>
        <h3 id="addonModalTitle" class="font-bold text-gray-900 text-base">Suggested Add-ons for Puja</h3>
        <p class="text-[11px] text-gray-500 mt-0.5">Select which items from the Master Catalog will appear in the "Do you need anything?" section for this Puja.</p>
      </div>
      <button onclick="document.getElementById('addons-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form onsubmit="saveAddonsForPuja(event)" class="space-y-4 text-xs">
      <input type="hidden" id="modal_puja_id">

      <div class="max-h-72 overflow-y-auto border border-gray-200 rounded-lg p-3 space-y-2">
        <?php foreach ($samagriItems as $item): ?>
          <label class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 cursor-pointer border border-transparent hover:border-gray-200 transition">
            <div class="flex items-center gap-3">
              <input type="checkbox" name="addon_items[]" value="<?= $item['id'] ?>" class="addon-checkbox rounded border-gray-300 text-karma-crimson focus:ring-karma-crimson">
              <img src="<?= esc(karma_asset_url($item['image_url'], 'images/puja_box.jpg')) ?>" class="w-8 h-8 rounded object-cover border border-gray-200 flex-shrink-0" onerror="this.src='<?= base_url('images/puja_box.jpg') ?>'">
              <div>
                <div class="font-semibold text-gray-900"><?= esc($item['name_en']) ?> <span class="text-karma-crimson bn-font font-medium">(<?= esc($item['name_bn']) ?>)</span></div>
                <div class="text-[10px] text-gray-400">Step: <?= $item['step_qty'] ?> <?= esc($item['qty_suffix_en']) ?> • Stock: <?= $item['stock_qty'] ?></div>
              </div>
            </div>
            <div class="font-bold text-gray-900 text-xs">
              ₹<?= number_format($item['unit_price'], 2) ?>/<?= esc($item['unit_label_en']) ?>
            </div>
          </label>
        <?php endforeach; ?>
      </div>

      <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
        <span class="text-[11px] text-gray-500">Selected items will show in "Do you need anything?" on the mobile app.</span>
        <div class="flex items-center gap-2">
          <button type="button" onclick="document.getElementById('addons-modal').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded text-xs font-semibold">Cancel</button>
          <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded text-xs font-semibold shadow-xs">Save Suggestions</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal: New Puja Kit -->
<div id="new-puja-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl overflow-y-auto max-h-[90vh]">
    <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
      <h3 class="font-bold text-gray-900 text-base">Create New Puja Kit</h3>
      <button onclick="document.getElementById('new-puja-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form onsubmit="createPuja(event)" class="space-y-4 text-xs">
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Puja Name (English) *</label>
          <input type="text" name="name_en" required placeholder="e.g., Saraswati Puja" class="w-full border border-gray-200 rounded p-2 text-xs">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">পূজার নাম (বাংলা) *</label>
          <input type="text" name="name_bn" required placeholder="যেমন: সরস্বতী পূজা" class="w-full border border-gray-200 rounded p-2 text-xs bn-font">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Short Description (English)</label>
          <input type="text" name="short_desc_en" placeholder="Complete kit for Vidya Devi Saraswati..." class="w-full border border-gray-200 rounded p-2 text-xs">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">সংক্ষিপ্ত বিবরণ (বাংলা)</label>
          <input type="text" name="short_desc_bn" placeholder="বিদ্যাদেবী শ্রীশ্রী সরস্বতী পূজার..." class="w-full border border-gray-200 rounded p-2 text-xs bn-font">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-start">
        <div class="sm:col-span-2">
          <label class="block font-semibold text-gray-700 mb-1.5">Puja Kit Icon / Image *</label>
          <div class="flex items-center gap-3 p-2.5 bg-gray-50 border border-gray-200 rounded-lg">
            <img id="new_puja_icon_preview" src="<?= base_url('images/puja_box.jpg') ?>" class="w-12 h-12 rounded-lg object-contain bg-white p-1 border border-gray-200 flex-shrink-0">
            <div class="flex-1 min-w-0">
              <input type="hidden" name="icon_url" id="new_puja_icon_url" value="/images/puja_box.jpg">
              <label class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-gray-100 border border-gray-300 rounded-md font-semibold text-gray-700 cursor-pointer transition">
                <i data-lucide="upload" class="w-3.5 h-3.5 text-karma-crimson"></i>
                <span>Upload Image</span>
                <input type="file" accept="image/*" class="hidden" onchange="uploadKarmaImage(this, 'new_puja_icon_url', 'new_puja_icon_preview', 'pujas')">
              </label>
              <div id="new_puja_icon_url_status" class="text-[10px] text-gray-400 mt-1 truncate">PNG (transparent) or JPG</div>
            </div>
          </div>
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1.5">Sort Order</label>
          <input type="number" name="sort_order" value="7" class="w-full border border-gray-200 rounded-lg p-2.5 text-xs">
        </div>
      </div>

      <div class="flex items-center gap-2 pt-2">
        <input type="checkbox" name="is_featured" id="feat-check" value="1" class="rounded text-karma-crimson">
        <label for="feat-check" class="font-medium text-gray-700">Display on Home Screen Featured Carousel</label>
      </div>

      <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="document.getElementById('new-puja-modal').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded text-xs font-semibold">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded text-xs font-semibold shadow-xs">Save Puja Kit</button>
      </div>
    </form>
  </div>
</div>

<script>
  // Inside Item: Add
  function openAddItemModal(variantId, variantTitle) {
    document.getElementById('modal_variant_id').value = variantId;
    document.getElementById('addItemModalTitle').textContent = 'Add Item to: ' + variantTitle;
    document.getElementById('master_item_select').value = '';
    document.getElementById('variant_item_name_en').value = '';
    document.getElementById('variant_item_name_bn').value = '';
    document.getElementById('variant_qty_en').value = '1 pc';
    document.getElementById('variant_qty_bn').value = '১ টি';
    document.getElementById('add-item-modal').classList.remove('hidden');
  }

  function onMasterItemPicked() {
    const sel = document.getElementById('master_item_select');
    const opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value || opt.value === 'custom') {
      document.getElementById('variant_item_name_en').value = '';
      document.getElementById('variant_item_name_bn').value = '';
      return;
    }
    document.getElementById('variant_item_name_en').value = opt.getAttribute('data-en') || '';
    document.getElementById('variant_item_name_bn').value = opt.getAttribute('data-bn') || '';
    const unitEn = opt.getAttribute('data-unit-en') || 'pc';
    const unitBn = opt.getAttribute('data-unit-bn') || 'টি';
    document.getElementById('variant_qty_en').value = '1 ' + unitEn;
    document.getElementById('variant_qty_bn').value = '১ ' + unitBn;
  }

  async function saveItemToVariant(e) {
    e.preventDefault();
    const variantId = document.getElementById('modal_variant_id').value;
    const masterSelect = document.getElementById('master_item_select').value;
    const payload = {
      item_id: masterSelect && masterSelect !== 'custom' ? parseInt(masterSelect) : null,
      item_name_en: document.getElementById('variant_item_name_en').value,
      item_name_bn: document.getElementById('variant_item_name_bn').value,
      quantity_label_en: document.getElementById('variant_qty_en').value,
      quantity_label_bn: document.getElementById('variant_qty_bn').value,
    };

    try {
      const resp = await fetch('<?= site_url('api/v1/admin/variants/') ?>' + variantId + '/items', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await resp.json();
      if (data.status === 'success') {
        window.location.reload();
      } else {
        alert(data.message || 'Error adding item');
      }
    } catch (err) {
      alert('Network error while adding item');
    }
  }

  // Inside Item: Edit
  function openEditItemModal(item) {
    document.getElementById('edit_item_id').value = item.id;
    document.getElementById('edit_master_item_select').value = item.item_id || '';
    document.getElementById('edit_item_name_en').value = item.item_name_en || '';
    document.getElementById('edit_item_name_bn').value = item.item_name_bn || '';
    document.getElementById('edit_item_qty_en').value = item.quantity_label_en || '';
    document.getElementById('edit_item_qty_bn').value = item.quantity_label_bn || '';
    document.getElementById('edit-item-modal').classList.remove('hidden');
  }

  function onEditMasterItemPicked() {
    const sel = document.getElementById('edit_master_item_select');
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.value) {
      document.getElementById('edit_item_name_en').value = opt.getAttribute('data-en') || '';
      document.getElementById('edit_item_name_bn').value = opt.getAttribute('data-bn') || '';
    }
  }

  async function saveEditedItem(e) {
    e.preventDefault();
    const itemId = document.getElementById('edit_item_id').value;
    const masterSelect = document.getElementById('edit_master_item_select').value;
    const payload = {
      item_id: masterSelect ? parseInt(masterSelect) : null,
      item_name_en: document.getElementById('edit_item_name_en').value,
      item_name_bn: document.getElementById('edit_item_name_bn').value,
      quantity_label_en: document.getElementById('edit_item_qty_en').value,
      quantity_label_bn: document.getElementById('edit_item_qty_bn').value,
    };

    try {
      const resp = await fetch('<?= site_url('api/v1/admin/variant-items/') ?>' + itemId, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await resp.json();
      if (resp.ok && (data.success || data.status === 'success')) {
        window.location.reload();
      } else {
        alert(data.message || 'Error updating item');
      }
    } catch (err) {
      alert('Network error');
    }
  }

  // Inside Item: Delete
  async function deleteItemFromKit(itemId) {
    if (!confirm('Are you sure you want to remove this item from the kit?')) return;
    try {
      const resp = await fetch('<?= site_url('api/v1/admin/variant-items/') ?>' + itemId, {
        method: 'DELETE'
      });
      const data = await resp.json();
      if (resp.ok && (data.success || data.status === 'success')) {
        window.location.reload();
      } else {
        alert(data.message || 'Error deleting item');
      }
    } catch (err) {
      alert('Network error');
    }
  }

  const KARMA_PUBLIC_BASE = '<?= rtrim(base_url('/'), '/') ?>';

  function resolveKarmaAssetUrl(raw) {
    const s = (raw || '').trim();
    if (!s || s.includes('unsplash.com') || s.includes('karma.local')) {
      return KARMA_PUBLIC_BASE + '/images/puja_box.jpg';
    }
    if (s.startsWith('http://') || s.startsWith('https://')) return s;
    return KARMA_PUBLIC_BASE + '/' + s.replace(/^\/+/, '');
  }

  async function uploadKarmaImage(fileInput, targetInputId, previewImgId, folder) {
    const file = fileInput.files && fileInput.files[0];
    if (!file) return;
    const statusEl = document.getElementById(targetInputId + '_status');
    if (statusEl) statusEl.textContent = 'Uploading...';

    const fd = new FormData();
    fd.append('file', file);
    fd.append('folder', folder || 'pujas');

    try {
      const resp = await fetch('<?= site_url('api/v1/admin/media/upload') ?>', {
        method: 'POST',
        body: fd
      });
      const data = await resp.json();
      if (resp.ok && data.success && data.data) {
        const savedPath = data.data.path || data.data.url;
        document.getElementById(targetInputId).value = savedPath;
        if (previewImgId) {
          document.getElementById(previewImgId).src = data.data.url || resolveKarmaAssetUrl(savedPath);
        }
        if (statusEl) statusEl.textContent = 'Uploaded: ' + (data.data.original_filename || file.name);
      } else {
        if (statusEl) statusEl.textContent = data.message || 'Upload failed';
        alert(data.message || 'Image upload failed');
      }
    } catch (err) {
      if (statusEl) statusEl.textContent = 'Network error';
      alert('Network error uploading image');
    } finally {
      fileInput.value = '';
    }
  }

  async function uploadGallerySlide(fileInput) {
    const file = fileInput.files && fileInput.files[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('file', file);
    fd.append('folder', 'variants');
    try {
      const resp = await fetch('<?= site_url('api/v1/admin/media/upload') ?>', { method: 'POST', body: fd });
      const data = await resp.json();
      if (resp.ok && data.success && data.data) {
        const box = document.getElementById('edit_gallery_urls');
        const current = box.value.trim();
        const savedPath = data.data.path || data.data.url;
        box.value = current ? (current + '\n' + savedPath) : savedPath;
      } else {
        alert(data.message || 'Slide upload failed');
      }
    } catch (err) {
      alert('Network error uploading slide');
    } finally {
      fileInput.value = '';
    }
  }

  // Variant: Edit
  function openEditVariantModal(v) {
    document.getElementById('edit_variant_id').value = v.id;
    document.getElementById('edit_tier_en').value = v.tier_name_en || '';
    document.getElementById('edit_tier_bn').value = v.tier_name_bn || '';
    document.getElementById('edit_variant_price').value = v.price || '';
    document.getElementById('edit_variant_stock').value = v.stock_qty || 100;
    document.getElementById('edit_subtitle_en').value = v.subtitle_en || '';
    document.getElementById('edit_subtitle_bn').value = v.subtitle_bn || '';
    document.getElementById('edit_box_image_url').value = v.box_image_url || '/images/puja_box.jpg';
    document.getElementById('edit_box_image_preview').src = resolveKarmaAssetUrl(v.box_image_url);
    const bStatus = document.getElementById('edit_box_image_url_status');
    if (bStatus) bStatus.textContent = v.box_image_url ? 'Current: ' + v.box_image_url : 'PNG/JPG • Uploaded to server';
    let gal = [];
    if (v.gallery_urls) {
      try { gal = Array.isArray(v.gallery_urls) ? v.gallery_urls : JSON.parse(v.gallery_urls); } catch(e) {}
    }
    document.getElementById('edit_gallery_urls').value = Array.isArray(gal) ? gal.join('\n') : '';
    document.getElementById('edit-variant-modal').classList.remove('hidden');
  }

  async function saveEditedVariant(e) {
    e.preventDefault();
    const variantId = document.getElementById('edit_variant_id').value;
    const galleryLines = document.getElementById('edit_gallery_urls').value
      .split(/\r?\n/)
      .map(s => s.trim())
      .filter(Boolean);
    const payload = {
      tier_name_en: document.getElementById('edit_tier_en').value,
      tier_name_bn: document.getElementById('edit_tier_bn').value,
      price: parseFloat(document.getElementById('edit_variant_price').value),
      stock_qty: parseInt(document.getElementById('edit_variant_stock').value),
      subtitle_en: document.getElementById('edit_subtitle_en').value,
      subtitle_bn: document.getElementById('edit_subtitle_bn').value,
      box_image_url: document.getElementById('edit_box_image_url').value.trim(),
      gallery_urls: galleryLines,
    };

    try {
      const resp = await fetch('<?= site_url('api/v1/admin/variants/') ?>' + variantId, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await resp.json();
      if (resp.ok && (data.success || data.status === 'success')) {
        window.location.reload();
      } else {
        alert(data.message || 'Error updating variant');
      }
    } catch (err) {
      alert('Network error');
    }
  }

  // Variant: Delete
  async function deleteVariant(variantId) {
    if (!confirm('Are you sure you want to delete this variant tier?')) return;
    try {
      const resp = await fetch('<?= site_url('api/v1/admin/variants/') ?>' + variantId, {
        method: 'DELETE'
      });
      const data = await resp.json();
      if (resp.ok && (data.success || data.status === 'success')) {
        window.location.reload();
      } else {
        alert(data.message || 'Error deleting variant');
      }
    } catch (err) {
      alert('Network error');
    }
  }

  // Puja Kit: Edit
  function openEditPujaModal(p) {
    document.getElementById('edit_puja_id').value = p.id;
    document.getElementById('edit_puja_name_en').value = p.name_en || '';
    document.getElementById('edit_puja_name_bn').value = p.name_bn || '';
    document.getElementById('edit_puja_short_desc_en').value = p.short_desc_en || '';
    document.getElementById('edit_puja_short_desc_bn').value = p.short_desc_bn || '';
    document.getElementById('edit_puja_icon').value = p.icon_url || '/images/puja_box.jpg';
    document.getElementById('edit_puja_icon_preview').src = resolveKarmaAssetUrl(p.icon_url);
    const pStatus = document.getElementById('edit_puja_icon_status');
    if (pStatus) pStatus.textContent = p.icon_url ? 'Current: ' + p.icon_url : 'PNG (transparent) or JPG';
    document.getElementById('edit_puja_sort').value = p.sort_order || 0;
    document.getElementById('edit_puja_featured').checked = p.is_featured == 1;
    document.getElementById('edit_puja_active').checked = p.is_active == 1;
    document.getElementById('edit-puja-modal').classList.remove('hidden');
  }

  async function saveEditedPuja(e) {
    e.preventDefault();
    const pujaId = document.getElementById('edit_puja_id').value;
    const payload = {
      name_en: document.getElementById('edit_puja_name_en').value,
      name_bn: document.getElementById('edit_puja_name_bn').value,
      short_desc_en: document.getElementById('edit_puja_short_desc_en').value,
      short_desc_bn: document.getElementById('edit_puja_short_desc_bn').value,
      icon_url: document.getElementById('edit_puja_icon').value,
      sort_order: parseInt(document.getElementById('edit_puja_sort').value),
      is_featured: document.getElementById('edit_puja_featured').checked ? 1 : 0,
      is_active: document.getElementById('edit_puja_active').checked ? 1 : 0,
    };

    try {
      const resp = await fetch('<?= site_url('api/v1/admin/pujas/') ?>' + pujaId, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await resp.json();
      if (resp.ok && (data.success || data.status === 'success')) {
        window.location.reload();
      } else {
        alert(data.message || 'Error updating puja');
      }
    } catch (err) {
      alert('Network error');
    }
  }

  // Puja Kit: Delete
  async function deletePuja(pujaId) {
    if (!confirm('Are you sure you want to delete this entire Puja Kit? This will hide it from the catalog.')) return;
    try {
      const resp = await fetch('<?= site_url('api/v1/admin/pujas/') ?>' + pujaId, {
        method: 'DELETE'
      });
      const data = await resp.json();
      if (resp.ok && (data.success || data.status === 'success')) {
        window.location.reload();
      } else {
        alert(data.message || 'Error deleting puja');
      }
    } catch (err) {
      alert('Network error');
    }
  }

  // Suggested Add-ons: Modal & Save
  function openAddonModal(pujaId, pujaName, currentAddonIds) {
    document.getElementById('modal_puja_id').value = pujaId;
    document.getElementById('addonModalTitle').textContent = 'Suggested Add-ons for ' + pujaName;
    
    document.querySelectorAll('.addon-checkbox').forEach(cb => {
      cb.checked = currentAddonIds.includes(parseInt(cb.value));
    });

    document.getElementById('addons-modal').classList.remove('hidden');
  }

  async function saveAddonsForPuja(e) {
    e.preventDefault();
    const pujaId = document.getElementById('modal_puja_id').value;
    const checked = [];
    document.querySelectorAll('.addon-checkbox:checked').forEach(cb => {
      checked.push(parseInt(cb.value));
    });

    try {
      const resp = await fetch('<?= site_url('api/v1/admin/pujas/') ?>' + pujaId + '/addons', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ item_ids: checked })
      });
      const data = await resp.json();
      if (resp.ok && (data.success || data.status === 'success')) {
        window.location.reload();
      } else {
        alert(data.message || 'Error updating suggested add-ons');
      }
    } catch (err) {
      alert('Network error while updating suggestions');
    }
  }

  async function removeAddonItem(pujaId, itemId) {
    if (!confirm('Remove this suggested add-on item from this Puja?')) return;
    try {
      const resp = await fetch('<?= site_url('api/v1/admin/pujas/') ?>' + pujaId + '/addons/' + itemId, {
        method: 'DELETE'
      });
      const data = await resp.json();
      if (resp.ok && (data.success || data.status === 'success')) {
        window.location.reload();
      } else {
        alert(data.message || 'Error removing add-on');
      }
    } catch (err) {
      alert('Network error');
    }
  }

  async function createPuja(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const payload = Object.fromEntries(formData.entries());

    try {
      const resp = await fetch('<?= site_url('api/v1/admin/pujas') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await resp.json();
      if (resp.ok && (data.success || data.status === 'success')) {
        window.location.reload();
      } else {
        alert('Error: ' + data.message);
      }
    } catch (err) {
      alert('Failed: ' + err.message);
    }
  }

  async function addVariantPrompt(pujaId) {
    const tierNameEn = prompt('Enter Variant Name in English (e.g., Homely Puja / Special Puja):', 'Special Puja');
    if (!tierNameEn) return;
    const tierNameBn = prompt('Enter Variant Name in Bengali (যেমন: বিশেষ পূজা):', 'বিশেষ পূজা');
    const price = prompt('Enter Kit Price (₹):', '999');
    if (!price) return;

    try {
      const resp = await fetch('<?= site_url('api/v1/admin/pujas/') ?>' + pujaId + '/variants', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          tier_name_en: tierNameEn,
          tier_name_bn: tierNameBn,
          price: parseFloat(price)
        })
      });
      const data = await resp.json();
      if (resp.ok && (data.success || data.status === 'success')) {
        window.location.reload();
      } else {
        alert('Error: ' + data.message);
      }
    } catch (err) {
      alert('Failed: ' + err.message);
    }
  }
</script>

<?= $this->endSection() ?>
