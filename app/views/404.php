<section class="page-hero page-hero--full">
  <div class="page-hero__bg" aria-hidden="true"><div class="hero__glow"></div><span class="page-hero__num">404</span></div>
  <div class="container page-hero__inner">
    <p class="eyebrow" data-hero-fade><span class="eyebrow__line"></span> <?= e(t('404.eyebrow')) ?></p>
    <h1 class="page-hero__title" data-split data-split-hero><?= t('404.heading') ?></h1>
    <p class="page-hero__lead" data-hero-fade><?= e(t('404.lead')) ?></p>
    <div class="hero__actions" data-hero-fade>
      <a class="btn btn--gold" href="<?= lurl('/') ?>" data-magnetic><span><?= e(t('404.home')) ?></span></a>
      <a class="btn btn--ghost" href="<?= lurl('contact') ?>" data-magnetic><span><?= e(t('nav.contact')) ?></span> <i aria-hidden="true">→</i></a>
    </div>
  </div>
</section>
