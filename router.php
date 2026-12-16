<?php
/* Só para testar no computador: php -S localhost:8000 router.php
   Imita as regras do .htaccess. Na Hostinger este arquivo não é usado. */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/(inc|data|tools)(/|$)|^/(config|router)\.php$#', $path)) { http_response_code(403); exit('Proibido'); }
if ($path === '/sitemap.xml') { require __DIR__ . '/sitemap.php'; return true; }
if ($path === '/blog/feed.xml') { require __DIR__ . '/blog/feed.php'; return true; }
if (preg_match('#^/blog/([a-z0-9-]+)/?$#', $path, $m)) { $_GET['slug'] = $m[1]; require __DIR__ . '/blog/post.php'; return true; }
$file = __DIR__ . $path;
if (is_dir($file)) $file = rtrim($file, '/') . '/index.php';
if (is_file($file)) {
    if (substr($file, -4) === '.php') { chdir(dirname($file)); require $file; return true; }
    return false;
}
require __DIR__ . '/404.php';
