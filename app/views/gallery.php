<?php
$eyebrow = t('gallery.eyebrow');
$num = '04';
$heading = t('gallery.title');
$lead = t('gallery.lead');
require APP . '/views/partials/page-hero.php';
?>

<section class="section section--tight">
  <div class="container">
    <?php if (!$items): ?>
      <?php
        $emptyTitle = t('gallery.empty_title');
        $emptyText = t('gallery.empty_text');
        $emptyLink = lurl('about');
        $emptyLinkText = t('gallery.about_link');
        require APP . '/views/partials/empty.php';
      ?>
    <?php else: ?>
      <?php if (count($albums) > 1): ?>
        <div class="chips chips--center" data-reveal data-gallery-filter>
          <button class="chip is-active" type="button" data-filter="*"><?= e(t('gallery.all')) ?></button>
          <?php foreach ($albums as $al): ?>
            <button class="chip" type="button" data-filter="<?= e($al) ?>"><?= e(term($al)) ?></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="masonry" data-gallery>
        <?php foreach ($items as $i => $g): $cap = tr($g, 'caption'); ?>
          <figure class="masonry__item" data-album="<?= e((string) $g['album']) ?>" data-reveal>
            <button class="masonry__btn" type="button"
                    data-lightbox="<?= e($g['file']) ?>"
                    data-caption="<?= e($cap) ?>"
                    data-index="<?= $i ?>"
                    data-cursor="<?= e(t('cursor.view')) ?>"
                    aria-label="<?= e(t('lb.open')) ?><?= $cap !== '' ? ': ' . e($cap) : '' ?>">
              <span class="masonry__media img-reveal" data-reveal-img style="aspect-ratio: <?= max(1, (int) $g['width']) ?> / <?= max(1, (int) $g['height']) ?>">
                <img src="<?= e($g['thumb'] ?: $g['file']) ?>" alt="<?= e($cap) ?>" loading="<?= $i < 4 ? 'eager' : 'lazy' ?>" decoding="async" width="<?= (int) $g['width'] ?>" height="<?= (int) $g['height'] ?>">
              </span>
            </button>
            <?php if ($cap !== '' || $g['album']): ?>
              <figcaption class="masonry__caption">
                <?php if ($g['album']): ?><span class="masonry__album"><?= e(term($g['album'])) ?></span><?php endif; ?>
                <?php if ($cap !== ''): ?><span><?= e($cap) ?></span><?php endif; ?>
              </figcaption>
            <?php endif; ?>
          </figure>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Lightbox -->
<div class="lightbox" data-lightbox-root aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?= e(t('lb.label')) ?>">
  <div class="lightbox__backdrop" data-lb-close></div>
  <button class="lightbox__close" type="button" data-lb-close aria-label="<?= e(t('lb.close')) ?>"><?= e(t('lb.close')) ?> <span>✕</span></button>
  <button class="lightbox__nav lightbox__nav--prev" type="button" data-lb-prev aria-label="<?= e(t('lb.prev')) ?>"><span class="flip">←</span></button>
  <figure class="lightbox__figure">
    <img class="lightbox__img" alt="" data-lb-img>
    <figcaption class="lightbox__caption"><span data-lb-caption></span><span class="lightbox__count" data-lb-count dir="ltr"></span></figcaption>
  </figure>
  <button class="lightbox__nav lightbox__nav--next" type="button" data-lb-next aria-label="<?= e(t('lb.next')) ?>"><span class="flip">→</span></button>
</div>
