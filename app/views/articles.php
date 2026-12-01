<?php
$eyebrow = 'Articles';
$num = '03';
$heading = 'Insights on <em>sports law</em>';
$lead = 'Commentary, analysis and practical guidance on the legal issues shaping modern sport.';
require APP . '/views/partials/page-hero.php';

$qs = fn (array $extra) => '?' . http_build_query(array_filter(array_merge(['category' => $category, 'q' => $search], $extra), fn ($v) => $v !== '' && $v !== null && $v !== 1));
?>

<section class="section section--tight">
  <div class="container">
    <div class="filters" data-reveal>
      <div class="chips">
        <a class="chip<?= $category === '' ? ' is-active' : '' ?>" href="<?= url('articles') . ($search !== '' ? '?q=' . urlencode($search) : '') ?>">All</a>
        <?php foreach ($categories as $c): ?>
          <a class="chip<?= $category === $c ? ' is-active' : '' ?>" href="<?= url('articles') . $qs(['category' => $c, 'page' => null]) ?>"><?= e($c) ?></a>
        <?php endforeach; ?>
      </div>
      <form class="search" action="<?= url('articles') ?>" method="get" role="search">
        <?php if ($category !== ''): ?><input type="hidden" name="category" value="<?= e($category) ?>"><?php endif; ?>
        <label class="sr-only" for="article-search">Search articles</label>
        <input id="article-search" type="search" name="q" value="<?= e($search) ?>" placeholder="Search articles">
        <button type="submit" aria-label="Search">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
        </button>
      </form>
    </div>

    <?php if (!$articles): ?>
      <?php
        $filtered = $search !== '' || $category !== '';
        $emptyTitle = $filtered ? 'No articles match <em>your search</em>' : 'Insights are <em>on their way</em>';
        $emptyText = $filtered ? 'Try a different search term or category.' : 'Commentary and analysis on sports law will be published here soon.';
        $emptyLink = $filtered ? url('articles') : url('contact');
        $emptyLinkText = $filtered ? 'View all articles' : 'Get in touch';
        require APP . '/views/partials/empty.php';
      ?>
    <?php else: ?>
      <?php
        $first = null;
        if ($page === 1 && $category === '' && $search === '') {
            $first = array_shift($articles);
        }
      ?>
      <?php if ($first): ?>
        <article class="feature-article" data-reveal>
          <a class="feature-article__link" href="<?= url('articles/' . $first['slug']) ?>" data-cursor="Read">
            <div class="feature-article__media img-reveal" data-reveal-img>
              <?php if ($first['cover']): ?><img src="<?= e($first['cover']) ?>" alt="" loading="eager" data-parallax-img><?php else: ?><div class="article-card__fallback"><span>MA</span></div><?php endif; ?>
            </div>
            <div class="feature-article__body">
              <div class="article-card__meta">
                <span class="tag">Latest</span>
                <?php if ($first['category']): ?><span class="tag tag--outline"><?= e($first['category']) ?></span><?php endif; ?>
              </div>
              <h2 class="feature-article__title"><?= e($first['title']) ?></h2>
              <p class="feature-article__excerpt"><?= e($first['excerpt'] ?: excerpt($first['body'], 220)) ?></p>
              <div class="article-card__meta">
                <time datetime="<?= e(format_date($first['published_at'], 'Y-m-d')) ?>"><?= e(format_date($first['published_at'])) ?></time>
                <span class="dot"></span><span><?= reading_time($first['body']) ?> min read</span>
              </div>
              <span class="btn btn--outline"><span>Read article</span></span>
            </div>
          </a>
        </article>
      <?php endif; ?>

      <?php if ($articles): ?>
        <div class="articles-grid">
          <?php foreach ($articles as $a) { require APP . '/views/partials/article-card.php'; } ?>
        </div>
      <?php endif; ?>

      <?php if ($pages > 1): ?>
        <nav class="pagination" aria-label="Pagination">
          <?php for ($p = 1; $p <= $pages; $p++): ?>
            <a class="pagination__item<?= $p === $page ? ' is-active' : '' ?>" href="<?= url('articles') . $qs(['page' => $p]) ?>" <?= $p === $page ? 'aria-current="page"' : '' ?>><?= $p ?></a>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
