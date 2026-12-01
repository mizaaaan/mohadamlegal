<?php
$shareUrl = full_lurl('articles/' . $article['slug']);
$title = tr($article, 'title');
$fallback = is_fallback($article, 'body');
$langAttr = $fallback ? ' lang="en" dir="ltr"' : '';
?>
<div class="read-progress" aria-hidden="true"><i data-read-progress></i></div>

<article class="post">
  <header class="post__header">
    <div class="hero__glow" aria-hidden="true"></div>
    <div class="container container--narrow">
      <?php if ($article['status'] !== 'published'): ?>
        <p class="notice"><?= e(t('article.draft')) ?></p>
      <?php endif; ?>
      <a class="back-link" href="<?= lurl('articles') ?>" data-hero-fade><?= e(t('article.back')) ?></a>
      <div class="article-card__meta" data-hero-fade>
        <?php if ($article['category']): ?><a class="tag" href="<?= lurl('articles') ?>?category=<?= urlencode($article['category']) ?>"><?= e(term($article['category'])) ?></a><?php endif; ?>
        <time datetime="<?= e(format_date($article['published_at'], 'Y-m-d')) ?>"><?= e(ldate($article['published_at'])) ?></time>
        <span class="dot"></span><span><?= e(t('articles.min', ['n' => reading_time(tr($article, 'body'))])) ?></span>
      </div>
      <h1 class="post__title" data-split data-split-hero<?= is_fallback($article, 'title') ? ' lang="en" dir="ltr"' : '' ?>><?= e($title) ?></h1>
      <?php if (tr($article, 'excerpt') !== ''): ?><p class="post__lead" data-hero-fade<?= is_fallback($article, 'excerpt') ? ' lang="en" dir="ltr"' : '' ?>><?= e(tr($article, 'excerpt')) ?></p><?php endif; ?>
      <div class="post__author" data-hero-fade>
        <span class="post__avatar"><?php if (setting('portrait')): ?><img src="<?= e(setting('portrait')) ?>" alt=""><?php else: ?>MA<?php endif; ?></span>
        <span><strong><?= e(sl('site_name')) ?></strong><br><span class="muted"><?= e(sl('site_title')) ?></span></span>
      </div>
    </div>
  </header>

  <?php if ($article['cover']): ?>
    <figure class="container post__cover img-reveal" data-reveal-img>
      <img src="<?= e($article['cover']) ?>" alt="" loading="eager" data-parallax-img>
    </figure>
  <?php endif; ?>

  <div class="container container--narrow post__layout">
    <aside class="share" aria-label="<?= e(t('article.share')) ?>">
      <span class="share__label"><?= e(t('article.share')) ?></span>
      <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($shareUrl) ?>" target="_blank" rel="noopener" aria-label="LinkedIn">in</a>
      <a href="https://x.com/intent/tweet?url=<?= urlencode($shareUrl) ?>&text=<?= urlencode($title) ?>" target="_blank" rel="noopener" aria-label="X">𝕏</a>
      <a href="https://wa.me/?text=<?= urlencode($title . ' ' . $shareUrl) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">wa</a>
      <button type="button" data-copy="<?= e($shareUrl) ?>" aria-label="<?= e(t('article.copy')) ?>">⧉</button>
    </aside>
    <div>
      <?php if ($fallback): ?><p class="notice notice--soft"><?= e(t('article.only_en')) ?></p><?php endif; ?>
      <div class="prose" data-prose<?= $langAttr ?>>
        <?= tr($article, 'body') /* sanitized on save */ ?>
      </div>
    </div>
  </div>

  <div class="container container--narrow">
    <div class="author-box" data-reveal>
      <span class="post__avatar post__avatar--lg"><?php if (setting('portrait')): ?><img src="<?= e(setting('portrait')) ?>" alt=""><?php else: ?>MA<?php endif; ?></span>
      <div>
        <p class="eyebrow"><?= e(t('article.written_by')) ?></p>
        <h2 class="author-box__name"><?= e(sl('site_name')) ?></h2>
        <p class="muted"><?= e(sl('site_title')) ?>. <?= e(t('article.author_note')) ?></p>
        <a class="link-arrow" href="<?= lurl('contact') ?>"><?= e(t('nav.contact')) ?> <i aria-hidden="true">→</i></a>
      </div>
    </div>
  </div>
</article>

<?php if ($related): ?>
<section class="section section--dark2">
  <div class="container">
    <div class="section-head">
      <h2 class="h2" data-split><?= t('article.continue') ?></h2>
      <a class="link-arrow" href="<?= lurl('articles') ?>" data-reveal><?= e(t('home.all_articles')) ?> <i aria-hidden="true">→</i></a>
    </div>
    <div class="articles-grid">
      <?php foreach ($related as $a) { require APP . '/views/partials/article-card.php'; } ?>
    </div>
  </div>
</section>
<?php endif; ?>
