<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<?php
  $totalAccounts    = count($referrals);
  $activeAccounts   = count(array_filter($referrals, fn($r) => (int)$r['is_active'] === 1));
  $totalRedemptions = array_sum(array_map(fn($r) => (int)$r['used_count'], $referrals));
  $totalSales       = array_sum(array_map(fn($r) => (float)$r['total_sales_generated'], $referrals));
  $totalEarned      = array_sum(array_map(fn($r) => (float)$r['total_commission_earned'], $referrals));
  $totalPaid        = array_sum(array_map(fn($r) => (float)($r['total_commission_paid'] ?? 0), $referrals));
  $totalPending     = max(0, $totalEarned - $totalPaid);
?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">Brahman (Purohit) Accounts &amp; Commission Payouts</h2>
    <p class="text-xs text-gray-500 mt-0.5">Create Brahman/Purohit affiliate accounts with Bank/UPI payout details, assign their referral code (e.g. UST001), and track or settle referral payouts.</p>
  </div>
  <button type="button" onclick="openReferralModal()" class="px-4 py-2.5 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1.5 transition">
    <i data-lucide="user-plus" class="w-4 h-4"></i>
    <span>Create Brahman Account</span>
  </button>
</div>

<!-- KPI Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Brahman Accounts</div>
    <div class="text-2xl font-bold text-gray-900 mt-1"><?= $activeAccounts ?> <span class="text-xs font-normal text-gray-400">/ <?= $totalAccounts ?> total</span></div>
    <div class="text-[11px] text-gray-400 mt-1">Active affiliate partners</div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Orders Referred</div>
    <div class="text-2xl font-bold text-karma-crimson mt-1"><?= $totalRedemptions ?></div>
    <div class="text-[11px] text-gray-400 mt-1">Revenue: ₹<?= number_format($totalSales, 2) ?></div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Commission Earned</div>
    <div class="text-2xl font-bold text-indigo-600 mt-1">₹<?= number_format($totalEarned, 2) ?></div>
    <div class="text-[11px] text-emerald-600 mt-1">Paid to date: ₹<?= number_format($totalPaid, 2) ?></div>
  </div>
  <div class="bg-white p-4 rounded-xl border border-karma-border shadow-xs">
    <div class="text-xs text-gray-500 uppercase font-semibold">Pending Payouts</div>
    <div class="text-2xl font-bold text-amber-600 mt-1">₹<?= number_format($totalPending, 2) ?></div>
    <div class="text-[11px] text-gray-400 mt-1">Unsettled Brahman balance</div>
  </div>
</div>

