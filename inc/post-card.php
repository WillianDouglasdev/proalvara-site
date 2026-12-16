<?php /* Card de artigo usado na lista do blog e em "Leia também". Variável: $p */ ?>
<a class="post-card reveal" data-delay="<?= (int) ($delay ?? 1) ?>" href="<?= e($p['url']) ?>">
  <span class="post-card__img"><img src="<?= e(cover_url($p)) ?>" alt="<?= e($p['cover_alt']) ?>" loading="lazy"></span>
  <span class="post-card__body">
    <?php if ($p['tags']): ?><span class="post-tag"><?= e($p['tags'][0]['name']) ?></span><?php endif; ?>
    <h3><?= e($p['title']) ?></h3>
    <p><?= e($p['summary']) ?></p>
    <span class="post-meta"><?= e(date_br($p['published_at'], false)) ?> · <?= (int) $p['minutes'] ?> min de leitura</span>
  </span>
</a>
