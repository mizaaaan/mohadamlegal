<?php
$eyebrow = 'Gallery';
$num = '04';
$heading = 'Moments, milestones<br><em>&amp; recognition</em>';
$lead = 'Conferences, ceremonies, awards and moments from a career in sport.';
require APP . '/views/partials/page-hero.php';
?>

<section class="section section--tight">
  <div class="container">
    <?php if (!$items): ?>
      <?php
        $emptyTitle = 'The gallery is <em>being curated</em>';
        $emptyText = 'Photos from conferences, ceremonies and awards will appear here soon.';
        $emptyLink = url('about');
        $emptyLinkText = 'About Mohammad';
        require APP . '/views/partials/empty.php';
      ?>
    <?php else: ?>
      <?php if (count($albums) > 1): ?>
        <div class="chips chips--center" data-reveal data-gallery-filter>
          <button class="chip is-active" type="button" data-filter="*">All</button>
          <?php foreach ($albums as $al): ?>
            <button class="chip" type="button" data-filter="<?= e($al) ?>"><?= e($al) ?></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="masonry" data-gallery>
        <?php foreach ($items as $i => $g): ?>
          <figure class="masonry__item" data-album="<?= e((string) $g['album']) ?>" data-reveal>
            <button class="masonry__btn" type="button"
                    data-lightbox="<?= e($g['file']) ?>"
                    data-caption="<?= e((string) $g['caption']) ?>"
                    data-index="<?= $i ?>"
                    data-cursor="View"
                    aria-label="Open photo<?= $g['caption'] ? ': ' . e($g['caption']) : '' ?>">
              <span class="masonry__media img-reveal" data-reveal-img style="aspect-ratio: <?= max(1, (int) $g['width']) ?> / <?= max(1, (int) $g['height']) ?>">
                <img src="<?= e($g['thumb'] ?: $g['file']) ?>" alt="<?= e((string) $g['caption']) ?>" loading="<?= $i < 4 ? 'eager' : 'lazy' ?>" decoding="async" width="<?= (int) $g['width'] ?>" height="<?= (int) $g['height'] ?>">
              </span>
            </button>
            <?php if ($g['caption'] || $g['album']): ?>
              <figcaption class="masonry__caption">
                <?php if ($g['album']): ?><span class="masonry__album"><?= e($g['album']) ?></span><?php endif; ?>
                <?php if ($g['caption']): ?><span><?= e($g['caption']) ?></span><?php endif; ?>
              </figcaption>
            <?php endif; ?>
          </figure>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Lightbox -->
<div class="lightbox" data-lightbox-root aria-hidden="true" role="dialog" aria-modal="true" aria-label="Photo viewer">
  <div class="lightbox__backdrop" data-lb-close></div>
  <button class="lightbox__close" type="button" data-lb-close aria-label="Close">Close <span>✕</span></button>
  <button class="lightbox__nav lightbox__nav--prev" type="button" data-lb-prev aria-label="Previous photo">←</button>
  <figure class="lightbox__figure">
    <img class="lightbox__img" alt="" data-lb-img>
    <figcaption class="lightbox__caption"><span data-lb-caption></span><span class="lightbox__count" data-lb-count></span></figcaption>
  </figure>
  <button class="lightbox__nav lightbox__nav--next" type="button" data-lb-next aria-label="Next photo">→</button>
</div>
