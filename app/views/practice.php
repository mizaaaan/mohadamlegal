<?php
$eyebrow = t('practice.eyebrow');
$num = '02';
$heading = t('practice.title');
$lead = t('practice.lead');
require APP . '/views/partials/page-hero.php';
?>

<section class="section">
  <div class="container">
    <div class="accordion" data-accordion>
      <?php foreach ($areas as $i => $area): ?>
        <div class="acc-item" id="<?= e($area['slug']) ?>" data-reveal>
          <button class="acc-item__head" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="acc-<?= e($area['slug']) ?>" data-cursor="<?= e(t('cursor.open')) ?>">
            <span class="acc-item__num"><?= sprintf('%02d', $i + 1) ?></span>
            <span class="acc-item__icon" aria-hidden="true"><?php require APP . '/views/partials/icon-' . $area['slug'] . '.php'; ?></span>
            <span class="acc-item__title"><?= e($area['title']) ?></span>
            <span class="acc-item__toggle" aria-hidden="true"><i></i><i></i></span>
          </button>
          <div class="acc-item__panel" id="acc-<?= e($area['slug']) ?>" role="region" <?= $i === 0 ? '' : 'hidden' ?>>
            <div class="acc-item__content">
              <p class="acc-item__body"><?= e($area['body']) ?></p>
              <ul class="acc-item__points">
                <?php foreach ($area['points'] as $p): ?><li><?= e($p) ?></li><?php endforeach; ?>
              </ul>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--light clients">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> <?= e(t('practice.who')) ?></p>
        <h2 class="h2" data-split><?= t('practice.who_title') ?></h2>
      </div>
    </div>
    <div class="clients__list" data-stagger>
      <?php foreach (t('clients') as $c): ?><span><?= e($c) ?></span><?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section process">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> <?= e(t('practice.how')) ?></p>
        <h2 class="h2" data-split><?= t('practice.how_title') ?></h2>
      </div>
    </div>
    <ol class="process__steps" data-stagger>
      <?php foreach (t('steps') as $i => [$title, $text]): ?>
        <li class="step"><span class="step__num"><?= sprintf('%02d', $i + 1) ?></span><h3><?= e($title) ?></h3><p><?= e($text) ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
