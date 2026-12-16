<?php
/* =========================================================
   Pró Alvará — núcleo do blog (banco de dados e funções)
   ========================================================= */

declare(strict_types=1);

if (defined('PA_BLOG')) return;
define('PA_BLOG', true);

$GLOBALS['PA_CONFIG'] = require dirname(__DIR__) . '/config.php';
date_default_timezone_set(cfg('timezone') ?: 'America/Sao_Paulo');
mb_internal_encoding('UTF-8');

function cfg(string $key)
{
    return $GLOBALS['PA_CONFIG'][$key] ?? null;
}

/** Monta um link interno respeitando a subpasta do site. */
function url(string $path = '/'): string
{
    return rtrim((string) cfg('base_path'), '/') . $path;
}

/** Link absoluto (para compartilhamento, canonical e sitemap). */
function abs_url(string $path = '/'): string
{
    return rtrim((string) cfg('site_url'), '/') . $path;
}

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* ---------------------------------------------------------
   Banco de dados (SQLite)
   --------------------------------------------------------- */
function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;

    $path = (string) cfg('db_path');
    $dir = dirname($path);
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $pdo = new PDO('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA journal_mode = WAL');
    migrate($pdo);
    return $pdo;
}

function migrate(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS posts (
            id           INTEGER PRIMARY KEY AUTOINCREMENT,
            title        TEXT NOT NULL,
            slug         TEXT NOT NULL UNIQUE,
            excerpt      TEXT NOT NULL DEFAULT '',
            content      TEXT NOT NULL DEFAULT '',
            cover        TEXT NOT NULL DEFAULT '',
            cover_alt    TEXT NOT NULL DEFAULT '',
            status       TEXT NOT NULL DEFAULT 'draft',
            featured     INTEGER NOT NULL DEFAULT 0,
            published_at TEXT,
            created_at   TEXT NOT NULL,
            updated_at   TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS tags (
            id   INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE
        );
        CREATE TABLE IF NOT EXISTS post_tags (
            post_id INTEGER NOT NULL REFERENCES posts(id) ON DELETE CASCADE,
            tag_id  INTEGER NOT NULL REFERENCES tags(id) ON DELETE CASCADE,
            PRIMARY KEY (post_id, tag_id)
        );
        CREATE TABLE IF NOT EXISTS users (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            name       TEXT NOT NULL,
            email      TEXT NOT NULL UNIQUE,
            password   TEXT NOT NULL,
            created_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS login_attempts (
            ip TEXT NOT NULL,
            at INTEGER NOT NULL
        );
        CREATE INDEX IF NOT EXISTS idx_posts_pub ON posts(status, published_at);
    ");
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

/* ---------------------------------------------------------
   Textos e datas
   --------------------------------------------------------- */
function slugify(string $text): string
{
    $text = mb_strtolower(trim($text));
    if (class_exists('Transliterator')) {
        $t = Transliterator::create('Any-Latin; Latin-ASCII');
        if ($t) $text = $t->transliterate($text);
    } else {
        $text = strtr($text, [
            'á'=>'a','à'=>'a','â'=>'a','ã'=>'a','ä'=>'a','é'=>'e','ê'=>'e','è'=>'e','ë'=>'e',
            'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i','ó'=>'o','ò'=>'o','ô'=>'o','õ'=>'o','ö'=>'o',
            'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c','ñ'=>'n',
        ]);
    }
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim((string) $text, '-') ?: 'artigo';
}

function unique_slug(string $table, string $slug, int $ignoreId = 0): string
{
    $base = $slug;
    $i = 2;
    $st = db()->prepare("SELECT COUNT(*) FROM $table WHERE slug = ? AND id != ?");
    while (true) {
        $st->execute([$slug, $ignoreId]);
        if (!(int) $st->fetchColumn()) return $slug;
        $slug = $base . '-' . $i++;
    }
}

function date_br(?string $date, bool $long = true): string
{
    if (!$date) return '';
    $ts = strtotime($date);
    $m = ['janeiro','fevereiro','março','abril','maio','junho','julho','agosto','setembro','outubro','novembro','dezembro'];
    $mes = $m[(int) date('n', $ts) - 1];
    return $long
        ? date('j', $ts) . ' de ' . $mes . ' de ' . date('Y', $ts)
        : date('d', $ts) . ' ' . mb_substr($mes, 0, 3) . ' ' . date('Y', $ts);
}

function reading_time(string $html): int
{
    $words = str_word_count(strip_tags($html), 0, 'áàâãéêíóôõúçÁÀÂÃÉÊÍÓÔÕÚÇ');
    return max(1, (int) ceil($words / 200));
}

function excerpt_from(string $html, int $len = 180): string
{
    $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8')));
    if (mb_strlen($text) <= $len) return $text;
    $cut = mb_substr($text, 0, $len);
    $cut = mb_substr($cut, 0, (int) mb_strrpos($cut, ' '));
    return rtrim($cut, ' ,.;:') . '…';
}

/* ---------------------------------------------------------
   Limpeza do HTML vindo do editor (só tags seguras)
   --------------------------------------------------------- */
function clean_html(string $html): string
{
    $allowed = [
        'p' => [], 'br' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [],
        'h2' => [], 'h3' => [], 'h4' => [], 'blockquote' => [], 'ul' => [], 'ol' => [], 'li' => ['data-list'],
        'a' => ['href', 'target', 'rel'], 'img' => ['src', 'alt'], 'figure' => [], 'figcaption' => [],
        'hr' => [], 'span' => [], 'pre' => [], 'code' => [],
    ];
    $html = trim($html);
    if ($html === '') return '';

    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8"><div id="pa-root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    $root = $doc->getElementById('pa-root');
    if (!$root) return '';

    $walk = function (DOMNode $node) use (&$walk, $allowed, $doc) {
        for ($i = $node->childNodes->length - 1; $i >= 0; $i--) {
            $child = $node->childNodes->item($i);
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'svg', 'math'], true)) {
                    $node->removeChild($child);
                    continue;
                }
                $walk($child);
                if (!isset($allowed[$tag])) {
                    // Mantém o texto e remove a tag
                    while ($child->firstChild) $node->insertBefore($child->firstChild, $child);
                    $node->removeChild($child);
                    continue;
                }
                foreach (iterator_to_array($child->attributes) as $attr) {
                    $name = strtolower($attr->name);
                    if (!in_array($name, $allowed[$tag], true)) { $child->removeAttribute($attr->name); continue; }
                    if (in_array($name, ['href', 'src'], true)) {
                        $v = trim($attr->value);
                        $ok = preg_match('#^(https?://|/|\#|mailto:|tel:)#i', $v) && !preg_match('#^\s*javascript:#i', $v);
                        if (!$ok) $child->removeAttribute($attr->name);
                    }
                }
                if ($tag === 'a') {
                    $href = $child->getAttribute('href');
                    if (preg_match('#^https?://#i', $href) && strpos($href, (string) cfg('site_url')) !== 0) {
                        $child->setAttribute('target', '_blank');
                        $child->setAttribute('rel', 'noopener');
                    } else {
                        $child->removeAttribute('target');
                        $child->removeAttribute('rel');
                    }
                }
                if ($tag === 'img') $child->setAttribute('loading', 'lazy');
                // Marcadores vazios que o editor coloca dentro das listas
                if ($tag === 'span' && !$child->hasChildNodes()) { $node->removeChild($child); continue; }
                // O editor guarda listas com marcadores como <ol data-list="bullet">: vira <ul> de verdade
                if ($tag === 'ol') {
                    $items = $child->getElementsByTagName('li');
                    $bullets = 0;
                    foreach ($items as $li) if ($li->getAttribute('data-list') === 'bullet') $bullets++;
                    if ($items->length && $bullets === $items->length) {
                        $ul = $doc->createElement('ul');
                        while ($child->firstChild) $ul->appendChild($child->firstChild);
                        $node->replaceChild($ul, $child);
                        $child = $ul;
                    }
                }
            } elseif ($child instanceof DOMComment) {
                $node->removeChild($child);
            }
        }
    };
    $walk($root);

    $out = '';
    foreach ($root->childNodes as $c) $out .= $doc->saveHTML($c);
    // Parágrafos vazios que o editor deixa no fim
    $out = preg_replace('#(<p><br></p>\s*)+$#', '', $out);
    return trim((string) $out);
}

