<?php
/* Painel: lista de artigos */
require dirname(__DIR__) . '/inc/auth.php';
require __DIR__ . '/_layout.php';
$user = require_login();

$filter = in_array($_GET['status'] ?? '', ['published', 'draft', 'scheduled'], true) ? $_GET['status'] : 'all';
$q = trim((string) ($_GET['q'] ?? ''));
$now = now();

$where = '1=1';
$params = [];
if ($filter === 'published') { $where .= " AND p.status = 'published' AND p.published_at <= :now"; $params[':now'] = $now; }
if ($filter === 'scheduled') { $where .= " AND p.status = 'published' AND p.published_at > :now"; $params[':now'] = $now; }
if ($filter === 'draft') { $where .= " AND p.status = 'draft'"; }
if ($q !== '') { $where .= ' AND p.title LIKE :q'; $params[':q'] = '%' . $q . '%'; }

$st = db()->prepare("SELECT p.* FROM posts p WHERE $where ORDER BY (p.status = 'draft') DESC, COALESCE(p.published_at, p.updated_at) DESC");
$st->execute($params);
$posts = hydrate($st->fetchAll());

$counts = db()->query("SELECT
    COUNT(*) AS total,
    SUM(status = 'published' AND published_at <= '$now') AS published,
    SUM(status = 'published' AND published_at > '$now') AS scheduled,
    SUM(status = 'draft') AS draft
  FROM posts")->fetch();

// Qual artigo aparece em destaque na home agora
$home = home_posts(2);
$featuredId = $home['featured']['id'] ?? 0;
$homeIds = array_merge([$featuredId], array_column($home['recent'], 'id'));
$chosen = (int) db()->query("SELECT id FROM posts WHERE featured = 1 LIMIT 1")->fetchColumn();

admin_top('Artigos', 'posts');
?>
<header class="adm-head">
  <div>
    <span class="tag">Olá, <?= e(explode(' ', $user['name'])[0]) ?></span>
    <h1>Seus <em>artigos</em></h1>
  </div>
  <a class="btn btn--copper" href="<?= url('/admin/editar.php') ?>"><svg><use href="#i-plus"/></svg> Novo artigo</a>
</header>

<section class="adm-home-preview">
  <div>
    <strong>Na página inicial agora</strong>
    <p class="muted">O artigo com <span class="star-inline"><svg><use href="#i-star"/></svg></span> aparece grande, em destaque. Os 2 publicados mais recentes aparecem ao lado.
      <?php if (!$chosen && $featuredId): ?>Como nenhum foi escolhido, o mais recente fica em destaque.<?php endif; ?></p>
  </div>
  <ol>
    <?php if (!$featuredId): ?><li class="muted">Nenhum artigo publicado ainda. A seção do blog só aparece na home depois do primeiro.</li><?php endif; ?>
    <?php if ($featuredId): ?><li><span class="pill pill--copper">Destaque</span> <?= e($home['featured']['title']) ?></li><?php endif; ?>
    <?php foreach ($home['recent'] as $r): ?><li><span class="pill">Recente</span> <?= e($r['title']) ?></li><?php endforeach; ?>
  </ol>
</section>

<div class="adm-toolbar">
  <nav class="adm-tabs" aria-label="Filtrar artigos">
    <?php foreach (['all' => ['Todos', $counts['total']], 'published' => ['Publicados', $counts['published']], 'scheduled' => ['Agendados', $counts['scheduled']], 'draft' => ['Rascunhos', $counts['draft']]] as $k => [$label, $n]): ?>
      <a href="<?= url('/admin/' . ($k === 'all' ? '' : '?status=' . $k)) ?>"<?= $filter === $k ? ' class="is-active"' : '' ?>><?= $label ?> <small><?= (int) $n ?></small></a>
    <?php endforeach; ?>
  </nav>
  <form class="adm-search" method="get">
    <?php if ($filter !== 'all'): ?><input type="hidden" name="status" value="<?= e($filter) ?>"><?php endif; ?>
    <svg><use href="#i-search"/></svg>
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar pelo título" aria-label="Buscar pelo título">
  </form>
</div>

<?php if (!$posts): ?>
  <div class="adm-empty">
    <span class="ico"><svg><use href="#i-doc"/></svg></span>
    <h2><?= $q !== '' || $filter !== 'all' ? 'Nenhum artigo encontrado.' : 'Ainda não tem nenhum artigo.' ?></h2>
    <p class="muted">Clique em “Novo artigo” para escrever o primeiro.</p>
    <a class="btn btn--copper btn--sm" href="<?= url('/admin/editar.php') ?>"><svg><use href="#i-plus"/></svg> Novo artigo</a>
  </div>
<?php else: ?>
  <ul class="adm-posts">
    <?php foreach ($posts as $p):
      $scheduled = $p['status'] === 'published' && $p['published_at'] > $now;
      $isLive = $p['status'] === 'published' && !$scheduled;
    ?>
    <li class="adm-post">
      <a class="adm-post__img" href="<?= url('/admin/editar.php?id=' . (int) $p['id']) ?>"><img src="<?= e(cover_url($p)) ?>" alt="" loading="lazy"></a>
      <div class="adm-post__info">
        <div class="adm-post__badges">
          <?php if ($scheduled): ?><span class="pill pill--blue">Agendado · <?= e(date('d/m/Y H:i', strtotime($p['published_at']))) ?></span>
          <?php elseif ($isLive): ?><span class="pill pill--green">Publicado</span>
          <?php else: ?><span class="pill">Rascunho</span><?php endif; ?>
          <?php if (in_array($p['id'], $homeIds)): ?><span class="pill pill--copper">Na home</span><?php endif; ?>
          <?php foreach ($p['tags'] as $t): ?><span class="pill pill--line"><?= e($t['name']) ?></span><?php endforeach; ?>
        </div>
        <a class="adm-post__title" href="<?= url('/admin/editar.php?id=' . (int) $p['id']) ?>"><?= e($p['title']) ?></a>
        <small class="muted">
          <?= $p['published_at'] ? e(date_br($p['published_at'])) : 'Criado em ' . e(date_br($p['created_at'])) ?>
          · editado <?= e(date('d/m H:i', strtotime($p['updated_at']))) ?>
          · <?= (int) $p['minutes'] ?> min de leitura
        </small>
      </div>
      <div class="adm-post__actions">
        <form method="post" action="<?= url('/admin/acoes.php') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
          <input type="hidden" name="acao" value="destaque">
          <button class="icon-btn<?= $p['featured'] ? ' is-on' : '' ?>" type="submit"
            title="<?= $p['featured'] ? 'Tirar do destaque' : ($isLive ? 'Colocar em destaque na home' : 'Publique o artigo para poder destacar') ?>"
            aria-label="<?= $p['featured'] ? 'Tirar do destaque' : 'Colocar em destaque na home' ?>"
            <?= !$p['featured'] && !$isLive ? 'disabled' : '' ?>><svg><use href="#i-star"/></svg></button>
        </form>
        <a class="icon-btn" href="<?= url('/admin/editar.php?id=' . (int) $p['id']) ?>" title="Editar" aria-label="Editar"><svg><use href="#i-doc"/></svg></a>
        <?php if ($isLive): ?><a class="icon-btn" href="<?= e($p['url']) ?>" target="_blank" rel="noopener" title="Ver no site" aria-label="Ver no site"><svg><use href="#i-eye"/></svg></a><?php endif; ?>
        <form method="post" action="<?= url('/admin/acoes.php') ?>" data-confirm="Excluir o artigo “<?= e($p['title']) ?>”? Essa ação não pode ser desfeita.">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
          <input type="hidden" name="acao" value="excluir">
          <button class="icon-btn icon-btn--danger" type="submit" title="Excluir" aria-label="Excluir"><svg><use href="#i-recycle"/></svg></button>
        </form>
      </div>
    </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<?php admin_bottom();
