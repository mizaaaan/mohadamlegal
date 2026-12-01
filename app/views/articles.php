<?php
$eyebrow = t('articles.eyebrow');
$num = '03';
$heading = t('articles.title');
$lead = t('articles.lead');
require APP . '/views/partials/page-hero.php';

$qs = fn (array $extra) => '?' . http_build_query(array_filter(array_merge(['category' => $category, 'q' => $search], $extra), fn ($v) => $v !== '' && $v !== null && $v !== 1));
?>

<section class="section section--tight">
  <div class="container">
    <div class="filters" data-reveal>
      <div class="chips">
        <a class="chip<?= $category === '' ? ' is-active' : '' ?>" href="<?= lurl('articles') . ($search !== '' ? '?q=' . urlencode($search) : '') ?>"><?= e(t('articles.all')) ?></a>
        <?php foreach ($categories as $c): ?>
          <a class="chip<?= $category === $c ? ' is-active' : '' ?>" href="<?= lurl('articles') . $qs(['category' => $c, 'page' => null]) ?>"><?= e(term($c)) ?></a>
        <?php endforeach; ?>
      </div>
      <form class="search" action="<?= lurl('articles') ?>" method="get" role="search">
        <?php if ($category !== ''): ?><input type="hidden" name="category" value="<?= e($category) ?>"><?php endif; ?>
        <label class="sr-only" for="article-search"><?= e(t('articles.search')) ?></label>
        <input id="article-search" type="search" name="q" value="<?= e($search) ?>" placeholder="<?= e(t('articles.search')) ?>">
        <button type="submit" aria-label="<?= e(t('articles.search')) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
        </button>
      </form>
    </div>

    <?php if (!$articles): ?>
      <?php
        $filtered = $search !== '' || $category !== '';
        $emptyTitle = t($filtered ? 'articles.nomatch_title' : 'articles.empty_title');
        $emptyText = t($filtered ? 'articles.nomatch_text' : 'articles.empty_text');
        $emptyLink = $filtered ? lurl('articles') : lurl('contact');
        $emptyLinkText = t($filtered ? 'articles.view_all' : 'articles.get_in_touch');
        require APP . '/views/partials/empty.php';
      ?>
    <?php else: ?>
      <?php
        $first = null;
        if ($page === 1 && $category === '' && $search === '') {
            $first = array_shift($articles);
        }
      ?>
      <?php if ($first): $fb = is_fallback($first, 'title'); ?>
        <article class="feature-article" data-reveal>
          <a class="feature-article__link" href="<?= lurl('articles/' . $first['slug']) ?>" data-cursor="<?= e(t('cursor.read')) ?>">
            <div class="feature-article__media img-reveal" data-reveal-img>
              <?php if ($first['cover']): ?><img src="<?= e($first['cover']) ?>" alt="" loading="eager" data-parallax-img><?php else: ?><div class="article-card__fallback"><span>MA</span></div><?php endif; ?>
            </div>
            <div class="feature-article__body">
              <div class="article-card__meta">
                <span class="tag"><?= e(t('articles.latest')) ?></span>
                <?php if ($first['category']): ?><span class="tag tag--outline"><?= e(term($first['category'])) ?></span><?php endif; ?>
                <?php if ($fb): ?><span class="tag tag--outline" lang="en">EN</span><?php endif; ?>
              </div>
              <h2 class="feature-article__title"<?= $fb ? ' lang="en" dir="ltr"' : '' ?>><?= e(tr($first, 'title')) ?></h2>
              <p class="feature-article__excerpt"<?= $fb ? ' lang="en" dir="ltr"' : '' ?>><?= e(tr($first, 'excerpt') ?: excerpt(tr($first, 'body'), 220)) ?></p>
              <div class="article-card__meta">
                <time datetime="<?= e(format_date($first['published_at'], 'Y-m-d')) ?>"><?= e(ldate($first['published_at'])) ?></time>
                <span class="dot"></span><span><?= e(t('articles.min', ['n' => reading_time(tr($first, 'body'))])) ?></span>
              </div>
              <span class="btn btn--outline"><span><?= e(t('articles.read')) ?></span></span>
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
            <a class="pagination__item<?= $p === $page ? ' is-active' : '' ?>" href="<?= lurl('articles') . $qs(['page' => $p]) ?>" <?= $p === $page ? 'aria-current="page"' : '' ?>><?= $p ?></a>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
