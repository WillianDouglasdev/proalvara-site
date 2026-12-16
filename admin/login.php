<?php
require dirname(__DIR__) . '/inc/auth.php';
require __DIR__ . '/_layout.php';

if (!has_users()) redirect('/admin/instalar.php');
if (current_user()) redirect('/admin/');

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    if (login_blocked()) {
        $error = 'Muitas tentativas erradas. Espere 15 minutos e tente de novo.';
    } elseif (attempt_login($email, (string) ($_POST['senha'] ?? ''))) {
        redirect('/admin/');
    } else {
        $error = login_blocked() ? 'Muitas tentativas erradas. Espere 15 minutos e tente de novo.' : 'E-mail ou senha incorretos.';
    }
}

admin_top('Entrar');
?>
<div class="auth">
  <form class="auth__card" method="post" autocomplete="on">
    <img class="auth__logo" src="<?= url('/assets/img/monograma.png') ?>" alt="">
    <span class="tag">Painel do blog</span>
    <h1>Bem-vinda <em>de volta.</em></h1>
    <p class="muted">Entre para escrever e organizar os artigos do site.</p>
    <?php if ($error): ?><div class="adm-flash adm-flash--erro"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <label class="fld"><span>E-mail</span><input type="email" name="email" value="<?= e($email) ?>" required autofocus autocomplete="username"></label>
    <label class="fld"><span>Senha</span><input type="password" name="senha" required autocomplete="current-password"></label>
    <button class="btn btn--copper" type="submit">Entrar <svg><use href="#i-arrow"/></svg></button>
    <a class="auth__back" href="<?= url('/') ?>">Voltar para o site</a>
  </form>
</div>
<?php admin_bottom();
