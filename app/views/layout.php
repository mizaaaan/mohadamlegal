<?php
/** @var string $content */
$siteName  = sl('site_name', 'Mohammad Adam');
$siteTitle = sl('site_title', 'Sports Lawyer & Legal Advisor');
$fullTitle = !empty($pageTitle) ? $pageTitle . ' — ' . $siteName : $siteName . ' — ' . $siteTitle;
$desc      = $metaDescription ?? sl('meta_description');
$ogImg     = !empty($ogImage) ? full_url($ogImage) : full_url('assets/img/og-image.png');
$current   = $GLOBALS['current_path'] ?? '/';
$other     = lang() === 'ar' ? 'en' : 'ar';
$nav = [
    '/'               => t('nav.home'),
    '/about'          => t('nav.about'),
    '/practice-areas' => t('nav.practice'),
    '/articles'       => t('nav.articles'),
    '/gallery'        => t('nav.gallery'),
    '/contact'        => t('nav.contact'),
];
$phoneHref = preg_replace('/[^\d+]/', '', setting('phone'));
$theme = current_theme(); // sets the preview cookie, so it must run before any output
?><!doctype html>
<html lang="<?= lang() ?>" dir="<?= dir_attr() ?>"<?= $theme !== 'champagne' ? ' data-theme="' . e($theme) . '"' : '' ?>>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($fullTitle) ?></title>
  <meta name="description" content="<?= e($desc) ?>">
  <link rel="canonical" href="<?= e(full_lurl($current)) ?>">
  <link rel="alternate" hreflang="en" href="<?= e(full_lurl($current, 'en')) ?>">
  <link rel="alternate" hreflang="ar" href="<?= e(full_lurl($current, 'ar')) ?>">
  <link rel="alternate" hreflang="x-default" href="<?= e(full_lurl($current, 'en')) ?>">
  <meta name="theme-color" content="<?= e(themes()[$theme][1]) ?>">
  <?php if (config('noindex')): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>

  <meta property="og:site_name" content="<?= e($siteName) ?>">
  <meta property="og:title" content="<?= e($fullTitle) ?>">
  <meta property="og:description" content="<?= e($desc) ?>">
  <meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
  <meta property="og:url" content="<?= e(full_lurl($current)) ?>">
  <meta property="og:image" content="<?= e($ogImg) ?>">
  <meta property="og:locale" content="<?= lang() === 'ar' ? 'ar_QA' : 'en_US' ?>">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Manrope:wght@300;400;500;600<?= is_rtl() ? '&family=Amiri:wght@400;700&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600' : '' ?>&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">

  <script>
    // Enable motion styles only when the visitor allows animation
    (function (d) {
      var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      d.documentElement.classList.add('js');
      if (!reduce) d.documentElement.classList.add('motion');
      try { if (sessionStorage.getItem('ma-visited')) d.documentElement.classList.add('returning'); } catch (e) {}
      // Safety net: never leave content hidden if scripts fail
      setTimeout(function () { if (!d.documentElement.classList.contains('ready')) d.documentElement.classList.remove('motion'); }, 4000);
    })(document);
  </script>

  <script type="application/ld+json">
  <?= json_encode([
      '@context' => 'https://schema.org',
      '@type'    => 'Person',
      'name'     => $siteName,
      'jobTitle' => $siteTitle,
      'url'      => full_lurl('/'),
      'email'    => setting('email'),
      'address'  => ['@type' => 'PostalAddress', 'addressLocality' => 'Doha', 'addressCountry' => 'QA'],
      'sameAs'   => array_values(array_filter([setting('linkedin'), setting('instagram'), setting('x')])),
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
  </script>
</head>
<body class="<?= e($bodyClass ?? '') ?> lang-<?= lang() ?>">
  <a class="skip-link" href="#main"><?= e(t('skip')) ?></a>

  <!-- Preloader (first visit only) -->
  <div class="preloader" aria-hidden="true">
    <div class="preloader__inner">
      <svg class="preloader__mark" viewBox="0 0 120 120" fill="none">
        <circle class="pl-ring" cx="60" cy="60" r="56" stroke="currentColor" stroke-width="1"/>
        <path class="pl-letter" d="M30 82V38l15 28 15-28v44" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"/>
        <path class="pl-letter" d="M66 82l12-44 12 44M70 68h16" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"/>
      </svg>
      <div class="preloader__name"><span><?= e($siteName) ?></span></div>
      <div class="preloader__count"><span class="js-count">0</span></div>
    </div>
  </div>

  <!-- Page transition curtain -->
  <div class="curtain" aria-hidden="true"><div class="curtain__panel"></div><div class="curtain__mark">MA</div></div>

  <!-- Custom cursor (desktop) -->
  <div class="cursor" aria-hidden="true"><div class="cursor__dot"></div><div class="cursor__ring"><span class="cursor__label"></span></div></div>

  <header class="site-header" data-header>
    <div class="container site-header__inner">
      <a class="brand" href="<?= lurl('/') ?>" aria-label="<?= e($siteName) ?>">
        <span class="brand__mark">
          <svg viewBox="0 0 120 120" fill="none" aria-hidden="true">
            <circle cx="60" cy="60" r="56" stroke="currentColor" stroke-width="2"/>
            <path d="M30 82V38l15 28 15-28v44M66 82l12-44 12 44M70 68h16" stroke="currentColor" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/>
          </svg>
        </span>
        <span class="brand__text">
          <span class="brand__name"><?= e($siteName) ?></span>
          <span class="brand__role"><?= e(t('role')) ?></span>
        </span>
      </a>

      <nav class="nav" aria-label="Main">
        <ul class="nav__list">
          <?php foreach ($nav as $href => $label): ?>
            <li><a class="nav__link<?= active($href, $current) ?>" href="<?= lurl($href) ?>"><span data-text="<?= e($label) ?>"><?= e($label) ?></span></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <a class="lang-switch" href="<?= e(switch_lang_url($other)) ?>" hreflang="<?= $other ?>" lang="<?= $other ?>" title="<?= e(t('lang.switch_label')) ?>"><?= e(t('lang.switch')) ?></a>

      <a class="btn btn--outline btn--sm header-cta" href="<?= lurl('contact') ?>" data-magnetic>
        <span><?= e(t('nav.consultation')) ?></span>
      </a>

      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle
              data-label-open="<?= e(t('nav.menu')) ?>" data-label-close="<?= e(t('nav.close')) ?>">
        <span class="menu-toggle__label"><?= e(t('nav.menu')) ?></span>
        <span class="menu-toggle__lines"><i></i><i></i></span>
      </button>
    </div>
  </header>

  <!-- Full-screen menu (mobile & tablet) -->
  <div class="menu" id="mobile-menu" aria-hidden="true" data-menu>
    <div class="menu__bg"></div>
    <div class="container menu__inner">
      <ol class="menu__list">
        <?php $i = 1; foreach ($nav as $href => $label): ?>
          <li class="menu__item">
            <a class="menu__link<?= active($href, $current) ?>" href="<?= lurl($href) ?>">
              <span class="menu__num">0<?= $i++ ?></span><span class="menu__label"><?= e($label) ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ol>
      <div class="menu__foot">
        <a class="menu__lang" href="<?= e(switch_lang_url($other)) ?>" hreflang="<?= $other ?>" lang="<?= $other ?>"><?= e(t('lang.switch')) ?></a>
        <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>
        <span><?= e(sl('address')) ?></span>
      </div>
    </div>
  </div>

  <main id="main" class="main" data-page="<?= e($bodyClass ?? '') ?>">
    <?= $content ?>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-cta">
        <p class="eyebrow" data-reveal><?= e(t('footer.cta_eyebrow')) ?></p>
        <a class="footer-cta__title" href="<?= lurl('contact') ?>" data-cursor="<?= e(t('cursor.contact')) ?>">
          <span class="split-line" data-split><?= e(t('footer.cta')) ?></span>
          <span class="footer-cta__arrow" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none"><path d="M5 19L19 5M19 5H8M19 5v11" stroke="currentColor" stroke-width="1.2"/></svg>
          </span>
        </a>
      </div>

      <div class="footer-grid">
        <div class="footer-col" data-reveal>
          <h3 class="footer-col__title"><?= e(t('footer.office')) ?></h3>
          <p><?= e(sl('address')) ?></p>
          <p class="muted"><?= e(sl('office_hours')) ?></p>
        </div>
        <div class="footer-col" data-reveal>
          <h3 class="footer-col__title"><?= e(t('footer.contact')) ?></h3>
          <p><a class="link-underline" href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
          <p><a class="link-underline ltr-text" href="tel:<?= e($phoneHref) ?>" dir="ltr"><?= e(setting('phone')) ?></a></p>
        </div>
        <div class="footer-col" data-reveal>
          <h3 class="footer-col__title"><?= e(t('footer.explore')) ?></h3>
          <ul class="footer-links">
            <?php foreach ($nav as $href => $label): ?>
              <li><a class="link-underline" href="<?= lurl($href) ?>"><?= e($label) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="footer-col" data-reveal>
          <h3 class="footer-col__title"><?= e(t('footer.follow')) ?></h3>
          <ul class="footer-links">
            <?php if (setting('linkedin')): ?><li><a class="link-underline" href="<?= e(setting('linkedin')) ?>" target="_blank" rel="noopener">LinkedIn</a></li><?php endif; ?>
            <?php if (setting('instagram')): ?><li><a class="link-underline" href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener">Instagram</a></li><?php endif; ?>
            <?php if (setting('x')): ?><li><a class="link-underline" href="<?= e(setting('x')) ?>" target="_blank" rel="noopener">X (Twitter)</a></li><?php endif; ?>
            <?php if (setting('whatsapp')): ?><li><a class="link-underline" href="https://wa.me/<?= e(preg_replace('/\D/', '', setting('whatsapp'))) ?>" target="_blank" rel="noopener"><?= e(t('contact.whatsapp')) ?></a></li><?php endif; ?>
            <?php if (!setting('linkedin') && !setting('instagram') && !setting('x') && !setting('whatsapp')): ?><li class="muted"><?= e(t('footer.soon')) ?></li><?php endif; ?>
          </ul>
        </div>
      </div>

      <div class="footer-giant" aria-hidden="true">
        <span data-giant><?= e($siteName) ?></span>
      </div>

      <div class="footer-bottom">
        <span>© <?= date('Y') ?> <?= e($siteName) ?>. <?= e(t('footer.rights')) ?></span>
        <span class="muted"><?= e(t('footer.disclaimer')) ?></span>
        <button class="to-top" type="button" data-to-top><?= e(t('footer.top')) ?></button>
      </div>
    </div>
  </footer>

  <?php if (theme_preview_active()): ?>
  <nav class="theme-dock" aria-label="Colour preview" lang="en" dir="ltr">
    <span class="theme-dock__label">Colour preview</span>
    <div class="theme-dock__list">
      <?php foreach (themes() as $tName => [$tLabel, $tBg, $tAccent]): ?>
        <a class="theme-dock__item<?= $tName === $theme ? ' is-active' : '' ?>" href="<?= e(theme_url($tName)) ?>" aria-label="<?= e($tLabel) ?>" data-no-transition>
          <span class="theme-dock__swatch"><i style="background: <?= e($tBg) ?>"></i><i style="background: <?= e($tAccent) ?>"></i></span>
          <span class="theme-dock__name"><?= e($tLabel) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
    <a class="theme-dock__close" href="<?= e(theme_url('reset')) ?>" aria-label="Close colour preview" title="Close preview" data-no-transition>×</a>
  </nav>
  <?php endif; ?>

  <script src="<?= asset('vendor/gsap.min.js') ?>" defer></script>
  <script src="<?= asset('vendor/ScrollTrigger.min.js') ?>" defer></script>
  <script src="<?= asset('vendor/lenis.min.js') ?>" defer></script>
  <script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