<!-- Accounts Table -->
<div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
  <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-3">
      <input type="text" id="refSearch" onkeyup="filterReferrals()" placeholder="Search Brahman name, phone, bank or code..." class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs w-72 focus:outline-hidden focus:border-karma-crimson">
      <select id="typeFilter" onchange="filterReferrals()" class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-hidden focus:border-karma-crimson">
        <option value="">All Account Types</option>
        <option value="purohit">Brahman / Purohit</option>
        <option value="partner">Partner</option>
        <option value="promo">Store Promo</option>
      </select>
    </div>
    <div class="text-xs text-gray-500" id="refCountDisplay">Showing <?= $totalAccounts ?> accounts</div>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs" id="referralsTable">
      <thead class="bg-gray-50/75 border-b border-gray-200 text-gray-600 uppercase font-semibold">
        <tr>
          <th class="py-3 px-4">Brahman / Account</th>
          <th class="py-3 px-4">Bank / UPI Payout Details</th>
          <th class="py-3 px-4">Referral Code &amp; Discount</th>
          <th class="py-3 px-4">Commission &amp; Payout</th>
          <th class="py-3 px-4">Status</th>
          <th class="py-3 px-4 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php if (empty($referrals)): ?>
          <tr>
            <td colspan="6" class="py-10 text-center text-gray-400">No Brahman accounts created yet. Click "Create Brahman Account" to add one.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($referrals as $ref): ?>
            <?php
              $isActive = (int)$ref['is_active'] === 1;
              $earned   = (float)$ref['total_commission_earned'];
              $paid     = (float)($ref['total_commission_paid'] ?? 0);
              $pending  = max(0.0, round($earned - $paid, 2));
              $typeLabel = match ($ref['owner_type'] ?? 'purohit') {
                'purohit' => 'Brahman / Purohit',
                'partner' => 'Partner',
                default   => 'Promo',
              };
            ?>
            <tr class="hover:bg-gray-50/60 transition ref-row"
                data-code="<?= esc(strtolower($ref['code'])) ?>"
                data-owner="<?= esc(strtolower($ref['owner_name'])) ?>"
                data-phone="<?= esc(strtolower($ref['owner_phone'] ?? '')) ?>"
                data-bank="<?= esc(strtolower(($ref['bank_name'] ?? '') . ' ' . ($ref['bank_account_number'] ?? ''))) ?>"
                data-type="<?= esc($ref['owner_type']) ?>">
              <td class="py-3.5 px-4">
                <div class="font-bold text-gray-900 text-sm"><?= esc($ref['owner_name']) ?></div>
                <span class="inline-block px-2 py-0.5 bg-gray-100 text-gray-600 rounded text-[10px] font-semibold mt-0.5"><?= $typeLabel ?></span>
                <?php if (!empty($ref['owner_phone'])): ?>
                  <div class="text-[11px] text-gray-600 font-mono mt-1"><?= esc($ref['owner_phone']) ?></div>
                <?php endif; ?>
                <?php if (!empty($ref['owner_email'])): ?>
                  <div class="text-[11px] text-gray-400"><?= esc($ref['owner_email']) ?></div>
                <?php endif; ?>
                <?php if (!empty($ref['owner_address'])): ?>
                  <div class="text-[10px] text-gray-400 mt-0.5"><?= esc($ref['owner_address']) ?></div>
                <?php endif; ?>
              </td>

              <td class="py-3.5 px-4">
                <?php if (!empty($ref['bank_account_number']) || !empty($ref['upi_or_bank'])): ?>
                  <?php if (!empty($ref['bank_account_holder'])): ?>
                    <div class="font-semibold text-gray-800"><?= esc($ref['bank_account_holder']) ?></div>
                  <?php endif; ?>
                  <?php if (!empty($ref['bank_account_number'])): ?>
                    <div class="text-[11px] text-gray-600"><?= esc($ref['bank_name'] ?? 'Bank') ?></div>
                    <div class="text-[11px] font-mono text-gray-700">
                      A/C: <?= esc($ref['bank_account_number']) ?>
                      <?= !empty($ref['bank_ifsc']) ? ' &bull; ' . esc($ref['bank_ifsc']) : '' ?>
                    </div>
                  <?php endif; ?>
                  <?php if (!empty($ref['upi_or_bank'])): ?>
                    <div class="text-[11px] text-indigo-600 font-mono mt-0.5">UPI: <?= esc($ref['upi_or_bank']) ?></div>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-semibold">
                    Bank details pending
                  </span>
                <?php endif; ?>
              </td>

              <td class="py-3.5 px-4">
                <span class="inline-block px-3 py-1 bg-rose-50 border border-karma-roseBorder text-karma-crimson font-mono font-bold text-sm rounded-md tracking-wider">
                  <?= esc($ref['code']) ?>
                </span>
                <div class="mt-1.5">
                  <?php if ($ref['discount_type'] === 'percentage'): ?>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                      Customer: <?= number_format((float)$ref['discount_value'], 0) ?>% OFF
                    </span>
                  <?php else: ?>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                      Customer: ₹<?= number_format((float)$ref['discount_value'], 0) ?> OFF
                    </span>
                  <?php endif; ?>
                  <div class="text-[10px] text-gray-400 mt-0.5">Min Order ₹<?= number_format((float)$ref['min_order_amount'], 0) ?></div>
                </div>
              </td>

              <td class="py-3.5 px-4">
                <div class="font-bold text-indigo-700"><?= number_format((float)$ref['commission_percent'], 1) ?>% Commission</div>
                <div class="text-[11px] text-gray-500 mt-0.5"><?= (int)$ref['used_count'] ?> orders (₹<?= number_format((float)$ref['total_sales_generated'], 0) ?> sales)</div>
                <div class="text-[11px] text-gray-700 mt-0.5">
                  Earned: <span class="font-semibold">₹<?= number_format($earned, 2) ?></span> &bull;
                  Paid: <span class="text-emerald-700 font-semibold">₹<?= number_format($paid, 2) ?></span>
                </div>
                <div class="text-[11px] font-bold mt-0.5 <?= $pending > 0 ? 'text-amber-600' : 'text-gray-400' ?>">
                  Pending Payout: ₹<?= number_format($pending, 2) ?>
                </div>
              </td>

              <td class="py-3.5 px-4">
                <button type="button" onclick="toggleReferralStatus(<?= (int)$ref['id'] ?>, <?= $isActive ? 0 : 1 ?>)"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold transition <?= $isActive ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' ?>">
                  <span class="w-1.5 h-1.5 rounded-full <?= $isActive ? 'bg-emerald-500' : 'bg-gray-400' ?>"></span>
                  <span><?= $isActive ? 'Active' : 'Paused' ?></span>
                </button>
              </td>

              <td class="py-3.5 px-4 text-right">
                <div class="flex items-center justify-end gap-1.5">
                  <?php if ($pending > 0): ?>
                    <button type="button" onclick='openPayoutModal(<?= json_encode($ref, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                            class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-[11px] font-semibold transition">
                      Pay Payout
                    </button>
                  <?php endif; ?>
                  <button type="button" onclick="viewPayoutLedger(<?= (int)$ref['id'] ?>)"
                          class="px-2 py-1 text-indigo-600 hover:bg-indigo-50 rounded transition font-medium">
                    Ledger
                  </button>
                  <button type="button" onclick='editReferral(<?= json_encode($ref, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                          class="px-2 py-1 text-gray-600 hover:text-karma-crimson hover:bg-gray-100 rounded transition font-medium">
                    Edit
                  </button>
                  <button type="button" onclick="deleteReferral(<?= (int)$ref['id'] ?>, '<?= esc($ref['owner_name']) ?>')"
                          class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition" title="Delete Account">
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

