<?php
/* Seção "Blog" da página inicial: 1 artigo em destaque (escolhido no painel) + 2 recentes.
   Se ainda não houver artigo publicado, a seção não aparece. */
if (empty($home['featured'])) return;
$f = $home['featured'];
?>
<!-- ===================== BLOG ===================== -->
<section class="blog-home section" id="blog">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="tag reveal">Blog Pró Alvará</span>
        <h2 class="h2 reveal" data-delay="1">Conteúdo para sua clínica <em>ficar em dia.</em></h2>
      </div>
      <a class="btn btn--sm reveal" data-delay="2" href="<?= url('/blog/') ?>">Ver todos os artigos <svg><use href="#i-arrow"/></svg></a>
    </div>

    <div class="blog-home__grid<?= $home['recent'] ? '' : ' blog-home__grid--solo' ?>">
      <a class="post-feature reveal" data-delay="1" href="<?= e($f['url']) ?>">
        <img src="<?= e(cover_url($f)) ?>" alt="<?= e($f['cover_alt']) ?>" loading="lazy">
        <div class="post-feature__body">
          <span class="post-feature__label"><svg><use href="#i-star"/></svg> Em destaque</span>
          <?php if ($f['tags']): ?><span class="post-tag post-tag--dark"><?= e($f['tags'][0]['name']) ?></span><?php endif; ?>
          <h3><?= e($f['title']) ?></h3>
          <p><?= e($f['summary']) ?></p>
          <span class="post-meta post-meta--light"><?= e(date_br($f['published_at'], false)) ?> · <?= (int) $f['minutes'] ?> min de leitura</span>
          <span class="post-feature__more">Ler artigo <svg><use href="#i-arrow"/></svg></span>
        </div>
      </a>

      <?php if ($home['recent']): ?>
      <div class="blog-home__list">
        <?php foreach ($home['recent'] as $i => $p): ?>
        <a class="post-card post-card--row reveal" data-delay="<?= $i + 2 ?>" href="<?= e($p['url']) ?>">
          <span class="post-card__img"><img src="<?= e(cover_url($p)) ?>" alt="<?= e($p['cover_alt']) ?>" loading="lazy"></span>
          <span class="post-card__body">
            <?php if ($p['tags']): ?><span class="post-tag"><?= e($p['tags'][0]['name']) ?></span><?php endif; ?>
            <h3><?= e($p['title']) ?></h3>
            <span class="post-meta"><?= e(date_br($p['published_at'], false)) ?> · <?= (int) $p['minutes'] ?> min de leitura</span>
          </span>
        </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

