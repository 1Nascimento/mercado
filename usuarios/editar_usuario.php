<?php
require_once '../auth.php';
requireLogin();
$pdo = Database::getConnection();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    die("Usuário não encontrado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $senha = !empty($_POST['senha']) ? password_hash($_POST['senha'], PASSWORD_BCRYPT) : $usuario['senha'];

        $stmt = $pdo->prepare("UPDATE usuarios SET nome=?, email=?, senha=? WHERE id=?");
        $stmt->execute([$nome, $email, $senha, $id]);

        header("Location: usuarios.php?msg=Usuário atualizado com sucesso!");
        exit;
    } catch (Exception $e) {
        $erro = "❌ Erro ao atualizar usuário: " . $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="../style.css">
<title>Editar Usuário</title>
</head>
<body>
<div class="container">
<h2>✏️ Editar Usuário</h2>

<?php if (!empty($erro)): ?>
  <div class="error"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>

<form method="post">
  <label>Nome</label>
  <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required>

  <label>Email</label>
  <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>

  <label>Senha (deixe em branco para manter)</label>
  <input type="password" name="senha">

  <button type="submit">Salvar Alterações</button>
</form>

<p><a href="usuarios.php" class="btn secondary">Voltar</a></p>
</div>
</body>
</html>
