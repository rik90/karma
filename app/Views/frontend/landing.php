<!DOCTYPE html>
<html lang="<?= $lang === 'bn' ? 'bn' : 'en' ?>" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $lang === 'bn' ? 'কর্মা (Karma) — বিশ্বস্ত দশকর্মা পূজা কিট ও সামগ্রী' : 'Karma (কর্মা) — Trusted Dashakarma Puja Kit & Samagri Delivery' ?></title>
  <meta name="description" content="Authentic Bengali Dashakarma Puja Kits, Homely & Idol Puja packages, Vedic Kriya Karma samagri, and custom list delivery across serviceable pincodes.">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>?v=2">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>?v=2">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('favicon.png') ?>?v=2">
  <link rel="apple-touch-icon" href="<?= base_url('images/karma-logo.png') ?>">

  <!-- Fonts: Inter & Noto Sans Bengali -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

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
              softPink: '#FFF4F6'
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
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    body { font-family: 'Inter', 'Noto Sans Bengali', sans-serif; }
    .bn-font { font-family: 'Noto Sans Bengali', sans-serif; }
  </style>
</head>
<body class="bg-white text-gray-900 antialiased">

<?php
  $supportPhone = $settings['support_phone'] ?? '+91 99320 76247';
  $supportWa    = preg_replace('/\D+/', '', (string)($settings['support_whatsapp'] ?? $supportPhone));
  if (strlen($supportWa) === 10) {
      $supportWa = '91' . $supportWa;
  }
  $slaText = $lang === 'bn'
      ? ($settings['delivery_sla_bn'] ?? 'আমরা ২ থেকে ৩ দিনের মধ্যে আপনার দ্বারে খাঁটি পূজা কিট পৌঁছে দিতে প্রস্তুত')
      : ($settings['delivery_sla_en'] ?? 'We are ready to deliver your Trusted Puja Kit within 2 to 3 days at your door');
  $isBn = $lang === 'bn';
