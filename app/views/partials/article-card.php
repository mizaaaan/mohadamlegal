<?php /** @var array $a */ $fallback = is_fallback($a, 'title'); ?>
<article class="article-card" data-reveal>
  <a class="article-card__link" href="<?= lurl('articles/' . $a['slug']) ?>" data-cursor="<?= e(t('cursor.read')) ?>">
    <div class="article-card__media img-reveal" data-reveal-img>
      <?php if (!empty($a['cover'])): ?>
        <img src="<?= e($a['cover']) ?>" alt="" loading="lazy" decoding="async">
      <?php else: ?>
        <div class="article-card__fallback"><span>MA</span></div>
      <?php endif; ?>
    </div>
    <div class="article-card__meta">
      <?php if (!empty($a['category'])): ?><span class="tag"><?= e(term($a['category'])) ?></span><?php endif; ?>
      <time datetime="<?= e(format_date($a['published_at'], 'Y-m-d')) ?>"><?= e(ldate($a['published_at'], 'short')) ?></time>
      <span class="dot"></span>
      <span><?= e(t('articles.min', ['n' => reading_time(tr($a, 'body'))])) ?></span>
      <?php if ($fallback): ?><span class="tag tag--outline" lang="en">EN</span><?php endif; ?>
    </div>
    <h3 class="article-card__title"<?= $fallback ? ' lang="en" dir="ltr"' : '' ?>><?= e(tr($a, 'title')) ?></h3>
    <p class="article-card__excerpt"<?= $fallback ? ' lang="en" dir="ltr"' : '' ?>><?= e(tr($a, 'excerpt') ?: excerpt(tr($a, 'body'), 140)) ?></p>
    <span class="article-card__more"><?= e(t('articles.read')) ?> <i aria-hidden="true">→</i></span>
  </a>
</article>
