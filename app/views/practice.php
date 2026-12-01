<?php
$eyebrow = 'Areas of practice';
$num = '02';
$heading = 'Legal expertise for<br>the <em>business of sport</em>';
$lead = 'Focused, specialist advice for clubs, athletes, federations, agents and commercial partners — in Qatar and internationally.';
require APP . '/views/partials/page-hero.php';
?>

<section class="section">
  <div class="container">
    <div class="accordion" data-accordion>
      <?php foreach ($areas as $i => $area): ?>
        <div class="acc-item" id="<?= e($area['slug']) ?>" data-reveal>
          <button class="acc-item__head" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="acc-<?= e($area['slug']) ?>" data-cursor="Open">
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
        <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> Who I represent</p>
        <h2 class="h2" data-split>Trusted by those <em>who shape</em> the game</h2>
      </div>
    </div>
    <div class="clients__list" data-stagger>
      <span>Professional clubs</span><span>Athletes</span><span>Federations</span><span>Agents &amp; intermediaries</span><span>Sponsors &amp; brands</span><span>Event organisers</span>
    </div>
  </div>
</section>

<section class="section process">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow" data-reveal><span class="eyebrow__line"></span> How we work</p>
        <h2 class="h2" data-split>A clear process,<br><em>from first call to resolution</em></h2>
      </div>
    </div>
    <ol class="process__steps" data-stagger>
      <li class="step"><span class="step__num">01</span><h3>Consultation</h3><p>A confidential conversation to understand your situation and objectives.</p></li>
      <li class="step"><span class="step__num">02</span><h3>Assessment</h3><p>Review of contracts, regulations and evidence to identify risks and options.</p></li>
      <li class="step"><span class="step__num">03</span><h3>Strategy</h3><p>A clear, written plan of action with realistic outcomes and timelines.</p></li>
      <li class="step"><span class="step__num">04</span><h3>Resolution</h3><p>Negotiation, drafting or representation — until the matter is closed.</p></li>
    </ol>
  </div>
</section>
