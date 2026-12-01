<div class="photo" draggable="true" data-id="<?= e((string) $g['id']) ?>">
  <div class="photo__img"><img src="<?= e($g['thumb'] ?: $g['file']) ?>" alt="" loading="lazy" draggable="false"></div>
  <form class="photo__form" method="post" action="<?= url('admin/gallery/' . $g['id']) ?>" data-photo-form>
    <?= csrf_field() ?>
    <input class="photo__caption" name="caption" value="<?= e((string) $g['caption']) ?>" placeholder="Add a caption…" aria-label="Caption">
    <input class="photo__caption photo__caption--ar" name="caption_ar" value="<?= e((string) ($g['caption_ar'] ?? '')) ?>" placeholder="التعليق بالعربية…" aria-label="Arabic caption" dir="rtl" lang="ar">
    <input class="photo__album" name="album" value="<?= e((string) $g['album']) ?>" placeholder="Album" list="albums" aria-label="Album">
  </form>
  <form class="photo__delete" method="post" action="<?= url('admin/gallery/' . $g['id'] . '/delete') ?>" data-photo-delete>
    <?= csrf_field() ?>
    <button type="submit" aria-label="Delete photo" title="Delete photo">✕</button>
  </form>
  <span class="photo__handle" aria-hidden="true">⋮⋮</span>
  <span class="photo__saved" aria-live="polite"></span>
</div>
