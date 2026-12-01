<?php
$name = sl('site_name', 'Mohammad Adam');
$eyebrow = t('about.eyebrow');
$num = '01';
$heading = t('about.title');
$lead = null;
require APP . '/views/partials/page-hero.php';
?>

<section class="section about-intro">
  <div class="container about-intro__grid">
    <figure class="about-portrait">
      <div class="about-portrait__frame img-reveal" data-reveal-img>
        <div data-parallax="0.1" class="about-portrait__inner">
          <?php $loading = 'eager'; require APP . '/views/partials/portrait.php'; ?>
        </div>
      </div>
      <figcaption class="about-portrait__caption" data-reveal>
        <span><?= e($name) ?></span>
        <span class="muted"><?= e(sl('site_title')) ?></span>
      </figcaption>
    </figure>

    <div class="about-bio">
      <p class="lead-serif" data-words><?= e(t('about.lead_bio', ['name' => $name])) ?></p>
      <div class="prose prose--light" data-reveal>
        <?php foreach (t('about.bio') as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
        <p class="muted small"><?= e(t('about.sample')) ?></p>
      </div>
      <div class="signature" data-reveal>
        <svg viewBox="0 0 260 70" fill="none" aria-hidden="true"><path data-draw d="M8 52c14-30 22-40 26-36s-10 34-4 34 18-38 24-36-6 30 0 30 14-22 22-24 2 22 10 20 16-30 30-30 4 26 14 24 20-18 28-18-4 16 6 16 30-14 60-22" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
      </div>
    </div>
  </div>
</section>

<section class="section section--dark2 timeline-section">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> <?= e(t('about.career')) ?></p>
        <h2 class="h2" data-split><?= t('about.career_title') ?></h2>
      </div>
    </div>
    <div class="timeline" data-timeline>
      <div class="timeline__rail"><i data-timeline-progress></i></div>
      <?php foreach (t('timeline') as [$year, $title, $text]): ?>
        <div class="timeline__item" data-reveal>
          <span class="timeline__dot"></span>
          <span class="timeline__year"><?= e($year) ?></span>
          <div class="timeline__body">
            <h3><?= e($title) ?></h3>
            <p><?= e($text) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--light">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> <?= e(t('about.credentials')) ?></p>
        <h2 class="h2" data-split><?= t('about.credentials_title') ?></h2>
      </div>
    </div>
    <div class="credentials" data-stagger>
      <?php foreach (t('credentials') as $i => [$title, $meta]): ?>
        <div class="credential">
          <span class="credential__num"><?= sprintf('%02d', $i + 1) ?></span>
          <h3><?= e($title) ?></h3>
          <p><?= e($meta) ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="languages" data-reveal>
      <span class="languages__label"><?= e(t('about.languages')) ?></span>
      <span class="languages__list"><?= t('about.language_list') ?></span>
    </div>
  </div>
</section>

<section class="section values">
  <div class="container">
    <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> <?= e(t('about.expect')) ?></p>
    <div class="values__grid" data-stagger>
      <?php foreach (t('values') as [$title, $text]): ?>
        <div class="value"><h3><?= e($title) ?></h3><p><?= e($text) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
