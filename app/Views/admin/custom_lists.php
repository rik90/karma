<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<?php
  $statusLabels = [
    'submitted' => ['label' => 'New Enquiry', 'badge' => 'bg-amber-100 text-amber-800'],
    'reviewing' => ['label' => 'In Review', 'badge' => 'bg-indigo-100 text-indigo-800'],
    'quoted'    => ['label' => 'Contacted & Quoted', 'badge' => 'bg-blue-100 text-blue-800'],
    'approved'  => ['label' => 'Customer Confirmed', 'badge' => 'bg-emerald-100 text-emerald-800'],
    'rejected'  => ['label' => 'Closed / Cancelled', 'badge' => 'bg-gray-200 text-gray-700'],
  ];
?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Custom Dashakarma Enquiries</h2>
    <p class="text-xs text-gray-500 mt-0.5">Separate enquiry desk for customer-uploaded Dashakarma photos &amp; PDFs. Review items, check stock &amp; pricing, and contact the customer directly.</p>
  </div>
  <!-- Status Filters -->
  <div class="flex flex-wrap items-center gap-1.5 bg-white p-1 rounded-lg border border-karma-border text-xs font-medium">
    <a href="<?= site_url('admin/custom-lists') ?>" class="px-3 py-1.5 rounded-md transition <?= empty($currentStatus) ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">All</a>
    <a href="<?= site_url('admin/custom-lists?status=submitted') ?>" class="px-3 py-1.5 rounded-md transition <?= $currentStatus === 'submitted' ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">New Enquiry</a>
    <a href="<?= site_url('admin/custom-lists?status=reviewing') ?>" class="px-3 py-1.5 rounded-md transition <?= $currentStatus === 'reviewing' ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">In Review</a>
    <a href="<?= site_url('admin/custom-lists?status=quoted') ?>" class="px-3 py-1.5 rounded-md transition <?= $currentStatus === 'quoted' ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">Contacted &amp; Quoted</a>
    <a href="<?= site_url('admin/custom-lists?status=approved') ?>" class="px-3 py-1.5 rounded-md transition <?= $currentStatus === 'approved' ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">Confirmed</a>
    <a href="<?= site_url('admin/custom-lists?status=rejected') ?>" class="px-3 py-1.5 rounded-md transition <?= $currentStatus === 'rejected' ? 'bg-karma-crimson text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' ?>">Closed</a>
  </div>
</div>

<?php if (empty($lists)): ?>
  <div class="bg-white rounded-xl border border-karma-border p-12 text-center">
    <div class="w-16 h-16 rounded-full bg-gray-50 text-gray-400 flex items-center justify-center mx-auto mb-3">
      <i data-lucide="phone-call" class="w-8 h-8"></i>
    </div>
    <div class="text-sm font-semibold text-gray-700">No Custom Enquiries Found</div>
    <div class="text-xs text-gray-400 mt-1">When customers upload handwritten Dashakarma photos or PDFs in the app, they will appear here separately from Orders.</div>
  </div>
