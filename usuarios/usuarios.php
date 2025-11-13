<?php
require_once '../auth.php';
requireLogin();
$pdo = Database::getConnection();

$msg = ""; // mensagem de sucesso ou erro
$currentUser = getCurrentUser(); // usuário logado

// ---------- CADASTRAR NOVO USUÁRIO ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nome'])) {
    try {
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $senha = password_hash($_POST['senha'], PASSWORD_BCRYPT);

        // Verifica se já existe e-mail cadastrado
        $check = $pdo->prepare("SELECT id FROM usuarios WHERE LOWER(email) = LOWER(?)");
        $check->execute([$email]);
        if ($check->fetch()) {
            $msg = "⚠️ Já existe um usuário com este e-mail.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            $stmt->execute([$nome, $email, $senha]);
            header("Location: usuarios.php?msg=Usuário cadastrado com sucesso!");
            exit;
        }
    } catch (Exception $e) {
        $msg = "❌ Erro ao cadastrar usuário: " . $e->getMessage();
    }
}

// ---------- EXCLUIR USUÁRIO ----------
if (isset($_GET['delete'])) {
    try {
        $id = (int)$_GET['delete'];

        // Verifica se o usuário a ser excluído é o que está logado
        if ($currentUser && $currentUser['id'] == $id) {
            $pdo->prepare("DELETE FROM usuarios WHERE id=?")->execute([$id]);

            // Destroi a sessão e redireciona ao login
            session_destroy();
            header("Location: ../index.php?msg=Seu usuário foi excluído. Faça login novamente.");
            exit;
        } else {
            // Excluir outro usuário normalmente
            $pdo->prepare("DELETE FROM usuarios WHERE id=?")->execute([$id]);
            header("Location: usuarios.php?msg=Usuário excluído com sucesso!");
            exit;
        }
    } catch (Exception $e) {
        $msg = "❌ Erro ao excluir usuário: " . $e->getMessage();
    }
}


$usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY id ASC")->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="../style.css">
<title>Usuários - Mercado</title>
</head>
<body>
<div class="container">
<h2>👤 Gerenciar Usuários</h2>

<div class="top-menu">
  <a href="../dashboard.php">🏠 Início</a>
  <a href="usuarios.php" class="cta">➕ Novo Usuário</a>
  <a href="../logout.php">🚪 Sair</a>
</div>

<!-- Mensagens de sucesso ou erro -->
<?php if (!empty($_GET['msg'])): ?>
  <div class="success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php elseif (!empty($msg)): ?>
  <div class="error"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="post">
  <h3>Adicionar Novo Usuário</h3>
  <label>Nome</label>
  <input type="text" name="nome" required>

  <label>Email</label>
  <input type="email" name="email" required>

  <label>Senha</label>
  <input type="password" name="senha" required>

  <button type="submit">Cadastrar</button>
</form>

<h3>Lista de Usuários</h3>
<table class="table">
<tr><th>ID</th><th>Nome</th><th>Email</th><th>Ações</th></tr>
<?php foreach ($usuarios as $u): ?>
<tr>
  <td><?= $u['id'] ?></td>
  <td><?= htmlspecialchars($u['nome']) ?></td>
  <td><?= htmlspecialchars($u['email']) ?></td>
  <td>
    <a href="editar_usuario.php?id=<?= $u['id'] ?>" class="btn">✏️ Editar</a>
    <a href="?delete=<?= $u['id'] ?>" class="btn btn-danger"
       onclick="return confirm('Excluir este usuário?')">🗑️ Excluir</a>
  </td>
</tr>
<?php endforeach; ?>
</table>

<p><a href="../dashboard.php" class="btn secondary">Voltar</a></p>
</div>
</body>
</html>
