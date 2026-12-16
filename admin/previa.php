<?php
/* Pré-visualização: mostra o artigo como vai ficar no site, sem salvar nada. */
require dirname(__DIR__) . '/inc/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/admin/');
check_csrf();
header('X-Frame-Options: SAMEORIGIN');

$id = (int) ($_POST['id'] ?? 0);
$saved = null;
if ($id) {
    $st = db()->prepare('SELECT * FROM posts WHERE id = ?');
    $st->execute([$id]);
    $saved = $st->fetch() ?: null;
}

$title = trim(preg_replace('/\s+/', ' ', (string) ($_POST['titulo'] ?? ''))) ?: 'Artigo sem título';
$date = trim((string) ($_POST['data'] ?? ''));
$tagIds = array_map('intval', (array) ($_POST['tags'] ?? []));
$tags = [];
if ($tagIds) {
    $tags = db()->query('SELECT id, name, slug FROM tags WHERE id IN (' . implode(',', $tagIds) . ') ORDER BY name')->fetchAll();
}
foreach (array_filter(array_map('trim', explode(',', (string) ($_POST['novas_tags'] ?? '')))) as $n) {
    $tags[] = ['id' => 0, 'name' => $n, 'slug' => slugify($n)];
}

$content = clean_html((string) ($_POST['conteudo'] ?? ''));
$excerpt = trim(mb_substr((string) ($_POST['resumo'] ?? ''), 0, 300));
$post = [
    'id' => $id,
    'title' => $title,
    'slug' => slugify((string) ($_POST['slug'] ?? '') ?: $title),
    'excerpt' => $excerpt,
    'content' => $content,
    'cover' => !empty($_POST['remover_capa']) ? '' : ($saved['cover'] ?? ''),
    'cover_alt' => trim((string) ($_POST['capa_alt'] ?? '')),
    'status' => 'draft',
    'published_at' => $date !== '' && strtotime($date) ? date('Y-m-d H:i:s', strtotime($date)) : now(),
    'created_at' => $saved['created_at'] ?? now(),
    'updated_at' => now(),
    'tags' => $tags,
    'minutes' => reading_time($content),
    'summary' => $excerpt !== '' ? $excerpt : excerpt_from($content),
];
$post['url'] = url('/blog/' . $post['slug']);
$preview = true;

require dirname(__DIR__) . '/inc/post-view.php';