<!-- Modal 1: Create / Edit Brahman Account -->
<div id="referralModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between flex-shrink-0">
      <h3 id="refModalTitle" class="text-base font-bold text-gray-900">Create Brahman Account</h3>
      <button type="button" onclick="closeReferralModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="referralForm" onsubmit="saveReferral(event)" class="p-6 space-y-4 text-xs overflow-y-auto">
      <input type="hidden" id="ref_id">

      <!-- Section 1: Brahman Account Details -->
      <div class="space-y-3">
        <div class="font-bold text-gray-800 text-[11px] uppercase tracking-wider">1. Brahman / Purohit Account Details</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Brahman / Account Name *</label>
            <input type="text" id="ref_owner_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden" placeholder="Pandit Umesh Chakraborty">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Mobile Number *</label>
            <input type="text" id="ref_owner_phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden" placeholder="+91 98300 11223">
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Email (optional)</label>
            <input type="email" id="ref_owner_email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden" placeholder="purohit@email.com">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">City / Temple / Address</label>
            <input type="text" id="ref_owner_address" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden" placeholder="Kalighat, Kolkata">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Account Type</label>
            <select id="ref_owner_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden">
              <option value="purohit">Brahman / Purohit</option>
              <option value="partner">Partner</option>
              <option value="promo">Store Promo Code</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Section 2: Bank Account Details for Payout -->
      <div class="bg-blue-50/60 p-3.5 rounded-lg border border-blue-100 space-y-2.5">
        <div class="font-bold text-gray-800 text-[11px] uppercase tracking-wider">2. Bank Details for Commission Payout</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Account Holder Name</label>
            <input type="text" id="ref_bank_holder" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden" placeholder="Umesh Chakraborty">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Bank Name</label>
            <input type="text" id="ref_bank_name" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden" placeholder="State Bank of India">
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Account Number</label>
            <input type="text" id="ref_bank_account" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white font-mono focus:border-karma-crimson focus:outline-hidden" placeholder="123456789012">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">IFSC Code</label>
            <input type="text" id="ref_bank_ifsc" oninput="this.value=this.value.toUpperCase()" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white font-mono uppercase focus:border-karma-crimson focus:outline-hidden" placeholder="SBIN0001234">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">UPI ID (optional)</label>
            <input type="text" id="ref_upi" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden" placeholder="umesh@okicici">
          </div>
        </div>
      </div>

      <!-- Section 3: Referral Code & Payout Commission -->
      <div class="bg-gray-50 p-3.5 rounded-lg border border-gray-200 space-y-3">
        <div class="font-bold text-gray-800 text-[11px] uppercase tracking-wider">3. Assigned Affiliate Referral Code &amp; Payout Rules</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-end">
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Referral Code (6 chars for Mobile App) *</label>
            <div class="flex gap-2">
              <input type="text" id="ref_code" maxlength="20" required oninput="this.value=this.value.toUpperCase().replace(/\s+/g,'')" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white font-mono font-bold uppercase focus:border-karma-crimson focus:outline-hidden" placeholder="UST001">
              <button type="button" onclick="autoGenCode()" class="px-2.5 py-2 bg-gray-800 hover:bg-black text-white rounded-lg text-[11px] font-semibold whitespace-nowrap">Auto Code</button>
            </div>
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Brahman Payout Commission (% of Order)</label>
            <input type="number" step="0.1" min="0" max="100" id="ref_commission" value="5" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white font-semibold focus:border-karma-crimson focus:outline-hidden">
          </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Customer Discount</label>
            <select id="ref_discount_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden">
              <option value="percentage">Percentage (%)</option>
              <option value="fixed">Fixed (₹)</option>
            </select>
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Discount Value</label>
            <input type="number" step="0.01" min="0" id="ref_discount_value" required value="10" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white font-semibold focus:border-karma-crimson focus:outline-hidden">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Min Order (₹)</label>
            <input type="number" step="0.01" min="0" id="ref_min_order" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden">
          </div>
          <div>
            <label class="block font-semibold text-gray-700 mb-1">Max Discount (₹)</label>
            <input type="number" step="0.01" min="0" id="ref_max_discount" placeholder="Optional" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:border-karma-crimson focus:outline-hidden">
          </div>
        </div>
      </div>

      <div>
        <label class="flex items-center gap-2 cursor-pointer font-medium text-gray-700">
          <input type="checkbox" id="ref_active" checked class="rounded border-gray-300 text-karma-crimson focus:ring-karma-crimson">
          <span>Active Account (Customer can apply this referral code)</span>
        </label>
      </div>

      <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
        <button type="button" onclick="closeReferralModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg font-semibold shadow-xs">Save Brahman Account</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal 2: Record Payout Settlement -->
