<?php
$name = setting('site_name', 'Mohammad Adam');
$eyebrow = 'About';
$num = '01';
$heading = 'Advocate for the <em>game</em>,<br>counsel to those who play&nbsp;it';
$lead = null;
require APP . '/views/partials/page-hero.php';

$timeline = [
    ['year' => 'Present', 'title' => 'Legal Advisor — Professional Sports Club, Qatar', 'text' => 'Leading legal strategy for the club: player contracts, transfers, regulatory compliance and dispute resolution at national and international level.'],
    ['year' => '2019', 'title' => 'Sports Law Practice', 'text' => 'Advised athletes, agents and clubs across the Gulf region on employment, commercial and disciplinary matters.'],
    ['year' => '2016', 'title' => 'Specialisation in International Sports Law', 'text' => 'Advanced study of FIFA regulations, CAS jurisprudence and the governance of international sport.'],
    ['year' => '2013', 'title' => 'Admitted to Practice', 'text' => 'Began legal career in litigation and commercial law, building the foundation for a dedicated sports practice.'],
];
$credentials = [
    ['title' => 'Bachelor of Laws (LL.B.)', 'meta' => 'Faculty of Law'],
    ['title' => 'Master of Laws — International Sports Law', 'meta' => 'Postgraduate studies'],
    ['title' => 'Licensed Attorney', 'meta' => 'Bar admission'],
    ['title' => 'Member, Sports Law Associations', 'meta' => 'Professional memberships'],
];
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
        <span class="muted"><?= e(setting('site_title')) ?></span>
      </figcaption>
    </figure>

    <div class="about-bio">
      <p class="lead-serif" data-words>
        <?= e($name) ?> is a sports lawyer and the Legal Advisor to a professional sports club in Qatar, where he guides
        the club through the legal complexities of modern professional sport.
      </p>
      <div class="prose prose--light" data-reveal>
        <p>His practice sits at the intersection of law, business and sport. He advises on player employment contracts
        and international transfers, represents clients in disputes before sports tribunals, and helps organisations build
        governance frameworks that stand up to scrutiny.</p>
        <p>Known for his discretion and calm judgement, Mohammad combines a deep command of FIFA and international
        sports regulations with an understanding of what athletes and clubs need to succeed: certainty, protection and
        the freedom to focus on performance.</p>
        <p class="muted small">This biography is sample text — it can be edited to reflect his exact career history.</p>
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
        <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> Career</p>
        <h2 class="h2" data-split>A path built <em>on the field</em><br>and in the courtroom</h2>
      </div>
    </div>
    <div class="timeline" data-timeline>
      <div class="timeline__rail"><i data-timeline-progress></i></div>
      <?php foreach ($timeline as $t): ?>
        <div class="timeline__item" data-reveal>
          <span class="timeline__dot"></span>
          <span class="timeline__year"><?= e($t['year']) ?></span>
          <div class="timeline__body">
            <h3><?= e($t['title']) ?></h3>
            <p><?= e($t['text']) ?></p>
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
        <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> Credentials</p>
        <h2 class="h2" data-split>Education <em>&amp;</em> admissions</h2>
      </div>
    </div>
    <div class="credentials" data-stagger>
      <?php foreach ($credentials as $i => $c): ?>
        <div class="credential">
          <span class="credential__num"><?= sprintf('%02d', $i + 1) ?></span>
          <h3><?= e($c['title']) ?></h3>
          <p><?= e($c['meta']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="languages" data-reveal>
      <span class="languages__label">Languages</span>
      <span class="languages__list">Arabic <i>·</i> English</span>
    </div>
  </div>
</section>

<section class="section values">
  <div class="container">
    <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> What clients can expect</p>
    <div class="values__grid" data-stagger>
      <div class="value"><h3>Clarity</h3><p>Complex regulation explained in plain language, with practical recommendations.</p></div>
      <div class="value"><h3>Availability</h3><p>Sport does not wait. Neither does good counsel — especially in transfer windows.</p></div>
      <div class="value"><h3>Confidentiality</h3><p>Sensitive negotiations and disputes handled with complete discretion.</p></div>
      <div class="value"><h3>Global perspective</h3><p>Local insight in Qatar, combined with international regulatory expertise.</p></div>
    </div>
  </div>
</section>
