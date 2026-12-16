<?php
/* Painel: criar e editar artigo */
require dirname(__DIR__) . '/inc/auth.php';
require dirname(__DIR__) . '/inc/upload.php';
require __DIR__ . '/_layout.php';
require_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$post = [
    'id' => 0, 'title' => '', 'slug' => '', 'excerpt' => '', 'content' => '', 'cover' => '', 'cover_alt' => '',
    'status' => 'draft', 'featured' => 0, 'published_at' => null, 'created_at' => null, 'updated_at' => null,
];
if ($id) {
    $st = db()->prepare('SELECT * FROM posts WHERE id = ?');
    $st->execute([$id]);
    $found = $st->fetch();
    if (!$found) { flash('Artigo não encontrado.', 'erro'); redirect('/admin/'); }
    $post = $found;
}
$st = db()->prepare('SELECT tag_id FROM post_tags WHERE post_id = ?');
$st->execute([$post['id']]);
$postTagIds = array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = ($_POST['acao'] ?? '') === 'publicar' ? 'publicar' : 'rascunho';

    $post['title'] = trim(preg_replace('/\s+/', ' ', (string) ($_POST['titulo'] ?? '')));
    $post['excerpt'] = trim(mb_substr((string) ($_POST['resumo'] ?? ''), 0, 300));
    $post['content'] = clean_html((string) ($_POST['conteudo'] ?? ''));
    $post['cover_alt'] = trim(mb_substr((string) ($_POST['capa_alt'] ?? ''), 0, 200));
    $slugInput = trim((string) ($_POST['slug'] ?? ''));
    $postTagIds = array_map('intval', (array) ($_POST['tags'] ?? []));
    $newTags = array_filter(array_map('trim', explode(',', (string) ($_POST['novas_tags'] ?? ''))));
    $wantFeatured = !empty($_POST['destaque']);

    // Data de publicação (pode ser no futuro = agendado)
    $dateInput = trim((string) ($_POST['data'] ?? ''));
    $pubDate = $dateInput !== '' && strtotime($dateInput) ? date('Y-m-d H:i:s', strtotime($dateInput)) : null;

    if ($post['title'] === '') $errors[] = 'Dê um título ao artigo.';
    if ($action === 'publicar' && trim(strip_tags($post['content'])) === '') $errors[] = 'Escreva o texto do artigo antes de publicar.';

    // Capa
    $oldCover = $post['cover'];
    if (!empty($_POST['remover_capa'])) $post['cover'] = '';
    if (!$errors && !empty($_FILES['capa']['name'])) {
        try {
            $img = save_image($_FILES['capa']);
            $post['cover'] = $img['path'];
        } catch (RuntimeException $ex) {
            $errors[] = $ex->getMessage();
        }
    }

    if (!$errors) {
        $slug = unique_slug('posts', slugify($slugInput !== '' ? $slugInput : $post['title']), (int) $post['id']);
        if ($action === 'publicar') {
            $post['status'] = 'published';
            $post['published_at'] = $pubDate ?: ($post['published_at'] ?: now());
        } else {
            $post['status'] = 'draft';
            $post['published_at'] = $pubDate;
            $wantFeatured = false;
        }

        $data = [
            $post['title'], $slug, $post['excerpt'], $post['content'], $post['cover'], $post['cover_alt'],
            $post['status'], $post['published_at'], now(),
        ];
        if ($post['id']) {
            $data[] = $post['id'];
            db()->prepare('UPDATE posts SET title=?, slug=?, excerpt=?, content=?, cover=?, cover_alt=?, status=?, published_at=?, updated_at=? WHERE id=?')->execute($data);
        } else {
            $data[] = now();
            db()->prepare('INSERT INTO posts (title, slug, excerpt, content, cover, cover_alt, status, published_at, updated_at, created_at) VALUES (?,?,?,?,?,?,?,?,?,?)')->execute($data);
            $post['id'] = (int) db()->lastInsertId();
        }
        sync_tags((int) $post['id'], $postTagIds, $newTags);

        if ($wantFeatured) set_featured((int) $post['id']);
        elseif ($post['featured'] || $post['status'] === 'draft') db()->prepare('UPDATE posts SET featured = 0 WHERE id = ?')->execute([$post['id']]);

        if ($oldCover !== '' && $oldCover !== $post['cover']) delete_image($oldCover);

        $scheduled = $post['status'] === 'published' && $post['published_at'] > now();
        flash($action === 'publicar'
            ? ($scheduled ? 'Artigo agendado para ' . date('d/m/Y \à\s H:i', strtotime($post['published_at'])) . '.' : 'Artigo publicado! Já está no site.')
            : 'Rascunho salvo. Ele ainda não aparece no site.');
        redirect('/admin/editar.php?id=' . $post['id']);
    }
}

