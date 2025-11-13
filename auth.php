<?php
require_once 'database.php';
session_start();

function login($email, $senha) {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha'])) {
        $_SESSION['user'] = $user;
        return true;
    }
    return false;
}

function registerUser($nome, $email, $senha) {
    $pdo = Database::getConnection();

    // Verificar se o e-mail já existe
    $check = $pdo->prepare("SELECT id FROM usuarios WHERE LOWER(email) = LOWER(?)");
    $check->execute([$email]);
    if ($check->fetch()) {
        // Dispara exceção controlada para ser capturada pelo index.php
        throw new Exception("Já existe um usuário cadastrado com este e-mail!");
    }

    // Criar novo usuário
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    $stmt->execute([$nome, $email, password_hash($senha, PASSWORD_BCRYPT)]);
}

function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

function requireLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: index.php");
        exit;
    }
}

function logout() {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
