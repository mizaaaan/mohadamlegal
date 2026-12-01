<?php /** Shared hero for inner pages. Vars: $eyebrow, $heading (HTML allowed), $lead, $num */ ?>
<section class="page-hero">
  <div class="page-hero__bg" aria-hidden="true">
    <div class="hero__glow"></div>
    <span class="page-hero__num"><?= e($num ?? '') ?></span>
  </div>
  <div class="container page-hero__inner">
    <p class="eyebrow" data-hero-fade><span class="eyebrow__line"></span> <?= e($eyebrow) ?></p>
    <h1 class="page-hero__title" data-split data-split-hero><?= $heading ?></h1>
    <?php if (!empty($lead)): ?>
      <p class="page-hero__lead" data-hero-fade><?= e($lead) ?></p>
    <?php endif; ?>
    <div class="page-hero__line" data-line></div>
  </div>
</section>
