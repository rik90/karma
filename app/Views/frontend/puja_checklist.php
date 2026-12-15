<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($puja['name_en']) ?> — Samagri Checklist | Karma (কর্মা)</title>
  <link rel="icon" type="image/png" href="<?= base_url('favicon.png') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: 'Inter', 'Noto Sans Bengali', sans-serif; }
    .bn-font { font-family: 'Noto Sans Bengali', sans-serif; }
    @media print { .no-print { display: none !important; } body { background: #fff !important; } }
  </style>
</head>
<body class="bg-gray-50 text-gray-900 p-4 md:p-8 text-xs">
  <div class="max-w-3xl mx-auto mb-4 flex items-center justify-between no-print">
    <a href="<?= site_url('/') ?>" class="text-gray-600 hover:text-gray-900 font-medium">&larr; Back to Karma</a>
    <button onclick="window.print()" class="px-4 py-2 bg-[#D61F3C] hover:bg-[#B81832] text-white font-semibold rounded-lg shadow-xs">
      Print / Save as PDF
    </button>
  </div>

  <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-gray-200 p-8 shadow-sm">
    <div class="flex items-center justify-between border-b border-gray-200 pb-5 mb-6">
      <div class="flex items-center gap-3">
        <img src="<?= base_url('images/karma-logo.png') ?>" alt="Karma কর্মা" class="w-12 h-12 rounded-full object-contain">
        <div>
          <h1 class="text-xl font-bold text-gray-900"><?= esc($puja['name_en']) ?> <span class="text-[#D61F3C] bn-font">(<?= esc($puja['name_bn']) ?>)</span></h1>
          <p class="text-[11px] text-gray-500">Official Dashakarma Puja Samagri Checklist • Karma (কর্মা)</p>
        </div>
      </div>
      <div class="text-right text-[11px] text-gray-400">
        Generated <?= date('d M Y') ?>
      </div>
    </div>

    <?php if (empty($variants)): ?>
      <p class="text-gray-400 text-center py-8">No kit checklists available yet.</p>
    <?php else: ?>
      <div class="space-y-8">
        <?php foreach ($variants as $v): ?>
          <div>
            <div class="flex items-center justify-between bg-rose-50/70 border border-rose-200 rounded-lg px-4 py-2.5 mb-3">
              <div>
                <span class="font-bold text-sm text-gray-900"><?= esc($v['tier_name_en']) ?></span>
                <span class="text-[#D61F3C] font-semibold text-xs bn-font ml-1">(<?= esc($v['tier_name_bn']) ?>)</span>
              </div>
              <div class="font-bold text-[#D61F3C] text-sm">Rs.<?= number_format((float)$v['price'], 2) ?></div>
            </div>

            <?php if (empty($v['items'])): ?>
              <p class="text-gray-400 italic px-2">Items list will be added shortly.</p>
            <?php else: ?>
              <table class="w-full text-left border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100 text-gray-600 uppercase text-[10px]">
                  <tr>
                    <th class="py-2 px-3 w-10">#</th>
                    <th class="py-2 px-3">Samagri Item (English &amp; বাংলা)</th>
                    <th class="py-2 px-3 text-right">Quantity</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <?php foreach ($v['items'] as $idx => $it): ?>
                    <tr>
                      <td class="py-2 px-3 text-gray-400 font-mono"><?= $idx + 1 ?></td>
                      <td class="py-2 px-3">
                        <span class="font-medium text-gray-900"><?= esc($it['item_name_en']) ?></span>
                        <span class="text-gray-500 bn-font ml-1">(<?= esc($it['item_name_bn']) ?>)</span>
                      </td>
                      <td class="py-2 px-3 text-right font-semibold text-gray-700">
                        <?= esc($it['quantity_label_en']) ?> <span class="text-gray-400 bn-font">(<?= esc($it['quantity_label_bn']) ?>)</span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
