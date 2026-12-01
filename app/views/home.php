<?php
$name = setting('site_name', 'Mohammad Adam');
$parts = preg_split('/\s+/', $name, 2);
$stats = [
    ['value' => setting('years', '10'), 'suffix' => '+', 'label' => 'Years of practice'],
    ['value' => setting('cases', '150'), 'suffix' => '+', 'label' => 'Matters handled'],
    ['value' => setting('clubs', '25'), 'suffix' => '', 'label' => 'Clubs & federations advised'],
    ['value' => setting('countries', '12'), 'suffix' => '', 'label' => 'Jurisdictions'],
];
?>
<!-- ============ HERO ============ -->
<section class="hero" data-hero>
  <div class="hero__bg" aria-hidden="true">
    <div class="hero__glow"></div>
    <svg class="hero__pitch" viewBox="0 0 1200 800" fill="none" preserveAspectRatio="xMidYMid slice">
      <g stroke="currentColor" stroke-width="1">
        <rect class="pitch-line" x="60" y="60" width="1080" height="680"/>
        <path class="pitch-line" d="M600 60v680"/>
        <circle class="pitch-line" cx="600" cy="400" r="110"/>
        <circle cx="600" cy="400" r="3" fill="currentColor"/>
        <rect class="pitch-line" x="60" y="230" width="170" height="340"/>
        <rect class="pitch-line" x="970" y="230" width="170" height="340"/>
        <path class="pitch-line" d="M230 330a90 90 0 0 1 0 140M970 330a90 90 0 0 0 0 140"/>
      </g>
    </svg>
    <div class="hero__grain"></div>
  </div>

  <div class="container hero__inner">
    <div class="hero__content">
      <p class="eyebrow hero__eyebrow" data-hero-fade>
        <span class="eyebrow__line"></span> <?= e(setting('site_title', 'Sports Lawyer & Legal Advisor')) ?>
      </p>
      <h1 class="hero__title" aria-label="<?= e($name) ?>">
        <span class="hero__line"><span class="hero__word" data-hero-word><?= e($parts[0]) ?></span></span>
        <?php if (!empty($parts[1])): ?>
        <span class="hero__line hero__line--indent"><span class="hero__word hero__word--italic" data-hero-word><?= e($parts[1]) ?></span></span>
        <?php endif; ?>
      </h1>
      <p class="hero__lead" data-hero-fade>
        Legal Advisor to a professional sports club in Qatar. Trusted counsel on contracts, transfers, arbitration and governance — where the law meets the game.
      </p>
      <div class="hero__actions" data-hero-fade>
        <a class="btn btn--gold" href="<?= url('contact') ?>" data-magnetic><span>Book a consultation</span></a>
        <a class="btn btn--ghost" href="<?= url('practice-areas') ?>" data-magnetic><span>Areas of practice</span> <i aria-hidden="true">→</i></a>
      </div>
    </div>

    <div class="hero__visual">
      <figure class="hero__portrait" data-hero-portrait>
        <div class="hero__portrait-inner" data-parallax="-0.08">
          <?php require APP . '/views/partials/portrait.php'; ?>
        </div>
        <span class="frame-corner frame-corner--tl"></span>
        <span class="frame-corner frame-corner--br"></span>
      </figure>
      <div class="hero__badge" data-hero-fade>
        <svg class="hero__badge-text" viewBox="0 0 200 200" aria-hidden="true">
          <defs><path id="badge-circle" d="M100,100 m-78,0 a78,78 0 1,1 156,0 a78,78 0 1,1 -156,0"/></defs>
          <text><textPath href="#badge-circle">SPORTS LAW · ARBITRATION · GOVERNANCE · DOHA · </textPath></text>
        </svg>
        <span class="hero__badge-core">QA</span>
      </div>
    </div>
  </div>

  <div class="hero__scroll" data-hero-fade>
    <span>Scroll</span>
    <i class="hero__scroll-line"></i>
  </div>
</section>

