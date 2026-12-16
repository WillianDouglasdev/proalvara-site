<?php
/* Feed RSS do blog (/blog/feed.xml) */
require dirname(__DIR__) . '/inc/blog.php';
$posts = list_posts(null, null, 1, 20)['posts'];
header('Content-Type: application/rss+xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
  <title>Blog Pró Alvará</title>
  <link><?= e(abs_url('/blog/')) ?></link>
  <atom:link href="<?= e(abs_url('/blog/feed.xml')) ?>" rel="self" type="application/rss+xml"/>
  <description>Orientações sobre regularização sanitária para clínicas e consultórios.</description>
  <language>pt-BR</language>
<?php foreach ($posts as $p): ?>
  <item>
    <title><?= e($p['title']) ?></title>
    <link><?= e(abs_url('/blog/' . $p['slug'])) ?></link>
    <guid><?= e(abs_url('/blog/' . $p['slug'])) ?></guid>
    <pubDate><?= date(DATE_RSS, strtotime($p['published_at'])) ?></pubDate>
    <description><?= e($p['summary']) ?></description>
<?php foreach ($p['tags'] as $t): ?>
    <category><?= e($t['name']) ?></category>
<?php endforeach; ?>
  </item>
<?php endforeach; ?>
</channel>
</rss>