/* ---------------------------------------------------------
   Consultas de artigos
   --------------------------------------------------------- */
const PUBLISHED = "p.status = 'published' AND p.published_at <= :now";

function hydrate(array $posts): array
{
    if (!$posts) return [];
    $ids = array_column($posts, 'id');
    $in = implode(',', array_map('intval', $ids));
    $rows = db()->query("SELECT pt.post_id, t.id, t.name, t.slug FROM post_tags pt JOIN tags t ON t.id = pt.tag_id WHERE pt.post_id IN ($in) ORDER BY t.name")->fetchAll();
    $byPost = [];
    foreach ($rows as $r) $byPost[$r['post_id']][] = ['id' => $r['id'], 'name' => $r['name'], 'slug' => $r['slug']];
    foreach ($posts as &$p) {
        $p['tags'] = $byPost[$p['id']] ?? [];
        $p['minutes'] = reading_time($p['content']);
        $p['url'] = url('/blog/' . $p['slug']);
        $p['summary'] = $p['excerpt'] !== '' ? $p['excerpt'] : excerpt_from($p['content']);
    }
    return $posts;
}

/** Destaque escolhido no painel (ou o mais recente) + os recentes, para a home. */
function home_posts(int $recent = 2): array
{
    $now = now();
    $st = db()->prepare("SELECT p.* FROM posts p WHERE " . PUBLISHED . " ORDER BY p.featured DESC, p.published_at DESC LIMIT 1");
    $st->execute([':now' => $now]);
    $featured = $st->fetch() ?: null;
    if (!$featured) return ['featured' => null, 'recent' => []];

    $st = db()->prepare("SELECT p.* FROM posts p WHERE " . PUBLISHED . " AND p.id != :id ORDER BY p.published_at DESC LIMIT :lim");
    $st->bindValue(':now', $now);
    $st->bindValue(':id', $featured['id'], PDO::PARAM_INT);
    $st->bindValue(':lim', $recent, PDO::PARAM_INT);
    $st->execute();
    $list = hydrate(array_merge([$featured], $st->fetchAll()));
    return ['featured' => array_shift($list), 'recent' => $list];
}