?>

  <!-- Top Navigation -->
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <a href="<?= site_url('/') . ($isBn ? '?lang=bn' : '') ?>" class="flex items-center gap-2.5">
        <img src="<?= base_url('images/karma-logo.png') ?>" alt="Karma কর্মা" class="w-10 h-10 rounded-full shadow-xs object-contain">
        <div>
          <div class="font-bold text-lg leading-tight tracking-tight flex items-center gap-1.5 text-gray-900">
            <span>Karma</span>
            <span class="text-karma-crimson bn-font">(কর্মা)</span>
          </div>
          <div class="text-[11px] text-gray-500 font-medium hidden sm:block">
            <?= $isBn ? 'দশকর্মা পূজা কিট ও সামগ্রী' : 'Trusted Dashakarma Partner' ?>
          </div>
        </div>
      </a>

      <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-gray-600">
        <a href="#puja-kits" class="hover:text-karma-crimson transition"><?= $isBn ? 'পূজা কিট' : 'Puja Kits' ?></a>
        <a href="#custom-enquiry" class="hover:text-karma-crimson transition"><?= $isBn ? 'কাস্টম ফর্দ' : 'Custom List' ?></a>
        <a href="#kriya-karma" class="hover:text-karma-crimson transition"><?= $isBn ? 'ক্রিয়াকর্ম' : 'Kriya Karma' ?></a>
        <a href="#samagri" class="hover:text-karma-crimson transition"><?= $isBn ? 'দশকর্মা সামগ্রী' : 'Shop All Samagri' ?></a>
        <a href="#pincode-check" class="hover:text-karma-crimson transition"><?= $isBn ? 'ডেলিভারি যাচাই' : 'Check Pincode' ?></a>
      </nav>

      <div class="flex items-center gap-2.5">
        <!-- Bilingual Switcher (EN / বাংলা ONLY) -->
        <div class="inline-flex rounded-lg border border-gray-200 p-0.5 bg-gray-50 text-xs font-semibold">
          <a href="<?= site_url('/') ?>?lang=en" class="px-2.5 py-1 rounded-md transition <?= !$isBn ? 'bg-karma-crimson text-white shadow-2xs' : 'text-gray-600 hover:text-gray-900' ?>">EN</a>
          <a href="<?= site_url('/') ?>?lang=bn" class="px-2.5 py-1 rounded-md bn-font transition <?= $isBn ? 'bg-karma-crimson text-white shadow-2xs' : 'text-gray-600 hover:text-gray-900' ?>">বাংলা</a>
        </div>

        <a href="https://wa.me/<?= esc($supportWa) ?>" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold shadow-xs transition">
          <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
          <span><?= $isBn ? 'হোয়াটসঅ্যাপ' : 'WhatsApp' ?></span>
        </a>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="relative overflow-hidden bg-gradient-to-b from-karma-softPink/70 via-white to-white py-14 lg:py-20 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

      <!-- Left Copy -->
      <div class="lg:col-span-7 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-karma-roseBorder text-karma-crimson text-xs font-semibold shadow-2xs">
          <i data-lucide="truck" class="w-3.5 h-3.5"></i>
          <span><?= esc($slaText) ?></span>
        </div>

        <h1 class="text-3xl sm:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">
          <?php if ($isBn): ?>
            আপনার বিশ্বস্ত <span class="text-karma-crimson">দশকর্মা পূজা কিট</span> ডেলিভারি পার্টনার
          <?php else: ?>
            Your Most Trusted <span class="text-karma-crimson">Dashakarma Puja Kit</span> Delivery Partner
          <?php endif; ?>
        </h1>

        <p class="text-base sm:text-lg text-gray-600 max-w-2xl leading-relaxed">
          <?php if ($isBn): ?>
            কোনো লগইন ছাড়াই ঘরোয়া বা প্রতিমা পূজার সম্পূর্ণ শাস্ত্রীয় সামগ্রী কিট, বৈদিক ক্রিয়াকর্ম প্যাকেজ এবং পুরোহিতের হাতে লেখা ফর্দ আপলোড করে সহজেই ঘরে বসে অর্ডার করুন।
          <?php else: ?>
            Order authentic Homely &amp; Idol Puja kits, complete Vedic Kriya Karma packages, and pure Dashakarma samagri with zero login hassle — or simply upload your Purohit's handwritten list for an instant executive callback.
          <?php endif; ?>
        </p>

        <div class="flex flex-wrap items-center gap-3 pt-1">
          <a href="#download-app" class="px-6 py-3.5 bg-karma-dark hover:bg-black text-white rounded-xl text-sm font-semibold shadow-sm flex items-center gap-2 transition">
            <i data-lucide="smartphone" class="w-4 h-4 text-karma-crimson"></i>
            <span><?= $isBn ? 'মোবাইল অ্যাপ ডাউনলোড করুন' : 'Get the Karma Mobile App' ?></span>
          </a>
          <a href="#puja-kits" class="px-6 py-3.5 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-xl text-sm font-semibold shadow-sm flex items-center gap-2 transition">
            <span><?= $isBn ? 'পূজা কিট দেখুন' : 'Explore Puja Kits' ?></span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
        </div>

        <!-- Trust Highlights -->
        <div class="grid grid-cols-3 gap-4 pt-4 border-t border-gray-200/70 max-w-xl text-xs">
          <div>
            <div class="font-bold text-gray-900 text-sm"><?= $isBn ? 'লগইন ছাড়াই অর্ডার' : 'Zero-Login Checkout' ?></div>
            <div class="text-gray-500 mt-0.5"><?= $isBn ? 'সরাসরি প্রিপেইড পেমেন্ট' : 'Fast Prepaid UPI / QR' ?></div>
          </div>
          <div>
            <div class="font-bold text-gray-900 text-sm"><?= count($pujas) ?>+ <?= $isBn ? 'পূজা কিট' : 'Puja Kits' ?></div>
            <div class="text-gray-500 mt-0.5"><?= $isBn ? 'ঘরোয়া ও প্রতিমা পূজা' : 'Homely & Idol Tiers' ?></div>
          </div>
          <div>
            <div class="font-bold text-gray-900 text-sm"><?= $pincodeCount ?>+ <?= $isBn ? 'পিনকোড জোন' : 'Pincode Zones' ?></div>
            <div class="text-gray-500 mt-0.5"><?= $isBn ? 'সঠিক ডেলিভারি রেট' : 'Transparent Delivery Fee' ?></div>
          </div>
        </div>
      </div>

      <!-- Right Visual Card (Figma Inspired Showcase) -->
      <div class="lg:col-span-5">
        <div class="bg-white rounded-2xl border border-karma-roseBorder p-6 shadow-xl relative">
          <div class="flex flex-col items-center text-center pb-5 border-b border-gray-100">
            <img src="<?= base_url('images/karma-calligraphy.png') ?>" alt="কর্মা" class="h-28 object-contain mb-3">
            <div class="text-xs font-semibold uppercase tracking-widest text-gray-400">
              <?= $isBn ? 'শুদ্ধতা ও ভক্তির প্রতীক' : 'Authentic Bengali Samagri Box' ?>
            </div>
          </div>

          <?php if ($panjika): ?>
            <div class="mt-5 bg-karma-softPink/70 rounded-xl p-4 border border-karma-roseBorder/60">
              <div class="flex items-center justify-between text-xs font-bold text-karma-crimson mb-2">
                <span class="flex items-center gap-1.5">
                  <i data-lucide="sun" class="w-3.5 h-3.5"></i>
                  <span><?= $isBn ? 'আজকের বাংলা পঞ্জিকা' : "Today's Bengali Panjika" ?></span>
                </span>
                <span class="font-mono text-gray-600"><?= esc(date('d M Y', strtotime($panjika['entry_date']))) ?></span>
              </div>
              <div class="grid grid-cols-2 gap-2 text-xs">
                <div class="bg-white p-2.5 rounded-lg border border-gray-100">
                  <div class="text-[10px] text-gray-400 uppercase"><?= $isBn ? 'তিথি' : 'Tithi' ?></div>
                  <div class="font-semibold text-gray-900 mt-0.5"><?= esc($isBn ? $panjika['tithi_bn'] : $panjika['tithi_en']) ?></div>
                </div>
                <div class="bg-white p-2.5 rounded-lg border border-gray-100">
                  <div class="text-[10px] text-gray-400 uppercase"><?= $isBn ? 'নক্ষত্র' : 'Nakshatra' ?></div>
                  <div class="font-semibold text-gray-900 mt-0.5"><?= esc($isBn ? $panjika['nakshatra_bn'] : $panjika['nakshatra_en']) ?></div>
                </div>
              </div>
              <div class="mt-2.5 flex items-center justify-between text-[11px] text-gray-600">
                <span><?= $isBn ? 'সূর্যোদয়' : 'Sunrise' ?>: <strong><?= esc($panjika['sunrise_time']) ?></strong></span>
                <span><?= $isBn ? 'সূর্যাস্ত' : 'Sunset' ?>: <strong><?= esc($panjika['sunset_time']) ?></strong></span>
              </div>
            </div>
          <?php endif; ?>

          <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
            <span class="flex items-center gap-1.5">
              <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
              <span><?= $isBn ? '১০০% শাস্ত্রসম্মত বিশুদ্ধ সামগ্রী' : '100% Authentic & Hygienic Packaging' ?></span>
            </span>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Live Pincode & Delivery Fee Checker -->
  <section id="pincode-check" class="py-10 bg-karma-dark text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
          <h2 class="text-lg sm:text-xl font-bold flex items-center gap-2">
            <i data-lucide="map-pin" class="w-5 h-5 text-karma-crimson"></i>
            <span><?= $isBn ? 'আপনার পিনকোডে ডেলিভারি ও চার্জ যাচাই করুন' : 'Check Delivery Availability & Fee for Your Pincode' ?></span>
          </h2>
          <p class="text-xs text-gray-400 mt-1">
            <?= $isBn ? 'পিনকোড লিখলেই সাথে সাথে ডেলিভারি চার্জ ও আনুমানিক সময় জেনে নিন।' : 'Enter your 6-digit pincode to instantly view serviceability, delivery amount, and estimated arrival.' ?>
          </p>
        </div>

        <form onsubmit="checkPincodeLive(event)" class="flex w-full md:w-auto items-center gap-2">
          <input type="text" id="public_pincode_input" maxlength="6" pattern="[0-9]{6}" required placeholder="e.g. 700032" class="px-4 py-2.5 rounded-lg bg-gray-900 border border-gray-700 text-white text-sm font-mono w-full md:w-44 focus:outline-hidden focus:border-karma-crimson">
          <button type="submit" class="px-5 py-2.5 bg-karma-crimson hover:bg-karma-darkRed text-white rounded-lg text-xs font-semibold whitespace-nowrap transition">
            <?= $isBn ? 'যাচাই করুন' : 'Check Fee' ?>
          </button>
        </form>
      </div>

      <div id="pincodeResultBox" class="hidden mt-4 p-3.5 rounded-lg text-xs border"></div>
    </div>
  </section>

  <!-- All Puja Kits Showcase -->
  <section id="puja-kits" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
        <div>
          <span class="text-xs font-bold uppercase tracking-widest text-karma-crimson"><?= $isBn ? 'পূজা প্যাকেজ সম্ভার' : 'CURATED PUJA PACKAGES' ?></span>
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mt-1"><?= $isBn ? 'সকল পূজা কিট বেছে নিন' : 'Select Your Puja Kit' ?></h2>
        </div>
        <p class="text-xs text-gray-500 max-w-md">
          <?= $isBn ? 'প্রতিটি পূজার জন্য ঘরোয়া ও প্রতিমা পূজার আলাদা কিট এবং ভেতরের সমস্ত সামগ্রীর তালিকা অ্যাপে দেখে অর্ডার করুন।' : 'Choose between Homely Puja and Grand Idol Puja tiers with itemized inside-kit checklists in the Karma app.' ?>
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($pujas as $p): ?>
          <div class="rounded-2xl border border-gray-200 hover:border-karma-roseBorder bg-white p-5 shadow-xs hover:shadow-md transition flex flex-col justify-between">
            <div>
              <div class="flex items-start justify-between gap-4 mb-4">
                <div class="w-14 h-14 rounded-xl bg-karma-softPink border border-karma-roseBorder/60 flex items-center justify-center overflow-hidden flex-shrink-0">
                  <img src="<?= esc(karma_asset_url($p['icon_url'], 'images/karma-logo.png')) ?>" alt="<?= esc($p['name_en']) ?>" class="w-10 h-10 object-contain" onerror="this.src='<?= base_url('images/karma-logo.png') ?>'">
                </div>
                <?php if ($p['starting_price'] !== null): ?>
                  <span class="px-2.5 py-1 rounded-full bg-rose-50 text-karma-crimson text-xs font-bold">
                    <?= $isBn ? 'শুরু ₹' : 'From ₹' ?><?= number_format($p['starting_price'], 0) ?>
                  </span>
                <?php endif; ?>
              </div>

              <h3 class="text-lg font-bold text-gray-900"><?= esc($isBn ? $p['name_bn'] : $p['name_en']) ?></h3>
              <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">
                <?= esc($isBn ? ($p['short_desc_bn'] ?? '') : ($p['short_desc_en'] ?? '')) ?>
              </p>
            </div>

            <?php if (!empty($p['variants'])): ?>
              <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap gap-2">
                <?php foreach ($p['variants'] as $v): ?>
                  <span class="px-2.5 py-1 rounded-md bg-gray-50 border border-gray-200 text-[11px] font-medium text-gray-700">
                    <?= esc($isBn ? $v['tier_name_bn'] : $v['tier_name_en']) ?> • <strong class="text-karma-crimson">₹<?= number_format((float)$v['price'], 0) ?></strong>
                  </span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Custom Dashakarma Enquiry Section (Separate Workflow) -->
  <section id="custom-enquiry" class="py-16 bg-karma-softPink/50 border-y border-karma-roseBorder/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-white rounded-2xl border border-karma-roseBorder p-8 md:p-10 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-4">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 text-karma-crimson text-xs font-bold">
            <i data-lucide="camera" class="w-3.5 h-3.5"></i>
            <span><?= $isBn ? 'পুরোহিতের ফর্দ আপলোড' : 'CUSTOM DASHAKARMA ENQUIRY' ?></span>
          </span>
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
            <?= $isBn ? 'আপনার নিজের পূজার ফর্দ আছে? ছবি বা পিডিএফ পাঠান' : 'Have a Handwritten Puja List from Your Purohit?' ?>
          </h2>
          <p class="text-sm text-gray-600 leading-relaxed">
            <?= $isBn
              ? 'ফর্দের ছবি তুলে বা পিডিএফ আপলোড করে এনকোয়ারি পাঠান। আমাদের অভিজ্ঞ প্রতিনিধি প্রতিটি সামগ্রীর প্রাপ্যতা ও সঠিক মূল্য জানিয়ে সরাসরি আপনার সাথে ফোনে যোগাযোগ করবেন।'
              : 'Simply write your puja purpose and upload photos or a PDF of your custom list directly in the Karma app. Our Dashakarma executive reviews every item and personally calls you back with full product availability and pricing.' ?>
          </p>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 text-xs">
            <div class="p-3 rounded-xl bg-gray-50 border border-gray-200">
              <div class="font-bold text-karma-crimson">01. <?= $isBn ? 'ছবি আপলোড' : 'Upload List' ?></div>
              <div class="text-gray-600 mt-1"><?= $isBn ? 'ক্যামেরা বা গ্যালারি থেকে ফর্দ দিন' : 'Snap photo or select PDF from device' ?></div>
            </div>
            <div class="p-3 rounded-xl bg-gray-50 border border-gray-200">
              <div class="font-bold text-karma-crimson">02. <?= $isBn ? 'ফোনে আলোচনা' : 'Executive Call' ?></div>
              <div class="text-gray-600 mt-1"><?= $isBn ? 'স্টক ও মূল্য জেনে নিশ্চিত করুন' : 'We call you with stock & exact price' ?></div>
            </div>
            <div class="p-3 rounded-xl bg-gray-50 border border-gray-200">
              <div class="font-bold text-karma-crimson">03. <?= $isBn ? 'ঘরে ডেলিভারি' : 'Doorstep Delivery' ?></div>
              <div class="text-gray-600 mt-1"><?= $isBn ? '২-৩ দিনে পৌঁছে যাবে আপনার দ্বারে' : 'Delivered hygienically in 2–3 days' ?></div>
            </div>
          </div>
        </div>

        <div class="lg:col-span-5 flex flex-col items-center justify-center bg-karma-softPink/70 rounded-xl p-6 border border-karma-roseBorder/60 text-center space-y-4">
          <div class="w-16 h-16 rounded-full bg-karma-crimson text-white flex items-center justify-center shadow-md">
            <i data-lucide="phone-call" class="w-7 h-7"></i>
          </div>
          <div class="font-bold text-gray-900 text-base">
            <?= $isBn ? 'সরাসরি সহায়তার জন্য কল বা হোয়াটসঅ্যাপ করুন' : 'Need Immediate Dashakarma Assistance?' ?>
          </div>
          <div class="text-xs text-gray-600">
            <?= $isBn ? 'আমাদের হেল্পলাইন:' : 'Dedicated Dashakarma Desk:' ?> <strong class="text-gray-900"><?= esc($supportPhone) ?></strong>
          </div>
          <a href="https://wa.me/<?= esc($supportWa) ?>" target="_blank" class="px-5 py-2.5 bg-karma-dark hover:bg-black text-white rounded-lg text-xs font-semibold flex items-center gap-2 transition">
            <i data-lucide="message-circle" class="w-4 h-4 text-emerald-400"></i>
            <span><?= $isBn ? 'হোয়াটসঅ্যাপে ফর্দ পাঠান' : 'Chat on WhatsApp' ?></span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Kriya Karma Packages & Individual Samagri -->
  <section id="kriya-karma" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

      <!-- Kriya Karma -->
      <div>
        <div class="mb-8">
          <span class="text-xs font-bold uppercase tracking-widest text-karma-crimson"><?= $isBn ? 'বৈদিক সংস্কার প্যাকেজ' : 'VEDIC LIFE CEREMONIES' ?></span>
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mt-1"><?= $isBn ? 'অন্যান্য ক্রিয়াকর্ম প্যাকেজ' : 'Other Kriya Karma Packages' ?></h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <?php foreach ($kriyaPackages as $pkg): ?>
            <div class="rounded-xl border border-gray-200 overflow-hidden bg-white shadow-xs hover:shadow-md transition flex flex-col justify-between">
              <div>
                <img src="<?= esc(karma_asset_url($pkg['banner_url'], 'images/puja_box.jpg')) ?>" alt="<?= esc($pkg['title_en']) ?>" class="w-full h-36 object-cover bg-gray-100" onerror="this.src='<?= base_url('images/puja_box.jpg') ?>'">
                <div class="p-4">
                  <div class="text-[11px] font-semibold text-karma-crimson uppercase"><?= (int)$pkg['item_count'] ?> <?= $isBn ? 'টি উপকরণ' : 'Sacred Items' ?></div>
                  <h3 class="font-bold text-gray-900 text-sm mt-1"><?= esc($isBn ? $pkg['title_bn'] : $pkg['title_en']) ?></h3>
                  <p class="text-xs text-gray-500 mt-1 line-clamp-2"><?= esc($isBn ? ($pkg['desc_bn'] ?? '') : ($pkg['desc_en'] ?? '')) ?></p>
                </div>
              </div>
              <div class="px-4 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between text-xs">
                <span class="font-bold text-gray-900 text-sm">₹<?= number_format((float)$pkg['price'], 0) ?></span>
                <?php if (!empty($pkg['mrp']) && $pkg['mrp'] > $pkg['price']): ?>
                  <span class="text-gray-400 line-through">₹<?= number_format((float)$pkg['mrp'], 0) ?></span>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Individual Add-on Samagri -->
      <div id="samagri">
        <div class="mb-8">
          <span class="text-xs font-bold uppercase tracking-widest text-karma-crimson"><?= $isBn ? 'খুচরো পূজার উপকরণ' : 'ADD-ON ESSENTIALS' ?></span>
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mt-1"><?= $isBn ? 'আরও কি কিছু প্রয়োজন?' : 'Do You Need Anything Else?' ?></h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <?php foreach ($samagriItems as $item): ?>
            <div class="p-4 rounded-xl border border-gray-200 bg-white flex items-center gap-4 shadow-xs">
              <img src="<?= esc(karma_asset_url($item['image_url'], 'images/puja_box.jpg')) ?>" alt="<?= esc($item['name_en']) ?>" class="w-16 h-16 rounded-lg object-cover border border-gray-100 flex-shrink-0" onerror="this.src='<?= base_url('images/puja_box.jpg') ?>'">
              <div class="flex-1 min-w-0">
                <div class="font-bold text-gray-900 text-sm truncate"><?= esc($isBn ? $item['name_bn'] : $item['name_en']) ?></div>
                <div class="text-xs text-karma-crimson font-bold mt-0.5">
                  ₹<?= number_format((float)$item['unit_price'], 0) ?> / <?= esc($isBn ? $item['unit_label_bn'] : $item['unit_label_en']) ?>
                </div>
                <div class="text-[11px] text-gray-400 mt-0.5 truncate"><?= esc($isBn ? ($item['desc_bn'] ?? '') : ($item['desc_en'] ?? '')) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </section>

  <!-- App Download Banner -->
  <section id="download-app" class="py-14 bg-gradient-to-r from-karma-crimson to-karma-darkRed text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
      <img src="<?= base_url('images/karma-logo.png') ?>" alt="Karma" class="w-16 h-16 rounded-full mx-auto border-2 border-white/40 shadow-lg">
      <h2 class="text-2xl sm:text-3xl font-extrabold">
        <?= $isBn ? 'আজই কর্মা (Karma) অ্যাপ ডাউনলোড করুন' : 'Order Faster with the Karma (কর্মা) App' ?>
      </h2>
      <p class="text-sm text-rose-100 max-w-xl mx-auto">
        <?= $isBn
          ? 'অতিথি চেকআউট, পিনকোড অনুযায়ী ডেলিভারি রেট, ইউপিআই/কিউআর পেমেন্ট এবং বাংলা পঞ্জিকা — সব এক অ্যাপে।'
          : 'Zero-login guest checkout, instant pincode delivery calculation, 6-digit referral discounts, and daily Bengali Panjika on Android & iOS.' ?>
      </p>
      <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
        <a href="#download-app" class="px-6 py-3 bg-karma-dark hover:bg-black text-white rounded-xl text-xs font-bold flex items-center gap-2.5 shadow-md transition">
          <i data-lucide="play" class="w-4 h-4 text-karma-crimson"></i>
          <span>Google Play Store</span>
        </a>
        <a href="#download-app" class="px-6 py-3 bg-white hover:bg-gray-100 text-gray-900 rounded-xl text-xs font-bold flex items-center gap-2.5 shadow-md transition">
          <i data-lucide="apple" class="w-4 h-4"></i>
          <span>Apple App Store</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Footer with Mandatory Policy Links -->
  <footer class="bg-karma-dark text-gray-300 pt-12 pb-8 text-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-8 border-b border-gray-800">
        <div class="md:col-span-2 space-y-3">
          <div class="flex items-center gap-2.5">
            <img src="<?= base_url('images/karma-logo.png') ?>" alt="Karma" class="w-9 h-9 rounded-full">
            <span class="font-bold text-white text-base">Karma <span class="text-karma-crimson bn-font">(কর্মা)</span></span>
          </div>
          <p class="text-gray-400 max-w-md leading-relaxed">
            <?= $isBn
              ? 'বাঙালির প্রতিটি শুভ পূজা ও মাঙ্গলিক অনুষ্ঠানে বিশুদ্ধ দশকর্মা সামগ্রী ও সম্পূর্ণ পূজা কিট পৌঁছে দেওয়ার বিশ্বস্ত অনলাইন প্রতিষ্ঠান।'
              : 'West Bengal’s trusted Dashakarma Puja Kit & Vedic Samagri platform delivering authentic worship essentials directly to your doorstep.' ?>
          </p>
          <div class="text-gray-400">
            Support: <strong class="text-white"><?= esc($supportPhone) ?></strong> • Kolkata, West Bengal
          </div>
        </div>

        <div>
          <h4 class="font-bold text-white uppercase tracking-wider mb-3"><?= $isBn ? 'আইনগত নীতি' : 'Policies & Legal' ?></h4>
          <ul class="space-y-2">
            <li><a href="<?= site_url('privacy-policy') ?>" class="hover:text-white transition">Privacy Policy</a></li>
            <li><a href="<?= site_url('terms-and-conditions') ?>" class="hover:text-white transition">Terms &amp; Conditions</a></li>
            <li><a href="<?= site_url('shipping-policy') ?>" class="hover:text-white transition">Shipping &amp; Delivery Policy</a></li>
            <li><a href="<?= site_url('refund-policy') ?>" class="hover:text-white transition">Cancellation &amp; No-Return Policy</a></li>
          </ul>
        </div>

        <div>
          <h4 class="font-bold text-white uppercase tracking-wider mb-3"><?= $isBn ? 'দ্রুত লিংক' : 'Quick Links' ?></h4>
          <ul class="space-y-2">
            <li><a href="#puja-kits" class="hover:text-white transition"><?= $isBn ? 'পূজা কিট' : 'Puja Kits' ?></a></li>
            <li><a href="#custom-enquiry" class="hover:text-white transition"><?= $isBn ? 'কাস্টম ফর্দ' : 'Custom List Enquiry' ?></a></li>
            <li><a href="#pincode-check" class="hover:text-white transition"><?= $isBn ? 'পিনকোড যাচাই' : 'Check Delivery Pincode' ?></a></li>
            <li><a href="<?= site_url('admin/login') ?>" class="hover:text-white transition">Admin Portal</a></li>
          </ul>
        </div>
      </div>

      <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-gray-500">
        <div>&copy; <?= date('Y') ?> Karma (কর্মা). All rights reserved.</div>
        <div class="flex items-center gap-2 text-gray-400">
          <span><?= $isBn ? 'পাওয়ার্ড বাই' : 'Powered by' ?></span>
          <span class="inline-flex items-center bg-white px-2.5 py-1 rounded-md border border-gray-700/40">
            <img src="<?= base_url('images/uniquales-logo.png') ?>" alt="Uniquales" class="h-4 w-auto object-contain">
          </span>
        </div>
        <div>Prepaid UPI / QR Accepted • Serviceable Across Listed Pincodes</div>
      </div>
    </div>
  </footer>

  <script>
    lucide.createIcons();

    async function checkPincodeLive(e) {
      e.preventDefault();
      const pin = document.getElementById('public_pincode_input').value.trim();
      const box = document.getElementById('pincodeResultBox');
      box.classList.remove('hidden', 'bg-emerald-900/40', 'border-emerald-700', 'text-emerald-200', 'bg-red-900/40', 'border-red-700', 'text-red-200');
      box.innerText = 'Checking...';

      try {
        const res = await fetch('<?= site_url('api/v1/pincodes/check/') ?>' + encodeURIComponent(pin) + '?lang=<?= $lang ?>');
        const json = await res.json();
        const d = json.data || {};
        if (d.serviceable) {
          box.classList.add('bg-emerald-900/40', 'border-emerald-700', 'text-emerald-200');
          const feeLabel = parseFloat(d.delivery_charge) > 0
            ? '₹' + parseFloat(d.delivery_charge).toFixed(2) + (parseFloat(d.min_order_free_delivery) > 0 ? ' (Free above ₹' + parseFloat(d.min_order_free_delivery).toFixed(0) + ')' : '')
            : 'FREE (₹0.00)';
          box.innerHTML = `<strong>Serviceable:</strong> ${d.area_name} (${d.city}) &bull; <strong>Delivery Fee:</strong> ${feeLabel} &bull; ${d.eta_message}`;
        } else {
          box.classList.add('bg-red-900/40', 'border-red-700', 'text-red-200');
          box.innerText = d.message || 'Sorry, delivery is currently unavailable for this pincode.';
        }
      } catch (err) {
        box.classList.add('bg-red-900/40', 'border-red-700', 'text-red-200');
        box.innerText = 'Unable to verify pincode right now.';
      }
    }
  </script>
</body>
</html>
