<?php
/* Pró Alvará — lista de todos os artigos (/blog/) */
require dirname(__DIR__) . '/inc/blog.php';

$tagSlug = isset($_GET['tag']) ? slugify((string) $_GET['tag']) : null;
$q = trim(mb_substr((string) ($_GET['q'] ?? ''), 0, 80));
$page = max(1, (int) ($_GET['pagina'] ?? 1));

$tag = $tagSlug ? find_tag($tagSlug) : null;
if ($tagSlug && !$tag) not_found();

$result = list_posts($tag['slug'] ?? null, $q !== '' ? $q : null, $page, (int) cfg('per_page'));
$tags = public_tags();

function blog_link(?string $tag, string $q = '', int $page = 1): string
{
    $params = [];
    if ($tag) $params['tag'] = $tag;
    if ($q !== '') $params['q'] = $q;
    if ($page > 1) $params['pagina'] = $page;
    return url('/blog/') . ($params ? '?' . http_build_query($params) : '');
}

$pageTitle = $tag ? $tag['name'] . ' | Blog Pró Alvará' : 'Blog | Pró Alvará Consultoria Sanitária';
$pageDesc = $tag
    ? 'Artigos sobre ' . $tag['name'] . ' para clínicas e consultórios, com linguagem simples e direta.'
    : 'Dicas e orientações sobre Alvará, Licença Sanitária, CNES, PGRSS e fiscalização para clínicas e consultórios.';
$canonical = abs_url('/blog/') . ($tag ? '?tag=' . $tag['slug'] : '');
if ($q !== '' || $page > 1) $robots = 'noindex, follow';
$navCurrent = 'blog';

require dirname(__DIR__) . '/inc/head.php';
?>
<main id="conteudo">

<!-- ===================== TOPO DO BLOG ===================== -->
<section class="page-hero">
  <div class="hero__bg" aria-hidden="true">
    <span class="glow glow--1"></span><span class="glow glow--2"></span>
    <img class="hero__mono" src="<?= url('/assets/img/monograma.png') ?>" alt="">
  </div>
  <div class="container page-hero__inner">
    <nav class="crumbs reveal" aria-label="Você está em">
      <a href="<?= url('/') ?>">Início</a><span>/</span>
      <?php if ($tag): ?><a href="<?= url('/blog/') ?>">Blog</a><span>/</span><span aria-current="page"><?= e($tag['name']) ?></span>
      <?php else: ?><span aria-current="page">Blog</span><?php endif; ?>
    </nav>
    <span class="tag tag--dark reveal" data-delay="1"><?= $tag ? 'Tag' : 'Blog Pró Alvará' ?></span>
    <h1 class="page-hero__title reveal" data-delay="1">
      <?php if ($tag): ?><?= e($tag['name']) ?>
      <?php else: ?>Regularização sanitária,<br><em>sem complicação.</em><?php endif; ?>
    </h1>
    <p class="hero__lead reveal" data-delay="2">
      Orientações práticas sobre alvará, licença, documentos e fiscalização, escritas para quem cuida de pacientes e não tem tempo a perder.
    </p>
    <form class="search reveal" data-delay="3" action="<?= url('/blog/') ?>" method="get" role="search">
      <?php if ($tag): ?><input type="hidden" name="tag" value="<?= e($tag['slug']) ?>"><?php endif; ?>
      <svg aria-hidden="true"><use href="#i-search"/></svg>
      <label class="sr-only" for="busca">Buscar no blog</label>
      <input id="busca" type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar artigos (ex.: licença sanitária)">
      <button class="btn btn--copper btn--sm" type="submit">Buscar</button>
    </form>
  </div>
</section>

<!-- ===================== ARTIGOS ===================== -->
<section class="blog-list section">
  <div class="container">
    <?php if ($tags): ?>
    <div class="chips reveal" role="list" aria-label="Filtrar por tag">
      <a role="listitem" class="chip<?= !$tag ? ' is-active' : '' ?>" href="<?= e(blog_link(null, $q)) ?>">Todos</a>
      <?php foreach ($tags as $t): ?>
        <a role="listitem" class="chip<?= $tag && $tag['id'] == $t['id'] ? ' is-active' : '' ?>" href="<?= e(blog_link($t['slug'], $q)) ?>"><?= e($t['name']) ?> <small><?= (int) $t['total'] ?></small></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($q !== ''): ?>
      <p class="blog-list__info"><?= (int) $result['total'] ?> resultado<?= $result['total'] == 1 ? '' : 's' ?> para “<strong><?= e($q) ?></strong>” · <a href="<?= e(blog_link($tag['slug'] ?? null)) ?>">limpar busca</a></p>
    <?php endif; ?>

    <?php if ($result['posts']): ?>
      <div class="posts-grid">
        <?php foreach ($result['posts'] as $i => $p) { $delay = $i % 3 + 1; require dirname(__DIR__) . '/inc/post-card.php'; } ?>
      </div>

      <?php if ($result['pages'] > 1): ?>
      <nav class="pager" aria-label="Páginas">
        <?php for ($n = 1; $n <= $result['pages']; $n++): ?>
          <?php if ($n === $page): ?><span class="is-active" aria-current="page"><?= $n ?></span>
          <?php else: ?><a href="<?= e(blog_link($tag['slug'] ?? null, $q, $n)) ?>"><?= $n ?></a><?php endif; ?>
        <?php endfor; ?>
      </nav>
      <?php endif; ?>
    <?php else: ?>
      <div class="empty">
        <span class="ico"><svg><use href="#i-book"/></svg></span>
        <h2><?= $q !== '' ? 'Nenhum artigo encontrado.' : 'Em breve, novos artigos por aqui.' ?></h2>
        <p class="muted"><?= $q !== '' ? 'Tente outra palavra ou veja todos os artigos.' : 'Enquanto isso, chame a gente no WhatsApp e tire sua dúvida direto com a consultora.' ?></p>
        <?php if ($q !== ''): ?><a class="btn btn--sm" href="<?= url('/blog/') ?>">Ver todos os artigos</a><?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require dirname(__DIR__) . '/inc/cta.php'; ?>

</main>

<?php require dirname(__DIR__) . '/inc/footer.php'; ?>
</body>
</html>