<!-- ============ INTRO STATEMENT ============ -->
<section class="section intro">
  <div class="container">
    <div class="intro__grid">
      <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> Introduction</p>
      <div>
        <p class="intro__statement" data-words>
          Sport is played on the field, but careers, clubs and legacies are secured by the law.
          I help athletes, clubs and federations navigate that law with clarity, discretion and conviction.
        </p>
        <a class="link-arrow" href="<?= url('about') ?>" data-reveal>More about me <i aria-hidden="true">→</i></a>
      </div>
    </div>

    <div class="stats" data-stagger>
      <?php foreach ($stats as $s): ?>
        <div class="stat">
          <div class="stat__value"><span data-count="<?= (int) $s['value'] ?>">0</span><em><?= e($s['suffix']) ?></em></div>
          <div class="stat__label"><?= e($s['label']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ PRACTICE (horizontal scroll) ============ -->
<section class="hscroll" data-hscroll>
  <div class="hscroll__pin">
    <div class="container hscroll__head">
      <div>
        <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> Areas of practice</p>
        <h2 class="h2" data-split>Counsel across<br><em>every stage</em> of the game</h2>
      </div>
      <a class="btn btn--outline" href="<?= url('practice-areas') ?>" data-magnetic data-reveal><span>View all areas</span></a>
    </div>
    <div class="hscroll__track" data-hscroll-track>
      <?php foreach ($areas as $i => $area): ?>
        <a class="practice-card" href="<?= url('practice-areas') ?>#<?= e($area['slug']) ?>" data-cursor="Explore">
          <span class="practice-card__num"><?= sprintf('%02d', $i + 1) ?></span>
          <span class="practice-card__icon" aria-hidden="true"><?php require APP . '/views/partials/icon-' . $area['slug'] . '.php'; ?></span>
          <h3 class="practice-card__title"><?= e($area['title']) ?></h3>
          <p class="practice-card__text"><?= e($area['short']) ?></p>
          <span class="practice-card__arrow" aria-hidden="true">→</span>
        </a>
      <?php endforeach; ?>
      <div class="hscroll__spacer" aria-hidden="true"></div>
    </div>
    <div class="container"><div class="hscroll__progress"><i data-hscroll-progress></i></div></div>
  </div>
</section>

<!-- ============ MARQUEE ============ -->
<div class="marquee" aria-hidden="true">
  <div class="marquee__track" data-marquee>
    <?php for ($r = 0; $r < 2; $r++): ?>
      <span>Contracts</span><i>✦</i><span class="italic">Arbitration</span><i>✦</i><span>Governance</span><i>✦</i><span class="italic">Integrity</span><i>✦</i><span>Transfers</span><i>✦</i><span class="italic">Image Rights</span><i>✦</i>
    <?php endfor; ?>
  </div>
</div>

<!-- ============ PHILOSOPHY ============ -->
<section class="section philosophy section--light">
  <div class="container philosophy__grid">
    <div class="philosophy__media img-reveal" data-reveal-img>
      <div class="philosophy__art" data-parallax="0.12">
        <svg viewBox="0 0 600 760" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
          <rect width="600" height="760" fill="#14161b"/>
          <g fill="none" stroke="#C6A15B" stroke-width="1" opacity=".7">
            <path d="M300 120v520M180 200h240"/>
            <path d="M180 200l-70 190h140zM420 200l-70 190h140z"/>
            <path d="M110 390a70 34 0 0 0 140 0M350 390a70 34 0 0 0 140 0"/>
            <path d="M230 640h140M250 640l20-40h60l20 40"/>
            <circle cx="300" cy="110" r="12"/>
          </g>
          <circle cx="300" cy="380" r="260" fill="none" stroke="#C6A15B" stroke-width=".5" opacity=".2"/>
        </svg>
      </div>
    </div>
    <div class="philosophy__content">
      <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> Philosophy</p>
      <blockquote class="philosophy__quote" data-split>
        “The best legal strategy in sport is the one that keeps the focus on the game.”
      </blockquote>
      <div class="philosophy__pillars" data-stagger>
        <div class="pillar"><span class="pillar__num">I.</span><h3>Discretion</h3><p>Every matter handled with absolute confidentiality.</p></div>
        <div class="pillar"><span class="pillar__num">II.</span><h3>Precision</h3><p>Deep command of FIFA, CAS and national regulations.</p></div>
        <div class="pillar"><span class="pillar__num">III.</span><h3>Conviction</h3><p>Clear advice and determined representation.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ LATEST ARTICLES ============ -->
<?php if ($articles): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> Insights</p>
        <h2 class="h2" data-split>Latest <em>articles</em></h2>
      </div>
      <a class="link-arrow" href="<?= url('articles') ?>" data-reveal>All articles <i aria-hidden="true">→</i></a>
    </div>
    <div class="articles-grid">
      <?php foreach ($articles as $a) { require APP . '/views/partials/article-card.php'; } ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ GALLERY TEASER ============ -->
<?php if ($gallery): ?>
<section class="section gallery-teaser section--dark2">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> Gallery</p>
        <h2 class="h2" data-split>Moments <em>&amp; milestones</em></h2>
      </div>
      <a class="link-arrow" href="<?= url('gallery') ?>" data-reveal>View gallery <i aria-hidden="true">→</i></a>
    </div>
    <div class="teaser-grid">
      <?php foreach ($gallery as $i => $g): ?>
        <a class="teaser-item teaser-item--<?= $i + 1 ?>" href="<?= url('gallery') ?>" data-cursor="View">
          <div class="teaser-item__media img-reveal" data-reveal-img>
            <img src="<?= e($g['thumb'] ?: $g['file']) ?>" alt="<?= e($g['caption'] ?? '') ?>" loading="lazy" decoding="async" data-parallax-img>
          </div>
          <?php if (!empty($g['caption'])): ?><span class="teaser-item__caption"><?= e($g['caption']) ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
