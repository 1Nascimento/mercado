<?php
require_once 'auth.php';
$msg = ""; $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        if (login($_POST['email'], $_POST['senha'])) {
            header("Location: dashboard.php");
            exit;
        } else $error = "E-mail ou senha incorretos!";
    }

    if (isset($_POST['register'])) {
    try {
        registerUser($_POST['nome'], $_POST['email'], $_POST['senha']);
        $msg = "✅ Usuário cadastrado com sucesso! Faça login.";
    } catch (Exception $e) {
        $error = "⚠️ " . $e->getMessage();
    }
}

}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<title>Mercado - Login</title>
</head>
<body>
<div class="container">

<h2>🛒 Sistema do Mercado</h2>

<?php if ($msg): ?><p class="success"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<div style="display:flex; gap:40px; flex-wrap:wrap; justify-content:center;">
  <form method="post">
    <h3>Login</h3>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Senha</label>
    <input type="password" name="senha" required>
    <button type="submit" name="login">Entrar</button>
  </form>

  <form method="post">
    <h3>Cadastro</h3>
    <label>Nome</label>
    <input type="text" name="nome" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Senha</label>
    <input type="password" name="senha" required>
    <button type="submit" name="register">Cadastrar</button>
  </form>
</div>
</div>
</body>
</html>