$tags = all_tags();
$isNew = !$post['id'];
$isLive = $post['status'] === 'published' && $post['published_at'] && $post['published_at'] <= now();
$isScheduled = $post['status'] === 'published' && $post['published_at'] > now();

admin_top($isNew ? 'Novo artigo' : 'Editar artigo', $isNew ? 'novo' : 'posts', ['editor' => true]);
?>
<form class="editor" method="post" enctype="multipart/form-data" id="post-form" novalidate>
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">

  <header class="adm-head adm-head--editor">
    <div>
      <a class="adm-back" href="<?= url('/admin/') ?>"><svg style="transform:scaleX(-1)"><use href="#i-arrow"/></svg> Todos os artigos</a>
      <h1><?= $isNew ? 'Novo <em>artigo</em>' : 'Editar <em>artigo</em>' ?></h1>
      <?php if (!$isNew): ?>
        <span class="pill <?= $isLive ? 'pill--green' : ($isScheduled ? 'pill--blue' : '') ?>"><?= $isLive ? 'Publicado' : ($isScheduled ? 'Agendado' : 'Rascunho') ?></span>
      <?php endif; ?>
    </div>
  </header>

  <?php if ($errors): ?>
    <div class="adm-flash adm-flash--erro" role="alert"><?= implode('<br>', array_map('e', $errors)) ?></div>
  <?php endif; ?>

  <div class="editor__grid">
    <div class="editor__main">
      <label class="fld fld--title">
        <span class="sr-only">Título</span>
        <input name="titulo" id="titulo" value="<?= e($post['title']) ?>" placeholder="Título do artigo" maxlength="150" required>
      </label>

      <div class="fld fld--slug">
        <span>Endereço:</span>
        <code><?= e(abs_url('/blog/')) ?></code>
        <input name="slug" id="slug" value="<?= e($post['slug']) ?>" placeholder="gerado-pelo-titulo" aria-label="Final do endereço do artigo" data-auto="<?= $post['slug'] === '' ? '1' : '0' ?>">
      </div>

      <label class="fld">
        <span>Resumo <small>(aparece nos cards e no Google, até 300 letras)</small></span>
        <textarea name="resumo" rows="3" maxlength="300" data-count><?= e($post['excerpt']) ?></textarea>
        <small class="fld__count"></small>
      </label>

      <div class="fld">
        <span>Texto do artigo</span>
        <div class="quill-wrap">
          <div id="quill"><?= $post['content'] ?></div>
        </div>
        <textarea name="conteudo" id="conteudo" hidden><?= e($post['content']) ?></textarea>
        <small class="muted">Dica: use “Título” e “Subtítulo” para dividir o texto em partes. Isso ajuda a leitura e o Google.</small>
      </div>
    </div>

    <aside class="editor__side">
      <div class="box">
        <h2>Publicação</h2>
        <label class="fld">
          <span>Data de publicação</span>
          <input type="datetime-local" name="data" value="<?= $post['published_at'] ? e(date('Y-m-d\TH:i', strtotime($post['published_at']))) : '' ?>">
          <small class="muted">Vazio = agora. Uma data futura deixa o artigo agendado.</small>
        </label>
        <label class="check">
          <input type="checkbox" name="destaque" value="1" <?= $post['featured'] ? 'checked' : '' ?>>
          <span><svg><use href="#i-star"/></svg> Destaque na página inicial</span>
        </label>
        <small class="muted">Só um artigo fica em destaque. Marcar este tira o destaque do anterior.</small>
        <div class="box__actions">
          <button class="btn btn--copper" type="submit" name="acao" value="publicar"><?= $isLive ? 'Atualizar artigo' : 'Publicar' ?> <svg><use href="#i-arrow"/></svg></button>
          <button class="btn btn--line" type="submit" name="acao" value="rascunho"><?= $isLive ? 'Voltar para rascunho' : 'Salvar rascunho' ?></button>
          <button class="btn btn--line" type="submit" name="acao" value="previa" formaction="<?= url('/admin/previa.php') ?>" formtarget="_blank" formnovalidate><svg><use href="#i-eye"/></svg> Pré-visualizar</button>
        </div>
      </div>

      <div class="box">
        <h2>Imagem de capa</h2>
        <label class="cover-drop<?= $post['cover'] ? ' has-img' : '' ?>">
          <img src="<?= $post['cover'] ? e(cover_url($post)) : '' ?>" alt="" id="cover-preview">
          <span class="cover-drop__hint"><svg><use href="#i-plus"/></svg> Escolher imagem<small>JPG, PNG ou WEBP, até 8 MB. Ideal: deitada (1600×900).</small></span>
          <input type="file" name="capa" accept="image/jpeg,image/png,image/webp,image/gif" id="cover-input">
        </label>
        <?php if ($post['cover']): ?>
          <label class="check check--sm"><input type="checkbox" name="remover_capa" value="1"> <span>Remover a capa</span></label>
        <?php endif; ?>
        <label class="fld">
          <span>Descrição da imagem <small>(para acessibilidade e Google)</small></span>
          <input name="capa_alt" value="<?= e($post['cover_alt']) ?>" placeholder="Ex.: Consultora revisando a pasta sanitária">
        </label>
      </div>

      <div class="box">
        <h2>Tags</h2>
        <div class="tag-picks">
          <?php foreach ($tags as $t): ?>
            <label class="tag-pick"><input type="checkbox" name="tags[]" value="<?= (int) $t['id'] ?>" <?= in_array((int) $t['id'], $postTagIds, true) ? 'checked' : '' ?>><span><?= e($t['name']) ?></span></label>
          <?php endforeach; ?>
          <?php if (!$tags): ?><small class="muted">Nenhuma tag criada ainda.</small><?php endif; ?>
        </div>
        <label class="fld">
          <span>Criar tags novas <small>(separe por vírgula)</small></span>
          <input name="novas_tags" placeholder="Ex.: Licença Sanitária, PGRSS">
        </label>
        <a class="link" href="<?= url('/admin/tags.php') ?>">Gerenciar tags</a>
      </div>

      <?php if (!$isNew): ?>
      <div class="box box--danger">
        <h2>Excluir</h2>
        <p class="muted">Apaga o artigo do site e do painel. Não dá para desfazer.</p>
        <button class="btn btn--danger btn--sm" type="submit" form="delete-form">Excluir artigo</button>
      </div>
      <?php endif; ?>
    </aside>
  </div>
</form>

<?php if (!$isNew): ?>
<form id="delete-form" method="post" action="<?= url('/admin/acoes.php') ?>" data-confirm="Excluir o artigo “<?= e($post['title']) ?>”? Essa ação não pode ser desfeita.">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
  <input type="hidden" name="acao" value="excluir">
</form>
<?php endif; ?>

<script>
  window.PA = { uploadUrl: <?= json_encode(url('/admin/upload.php')) ?>, csrf: <?= json_encode(csrf_token()) ?> };
</script>
<?php admin_bottom(['editor' => true]);
