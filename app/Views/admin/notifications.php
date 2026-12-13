<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div>
    <h2 class="text-xl font-bold text-gray-900">App Notifications &amp; Announcements</h2>
    <p class="text-xs text-gray-500 mt-0.5">Broadcast festival alerts, referral offers, and Puja updates directly to the Notification tab in the Karma mobile app.</p>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Create Notification -->
  <div class="lg:col-span-1">
    <div class="bg-white rounded-xl border border-karma-border p-5 shadow-xs">
      <h3 class="font-bold text-sm text-gray-900 mb-4 flex items-center gap-2">
        <i data-lucide="bell-ring" class="w-4 h-4 text-karma-crimson"></i>
        <span>Send App Announcement</span>
      </h3>

      <form id="notifForm" onsubmit="sendNotification(event)" class="space-y-3 text-xs">
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Title (English) *</label>
          <input type="text" id="nt_title_en" required class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="e.g. Kojagari Laxmi Puja Special">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Title (Bengali বাংলা) *</label>
          <input type="text" id="nt_title_bn" required class="w-full px-3 py-2 border border-gray-300 rounded-lg bn-font" placeholder="যেমন: কোজাগরী লক্ষ্মী পূজার বিশেষ কিট">
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Message (English) *</label>
          <textarea id="nt_msg_en" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Message (Bengali বাংলা) *</label>
          <textarea id="nt_msg_bn" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-lg bn-font"></textarea>
        </div>
        <div>
          <label class="block font-semibold text-gray-700 mb-1">Type</label>
          <select id="nt_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="announcement">Announcement</option>
            <option value="promo">Referral / Discount Promo</option>
            <option value="festival">Festival Alert</option>
          </select>
        </div>
        <button type="submit" class="w-full py-2.5 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg font-semibold shadow-xs transition">
          Broadcast Notification
        </button>
      </form>
    </div>
  </div>

  <!-- Notifications History -->
  <div class="lg:col-span-2">
    <div class="bg-white rounded-xl border border-karma-border shadow-xs overflow-hidden">
      <div class="p-4 border-b border-gray-100 font-semibold text-sm text-gray-900">
        Sent Broadcasts (<?= count($notifications) ?>)
      </div>
      <div class="divide-y divide-gray-100">
        <?php if (empty($notifications)): ?>
          <div class="p-10 text-center text-xs text-gray-400">No notifications sent yet.</div>
        <?php else: ?>
          <?php foreach ($notifications as $n): ?>
            <div class="p-4 flex items-start justify-between gap-4 hover:bg-gray-50/50">
              <div class="space-y-1 text-xs">
                <div class="flex items-center gap-2">
                  <span class="px-2 py-0.5 rounded bg-rose-50 text-karma-crimson font-bold uppercase text-[10px]"><?= esc($n['notification_type']) ?></span>
                  <span class="font-bold text-gray-900 text-sm"><?= esc($n['title_en']) ?></span>
                  <span class="text-karma-crimson bn-font font-medium">(<?= esc($n['title_bn']) ?>)</span>
                </div>
                <div class="text-gray-600"><?= esc($n['message_en']) ?></div>
                <div class="text-gray-500 bn-font"><?= esc($n['message_bn']) ?></div>
                <div class="text-[10px] text-gray-400 font-mono">Sent: <?= date('d M Y, h:i A', strtotime($n['sent_at'])) ?></div>
              </div>
              <button type="button" onclick="deleteNotif(<?= (int)$n['id'] ?>)" class="p-1.5 text-gray-400 hover:text-red-600 rounded transition">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
              </button>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
async function sendNotification(e) {
  e.preventDefault();
  const payload = {
    title_en: document.getElementById('nt_title_en').value.trim(),
    title_bn: document.getElementById('nt_title_bn').value.trim(),
    message_en: document.getElementById('nt_msg_en').value.trim(),
    message_bn: document.getElementById('nt_msg_bn').value.trim(),
    notification_type: document.getElementById('nt_type').value,
  };
  const res = await fetch('<?= site_url('api/v1/admin/notifications') ?>', {
    method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload)
  });
  const data = await res.json();
  if (res.ok && data.success) location.reload();
  else alert(data.message || 'Error sending notification');
}

async function deleteNotif(id) {
  if (!confirm('Delete this notification?')) return;
  const res = await fetch('<?= site_url('api/v1/admin/notifications') ?>/' + id, { method: 'DELETE' });
  const data = await res.json();
  if (res.ok && data.success) location.reload();
  else alert(data.message || 'Error deleting notification');
}
</script>

<?= $this->endSection() ?>
