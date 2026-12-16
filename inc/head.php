<?php
/* <head> das páginas do blog. Variáveis: $pageTitle, $pageDesc, $canonical, $ogImage, $ogType, $jsonLd, $robots */
$pageTitle = $pageTitle ?? 'Blog | Pró Alvará';
$pageDesc  = $pageDesc ?? 'Dicas e orientações sobre regularização sanitária para clínicas e consultórios.';
$ogImage   = $ogImage ?? abs_url('/assets/img/og-image.jpg');
$ogType    = $ogType ?? 'website';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDesc) ?>">
  <?php if (!empty($robots)): ?><meta name="robots" content="<?= e($robots) ?>"><?php endif; ?>
  <meta name="theme-color" content="#18213c">
  <?php if (!empty($canonical)): ?><link rel="canonical" href="<?= e($canonical) ?>"><?php endif; ?>
  <link rel="icon" type="image/png" href="<?= url('/assets/img/favicon.png') ?>">
  <link rel="alternate" type="application/rss+xml" title="Blog Pró Alvará" href="<?= url('/blog/feed.xml') ?>">

  <meta property="og:type" content="<?= e($ogType) ?>">
  <meta property="og:locale" content="pt_BR">
  <meta property="og:site_name" content="Pró Alvará">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDesc) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <?php if (!empty($canonical)): ?><meta property="og:url" content="<?= e($canonical) ?>"><?php endif; ?>
  <meta name="twitter:card" content="summary_large_image">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('/assets/css/style.css') ?>">
  <?php if (!empty($jsonLd)): ?><script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script><?php endif; ?>
</head>
<body class="page-inner">
<?php require __DIR__ . '/sprite.php'; ?>

<a class="skip" href="#conteudo">Pular para o conteúdo</a>
<?php require __DIR__ . '/header.php'; ?>