<?php else: ?>
  <div class="space-y-6">
    <?php foreach ($lists as $list): ?>
      <?php
        $meta = $statusLabels[$list['status']] ?? ['label' => ucwords(str_replace('_', ' ', $list['status'])), 'badge' => 'bg-gray-100 text-gray-800'];
        $cleanDigits = preg_replace('/\D+/', '', (string)$list['customer_phone']);
        if (strlen($cleanDigits) === 10) {
            $cleanDigits = '91' . $cleanDigits;
        }
        $pinInfo = $list['pincode_info'] ?? null;
        $defaultDeliveryFee = $list['quote_delivery_fee'] !== null
            ? (float)$list['quote_delivery_fee']
            : ($pinInfo ? (float)$pinInfo['delivery_charge'] : 0.00);
      ?>
      <div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
        <!-- Enquiry Header -->
        <div class="p-5 border-b border-gray-100 bg-gray-50/60 flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-wrap items-center gap-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider <?= $meta['badge'] ?>">
              <?= esc($meta['label']) ?>
            </span>
            <div class="font-bold text-gray-900 text-base">Enquiry #ENQ-<?= $list['id'] ?> — <?= esc($list['customer_name']) ?></div>
            <?php if (!empty($list['purpose'])): ?>
              <span class="px-2.5 py-0.5 bg-rose-50 border border-karma-roseBorder text-karma-crimson rounded text-xs font-semibold">
                Purpose: <?= esc($list['purpose']) ?>
              </span>
            <?php endif; ?>
            <span class="text-xs text-gray-400">|</span>
            <div class="text-xs text-gray-700 font-mono font-semibold"><?= esc($list['customer_phone']) ?></div>
            <span class="text-xs text-gray-400">|</span>
            <div class="text-xs text-gray-600">
              Pincode: <strong><?= esc($list['delivery_pincode']) ?></strong>
              <?php if ($pinInfo): ?>
                <span class="text-emerald-700 font-medium">(<?= esc($pinInfo['area_name_en']) ?> • Delivery ₹<?= number_format((float)$pinInfo['delivery_charge'], 0) ?>)</span>
              <?php else: ?>
                <span class="text-amber-600">(Pincode not in serviceable table)</span>
              <?php endif; ?>
            </div>
            <?php if (!empty($list['preferred_delivery_date'])): ?>
              <span class="text-xs text-gray-400">|</span>
              <div class="text-xs text-indigo-600 font-medium">Needed by: <?= date('d M Y', strtotime($list['preferred_delivery_date'])) ?></div>
            <?php endif; ?>
          </div>

          <!-- Executive Contact & Status Controls -->
          <div class="flex flex-wrap items-center gap-2">
            <a href="tel:<?= esc($list['customer_phone']) ?>" class="px-3 py-1.5 bg-gray-900 hover:bg-black text-white rounded-lg text-xs font-semibold flex items-center gap-1.5 transition">
              <i data-lucide="phone" class="w-3.5 h-3.5"></i>
              <span>Call Customer</span>
            </a>
            <a href="https://wa.me/<?= esc($cleanDigits) ?>" target="_blank" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold flex items-center gap-1.5 transition">
              <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
              <span>WhatsApp</span>
            </a>
            <select onchange="quickUpdateEnquiryStatus(<?= (int)$list['id'] ?>, this.value)" class="px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs font-medium bg-white focus:outline-hidden focus:border-karma-crimson">
              <option value="submitted" <?= $list['status'] === 'submitted' ? 'selected' : '' ?>>Status: New Enquiry</option>
              <option value="reviewing" <?= $list['status'] === 'reviewing' ? 'selected' : '' ?>>Status: In Review</option>
              <option value="quoted" <?= $list['status'] === 'quoted' ? 'selected' : '' ?>>Status: Contacted &amp; Quoted</option>
              <option value="approved" <?= $list['status'] === 'approved' ? 'selected' : '' ?>>Status: Customer Confirmed</option>
              <option value="rejected" <?= $list['status'] === 'rejected' ? 'selected' : '' ?>>Status: Closed / Cancelled</option>
            </select>
            <button type="button" onclick="deleteEnquiry(<?= (int)$list['id'] ?>)" class="p-1.5 text-gray-400 hover:text-red-600 rounded transition" title="Delete Enquiry">
              <i data-lucide="trash-2" class="w-4 h-4"></i>
            </button>
          </div>
        </div>

        <?php if (!empty($list['customer_notes'])): ?>
          <div class="px-5 py-2.5 bg-amber-50/70 border-b border-amber-100 text-xs text-amber-900 flex items-start gap-2">
            <i data-lucide="info" class="w-3.5 h-3.5 flex-shrink-0 mt-0.5 text-amber-600"></i>
            <div><strong>Customer Note:</strong> <?= esc($list['customer_notes']) ?></div>
          </div>
        <?php endif; ?>

        <!-- Split View: Uploaded Photos/PDFs (Left) & Executive Availability / Pricing Worksheet (Right) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-gray-100">

          <!-- Attachments Gallery (5 cols) -->
          <div class="lg:col-span-5 p-5 bg-gray-50/30">
            <div class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 flex items-center justify-between">
              <span>Uploaded Dashakarma Photos / PDFs (<?= count($list['attachments']) ?>)</span>
              <span class="text-[11px] text-gray-400 font-normal"><?= date('d M Y, h:i A', strtotime($list['created_at'])) ?></span>
            </div>

            <?php if (empty($list['attachments'])): ?>
              <div class="text-xs text-gray-400 py-6 text-center">No image attachments found</div>
            <?php else: ?>
              <div class="grid grid-cols-2 gap-3">
                <?php foreach ($list['attachments'] as $att): ?>
                  <div class="group relative rounded-lg overflow-hidden border border-gray-200 bg-white shadow-xs">
                    <?php if (str_contains((string)$att['file_mime_type'], 'pdf')): ?>
                      <div class="h-36 flex flex-col items-center justify-center bg-red-50 text-red-600 p-3 text-center">
                        <i data-lucide="file-text" class="w-10 h-10 mb-2"></i>
                        <span class="text-xs font-medium truncate w-full"><?= esc($att['original_filename']) ?></span>
                      </div>
                    <?php else: ?>
                      <img src="<?= esc($att['file_url']) ?>" alt="List upload" class="w-full h-36 object-cover group-hover:scale-105 transition duration-200">
                    <?php endif; ?>

                    <div class="p-2 border-t border-gray-100 flex items-center justify-between text-[11px] bg-white">
                      <span class="text-gray-500 truncate"><?= esc($att['original_filename']) ?></span>
                      <a href="<?= esc($att['file_url']) ?>" target="_blank" class="text-karma-crimson hover:underline font-semibold flex items-center gap-1">
                        <span>View</span>
                        <i data-lucide="external-link" class="w-3 h-3"></i>
                      </a>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Executive Availability & Price Call Worksheet (7 cols) -->
          <div class="lg:col-span-7 p-5">
            <div class="flex items-center justify-between mb-3">
              <div class="text-xs font-bold uppercase tracking-wider text-gray-700 flex items-center gap-1.5">
                <i data-lucide="clipboard-list" class="w-4 h-4 text-karma-crimson"></i>
                <span>Availability &amp; Price Worksheet (For Customer Call)</span>
              </div>
              <?php if (!empty($list['quote_total'])): ?>
                <div class="text-sm font-bold text-gray-900">
                  Quoted Total: <span class="text-karma-crimson">₹<?= number_format((float)$list['quote_total'], 2) ?></span>
                </div>
              <?php endif; ?>
            </div>

            <form onsubmit="submitQuote(event, <?= (int)$list['id'] ?>)" id="quote-form-<?= (int)$list['id'] ?>" class="space-y-3">
              <div class="border border-gray-200 rounded-lg overflow-hidden">
                <table class="w-full text-left text-xs" id="items-table-<?= (int)$list['id'] ?>">
                  <thead class="bg-gray-100 text-gray-600 font-semibold border-b border-gray-200">
                    <tr>
                      <th class="p-2.5">Item Name (EN &amp; BN)</th>
                      <th class="p-2.5 w-28">Availability</th>
                      <th class="p-2.5 w-24">Qty &amp; Unit</th>
                      <th class="p-2.5 w-24">Price (₹)</th>
                      <th class="p-2.5 w-24">Total (₹)</th>
                      <th class="p-2.5 w-10 text-center"></th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100" id="items-tbody-<?= (int)$list['id'] ?>">
                    <?php if (!empty($list['quote_items'])): ?>
                      <?php foreach ($list['quote_items'] as $qi): ?>
                        <?php $avail = $qi['availability_status'] ?? 'available'; ?>
                        <tr class="quote-row">
                          <td class="p-2">
                            <input type="text" name="item_name_en[]" value="<?= esc($qi['item_name_en']) ?>" required placeholder="English Name" class="w-full border border-gray-200 rounded p-1 text-xs mb-1">
                            <input type="text" name="item_name_bn[]" value="<?= esc($qi['item_name_bn']) ?>" placeholder="বাংলা নাম" class="w-full border border-gray-200 rounded p-1 text-xs bn-font">
                          </td>
                          <td class="p-2">
                            <select name="availability_status[]" onchange="calcRow(this)" class="w-full border border-gray-200 rounded p-1 text-xs avail-select">
                              <option value="available" <?= $avail === 'available' ? 'selected' : '' ?>>Available</option>
                              <option value="substitute" <?= $avail === 'substitute' ? 'selected' : '' ?>>Substitute</option>
                              <option value="out_of_stock" <?= $avail === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                            </select>
                          </td>
                          <td class="p-2">
                            <input type="number" step="0.1" name="quantity[]" value="<?= esc($qi['quantity']) ?>" oninput="calcRow(this)" class="w-full border border-gray-200 rounded p-1 text-xs qty-input mb-1">
                            <input type="text" name="unit_label_en[]" value="<?= esc($qi['unit_label_en'] ?? 'pack') ?>" class="w-full border border-gray-200 rounded p-1 text-xs">
                          </td>
                          <td class="p-2">
                            <input type="number" step="1" name="unit_price[]" value="<?= esc($qi['unit_price']) ?>" oninput="calcRow(this)" class="w-full border border-gray-200 rounded p-1 text-xs price-input">
                          </td>
                          <td class="p-2 font-bold text-gray-800 row-total">
                            ₹<?= $avail === 'out_of_stock' ? '0.00' : number_format((float)$qi['total_price'], 2) ?>
                          </td>
                          <td class="p-2 text-center">
                            <button type="button" onclick="removeRow(this)" class="text-red-500 hover:text-red-700">
                              <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </button>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr class="quote-row">
                        <td class="p-2">
                          <input type="text" name="item_name_en[]" value="Standard Dashakarma Package" required placeholder="English Name" class="w-full border border-gray-200 rounded p-1 text-xs mb-1">
                          <input type="text" name="item_name_bn[]" value="স্ট্যান্ডার্ড দশকর্মা সামগ্রী" placeholder="বাংলা নাম" class="w-full border border-gray-200 rounded p-1 text-xs bn-font">
                        </td>
                        <td class="p-2">
                          <select name="availability_status[]" onchange="calcRow(this)" class="w-full border border-gray-200 rounded p-1 text-xs avail-select">
                            <option value="available" selected>Available</option>
                            <option value="substitute">Substitute</option>
                            <option value="out_of_stock">Out of Stock</option>
                          </select>
                        </td>
                        <td class="p-2">
                          <input type="number" step="1" name="quantity[]" value="1" oninput="calcRow(this)" class="w-full border border-gray-200 rounded p-1 text-xs qty-input mb-1">
                          <input type="text" name="unit_label_en[]" value="kit" class="w-full border border-gray-200 rounded p-1 text-xs">
                        </td>
                        <td class="p-2">
                          <input type="number" step="1" name="unit_price[]" value="850" oninput="calcRow(this)" class="w-full border border-gray-200 rounded p-1 text-xs price-input">
                        </td>
                        <td class="p-2 font-bold text-gray-800 row-total">
                          ₹850.00
                        </td>
                        <td class="p-2 text-center">
                          <button type="button" onclick="removeRow(this)" class="text-red-500 hover:text-red-700">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                          </button>
                        </td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>

              <!-- Add Row & Delivery Charge Controls -->
              <div class="flex flex-wrap items-center justify-between gap-2 text-xs pt-1">
                <button type="button" onclick="addRow(<?= (int)$list['id'] ?>)" class="text-karma-crimson hover:text-karma-darkRed font-semibold flex items-center gap-1">
                  <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                  <span>Add Item Line</span>
                </button>
                <div class="flex items-center gap-2">
                  <span class="text-gray-500">Pincode Delivery Fee (₹):</span>
                  <input type="number" step="0.01" name="delivery_fee" id="delivery-fee-<?= (int)$list['id'] ?>" value="<?= number_format($defaultDeliveryFee, 2, '.', '') ?>" oninput="calcGrandTotal(<?= (int)$list['id'] ?>)" class="w-24 border border-gray-200 rounded p-1 text-xs text-right font-medium">
                </div>
              </div>

              <!-- Executive Call Notes & Next Status -->
              <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="md:col-span-2">
                  <textarea name="admin_notes" rows="2" placeholder="Executive call notes (e.g., Called customer on 98300..., 24 items available, 1 item substituted, customer agreed to ₹900)..." class="w-full border border-gray-200 rounded p-2 text-xs text-gray-700 focus:outline-none focus:border-karma-crimson"><?= esc($list['admin_notes'] ?? '') ?></textarea>
                </div>
                <div>
                  <label class="block text-[11px] font-semibold text-gray-500 mb-1">Save Status As</label>
                  <select name="next_status" class="w-full border border-gray-200 rounded p-2 text-xs bg-white">
                    <option value="reviewing" <?= $list['status'] === 'reviewing' ? 'selected' : '' ?>>In Review</option>
                    <option value="quoted" <?= in_array($list['status'], ['submitted', 'quoted'], true) ? 'selected' : '' ?>>Contacted &amp; Quoted</option>
                    <option value="approved" <?= $list['status'] === 'approved' ? 'selected' : '' ?>>Customer Confirmed</option>
                    <option value="rejected" <?= $list['status'] === 'rejected' ? 'selected' : '' ?>>Closed / Cancelled</option>
                  </select>
                </div>
              </div>

              <!-- Action Submit -->
              <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100">
                <div class="text-xs text-gray-500">
                  Estimated Total: <strong class="text-sm text-gray-900" id="grand-total-display-<?= (int)$list['id'] ?>">₹<?= number_format((float)($list['quote_total'] ?? (850.00 + $defaultDeliveryFee)), 2) ?></strong>
                </div>
                <button type="submit" class="px-4 py-2 bg-karma-dark hover:bg-black text-white text-xs font-semibold rounded-lg shadow-sm transition flex items-center gap-1.5">
                  <i data-lucide="save" class="w-3.5 h-3.5 text-karma-crimson"></i>
                  <span>Save Availability &amp; Call Summary</span>
                </button>
              </div>
            </form>
          </div>

        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<script>
  function calcRow(el) {
    const row = el.closest('tr');
    const avail = row.querySelector('.avail-select').value;
    const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
    const price = parseFloat(row.querySelector('.price-input').value) || 0;
    const total = avail === 'out_of_stock' ? 0 : (qty * price);
    row.querySelector('.row-total').innerText = '₹' + total.toFixed(2);
    const table = row.closest('table');
    const listId = table.id.replace('items-table-', '');
    calcGrandTotal(listId);
  }

  function calcGrandTotal(listId) {
    const tbody = document.getElementById('items-tbody-' + listId);
    let subtotal = 0;
    tbody.querySelectorAll('.quote-row').forEach(row => {
      const avail = row.querySelector('.avail-select').value;
      const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
      const price = parseFloat(row.querySelector('.price-input').value) || 0;
      if (avail !== 'out_of_stock') {
        subtotal += (qty * price);
      }
    });
    const fee = parseFloat(document.getElementById('delivery-fee-' + listId).value) || 0;
    const grand = subtotal + fee;
    document.getElementById('grand-total-display-' + listId).innerText = '₹' + grand.toFixed(2);
  }

  function removeRow(btn) {
    const row = btn.closest('tr');
    const tbody = row.closest('tbody');
    const listId = tbody.id.replace('items-tbody-', '');
    if (tbody.querySelectorAll('tr').length > 1) {
      row.remove();
      calcGrandTotal(listId);
    } else {
      alert('At least one item line must remain in the worksheet.');
    }
  }

  function addRow(listId) {
    const tbody = document.getElementById('items-tbody-' + listId);
    const tr = document.createElement('tr');
    tr.className = 'quote-row';
    tr.innerHTML = `
      <td class="p-2">
        <input type="text" name="item_name_en[]" value="" required placeholder="English Name" class="w-full border border-gray-200 rounded p-1 text-xs mb-1">
        <input type="text" name="item_name_bn[]" value="" placeholder="বাংলা নাম" class="w-full border border-gray-200 rounded p-1 text-xs bn-font">
      </td>
      <td class="p-2">
        <select name="availability_status[]" onchange="calcRow(this)" class="w-full border border-gray-200 rounded p-1 text-xs avail-select">
          <option value="available" selected>Available</option>
          <option value="substitute">Substitute</option>
          <option value="out_of_stock">Out of Stock</option>
        </select>
      </td>
      <td class="p-2">
        <input type="number" step="0.1" name="quantity[]" value="1" oninput="calcRow(this)" class="w-full border border-gray-200 rounded p-1 text-xs qty-input mb-1">
        <input type="text" name="unit_label_en[]" value="pack" class="w-full border border-gray-200 rounded p-1 text-xs">
      </td>
      <td class="p-2">
        <input type="number" step="1" name="unit_price[]" value="50" oninput="calcRow(this)" class="w-full border border-gray-200 rounded p-1 text-xs price-input">
      </td>
      <td class="p-2 font-bold text-gray-800 row-total">
        ₹50.00
      </td>
      <td class="p-2 text-center">
        <button type="button" onclick="removeRow(this)" class="text-red-500 hover:text-red-700">
          <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
        </button>
      </td>
    `;
    tbody.appendChild(tr);
    lucide.createIcons();
    calcGrandTotal(listId);
  }

  async function submitQuote(event, listId) {
    event.preventDefault();
    const form = document.getElementById('quote-form-' + listId);
    const rows = form.querySelectorAll('.quote-row');
    const items = [];

    rows.forEach(r => {
      items.push({
        item_name_en: r.querySelector('input[name="item_name_en[]"]').value,
        item_name_bn: r.querySelector('input[name="item_name_bn[]"]').value,
        availability_status: r.querySelector('.avail-select').value,
        quantity: parseFloat(r.querySelector('.qty-input').value) || 1,
        unit_label_en: r.querySelector('input[name="unit_label_en[]"]').value,
        unit_price: parseFloat(r.querySelector('.price-input').value) || 0,
      });
    });

    const fee = parseFloat(document.getElementById('delivery-fee-' + listId).value) || 0;
    const notes = form.querySelector('textarea[name="admin_notes"]').value;
    const nextStatus = form.querySelector('select[name="next_status"]').value;

    try {
      const resp = await fetch('<?= site_url('api/v1/admin/custom-lists/') ?>' + listId + '/quote', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ items, delivery_fee: fee, admin_notes: notes, status: nextStatus })
      });
      const data = await resp.json();
      if (resp.ok && data.success) {
        window.location.reload();
      } else {
        alert('Error: ' + (data.message || 'Unable to save'));
      }
    } catch (err) {
      alert('Failed to save enquiry summary: ' + err.message);
    }
  }

  async function quickUpdateEnquiryStatus(listId, status) {
    try {
      const resp = await fetch('<?= site_url('api/v1/admin/custom-lists/') ?>' + listId + '/status', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ status })
      });
      const data = await resp.json();
      if (resp.ok && data.success) {
        window.location.reload();
      } else {
        alert('Error: ' + (data.message || 'Unable to update status'));
      }
    } catch (err) {
      alert('Failed to update status: ' + err.message);
    }
  }

  async function deleteEnquiry(listId) {
    if (!confirm('Remove Custom Enquiry #ENQ-' + listId + '?')) return;
    try {
      const resp = await fetch('<?= site_url('api/v1/admin/custom-lists/') ?>' + listId, {
        method: 'DELETE'
      });
      const data = await resp.json();
      if (resp.ok && data.success) {
        window.location.reload();
      } else {
        alert('Error: ' + (data.message || 'Unable to delete enquiry'));
      }
    } catch (err) {
      alert('Failed to delete enquiry: ' + err.message);
    }
  }
</script>

<?= $this->endSection() ?>
