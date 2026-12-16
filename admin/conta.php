<?php
/* Painel: trocar nome, e-mail e senha */
require dirname(__DIR__) . '/inc/auth.php';
require __DIR__ . '/_layout.php';
$user = require_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name = trim((string) ($_POST['nome'] ?? ''));
    $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
    $current = (string) ($_POST['senha_atual'] ?? '');
    $new = (string) ($_POST['senha_nova'] ?? '');

    $st = db()->prepare('SELECT password FROM users WHERE id = ?');
    $st->execute([$user['id']]);
    $hash = (string) $st->fetchColumn();

    if (!password_verify($current, $hash)) $error = 'A senha atual está incorreta.';
    elseif ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Preencha o nome e um e-mail válido.';
    elseif ($new !== '' && ($msg = valid_password($new))) $error = $msg;
    elseif ($new !== '' && $new !== (string) ($_POST['senha_nova2'] ?? '')) $error = 'As duas senhas novas não são iguais.';
    else {
        db()->prepare('UPDATE users SET name = ?, email = ? WHERE id = ?')->execute([$name, $email, $user['id']]);
        if ($new !== '') {
            db()->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $user['id']]);
            session_regenerate_id(true);
        }
        flash($new !== '' ? 'Dados e senha atualizados.' : 'Dados atualizados.');
        redirect('/admin/conta.php');
    }
    $user['name'] = $name;
    $user['email'] = $email;
}

admin_top('Minha conta', 'conta');
?>
<header class="adm-head">
  <div>
    <span class="tag">Segurança</span>
    <h1>Minha <em>conta</em></h1>
  </div>
</header>

<form class="box box--narrow" method="post">
  <?php if ($error): ?><div class="adm-flash adm-flash--erro"><?= e($error) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <label class="fld"><span>Nome</span><input name="nome" value="<?= e($user['name']) ?>" required></label>
  <label class="fld"><span>E-mail de acesso</span><input type="email" name="email" value="<?= e($user['email']) ?>" required autocomplete="username"></label>
  <hr>
  <label class="fld"><span>Nova senha <small>(deixe vazio para manter a atual)</small></span><input type="password" name="senha_nova" minlength="10" autocomplete="new-password"></label>
  <label class="fld"><span>Repita a nova senha</span><input type="password" name="senha_nova2" minlength="10" autocomplete="new-password"></label>
  <hr>
  <label class="fld"><span>Senha atual <small>(para confirmar as mudanças)</small></span><input type="password" name="senha_atual" required autocomplete="current-password"></label>
  <button class="btn btn--copper" type="submit">Salvar <svg><use href="#i-arrow"/></svg></button>
</form>
<?php admin_bottom();
