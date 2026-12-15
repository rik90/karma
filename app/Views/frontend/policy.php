<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php
    $titles = [
      'about'    => 'About Us',
      'about-us' => 'About Us',
      'privacy'  => 'Privacy Policy',
      'terms'    => 'Terms & Conditions',
      'shipping' => 'Shipping & Delivery Policy',
      'refund'   => 'Cancellation & No-Return Policy',
    ];
    $pageTitle = !empty($page)
        ? ($lang === 'bn' ? $page['title_bn'] : $page['title_en'])
        : ($titles[$slug] ?? 'Privacy Policy');
    $supportPhone = $settings['support_phone'] ?? '+91 99320 76247';
  ?>
  <title><?= esc($pageTitle) ?> — Karma (কর্মা)</title>
  <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>?v=2">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('favicon.png') ?>?v=2">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            karma: { crimson: '#D61F3C', dark: '#0B0B0B', border: '#D4D8E1' }
          }
        }
      }
    }
  </script>
  <style>body { font-family: 'Inter', 'Noto Sans Bengali', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

  <header class="bg-white border-b border-gray-200">
    <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between">
      <a href="<?= site_url('/') ?>" class="flex items-center gap-2.5">
        <img src="<?= base_url('images/karma-logo.png') ?>" alt="Karma" class="w-9 h-9 rounded-full">
        <span class="font-bold text-lg text-gray-900">Karma <span class="text-karma-crimson">(কর্মা)</span></span>
      </a>
      <a href="<?= site_url('/') ?>" class="text-xs font-semibold text-karma-crimson hover:underline">&larr; Back to Home</a>
    </div>
  </header>

  <main class="max-w-4xl mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl border border-karma-border p-8 shadow-xs space-y-5">
      <div class="border-b border-gray-100 pb-4">
        <div class="text-xs font-bold uppercase tracking-wider text-karma-crimson">Karma (কর্মা) Legal &amp; Store Policies</div>
        <h1 class="text-2xl font-bold text-gray-900 mt-1"><?= esc($pageTitle) ?></h1>
        <p class="text-xs text-gray-400 mt-1">Last updated: <?= date('F Y') ?> • Support Helpline: <?= esc($supportPhone) ?></p>
      </div>

      <?php if (!empty($page)): ?>
        <div class="space-y-4 text-sm leading-relaxed text-gray-600 whitespace-pre-line">
          <?= esc($lang === 'bn' ? $page['content_bn'] : $page['content_en']) ?>
        </div>
      <?php elseif ($slug === 'privacy'): ?>
        <div class="space-y-3 text-sm leading-relaxed text-gray-600">
          <p><strong>1. Information We Collect:</strong> Karma collects only the details required to deliver your Puja Kit and Dashakarma orders—specifically your Name, Phone Number, Delivery Address, Pincode, and any custom handwritten list photos/PDFs you choose to submit for an enquiry.</p>
          <p><strong>2. No Mandatory Account Required:</strong> Guests can browse, check pincodes, submit custom Dashakarma enquiries, and place prepaid orders without creating an account or password.</p>
          <p><strong>3. Payments &amp; Security:</strong> All online UPI/QR payments are processed securely through authorized Indian payment gateways. Karma does not store card numbers or UPI PIN credentials on its servers.</p>
        </div>
      <?php elseif ($slug === 'terms'): ?>
        <div class="space-y-3 text-sm leading-relaxed text-gray-600">
          <p><strong>1. Service Overview:</strong> Karma provides Dashakarma Puja Kits, Vedic Kriya Karma ceremony packages, individual puja essentials, and executive-assisted custom Dashakarma list enquiries.</p>
          <p><strong>2. Prepaid Order Policy:</strong> All catalog orders placed through the app are 100% prepaid online. Cash on Delivery (COD) is not supported.</p>
          <p><strong>3. Referral &amp; Discount Codes:</strong> Valid referral/coupon codes apply configured discounts at checkout prior to payment confirmation.</p>
        </div>
      <?php elseif ($slug === 'shipping'): ?>
        <div class="space-y-3 text-sm leading-relaxed text-gray-600">
          <p><strong>1. Serviceable Pincodes &amp; Delivery Time:</strong> We deliver across serviceable pincodes listed in our system within an estimated <strong>2 to 3 business days</strong>.</p>
          <p><strong>2. Pincode-Based Delivery Fee:</strong> Delivery charges vary by pincode and are displayed transparently before checkout once you enter your 6-digit pincode.</p>
          <p><strong>3. Custom Enquiries:</strong> For handwritten Dashakarma list uploads, our executive confirms availability, pricing, and delivery schedules over phone/WhatsApp.</p>
        </div>
      <?php else: ?>
        <div class="space-y-3 text-sm leading-relaxed text-gray-600">
          <p><strong>1. No-Return Policy on Sacred &amp; Perishable Puja Items:</strong> Because Dashakarma samagri, vermilion, ghee, and sacred worship items are ritualistic and consumable goods, opened or delivered packages are strictly non-returnable.</p>
          <p><strong>2. Cancellation Window:</strong> Orders may only be cancelled prior to dispatch/packing by contacting support at <strong><?= esc($supportPhone) ?></strong>.</p>
          <p><strong>3. Damaged or Missing Item Resolution:</strong> If an item arrives damaged or missing in transit, please share a photo on WhatsApp (<?= esc($supportPhone) ?>) within 24 hours of delivery for prompt verification and replacement.</p>
        </div>
      <?php endif; ?>
    </div>
  </main>

</body>
</html>
