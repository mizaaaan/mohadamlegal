<?php /** Elegant empty state. Vars: $emptyTitle (HTML allowed), $emptyText, $emptyLink, $emptyLinkText */ ?>
<div class="empty" data-reveal>
  <svg class="empty__mark" viewBox="0 0 120 120" fill="none" aria-hidden="true">
    <circle cx="60" cy="60" r="56" stroke="currentColor" stroke-width="1"/>
    <circle cx="60" cy="60" r="46" stroke="currentColor" stroke-width=".5" opacity=".4"/>
    <path d="M30 82V38l15 28 15-28v44M66 82l12-44 12 44M70 68h16" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"/>
  </svg>
  <p class="empty__title"><?= $emptyTitle ?></p>
  <p class="muted"><?= e($emptyText) ?></p>
  <?php if (!empty($emptyLink)): ?>
    <a class="link-arrow" href="<?= e($emptyLink) ?>"><?= e($emptyLinkText) ?> <i aria-hidden="true">→</i></a>
  <?php endif; ?>
</div>
