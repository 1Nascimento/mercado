<?php
require_once '../auth.php';
requireLogin();
$pdo = Database::getConnection();

$msg = ""; // mensagem de retorno

// Criar nova categoria
if (isset($_POST['nova_categoria']) && trim($_POST['nova_categoria']) !== '') {
    $novaCategoria = trim($_POST['nova_categoria']);

    $stmt = $pdo->prepare("SELECT id FROM categorias_produto WHERE LOWER(nome) = LOWER(?)");
    $stmt->execute([$novaCategoria]);
    $categoriaExistente = $stmt->fetch();

    if (!$categoriaExistente) {
        $stmt = $pdo->prepare("INSERT INTO categorias_produto (nome) VALUES (?)");
        $stmt->execute([$novaCategoria]);
        $msg = "✅ Categoria '$novaCategoria' criada com sucesso!";
    } else {
        $msg = "⚠️ Categoria '$novaCategoria' já existe.";
    }
}

// Criar novo produto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nome']) && isset($_POST['salvar_produto'])) {
    try {
        $nome = trim($_POST['nome']);
        $preco = (float)$_POST['preco'];
        $estoque = (int)$_POST['estoque'];
        $unidade = $_POST['unidade'] ?? 'unidade';
        $categoria_id = null;

        if (!empty($_POST['categoria_id'])) {
            $categoria_id = (int)$_POST['categoria_id'];
        } elseif (!empty($_POST['nova_categoria'])) {
            $novaCategoria = trim($_POST['nova_categoria']);
            $stmt = $pdo->prepare("SELECT id FROM categorias_produto WHERE LOWER(nome) = LOWER(?)");
            $stmt->execute([$novaCategoria]);
            $categoriaExistente = $stmt->fetch();

            if ($categoriaExistente) {
                $categoria_id = $categoriaExistente['id'];
            } else {
                $stmt = $pdo->prepare("INSERT INTO categorias_produto (nome) VALUES (?)");
                $stmt->execute([$novaCategoria]);
                $categoria_id = $pdo->lastInsertId();
            }
        }

        $stmt = $pdo->prepare("
            INSERT INTO produtos (nome, preco, estoque, categoria_id, unidade)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$nome, $preco, $estoque, $categoria_id, $unidade]);

        header("Location: produtos.php?msg=Produto cadastrado com sucesso!");
        exit;
    } catch (Exception $e) {
        $msg = "❌ Erro ao cadastrar produto: " . $e->getMessage();
    }
}

// Excluir produto
if (isset($_GET['delete'])) {
    try {
        $id = (int)$_GET['delete'];
        $pdo->prepare("DELETE FROM produtos WHERE id=?")->execute([$id]);
        header("Location: produtos.php?msg=Produto excluído com sucesso!");
        exit;
    } catch (Exception $e) {
        $msg = "❌ Erro ao excluir produto: " . $e->getMessage();
    }
}

$produtos = $pdo->query("
    SELECT p.*, c.nome AS categoria_nome
    FROM produtos p
    LEFT JOIN categorias_produto c ON c.id = p.categoria_id
    ORDER BY p.id ASC
")->fetchAll();

$categorias = $pdo->query("SELECT * FROM categorias_produto ORDER BY nome ASC")->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="../style.css">
<title>Produtos - Mercado</title>
</head>
<body>
<div class="container">
<h2>📦 Gerenciar Produtos</h2>

<div class="top-menu">
  <a href="../dashboard.php">🏠 Início</a>
  <a href="produtos.php" class="cta">➕ Novo Produto</a>
  <a href="../logout.php">🚪 Sair</a>
</div>

<?php if (!empty($_GET['msg'])): ?>
  <div class="success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php elseif (!empty($msg)): ?>
  <div class="success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="post">
  <h3>Adicionar Produto</h3>
  <label>Nome do Produto</label>
  <input type="text" name="nome" required>

  <label>Preço (R$)</label>
  <input type="number" name="preco" step="0.01" required>

  <label>Estoque</label>
  <input type="number" name="estoque" required>

  <label>Categoria do Produto</label>
  <select name="categoria_id">
    <option value="">(Opcional) Escolher categoria existente</option>
    <?php foreach ($categorias as $c): ?>
      <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Adicionar nova categoria (opcional)</label>
  <input type="text" name="nova_categoria" placeholder="Ex: Frutas, Verduras, Bebidas...">

  <label>Preço calculado por:</label>
  <select name="unidade" required>
    <option value="unidade">Unidade</option>
    <option value="kg">Quilo (Kg)</option>
  </select>
  
  <button type="submit" name="salvar_produto">➕ Cadastrar Produto</button>
</form>

<h3>Lista de Produtos</h3>
<table class="table">
<tr>
  <th>ID</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Unidade</th><th>Ações</th>
</tr>
<?php foreach ($produtos as $p): ?>
<tr>
  <td><?= $p['id'] ?></td>
  <td><?= htmlspecialchars($p['nome']) ?></td>
  <td><?= htmlspecialchars($p['categoria_nome'] ?? '-') ?></td>
  <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
  <td><?= $p['estoque'] ?></td>
  <td><?= strtoupper($p['unidade']) ?></td>
  <td>
    <a href="editar_produto.php?id=<?= $p['id'] ?>" class="btn">✏️ Editar</a>
    <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger" onclick="return confirm('Excluir este produto?')">🗑️ Excluir</a>
  </td>
</tr>
<?php endforeach; ?>
</table>

<p><a href="../dashboard.php" class="btn secondary">Voltar</a></p>
</div>
</body>
</html>
