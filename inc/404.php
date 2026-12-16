<?php
$pageDesc = 'A página que você procurou não existe ou mudou de endereço.';
$robots = 'noindex';
require __DIR__ . '/head.php';
?>
<main id="conteudo">
<section class="page-hero page-hero--404">
  <div class="hero__bg" aria-hidden="true"><span class="glow glow--1"></span><span class="glow glow--2"></span></div>
  <div class="container page-hero__inner">
    <span class="tag tag--dark">Erro 404</span>
    <h1 class="page-hero__title">Página não <em>encontrada.</em></h1>
    <p class="hero__lead">O endereço pode ter mudado ou o artigo foi removido. Que tal ver os artigos mais recentes?</p>
    <div class="hero__actions">
      <a class="btn btn--copper" href="<?= url('/blog/') ?>">Ir para o blog <svg><use href="#i-arrow"/></svg></a>
      <a class="btn btn--ghost" href="<?= url('/') ?>">Voltar ao início</a>
    </div>
  </div>
</section>
</main>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