<div id="payoutModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-md w-full shadow-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <h3 class="text-base font-bold text-gray-900">Record Brahman Commission Payout</h3>
      <button type="button" onclick="closePayoutModal()" class="text-gray-400 hover:text-gray-600"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form onsubmit="submitPayout(event)" class="p-6 space-y-4 text-xs">
      <input type="hidden" id="pay_ref_id">
      <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 space-y-1">
        <div class="font-bold text-gray-900 text-sm" id="pay_owner_name">-</div>
        <div class="text-gray-600" id="pay_bank_info">-</div>
        <div class="text-amber-700 font-bold pt-1">Pending Payout: ₹<span id="pay_pending_amt">0.00</span></div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Amount to Pay (₹) *</label>
          <input type="number" step="0.01" min="1" id="pay_amount" required class="w-full px-3 py-2 border border-gray-300 rounded-lg font-bold focus:border-karma-crimson focus:outline-hidden">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Payout Method</label>
          <select id="pay_mode" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden">
            <option value="bank_transfer">Bank Transfer (NEFT/IMPS)</option>
            <option value="upi">UPI Transfer</option>
            <option value="razorpay_payout">Razorpay Payout</option>
            <option value="cash">Cash</option>
          </select>
        </div>
      </div>
      <div>
        <label class="block font-semibold text-gray-700 mb-1">UTR / Transaction Reference No.</label>
        <input type="text" id="pay_ref_no" class="w-full px-3 py-2 border border-gray-300 rounded-lg font-mono focus:border-karma-crimson focus:outline-hidden" placeholder="UTR123456789 / pout_...">
      </div>
      <div>
        <label class="block font-semibold text-gray-700 mb-1">Notes</label>
        <input type="text" id="pay_notes" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-karma-crimson focus:outline-hidden" placeholder="Monthly commission settlement">
      </div>
      <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
        <button type="button" onclick="closePayoutModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700">Cancel</button>
        <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-semibold">Confirm Payout</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal 3: Payout & Referred Orders Ledger -->
