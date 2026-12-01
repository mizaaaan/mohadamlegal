<?php
$a = $article ?? [];
$pub = !empty($a['published_at']) ? date('Y-m-d\TH:i', strtotime($a['published_at'])) : '';
?>
<?php foreach ($errors as $err): ?><div class="flash flash--error"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="editor-layout" data-article-form>
  <?= csrf_field() ?>
  <div class="editor-main">
    <input class="title-input" name="title" placeholder="Article title" value="<?= e($a['title'] ?? '') ?>" required autofocus>
    <label class="f f--inline"><span>Short summary (shown on article cards)</span>
      <textarea name="excerpt" rows="2" maxlength="500" placeholder="One or two sentences that introduce the article"><?= e($a['excerpt'] ?? '') ?></textarea>
    </label>

    <div class="editor-wrap">
      <div id="editor" data-editor><?= $a['body'] ?? '' ?></div>
    </div>
    <input type="hidden" name="body" data-editor-input>
    <p class="hint">Tip: use the <strong>H2 / H3</strong> buttons for headings, the quote button for highlighted quotes, and the image button to add photos inside the article.</p>
  </div>

  <aside class="editor-side">
    <section class="panel">
      <h3 class="panel__title">Publish</h3>
      <label class="f"><span>Status</span>
        <select name="status">
          <option value="draft" <?= ($a['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draft (not visible)</option>
          <option value="published" <?= ($a['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published (visible to everyone)</option>
        </select>
      </label>
      <label class="f"><span>Publish date</span><input type="datetime-local" name="published_at" value="<?= e($pub) ?>"></label>
      <p class="hint">Leave empty to use the current time. A future date schedules the article.</p>
      <label class="check"><input type="checkbox" name="featured" value="1" <?= !empty($a['featured']) ? 'checked' : '' ?>> <span>Feature on home page</span></label>
      <div class="actions actions--stack">
        <button class="abtn abtn--primary abtn--block" type="submit">Save</button>
        <?php if (!empty($a['id'])): ?>
          <a class="abtn abtn--block" href="<?= url('articles/' . $a['slug']) ?>" target="_blank" rel="noopener">Preview on website ↗</a>
        <?php endif; ?>
      </div>
    </section>

    <section class="panel">
      <h3 class="panel__title">Cover image</h3>
      <div class="cover-drop" data-cover-drop>
        <?php if (!empty($a['cover'])): ?><img src="<?= e($a['cover']) ?>" alt="" data-cover-preview><?php else: ?><img alt="" data-cover-preview hidden><?php endif; ?>
        <span class="cover-drop__text">Click or drop an image<br><small>JPG, PNG or WebP · landscape works best</small></span>
        <input type="file" name="cover" accept="image/jpeg,image/png,image/webp" data-cover-input>
      </div>
      <?php if (!empty($a['cover'])): ?><label class="check"><input type="checkbox" name="remove_cover" value="1"> <span>Remove cover image</span></label><?php endif; ?>
    </section>

    <section class="panel">
      <h3 class="panel__title">Category</h3>
      <input class="input" name="category" list="categories" value="<?= e($a['category'] ?? '') ?>" placeholder="e.g. Transfers">
      <datalist id="categories"><?php foreach ($categories as $c): ?><option value="<?= e($c) ?>"><?php endforeach; ?></datalist>
    </section>

    <details class="panel">
      <summary class="panel__title">SEO (optional)</summary>
      <label class="f"><span>Web address</span><input name="slug" value="<?= e($a['slug'] ?? '') ?>" placeholder="auto-generated-from-title"></label>
      <label class="f"><span>Search title</span><input name="meta_title" value="<?= e($a['meta_title'] ?? '') ?>" maxlength="255"></label>
      <label class="f"><span>Search description</span><textarea name="meta_description" rows="3" maxlength="320"><?= e($a['meta_description'] ?? '') ?></textarea></label>
    </details>
  </aside>
</form>
