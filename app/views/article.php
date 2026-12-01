<?php
$shareUrl = full_url('articles/' . $article['slug']);
$shareText = $article['title'];
?>
<div class="read-progress" aria-hidden="true"><i data-read-progress></i></div>

<article class="post">
  <header class="post__header">
    <div class="hero__glow" aria-hidden="true"></div>
    <div class="container container--narrow">
      <?php if ($article['status'] !== 'published'): ?>
        <p class="notice">Draft preview — this article is not public yet.</p>
      <?php endif; ?>
      <a class="back-link" href="<?= url('articles') ?>" data-hero-fade>← All articles</a>
      <div class="article-card__meta" data-hero-fade>
        <?php if ($article['category']): ?><a class="tag" href="<?= url('articles') ?>?category=<?= urlencode($article['category']) ?>"><?= e($article['category']) ?></a><?php endif; ?>
        <time datetime="<?= e(format_date($article['published_at'], 'Y-m-d')) ?>"><?= e(format_date($article['published_at'])) ?></time>
        <span class="dot"></span><span><?= reading_time($article['body']) ?> min read</span>
      </div>
      <h1 class="post__title" data-split data-split-hero><?= e($article['title']) ?></h1>
      <?php if ($article['excerpt']): ?><p class="post__lead" data-hero-fade><?= e($article['excerpt']) ?></p><?php endif; ?>
      <div class="post__author" data-hero-fade>
        <span class="post__avatar"><?php if (setting('portrait')): ?><img src="<?= e(setting('portrait')) ?>" alt=""><?php else: ?>MA<?php endif; ?></span>
        <span><strong><?= e(setting('site_name')) ?></strong><br><span class="muted"><?= e(setting('site_title')) ?></span></span>
      </div>
    </div>
  </header>

  <?php if ($article['cover']): ?>
    <figure class="container post__cover img-reveal" data-reveal-img>
      <img src="<?= e($article['cover']) ?>" alt="" loading="eager" data-parallax-img>
    </figure>
  <?php endif; ?>

  <div class="container container--narrow post__layout">
    <aside class="share" aria-label="Share this article">
      <span class="share__label">Share</span>
      <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($shareUrl) ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn">in</a>
      <a href="https://x.com/intent/tweet?url=<?= urlencode($shareUrl) ?>&text=<?= urlencode($shareText) ?>" target="_blank" rel="noopener" aria-label="Share on X">𝕏</a>
      <a href="https://wa.me/?text=<?= urlencode($shareText . ' ' . $shareUrl) ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp">wa</a>
      <button type="button" data-copy="<?= e($shareUrl) ?>" aria-label="Copy link">⧉</button>
    </aside>
    <div class="prose" data-prose>
      <?= $article['body'] /* sanitized on save */ ?>
    </div>
  </div>

  <div class="container container--narrow">
    <div class="author-box" data-reveal>
      <span class="post__avatar post__avatar--lg"><?php if (setting('portrait')): ?><img src="<?= e(setting('portrait')) ?>" alt=""><?php else: ?>MA<?php endif; ?></span>
      <div>
        <p class="eyebrow">Written by</p>
        <h2 class="author-box__name"><?= e(setting('site_name')) ?></h2>
        <p class="muted"><?= e(setting('site_title')) ?>. For advice on a specific matter, please get in touch.</p>
        <a class="link-arrow" href="<?= url('contact') ?>">Contact <i aria-hidden="true">→</i></a>
      </div>
    </div>
  </div>
</article>

<?php if ($related): ?>
<section class="section section--dark2">
  <div class="container">
    <div class="section-head">
      <h2 class="h2" data-split>Continue <em>reading</em></h2>
      <a class="link-arrow" href="<?= url('articles') ?>" data-reveal>All articles <i aria-hidden="true">→</i></a>
    </div>
    <div class="articles-grid">
      <?php foreach ($related as $a) { require APP . '/views/partials/article-card.php'; } ?>
    </div>
  </div>
</section>
<?php endif; ?>