<div id="ledgerModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
  <div class="bg-white rounded-xl max-w-2xl w-full max-h-[85vh] flex flex-col shadow-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between flex-shrink-0">
      <h3 id="ledgerTitle" class="text-base font-bold text-gray-900">Brahman Payout &amp; Order Ledger</h3>
      <button type="button" onclick="document.getElementById('ledgerModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <div id="ledgerBody" class="p-6 overflow-y-auto text-xs space-y-5">Loading...</div>
  </div>
</div>

<script>
function filterReferrals() {
  const query = document.getElementById('refSearch').value.trim().toLowerCase();
  const type  = document.getElementById('typeFilter').value;
  const rows  = document.querySelectorAll('#referralsTable .ref-row');
  let visible = 0;

  rows.forEach(r => {
    const code  = r.getAttribute('data-code') || '';
    const owner = r.getAttribute('data-owner') || '';
    const phone = r.getAttribute('data-phone') || '';
    const bank  = r.getAttribute('data-bank') || '';
    const rType = r.getAttribute('data-type') || '';

    const textMatch = !query || code.includes(query) || owner.includes(query) || phone.includes(query) || bank.includes(query);
    const typeMatch = !type || rType === type;

    if (textMatch && typeMatch) {
      r.style.display = '';
      visible++;
    } else {
      r.style.display = 'none';
    }
  });

  document.getElementById('refCountDisplay').textContent = 'Showing ' + visible + ' accounts';
}

function autoGenCode() {
  const name = (document.getElementById('ref_owner_name').value || 'BRM').replace(/[^A-Za-z]/g, '').toUpperCase();
  const prefix = (name + 'BRM').slice(0, 3);
  const digits = Math.floor(100 + Math.random() * 900);
  document.getElementById('ref_code').value = prefix + digits;
}

function openReferralModal() {
  document.getElementById('refModalTitle').textContent = 'Create Brahman Account';
  document.getElementById('referralForm').reset();
  document.getElementById('ref_id').value = '';
  document.getElementById('ref_min_order').value = '0';
  document.getElementById('ref_discount_value').value = '10';
  document.getElementById('ref_commission').value = '5';
  document.getElementById('ref_active').checked = true;
  document.getElementById('referralModal').classList.remove('hidden');
}

function editReferral(ref) {
  document.getElementById('refModalTitle').textContent = 'Edit Brahman Account: ' + ref.owner_name;
  document.getElementById('ref_id').value = ref.id;
  document.getElementById('ref_code').value = ref.code || '';
  document.getElementById('ref_owner_type').value = ref.owner_type || 'purohit';
  document.getElementById('ref_owner_name').value = ref.owner_name || '';
  document.getElementById('ref_owner_phone').value = ref.owner_phone || '';
  document.getElementById('ref_owner_email').value = ref.owner_email || '';
  document.getElementById('ref_owner_address').value = ref.owner_address || '';
  document.getElementById('ref_upi').value = ref.upi_or_bank || '';
  document.getElementById('ref_bank_holder').value = ref.bank_account_holder || '';
  document.getElementById('ref_bank_name').value = ref.bank_name || '';
  document.getElementById('ref_bank_account').value = ref.bank_account_number || '';
  document.getElementById('ref_bank_ifsc').value = ref.bank_ifsc || '';
  document.getElementById('ref_discount_type').value = ref.discount_type || 'percentage';
  document.getElementById('ref_discount_value').value = ref.discount_value ?? '0';
  document.getElementById('ref_min_order').value = ref.min_order_amount ?? '0';
  document.getElementById('ref_max_discount').value = ref.max_discount_amount ?? '';
  document.getElementById('ref_commission').value = ref.commission_percent ?? '0';
  document.getElementById('ref_active').checked = parseInt(ref.is_active, 10) === 1;
  document.getElementById('referralModal').classList.remove('hidden');
}

