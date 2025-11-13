<?php
require_once 'auth.php';
requireLogin();
$user = getCurrentUser();
$pdo = Database::getConnection();

$filtroNome = $_GET['nome'] ?? '';
$filtroCategoria = $_GET['categoria'] ?? '';

$query = "
    SELECT p.id, p.nome, p.preco, p.estoque, p.unidade, c.nome AS categoria_nome
    FROM produtos p
    LEFT JOIN categorias_produto c ON c.id = p.categoria_id
    WHERE 1=1
";

$params = [];

if (!empty($filtroNome)) {
    $query .= " AND p.nome LIKE ?";
    $params[] = "%$filtroNome%";
}
if (!empty($filtroCategoria)) {
    $query .= " AND c.nome = ?";
    $params[] = $filtroCategoria;
}

$query .= " ORDER BY p.id ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$produtos = $stmt->fetchAll();

$categorias = $pdo->query("SELECT nome FROM categorias_produto ORDER BY nome ASC")->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<title>Dashboard - Mercado</title>
</head>
<body>
<div class="container">
  <?php if (!empty($_GET['msg'])): ?>
  <div class="success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

  <h2>Bem-vindo, <?= htmlspecialchars($user['nome']) ?> 🛒</h2>

  <div class="top-menu">
    <a href="dashboard.php">🏠 Início</a>
    <a href="./usuarios/usuarios.php">👤 Usuários</a>
    <a href="./produtos/produtos.php">📦 Produtos</a>
    <a href="logout.php">🚪 Sair</a>
  </div>

  <h3>📋 Produtos Cadastrados</h3>

  <form method="get" class="filter-form">
    <input type="text" name="nome" placeholder="Buscar por nome..." value="<?= htmlspecialchars($filtroNome) ?>">
    <select name="categoria">
      <option value="">Todas as categorias</option>
      <?php foreach ($categorias as $c): ?>
        <option value="<?= htmlspecialchars($c['nome']) ?>" <?= ($filtroCategoria == $c['nome']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($c['nome']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn">🔍 Filtrar</button>
  </form>

  <table class="table">
  <tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Categoria</th>
    <th>Preço</th>
    <th>Estoque</th>
    <th>Unidade</th>
    <th>Ações</th>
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
      <a href="produtos/editar_produto.php?id=<?= $p['id'] ?>" class="btn">✏️ Editar</a>
      <a href="produtos/produtos.php?delete=<?= $p['id'] ?>" class="btn btn-danger" onclick="return confirm('Excluir este produto?')">🗑️ Excluir</a>
    </td>
  </tr>
  <?php endforeach; ?>
  </table>

  <p><a href="./produtos/produtos.php" class="btn">➕ Cadastrar Novo Produto</a></p>
</div>
</body>
</html>
