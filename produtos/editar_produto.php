<?php
require_once '../auth.php';
requireLogin();
$pdo = Database::getConnection();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch();

if (!$produto) {
    die("Produto não encontrado.");
}

$categorias = $pdo->query("SELECT * FROM categorias_produto ORDER BY nome ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nome = trim($_POST['nome']);
        $preco = (float)$_POST['preco'];
        $estoque = (int)$_POST['estoque'];
        $categoria_id = !empty($_POST['categoria_id']) ? (int)$_POST['categoria_id'] : null;
        $unidade = $_POST['unidade'] ?? 'unidade';

        $stmt = $pdo->prepare("
            UPDATE produtos 
            SET nome=?, preco=?, estoque=?, categoria_id=?, unidade=? 
            WHERE id=?
        ");
        $stmt->execute([$nome, $preco, $estoque, $categoria_id, $unidade, $id]);

        header("Location: produtos.php?msg=Produto atualizado com sucesso!");
        exit;
    } catch (Exception $e) {
        $erro = "❌ Erro ao salvar alterações: " . $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="../style.css">
<title>Editar Produto</title>
</head>
<body>
<div class="container">
<h2>✏️ Editar Produto</h2>

<?php if (!empty($erro)): ?>
  <div class="error"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>

<form method="post">
  <label>Nome</label>
  <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>

  <label>Preço (R$)</label>
  <input type="number" name="preco" step="0.01" value="<?= htmlspecialchars($produto['preco']) ?>" required>

  <label>Estoque</label>
  <input type="number" name="estoque" value="<?= htmlspecialchars($produto['estoque']) ?>" required>

  <label>Categoria</label>
  <select name="categoria_id">
    <option value="">(Sem categoria)</option>
    <?php foreach ($categorias as $c): ?>
      <option value="<?= $c['id'] ?>" <?= $produto['categoria_id'] == $c['id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($c['nome']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Preço calculado por:</label>
  <select name="unidade" required>
    <option value="unidade" <?= $produto['unidade'] === 'unidade' ? 'selected' : '' ?>>Unidade</option>
    <option value="kg" <?= $produto['unidade'] === 'kg' ? 'selected' : '' ?>>Quilo (Kg)</option>
  </select>

  <button type="submit">Salvar Alterações</button>
</form>

<p><a href="produtos.php" class="btn secondary">Voltar</a></p>
</div>
</body>
</html>
