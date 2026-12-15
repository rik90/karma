<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Admin Panel') ?> — Karma (কর্মা)</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>?v=2">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>?v=2">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('favicon.png') ?>?v=2">
  <link rel="apple-touch-icon" href="<?= base_url('images/karma-logo.png') ?>">
  
  <!-- Fonts: Inter & Noto Sans Bengali -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            karma: {
              crimson: '#D61F3C',
              darkRed: '#B81832',
              dark: '#0B0B0B',
              surface: '#FFFFFF',
              border: '#D4D8E1',
              roseBorder: '#F5B7C1',
              bg: '#F8F9FA'
            }
          },
          fontFamily: {
            sans: ['Inter', 'Noto Sans Bengali', 'sans-serif'],
            bengali: ['Noto Sans Bengali', 'sans-serif']
          }
        }
      }
    }
  </script>
  
  <!-- Lucide Icons CDN -->
  <script src="https://unpkg.com/lucide@latest"></script>
  
  <style>
    body { font-family: 'Inter', 'Noto Sans Bengali', sans-serif; }
    .bn-font { font-family: 'Noto Sans Bengali', sans-serif; }
  </style>
</head>
<body class="bg-karma-bg text-gray-900 flex h-screen overflow-hidden">

  <!-- Sidebar -->
  <aside class="w-64 bg-karma-dark text-white flex flex-col flex-shrink-0 border-r border-gray-800">
    <!-- Brand Header -->
    <div class="h-16 flex items-center px-6 border-b border-gray-800 gap-3">
      <img src="<?= base_url('images/karma-logo.png') ?>" alt="Karma কর্মা" class="w-10 h-10 rounded-full shadow-md flex-shrink-0 object-contain">
      <div>
        <div class="font-bold text-base tracking-wide flex items-center gap-1.5 text-white">
          <span>Karma</span>
          <span class="text-karma-crimson text-sm bn-font font-bold">(কর্মা)</span>
        </div>
        <div class="text-[11px] text-gray-400">Dashakarma Admin</div>
      </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
      <?php
        $uri = service('uri')->getPath();
        $navItems = [
          ['route' => 'admin/dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'badge' => null],
          ['route' => 'admin/custom-lists', 'label' => 'Custom Enquiries', 'icon' => 'phone-call', 'badge' => 'Calls'],
          ['route' => 'admin/orders', 'label' => 'Orders & Fulfillment', 'icon' => 'shopping-bag', 'badge' => null],
          ['route' => 'admin/pujas', 'label' => 'Puja Kits Catalog', 'icon' => 'box', 'badge' => null],
          ['route' => 'admin/samagri', 'label' => 'Add-on Samagri', 'icon' => 'layers', 'badge' => null],
          ['route' => 'admin/kriya-karma', 'label' => 'Other Kriya Karma', 'icon' => 'flame', 'badge' => null],
          ['route' => 'admin/referrals', 'label' => 'Brahman Accounts', 'icon' => 'users', 'badge' => null],
          ['route' => 'admin/translations', 'label' => 'Bilingual CMS (EN/BN)', 'icon' => 'languages', 'badge' => null],
          ['route' => 'admin/pages', 'label' => 'Pages & About Us', 'icon' => 'file-text', 'badge' => null],
          ['route' => 'admin/notifications', 'label' => 'Notifications', 'icon' => 'bell', 'badge' => null],
          ['route' => 'admin/utilities', 'label' => 'Panjika & Calendar', 'icon' => 'calendar', 'badge' => null],
          ['route' => 'admin/pincodes', 'label' => 'Pincodes & Delivery', 'icon' => 'map-pin', 'badge' => null],
          ['route' => 'admin/settings', 'label' => 'Store Settings', 'icon' => 'settings', 'badge' => null],
        ];
      ?>

      <?php foreach ($navItems as $item): 
        $isActive = str_contains($uri, $item['route']);
      ?>
        <a href="<?= site_url($item['route']) ?>" 
           class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium transition-colors <?= $isActive ? 'bg-karma-crimson text-white shadow-sm' : 'text-gray-300 hover:bg-gray-800 hover:text-white' ?>">
          <div class="flex items-center gap-3">
            <i data-lucide="<?= $item['icon'] ?>" class="w-4 h-4"></i>
            <span><?= esc($item['label']) ?></span>
          </div>
          <?php if (!empty($item['badge'])): ?>
            <span class="bg-white/20 text-white text-[10px] font-bold px-1.5 py-0.5 rounded"><?= $item['badge'] ?></span>
          <?php endif; ?>
        </a>
      <?php endforeach; ?>
    </nav>

    <!-- Footer Profile & Documentation -->
    <div class="p-4 border-t border-gray-800 bg-black/30">
      <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-xs font-bold text-gray-300">
            <?= strtoupper(substr(session('admin_name') ?? 'Admin', 0, 1)) ?>
          </div>
          <div class="overflow-hidden">
            <div class="text-xs font-semibold text-white truncate"><?= esc(session('admin_name') ?? 'Admin') ?></div>
            <div class="text-[10px] text-gray-400 capitalize"><?= esc(session('admin_role') ?? 'staff') ?></div>
          </div>
        </div>
        <a href="<?= site_url('admin/logout') ?>" title="Logout" class="text-gray-400 hover:text-karma-crimson transition-colors p-1">
          <i data-lucide="log-out" class="w-4 h-4"></i>
        </a>
      </div>
      <a href="<?= site_url('api/docs') ?>" target="_blank" class="block w-full text-center text-xs bg-gray-800 hover:bg-gray-700 text-gray-300 hover:text-white py-1.5 rounded transition">
        API Documentation &rarr;
      </a>
    </div>
  </aside>

  <!-- Main Content Wrapper -->
  <div class="flex-1 flex flex-col overflow-hidden">
    <!-- Topbar -->
    <header class="h-16 bg-white border-b border-karma-border flex items-center justify-between px-6 flex-shrink-0 shadow-xs">
      <div class="flex items-center gap-3">
        <h1 class="text-lg font-bold text-gray-900"><?= esc($title ?? 'Dashboard') ?></h1>
      </div>
      <div class="flex items-center gap-3 text-xs text-gray-500">
        <a href="https://wa.me/919932076247" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-md font-medium transition">
          <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
          <span>WhatsApp: +91 99320 76247</span>
        </a>
        <span><?= date('l, d M Y') ?></span>
      </div>
    </header>

    <!-- Main Dynamic Content -->
    <main class="flex-1 overflow-y-auto p-6 bg-karma-bg">
      <?php if (session()->getFlashdata('error')): ?>
        <div class="mb-4 bg-red-50 border-l-4 border-karma-crimson p-3 rounded text-sm text-red-800 flex items-center gap-2">
          <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
          <span><?= esc(session()->getFlashdata('error')) ?></span>
        </div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('success')): ?>
        <div class="mb-4 bg-emerald-50 border-l-4 border-emerald-500 p-3 rounded text-sm text-emerald-800 flex items-center gap-2">
          <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i>
          <span><?= esc(session()->getFlashdata('success')) ?></span>
        </div>
      <?php endif; ?>

      <?= $this->renderSection('content') ?>
    </main>
  </div>

  <script>
    lucide.createIcons();
  </script>
</body>
</html>
