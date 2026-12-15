<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Karma (কর্মা)</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>?v=2">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>?v=2">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('favicon.png') ?>?v=2">
  <link rel="apple-touch-icon" href="<?= base_url('images/karma-logo.png') ?>">
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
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
              border: '#D4D8E1',
            }
          }
        }
      }
    }
  </script>
</head>
<body class="bg-gray-950 text-white min-h-screen flex items-center justify-center p-4">
  <div class="max-w-md w-full bg-gray-900 border border-gray-800 rounded-2xl p-8 shadow-2xl relative overflow-hidden">
    <div class="absolute -right-12 -top-12 w-40 h-40 bg-karma-crimson/10 rounded-full blur-2xl pointer-events-none"></div>
    
    <div class="text-center mb-8">
      <img src="<?= base_url('images/karma-logo.png') ?>" alt="Karma কর্মা" class="w-20 h-20 rounded-full mx-auto mb-4 shadow-xl shadow-karma-crimson/25 object-contain">
      <h1 class="text-2xl font-bold tracking-tight">Karma <span class="text-karma-crimson">(কর্মা)</span></h1>
      <p class="text-xs text-gray-400 mt-1">Dashakarma Puja Kit & Samagri Admin Portal</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="mb-5 bg-red-900/30 border border-red-700/50 text-red-200 text-xs p-3 rounded-lg text-center">
        <?= esc(session()->getFlashdata('error')) ?>
      </div>
    <?php endif; ?>

    <form action="<?= site_url('admin/login') ?>" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Email Address</label>
        <input type="email" name="email" required value="admin@karma.local"
               class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-karma-crimson focus:ring-1 focus:ring-karma-crimson transition"
               placeholder="admin@karma.local">
      </div>

      <div>
        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Password</label>
        <input type="password" name="password" required value="Admin@123456"
               class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-karma-crimson focus:ring-1 focus:ring-karma-crimson transition"
               placeholder="••••••••">
      </div>

      <div class="pt-2">
        <button type="submit"
                class="w-full bg-karma-crimson hover:bg-karma-darkRed text-white font-semibold py-2.5 rounded-lg text-sm shadow-md transition duration-200">
          Sign In to Dashboard
        </button>
      </div>
    </form>

    <div class="mt-6 pt-5 border-t border-gray-800 text-center text-xs text-gray-500">
      Default Dev Credentials: <span class="text-gray-300 font-mono">admin@karma.local</span> / <span class="text-gray-300 font-mono">Admin@123456</span>
    </div>
  </div>
</body>
</html>
