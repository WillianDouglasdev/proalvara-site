<?php
/* Ações rápidas da lista: destacar e excluir artigo */
require dirname(__DIR__) . '/inc/auth.php';
require dirname(__DIR__) . '/inc/upload.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/admin/');
check_csrf();

$id = (int) ($_POST['id'] ?? 0);
$st = db()->prepare('SELECT * FROM posts WHERE id = ?');
$st->execute([$id]);
$post = $st->fetch();
if (!$post) { flash('Artigo não encontrado.', 'erro'); redirect('/admin/'); }

$back = (string) ($_POST['voltar'] ?? '/admin/');
if (strpos($back, '/admin/') !== 0) $back = '/admin/';

switch ($_POST['acao'] ?? '') {
    case 'destaque':
        if ($post['featured']) {
            db()->prepare('UPDATE posts SET featured = 0 WHERE id = ?')->execute([$id]);
            flash('O artigo saiu do destaque. Agora o mais recente aparece em destaque na home.');
        } elseif ($post['status'] === 'published' && $post['published_at'] <= now()) {
            set_featured($id);
            flash('Pronto! “' . $post['title'] . '” agora é o destaque da página inicial.');
        } else {
            flash('Publique o artigo antes de colocá-lo em destaque.', 'erro');
        }
        break;

    case 'excluir':
        db()->prepare('DELETE FROM posts WHERE id = ?')->execute([$id]);
        delete_image($post['cover']);
        flash('Artigo “' . $post['title'] . '” excluído.');
        $back = '/admin/';
        break;
}
redirect($back);
