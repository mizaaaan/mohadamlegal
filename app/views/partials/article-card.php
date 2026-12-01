<?php /** @var array $a */ ?>
<article class="article-card" data-reveal>
  <a class="article-card__link" href="<?= url('articles/' . $a['slug']) ?>" data-cursor="Read">
    <div class="article-card__media img-reveal" data-reveal-img>
      <?php if (!empty($a['cover'])): ?>
        <img src="<?= e($a['cover']) ?>" alt="" loading="lazy" decoding="async">
      <?php else: ?>
        <div class="article-card__fallback"><span>MA</span></div>
      <?php endif; ?>
    </div>
    <div class="article-card__meta">
      <?php if (!empty($a['category'])): ?><span class="tag"><?= e($a['category']) ?></span><?php endif; ?>
      <time datetime="<?= e(format_date($a['published_at'], 'Y-m-d')) ?>"><?= e(format_date($a['published_at'], 'j M Y')) ?></time>
      <span class="dot"></span>
      <span><?= reading_time($a['body']) ?> min read</span>
    </div>
    <h3 class="article-card__title"><?= e($a['title']) ?></h3>
    <p class="article-card__excerpt"><?= e($a['excerpt'] ?: excerpt($a['body'], 140)) ?></p>
    <span class="article-card__more">Read article <i aria-hidden="true">→</i></span>
  </a>
</article>