function closeReferralModal() {
  document.getElementById('referralModal').classList.add('hidden');
}

async function saveReferral(e) {
  e.preventDefault();
  const id = document.getElementById('ref_id').value;
  const maxDisc = document.getElementById('ref_max_discount').value;

  const payload = {
    code: document.getElementById('ref_code').value.trim().toUpperCase(),
    owner_type: document.getElementById('ref_owner_type').value,
    owner_name: document.getElementById('ref_owner_name').value.trim(),
    owner_phone: document.getElementById('ref_owner_phone').value.trim(),
    owner_email: document.getElementById('ref_owner_email').value.trim(),
    owner_address: document.getElementById('ref_owner_address').value.trim(),
    upi_or_bank: document.getElementById('ref_upi').value.trim(),
    bank_account_holder: document.getElementById('ref_bank_holder').value.trim(),
    bank_name: document.getElementById('ref_bank_name').value.trim(),
    bank_account_number: document.getElementById('ref_bank_account').value.trim(),
    bank_ifsc: document.getElementById('ref_bank_ifsc').value.trim().toUpperCase(),
    discount_type: document.getElementById('ref_discount_type').value,
    discount_value: parseFloat(document.getElementById('ref_discount_value').value) || 0,
    min_order_amount: parseFloat(document.getElementById('ref_min_order').value) || 0,
    max_discount_amount: maxDisc !== '' ? parseFloat(maxDisc) : null,
    commission_percent: parseFloat(document.getElementById('ref_commission').value) || 0,
    is_active: document.getElementById('ref_active').checked ? 1 : 0
  };

  const url = id
    ? '<?= site_url('api/v1/admin/referrals') ?>/' + id
    : '<?= site_url('api/v1/admin/referrals') ?>';
  const method = id ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method: method,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (res.ok && data.success) {
      location.reload();
    } else {
      alert(data.message || 'Error saving Brahman account');
    }
  } catch (err) {
    alert('Network error while saving Brahman account');
  }
}

function openPayoutModal(ref) {
  const earned = parseFloat(ref.total_commission_earned || 0);
  const paid   = parseFloat(ref.total_commission_paid || 0);
  const pending = Math.max(0, earned - paid).toFixed(2);
  document.getElementById('pay_ref_id').value = ref.id;
  document.getElementById('pay_owner_name').textContent = ref.owner_name + ' (' + ref.code + ')';
  const bankLine = [ref.bank_account_holder, ref.bank_name, ref.bank_account_number ? 'A/C ' + ref.bank_account_number : '', ref.bank_ifsc, ref.upi_or_bank ? 'UPI: ' + ref.upi_or_bank : ''].filter(Boolean).join(' • ');
  document.getElementById('pay_bank_info').textContent = bankLine || 'No bank details saved yet';
  document.getElementById('pay_pending_amt').textContent = pending;
  document.getElementById('pay_amount').value = pending;
  document.getElementById('pay_ref_no').value = '';
  document.getElementById('pay_notes').value = '';
  document.getElementById('payoutModal').classList.remove('hidden');
}

function closePayoutModal() {
  document.getElementById('payoutModal').classList.add('hidden');
}

