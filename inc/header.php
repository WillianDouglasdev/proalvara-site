<?php
/* Cabeçalho compartilhado. Na home os links são âncoras (#sobre);
   nas páginas do blog eles voltam para a home (/#sobre). */
$onHome = $onHome ?? false;
$h = $onHome ? '' : url('/');
$navCurrent = $navCurrent ?? '';
?>
<!-- ===================== CABEÇALHO ===================== -->
<header class="header" id="topo">
  <div class="container header__inner">
    <a href="<?= $onHome ? '#inicio' : url('/') ?>" class="brand" aria-label="Pró Alvará, voltar ao início">
      <img src="<?= url('/assets/img/logo-w.png') ?>" alt="Pró Alvará" width="185" height="26">
    </a>
    <nav class="nav" aria-label="Menu principal">
      <ul class="nav__list" id="menu">
        <li><a href="<?= $h ?>#sobre">Sobre</a></li>
        <li><a href="<?= $h ?>#servicos">Serviços</a></li>
        <li><a href="<?= $h ?>#consultoria">Consultoria</a></li>
        <li><a href="<?= $h ?>#como-funciona">Como funciona</a></li>
        <li><a href="<?= $h ?>#depoimentos">Depoimentos</a></li>
        <li><a href="<?= $h ?>#faq">Dúvidas</a></li>
        <li><a href="<?= url('/blog/') ?>"<?= $navCurrent === 'blog' ? ' class="is-active" aria-current="page"' : '' ?>>Blog</a></li>
      </ul>
    </nav>
    <a class="btn btn--light btn--sm header__cta" href="https://api.whatsapp.com/send?phone=5531988760149&amp;text=Ol%C3%A1!%20Vim%20pelo%20site%20e%20quero%20regularizar%20minha%20cl%C3%ADnica." target="_blank" rel="noopener">Fale conosco <svg><use href="#i-arrow"/></svg></a>
    <button class="burger" aria-label="Abrir menu" aria-expanded="false" aria-controls="menu"><span></span><span></span></button>
  </div>
</header>
