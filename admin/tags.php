<?php
/* Painel: criar, renomear e excluir tags */
require dirname(__DIR__) . '/inc/auth.php';
require __DIR__ . '/_layout.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = (string) ($_POST['acao'] ?? '');
    $name = trim(preg_replace('/\s+/', ' ', mb_substr((string) ($_POST['nome'] ?? ''), 0, 40)));
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'criar') {
        if ($name === '') flash('Digite o nome da tag.', 'erro');
        elseif (find_tag(slugify($name))) flash('Já existe uma tag com esse nome.', 'erro');
        else {
            db()->prepare('INSERT INTO tags (name, slug) VALUES (?, ?)')->execute([$name, slugify($name)]);
            flash('Tag “' . $name . '” criada.');
        }
    } elseif ($action === 'renomear' && $id) {
        $slug = slugify($name);
        $other = find_tag($slug);
        if ($name === '') flash('O nome da tag não pode ficar vazio.', 'erro');
        elseif ($other && (int) $other['id'] !== $id) flash('Já existe outra tag com esse nome.', 'erro');
        else {
            db()->prepare('UPDATE tags SET name = ?, slug = ? WHERE id = ?')->execute([$name, $slug, $id]);
            flash('Tag atualizada.');
        }
    } elseif ($action === 'excluir' && $id) {
        db()->prepare('DELETE FROM tags WHERE id = ?')->execute([$id]);
        flash('Tag excluída. Os artigos continuam no site, só sem essa tag.');
    }
    redirect('/admin/tags.php');
}

$tags = all_tags();
admin_top('Tags', 'tags');
?>
<header class="adm-head">
  <div>
    <span class="tag">Organização</span>
    <h1>Suas <em>tags</em></h1>
    <p class="muted">As tags agrupam os artigos por assunto. No blog, o leitor clica numa tag e vê todos os artigos dela.</p>
  </div>
</header>

<form class="tag-new box" method="post">
  <?= csrf_field() ?>
  <input type="hidden" name="acao" value="criar">
  <label class="fld"><span>Nova tag</span><input name="nome" maxlength="40" placeholder="Ex.: Licença Sanitária" required></label>
  <button class="btn btn--copper btn--sm" type="submit"><svg><use href="#i-plus"/></svg> Criar tag</button>
</form>

<?php if (!$tags): ?>
  <div class="adm-empty">
    <span class="ico"><svg><use href="#i-tag"/></svg></span>
    <h2>Nenhuma tag ainda.</h2>
    <p class="muted">Crie aqui ou direto no editor do artigo.</p>
  </div>
<?php else: ?>
  <ul class="tag-list">
    <?php foreach ($tags as $t): ?>
    <li>
      <form class="tag-row" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
        <input type="hidden" name="acao" value="renomear">
        <input class="tag-row__name" name="nome" value="<?= e($t['name']) ?>" maxlength="40" aria-label="Nome da tag" required>
        <span class="pill pill--line"><?= (int) $t['total'] ?> artigo<?= $t['total'] == 1 ? '' : 's' ?></span>
        <a class="link" href="<?= e(url('/blog/?tag=' . $t['slug'])) ?>" target="_blank" rel="noopener">ver no blog</a>
        <button class="btn btn--line btn--sm" type="submit">Salvar nome</button>
      </form>
      <form method="post" data-confirm="Excluir a tag “<?= e($t['name']) ?>”? Os artigos não serão apagados.">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
        <input type="hidden" name="acao" value="excluir">
        <button class="icon-btn icon-btn--danger" type="submit" title="Excluir tag" aria-label="Excluir tag <?= e($t['name']) ?>"><svg><use href="#i-recycle"/></svg></button>
      </form>
    </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<?php admin_bottom();
