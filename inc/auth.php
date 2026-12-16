<?php
/* =========================================================
   Pró Alvará — login do painel do blog
   ========================================================= */

declare(strict_types=1);

require_once __DIR__ . '/blog.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name('pa_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => url('/'),
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

const LOGIN_MAX_ATTEMPTS = 5;      // tentativas erradas...
const LOGIN_WINDOW = 900;          // ...em 15 minutos bloqueiam o IP por esse tempo
const SESSION_IDLE = 60 * 60 * 8;  // sai sozinho depois de 8 horas parado

function current_user(): ?array
{
    if (empty($_SESSION['uid'])) return null;
    if (time() - ($_SESSION['seen'] ?? 0) > SESSION_IDLE) { logout(); return null; }
    $_SESSION['seen'] = time();
    static $user = null;
    if ($user === null) {
        $st = db()->prepare('SELECT id, name, email FROM users WHERE id = ?');
        $st->execute([$_SESSION['uid']]);
        $user = $st->fetch() ?: null;
    }
    return $user;
}

function has_users(): bool
{
    return (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;
}

function require_login(): array
{
    $u = current_user();
    if (!$u) {
        header('Location: ' . url(has_users() ? '/admin/login.php' : '/admin/instalar.php'));
        exit;
    }
    header('X-Frame-Options: DENY');
    header('X-Robots-Tag: noindex, nofollow');
    return $u;
}

function client_ip(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function login_blocked(): bool
{
    $st = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND at > ?');
    $st->execute([client_ip(), time() - LOGIN_WINDOW]);
    return (int) $st->fetchColumn() >= LOGIN_MAX_ATTEMPTS;
}

function attempt_login(string $email, string $password): bool
{
    db()->prepare('DELETE FROM login_attempts WHERE at < ?')->execute([time() - LOGIN_WINDOW]);
    if (login_blocked()) return false;

    $st = db()->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([mb_strtolower(trim($email))]);
    $u = $st->fetch();
    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int) $u['id'];
        $_SESSION['seen'] = time();
        db()->prepare('DELETE FROM login_attempts WHERE ip = ?')->execute([client_ip()]);
        if (password_needs_rehash($u['password'], PASSWORD_DEFAULT)) {
            db()->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $u['id']]);
        }
        return true;
    }
    db()->prepare('INSERT INTO login_attempts (ip, at) VALUES (?, ?)')->execute([client_ip(), time()]);
    usleep(400000);
    return false;
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/* ---------- Proteção contra envio de formulário por outro site (CSRF) ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function check_csrf(): void
{
    $sent = (string) ($_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF'] ?? '');
    if (!hash_equals(csrf_token(), $sent)) {
        http_response_code(400);
        exit('Sessão expirada. Volte, atualize a página e tente de novo.');
    }
}

/* ---------- Mensagens rápidas entre páginas ---------- */
function flash(string $msg, string $type = 'ok'): void
{
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function take_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function valid_password(string $p): ?string
{
    if (mb_strlen($p) < 10) return 'A senha precisa ter pelo menos 10 caracteres.';
    return null;
}
