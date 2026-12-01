<section class="panel uploader" data-uploader>
  <div class="uploader__drop" data-drop>
    <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M24 32V12M16 20l8-8 8 8"/><path d="M8 30v8h32v-8"/></svg>
    <strong>Drag photos here, or click to choose</strong>
    <span>You can select many photos at once. They are resized and optimised automatically.</span>
    <input type="file" accept="image/jpeg,image/png,image/webp,image/gif" multiple data-file-input>
  </div>
  <div class="uploader__opts">
    <label class="f f--inline"><span>Album for new photos</span>
      <input class="input" list="albums" data-upload-album placeholder="e.g. Awards">
    </label>
    <datalist id="albums"><?php foreach ($albums as $al): ?><option value="<?= e($al) ?>"><?php endforeach; ?></datalist>
  </div>
  <ul class="upload-list" data-upload-list></ul>
</section>

<div class="toolbar">
  <p class="hint"><strong><?= count($items) ?></strong> photos · Drag photos to change their order on the website. Click a caption to edit it.</p>
</div>

<?php if (!$items): ?>
  <div class="panel empty-state"><h3>No photos yet</h3><p>Upload photos from events, conferences, awards and more.</p></div>
<?php endif; ?>

<div class="photo-grid" data-photo-grid data-reorder-url="<?= url('admin/gallery/reorder') ?>">
  <?php foreach ($items as $g): ?>
    <?php require APP . '/views/admin/partials/photo.php'; ?>
  <?php endforeach; ?>
</div>

<template data-photo-template>
  <?php $g = ['id' => '__ID__', 'thumb' => '__THUMB__', 'file' => '__THUMB__', 'caption' => '', 'caption_ar' => '', 'album' => '']; require APP . '/views/admin/partials/photo.php'; ?>
</template>
