<?php
/** Portrait image from Settings, or an elegant monogram placeholder */
$portrait = setting('portrait');
$alt = $alt ?? setting('site_name');
?>
<?php if ($portrait): ?>
  <img src="<?= e($portrait) ?>" alt="<?= e($alt) ?>" loading="<?= e($loading ?? 'eager') ?>" decoding="async">
<?php else: ?>
  <div class="portrait-placeholder" role="img" aria-label="<?= e($alt) ?>">
    <svg viewBox="0 0 400 520" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
      <defs>
        <radialGradient id="pg-glow" cx="50%" cy="38%" r="70%">
          <stop offset="0" stop-color="#2a2418"/>
          <stop offset=".55" stop-color="#14161b"/>
          <stop offset="1" stop-color="#0b0d10"/>
        </radialGradient>
        <linearGradient id="pg-gold" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0" stop-color="#E2C88E"/>
          <stop offset="1" stop-color="#9C7A3C"/>
        </linearGradient>
      </defs>
      <rect width="400" height="520" fill="url(#pg-glow)"/>
      <g stroke="url(#pg-gold)" fill="none" opacity=".9">
        <circle cx="200" cy="230" r="120" stroke-width=".8"/>
        <circle cx="200" cy="230" r="96" stroke-width=".4" opacity=".5"/>
        <path d="M140 290V170l30 56 30-56v120M214 290l25-120 25 120M222 252h34" stroke-width="2.2" stroke-linejoin="round" stroke-linecap="round"/>
      </g>
      <g stroke="#C6A15B" opacity=".18" fill="none">
        <path d="M0 470h400M200 400v120" stroke-width=".6"/>
        <circle cx="200" cy="520" r="70" stroke-width=".6"/>
      </g>
    </svg>
  </div>
<?php endif; ?>
