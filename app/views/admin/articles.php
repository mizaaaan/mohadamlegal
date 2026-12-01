<div class="toolbar">
  <div class="tabs">
    <a class="tab<?= $status === '' ? ' is-active' : '' ?>" href="<?= url('admin/articles') ?>">All</a>
    <a class="tab<?= $status === 'published' ? ' is-active' : '' ?>" href="<?= url('admin/articles?status=published') ?>">Published</a>
    <a class="tab<?= $status === 'draft' ? ' is-active' : '' ?>" href="<?= url('admin/articles?status=draft') ?>">Drafts</a>
  </div>
  <a class="abtn abtn--primary" href="<?= url('admin/articles/new') ?>">+ New article</a>
</div>

<?php if (!$articles): ?>
  <div class="panel empty-state">
    <h3>No articles here yet</h3>
    <p>Write your first article. You can save it as a draft and publish it when it is ready.</p>
    <a class="abtn abtn--primary" href="<?= url('admin/articles/new') ?>">Write an article</a>
  </div>
<?php else: ?>
  <div class="table">
    <?php foreach ($articles as $a): ?>
      <div class="row">
        <a class="row__thumb" href="<?= url('admin/articles/' . $a['id']) ?>">
          <?php if ($a['cover']): ?><img src="<?= e($a['cover']) ?>" alt=""><?php else: ?><span>MA</span><?php endif; ?>
        </a>
        <div class="row__main">
          <a class="row__title" href="<?= url('admin/articles/' . $a['id']) ?>"><?= e($a['title']) ?></a>
          <div class="row__meta">
            <em class="pill pill--<?= e($a['status']) ?>"><?= e(ucfirst($a['status'])) ?></em>
            <?php if ($a['featured']): ?><em class="pill">Featured</em><?php endif; ?>
            <?php if ($a['category']): ?><span><?= e($a['category']) ?></span><?php endif; ?>
            <span><?= $a['published_at'] ? e(format_date($a['published_at'], 'j M Y')) : 'Not published' ?></span>
          </div>
        </div>
        <div class="row__actions">
          <a class="abtn abtn--sm" href="<?= url('articles/' . $a['slug']) ?>" target="_blank" rel="noopener"><?= $a['status'] === 'published' ? 'View' : 'Preview' ?></a>
          <a class="abtn abtn--sm" href="<?= url('admin/articles/' . $a['id']) ?>">Edit</a>
          <form method="post" action="<?= url('admin/articles/' . $a['id'] . '/delete') ?>" data-confirm="Delete this article permanently?">
            <?= csrf_field() ?><button class="abtn abtn--sm abtn--danger" type="submit">Delete</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