function list_posts(?string $tag, ?string $q, int $page, int $perPage): array
{
    $where = PUBLISHED;
    $params = [':now' => now()];
    if ($tag) {
        $where .= " AND p.id IN (SELECT pt.post_id FROM post_tags pt JOIN tags t ON t.id = pt.tag_id WHERE t.slug = :tag)";
        $params[':tag'] = $tag;
    }
    if ($q) {
        $where .= " AND (p.title LIKE :q OR p.excerpt LIKE :q OR p.content LIKE :q)";
        $params[':q'] = '%' . $q . '%';
    }
    $st = db()->prepare("SELECT COUNT(*) FROM posts p WHERE $where");
    $st->execute($params);
    $total = (int) $st->fetchColumn();

    $st = db()->prepare("SELECT p.* FROM posts p WHERE $where ORDER BY p.published_at DESC LIMIT :lim OFFSET :off");
    foreach ($params as $k => $v) $st->bindValue($k, $v);
    $st->bindValue(':lim', $perPage, PDO::PARAM_INT);
    $st->bindValue(':off', ($page - 1) * $perPage, PDO::PARAM_INT);
    $st->execute();
    return ['posts' => hydrate($st->fetchAll()), 'total' => $total, 'pages' => max(1, (int) ceil($total / $perPage))];
}

function find_post(string $slug, bool $onlyPublished = true): ?array
{
    $sql = "SELECT p.* FROM posts p WHERE p.slug = :slug";
    $params = [':slug' => $slug];
    if ($onlyPublished) { $sql .= " AND " . PUBLISHED; $params[':now'] = now(); }
    $st = db()->prepare($sql);
    $st->execute($params);
    $row = $st->fetch();
    return $row ? hydrate([$row])[0] : null;
}

