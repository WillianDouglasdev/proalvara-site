<?php
/* Primeiro acesso: cria a conta de quem vai cuidar do blog.
   Só funciona enquanto não existe nenhuma conta. Depois disso, leva para o login. */
require dirname(__DIR__) . '/inc/auth.php';
require __DIR__ . '/_layout.php';

if (has_users()) redirect('/admin/login.php');

$error = '';
$name = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name = trim((string) ($_POST['nome'] ?? ''));
    $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
    $pass = (string) ($_POST['senha'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Preencha o nome e um e-mail válido.';
    } elseif ($msg = valid_password($pass)) {
        $error = $msg;
    } elseif ($pass !== (string) ($_POST['senha2'] ?? '')) {
        $error = 'As duas senhas não são iguais.';
    } else {
        db()->prepare('INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, ?)')
            ->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), now()]);
        attempt_login($email, $pass);
        flash('Conta criada! Agora é só escrever o primeiro artigo.');
        redirect('/admin/');
    }
}

admin_top('Primeiro acesso');
?>
<div class="auth">
  <form class="auth__card" method="post">
    <img class="auth__logo" src="<?= url('/assets/img/monograma.png') ?>" alt="">
    <span class="tag">Primeiro acesso</span>
    <h1>Vamos criar <em>sua conta.</em></h1>
    <p class="muted">É com este e-mail e senha que você vai entrar no painel do blog.</p>
    <?php if ($error): ?><div class="adm-flash adm-flash--erro"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <label class="fld"><span>Seu nome</span><input name="nome" value="<?= e($name) ?>" required autofocus></label>
    <label class="fld"><span>E-mail</span><input type="email" name="email" value="<?= e($email) ?>" required autocomplete="username"></label>
    <label class="fld"><span>Senha <small>(mínimo 10 caracteres)</small></span><input type="password" name="senha" minlength="10" required autocomplete="new-password"></label>
    <label class="fld"><span>Repita a senha</span><input type="password" name="senha2" minlength="10" required autocomplete="new-password"></label>
    <button class="btn btn--copper" type="submit">Criar conta <svg><use href="#i-arrow"/></svg></button>
  </form>
</div>
<?php admin_bottom();
