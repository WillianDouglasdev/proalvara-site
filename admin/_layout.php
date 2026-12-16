<?php
/* Moldura do painel: menu lateral + topo. Use admin_top('Título', 'menu-ativo') e admin_bottom(). */

function admin_top(string $title, string $active = '', array $opts = []): void
{
    $u = current_user();
    $flash = take_flash();
    ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($title) ?> | Painel Pró Alvará</title>
  <link rel="icon" type="image/png" href="<?= url('/assets/img/favicon.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <?php if (!empty($opts['editor'])): ?><link rel="stylesheet" href="<?= url('/admin/vendor/quill/quill.snow.css') ?>"><?php endif; ?>
  <link rel="stylesheet" href="<?= url('/assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= url('/admin/admin.css') ?>">
</head>
<body class="adm<?= $u ? '' : ' adm--auth' ?>">
<?php require dirname(__DIR__) . '/inc/sprite.php'; ?>
<?php if ($u): ?>
<aside class="adm-side">
  <a class="adm-side__brand" href="<?= url('/admin/') ?>">
    <img src="<?= url('/assets/img/logo-w.png') ?>" alt="Pró Alvará" width="150" height="21">
    <small>Painel do blog</small>
  </a>
  <nav class="adm-nav">
    <a href="<?= url('/admin/') ?>"<?= $active === 'posts' ? ' class="is-active"' : '' ?>><svg><use href="#i-doc"/></svg> Artigos</a>
    <a href="<?= url('/admin/editar.php') ?>"<?= $active === 'novo' ? ' class="is-active"' : '' ?>><svg><use href="#i-plus"/></svg> Novo artigo</a>
    <a href="<?= url('/admin/tags.php') ?>"<?= $active === 'tags' ? ' class="is-active"' : '' ?>><svg><use href="#i-tag"/></svg> Tags</a>
    <a href="<?= url('/admin/conta.php') ?>"<?= $active === 'conta' ? ' class="is-active"' : '' ?>><svg><use href="#i-lock"/></svg> Minha conta</a>
  </nav>
  <div class="adm-side__foot">
    <a href="<?= url('/blog/') ?>" target="_blank" rel="noopener"><svg><use href="#i-eye"/></svg> Ver o blog</a>
    <a href="<?= url('/admin/sair.php') ?>"><svg><use href="#i-arrow"/></svg> Sair</a>
  </div>
</aside>
<button class="adm-burger" aria-label="Abrir menu" aria-expanded="false"><span></span><span></span></button>
<?php endif; ?>
<main class="adm-main">
  <?php if ($flash): ?><div class="adm-flash adm-flash--<?= e($flash['type']) ?>" role="status"><?= e($flash['msg']) ?></div><?php endif; ?>
<?php
}

function admin_bottom(array $opts = []): void
{
    ?>
</main>
<?php if (!empty($opts['editor'])): ?><script src="<?= url('/admin/vendor/quill/quill.js') ?>"></script><?php endif; ?>
<script src="<?= url('/admin/admin.js') ?>"></script>
</body>
</html>
<?php
}