async function submitPayout(e) {
  e.preventDefault();
  const id = document.getElementById('pay_ref_id').value;
  const payload = {
    amount: parseFloat(document.getElementById('pay_amount').value) || 0,
    payout_mode: document.getElementById('pay_mode').value,
    reference_no: document.getElementById('pay_ref_no').value.trim(),
    notes: document.getElementById('pay_notes').value.trim()
  };

  try {
    const res = await fetch('<?= site_url('api/v1/admin/referrals') ?>/' + id + '/payout', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (res.ok && data.success) {
      location.reload();
    } else {
      alert(data.message || 'Error recording payout');
    }
  } catch (err) {
    alert('Network error recording payout');
  }
}

async function viewPayoutLedger(id) {
  const modal = document.getElementById('ledgerModal');
  const body = document.getElementById('ledgerBody');
  modal.classList.remove('hidden');
  body.innerHTML = 'Loading ledger...';
  try {
    const res = await fetch('<?= site_url('api/v1/admin/referrals') ?>/' + id + '/payouts');
    const data = await res.json();
    if (!res.ok || !data.success) {
      body.innerHTML = '<div class="text-red-600">' + (data.message || 'Failed to load') + '</div>';
      return;
    }
    const acc = data.data.account;
    const payouts = data.data.payouts || [];
    const orders = data.data.orders || [];
    document.getElementById('ledgerTitle').textContent = acc.owner_name + ' (' + acc.code + ') — Ledger';

    let html = '<div><h4 class="font-bold text-gray-800 mb-2">Payout Settlements (' + payouts.length + ')</h4>';
    if (payouts.length === 0) {
      html += '<p class="text-gray-400">No payouts settled yet.</p>';
    } else {
      html += '<table class="w-full text-left border border-gray-200 rounded"><thead class="bg-gray-50"><tr><th class="p-2">Date</th><th class="p-2">Amount</th><th class="p-2">Mode</th><th class="p-2">Reference</th></tr></thead><tbody>';
      payouts.forEach(p => {
        html += `<tr class="border-t border-gray-100"><td class="p-2">${p.paid_at}</td><td class="p-2 font-bold text-emerald-700">₹${parseFloat(p.amount).toFixed(2)}</td><td class="p-2">${p.payout_mode}</td><td class="p-2 font-mono">${p.reference_no || '-'}</td></tr>`;
      });
      html += '</tbody></table>';
    }
    html += '</div><div><h4 class="font-bold text-gray-800 mb-2">Referred Orders (' + orders.length + ')</h4>';
    if (orders.length === 0) {
      html += '<p class="text-gray-400">No customer orders using this code yet.</p>';
    } else {
      html += '<table class="w-full text-left border border-gray-200 rounded"><thead class="bg-gray-50"><tr><th class="p-2">Order</th><th class="p-2">Customer</th><th class="p-2">Total</th><th class="p-2">Commission</th></tr></thead><tbody>';
      orders.forEach(o => {
        html += `<tr class="border-t border-gray-100"><td class="p-2 font-mono font-bold">${o.order_number}</td><td class="p-2">${o.customer_name}</td><td class="p-2">₹${parseFloat(o.grand_total).toFixed(2)}</td><td class="p-2 font-bold text-indigo-700">₹${parseFloat(o.referral_commission_amount || 0).toFixed(2)}</td></tr>`;
      });
      html += '</tbody></table>';
    }
    html += '</div>';
    body.innerHTML = html;
  } catch (err) {
    body.innerHTML = '<div class="text-red-600">Network error loading ledger</div>';
  }
}

async function toggleReferralStatus(id, nextState) {
  try {
    const res = await fetch('<?= site_url('api/v1/admin/referrals') ?>/' + id, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ is_active: nextState })
    });
    const data = await res.json();
    if (res.ok && data.success) {
      location.reload();
    } else {
      alert(data.message || 'Could not update status');
    }
  } catch (err) {
    alert('Network error updating status');
  }
}

async function deleteReferral(id, name) {
  if (!confirm('Delete Brahman account "' + name + '"?')) return;
  try {
    const res = await fetch('<?= site_url('api/v1/admin/referrals') ?>/' + id, { method: 'DELETE' });
    const data = await res.json();
    if (res.ok && data.success) {
      location.reload();
    } else {
      alert(data.message || 'Failed to delete');
    }
  } catch (err) {
    alert('Network error deleting account');
  }
}
</script>

<?= $this->endSection() ?>
