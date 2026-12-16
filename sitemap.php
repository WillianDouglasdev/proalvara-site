<?php
/* Sitemap gerado na hora (/sitemap.xml): home, blog e todos os artigos publicados */
require __DIR__ . '/inc/blog.php';
$posts = list_posts(null, null, 1, 5000)['posts'];
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= e(abs_url('/')) ?></loc><changefreq>monthly</changefreq><priority>1.0</priority></url>
  <url><loc><?= e(abs_url('/blog/')) ?></loc><changefreq>weekly</changefreq><priority>0.8</priority></url>
<?php foreach ($posts as $p): ?>
  <url><loc><?= e(abs_url('/blog/' . $p['slug'])) ?></loc><lastmod><?= date('Y-m-d', strtotime($p['updated_at'])) ?></lastmod><priority>0.7</priority></url>
<?php endforeach; ?>
</urlset>
