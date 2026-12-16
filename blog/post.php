<?php
/* Pró Alvará — página de um artigo (/blog/nome-do-artigo) */
require dirname(__DIR__) . '/inc/blog.php';

$slug = slugify((string) ($_GET['slug'] ?? ''));

$post = find_post($slug);
if (!$post) not_found();
$preview = false;

require dirname(__DIR__) . '/inc/post-view.php';
