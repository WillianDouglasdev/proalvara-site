<?php
/* Página do artigo. Usada pelo site (blog/post.php) e pela pré-visualização do painel (admin/previa.php).
   Variáveis: $post, $preview */
$related = related_posts($post, 3);
$link = abs_url('/blog/' . $post['slug']);
$cover = cover_url($post);
$coverAbs = cover_abs($post);

$pageTitle = $post['title'] . ' | Blog Pró Alvará';
$pageDesc = $post['summary'];
$canonical = $link;
$ogImage = $coverAbs;
$ogType = 'article';
$navCurrent = 'blog';
if ($preview) $robots = 'noindex, nofollow';
$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $post['title'],
    'description' => $post['summary'],
    'image' => $coverAbs,
    'datePublished' => $post['published_at'] ? date('c', strtotime($post['published_at'])) : null,
    'dateModified' => date('c', strtotime($post['updated_at'])),
    'mainEntityOfPage' => $link,
    'author' => ['@type' => 'Organization', 'name' => 'Pró Alvará Consultoria Sanitária'],
    'publisher' => ['@type' => 'Organization', 'name' => 'Pró Alvará', 'logo' => ['@type' => 'ImageObject', 'url' => abs_url('/assets/img/favicon.png')]],
    'keywords' => implode(', ', array_column($post['tags'], 'name')),
];

$waText = rawurlencode('Olá! Li o artigo "' . $post['title'] . '" no site e quero conversar sobre a minha clínica.');
$shareWa = 'https://api.whatsapp.com/send?text=' . rawurlencode($post['title'] . ' ' . $link);
$shareIn = 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode($link);
$shareFb = 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($link);

require dirname(__DIR__) . '/inc/head.php';
?>
<main id="conteudo">

<?php if ($preview): ?>
  <div class="preview-bar">Pré-visualização: nada foi salvo ainda. Feche esta aba para voltar ao editor.</div>
<?php endif; ?>

<!-- ===================== TOPO DO ARTIGO ===================== -->
<section class="page-hero page-hero--post">
  <div class="hero__bg" aria-hidden="true">
    <span class="glow glow--1"></span><span class="glow glow--2"></span>
  </div>
  <div class="container page-hero__inner page-hero__inner--post">
    <nav class="crumbs reveal" aria-label="Você está em">
      <a href="<?= url('/') ?>">Início</a><span>/</span><a href="<?= url('/blog/') ?>">Blog</a>
      <?php if ($post['tags']): ?><span>/</span><a href="<?= e(url('/blog/?tag=' . $post['tags'][0]['slug'])) ?>"><?= e($post['tags'][0]['name']) ?></a><?php endif; ?>
    </nav>
    <?php if ($post['tags']): ?>
    <div class="post-tags reveal" data-delay="1">
      <?php foreach ($post['tags'] as $t): ?><a class="post-tag post-tag--dark" href="<?= e(url('/blog/?tag=' . $t['slug'])) ?>"><?= e($t['name']) ?></a><?php endforeach; ?>
    </div>
    <?php endif; ?>
    <h1 class="page-hero__title page-hero__title--post reveal" data-delay="1"><?= e($post['title']) ?></h1>
    <div class="post-byline reveal" data-delay="2">
      <img src="<?= url('/assets/img/monograma.png') ?>" alt="" class="post-byline__mono">
      <span><strong>Pró Alvará</strong><small>Consultoria sanitária</small></span>
      <span class="post-byline__sep"></span>
      <span class="post-meta post-meta--light"><svg><use href="#i-calendar"/></svg> <?= e(date_br($post['published_at'] ?: $post['created_at'])) ?></span>
      <span class="post-meta post-meta--light"><svg><use href="#i-clock"/></svg> <?= (int) $post['minutes'] ?> min de leitura</span>
    </div>
  </div>
</section>

<!-- ===================== CONTEÚDO ===================== -->
<article class="post section">
  <div class="container">
    <figure class="post__cover reveal">
      <img src="<?= e($cover) ?>" alt="<?= e($post['cover_alt']) ?>">
    </figure>

    <div class="post__layout">
      <aside class="post__share" aria-label="Compartilhar">
        <span>Compartilhe</span>
        <a href="<?= e($shareWa) ?>" target="_blank" rel="noopener" aria-label="Compartilhar no WhatsApp"><svg><use href="#i-wa"/></svg></a>
        <a href="<?= e($shareIn) ?>" target="_blank" rel="noopener" aria-label="Compartilhar no LinkedIn"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M6.5 8.5h-3v12h3zM5 3.5a1.75 1.75 0 1 0 0 3.5 1.75 1.75 0 0 0 0-3.5zM20.5 13.6c0-3.2-1.7-5.3-4.4-5.3-1.6 0-2.6.8-3.1 1.6V8.5h-3v12h3v-6.3c0-1.6.6-2.8 2.1-2.8 1.4 0 2.4 1 2.4 2.9v6.2h3z"/></svg></a>
        <a href="<?= e($shareFb) ?>" target="_blank" rel="noopener" aria-label="Compartilhar no Facebook"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M13.5 21v-7.5H16l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5h1.5V4.4c-.3 0-1.2-.1-2.2-.1-2.2 0-3.8 1.4-3.8 3.9v2.3H8v3h2.5V21z"/></svg></a>
        <button type="button" class="js-copy" data-url="<?= e($link) ?>" aria-label="Copiar link do artigo"><svg><use href="#i-link"/></svg></button>
      </aside>

      <div class="prose">
        <?php if ($post['excerpt'] !== ''): ?><p class="prose__lead"><?= e($post['excerpt']) ?></p><?php endif; ?>
        <?= $post['content'] /* HTML já limpo ao salvar (clean_html) */ ?>

        <div class="post__help">
          <span class="ico"><svg><use href="#i-chat"/></svg></span>
          <div>
            <strong>Ficou com alguma dúvida sobre a sua clínica?</strong>
            <p>Conte para a gente a sua situação e receba uma orientação direta, sem compromisso.</p>
          </div>
          <a class="btn btn--copper btn--sm" href="https://api.whatsapp.com/send?phone=<?= e((string) cfg('whatsapp')) ?>&amp;text=<?= e($waText) ?>" target="_blank" rel="noopener">Falar no WhatsApp <svg><use href="#i-arrow"/></svg></a>
        </div>
      </div>
    </div>
  </div>
</article>

<?php if ($related): ?>
<!-- ===================== LEIA TAMBÉM ===================== -->
<section class="related section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="tag reveal">Leia também</span>
        <h2 class="h2 reveal" data-delay="1">Mais conteúdo para <em>sua clínica.</em></h2>
      </div>
      <a class="btn btn--sm reveal" data-delay="2" href="<?= url('/blog/') ?>">Ver todos os artigos <svg><use href="#i-arrow"/></svg></a>
    </div>
    <div class="posts-grid">
      <?php foreach ($related as $i => $p) { $delay = $i + 1; require dirname(__DIR__) . '/inc/post-card.php'; } ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require dirname(__DIR__) . '/inc/cta.php'; ?>

</main>

<?php require dirname(__DIR__) . '/inc/footer.php'; ?>
</body>
</html>