function related_posts(array $post, int $limit = 3): array
{
    $tagIds = array_map('intval', array_column($post['tags'], 'id'));
    $now = now();
    $rows = [];
    if ($tagIds) {
        $in = implode(',', $tagIds);
        $st = db()->prepare("SELECT p.*, COUNT(pt.tag_id) AS score FROM posts p JOIN post_tags pt ON pt.post_id = p.id AND pt.tag_id IN ($in)
            WHERE " . PUBLISHED . " AND p.id != :id GROUP BY p.id ORDER BY score DESC, p.published_at DESC LIMIT :lim");
        $st->bindValue(':now', $now);
        $st->bindValue(':id', $post['id'], PDO::PARAM_INT);
        $st->bindValue(':lim', $limit, PDO::PARAM_INT);
        $st->execute();
        $rows = $st->fetchAll();
    }
    if (count($rows) < $limit) {
        $skip = array_merge([(int) $post['id']], array_map('intval', array_column($rows, 'id')));
        $st = db()->prepare("SELECT p.* FROM posts p WHERE " . PUBLISHED . " AND p.id NOT IN (" . implode(',', $skip) . ") ORDER BY p.published_at DESC LIMIT :lim");
        $st->bindValue(':now', $now);
        $st->bindValue(':lim', $limit - count($rows), PDO::PARAM_INT);
        $st->execute();
        $rows = array_merge($rows, $st->fetchAll());
    }
    return hydrate($rows);
}

/** Tags com quantidade de artigos publicados. */
function public_tags(): array
{
    $st = db()->prepare("SELECT t.*, COUNT(p.id) AS total FROM tags t
        JOIN post_tags pt ON pt.tag_id = t.id JOIN posts p ON p.id = pt.post_id AND " . PUBLISHED . "
        GROUP BY t.id ORDER BY total DESC, t.name");
    $st->execute([':now' => now()]);
    return $st->fetchAll();
}

function find_tag(string $slug): ?array
{
    $st = db()->prepare('SELECT * FROM tags WHERE slug = ?');
    $st->execute([$slug]);
    return $st->fetch() ?: null;
}

/** Caminho público da capa (ou imagem padrão da marca). */
function cover_url(array $post): string
{
    return $post['cover'] !== '' ? url('/' . ltrim($post['cover'], '/')) : url('/assets/img/dona-documentos.webp');
}

function cover_abs(array $post): string
{
    return abs_url('/' . ($post['cover'] !== '' ? ltrim($post['cover'], '/') : 'assets/img/dona-documentos.webp'));
}

/** Só um artigo fica em destaque por vez. */
function set_featured(int $id): void
{
    $pdo = db();
    $pdo->beginTransaction();
    $pdo->exec('UPDATE posts SET featured = 0 WHERE featured = 1');
    $pdo->prepare('UPDATE posts SET featured = 1 WHERE id = ?')->execute([$id]);
    $pdo->commit();
}

/** Liga um artigo às tags pelos ids (e cria as tags novas digitadas). */
function sync_tags(int $postId, array $tagIds, array $newNames): void
{
    $pdo = db();
    foreach ($newNames as $name) {
        $name = trim(preg_replace('/\s+/', ' ', $name));
        if ($name === '') continue;
        $name = mb_substr($name, 0, 40);
        $slug = slugify($name);
        $tag = find_tag($slug);
        if (!$tag) {
            $pdo->prepare('INSERT INTO tags (name, slug) VALUES (?, ?)')->execute([$name, $slug]);
            $tagIds[] = (int) $pdo->lastInsertId();
        } else {
            $tagIds[] = (int) $tag['id'];
        }
    }
    $pdo->prepare('DELETE FROM post_tags WHERE post_id = ?')->execute([$postId]);
    $ins = $pdo->prepare('INSERT OR IGNORE INTO post_tags (post_id, tag_id) SELECT ?, id FROM tags WHERE id = ?');
    foreach (array_unique(array_map('intval', $tagIds)) as $tid) $ins->execute([$postId, $tid]);
}

function all_tags(): array
{
    return db()->query('SELECT t.*, (SELECT COUNT(*) FROM post_tags pt WHERE pt.tag_id = t.id) AS total FROM tags t ORDER BY t.name COLLATE NOCASE')->fetchAll();
}

function not_found(): void
{
    http_response_code(404);
    $pageTitle = 'Página não encontrada | Pró Alvará';
    require __DIR__ . '/404.php';
    exit;
}
