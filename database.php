<?php
class Database {
    private static $pdo;

    public static function getConnection() {
        if (!self::$pdo) {

            $path = __DIR__ . '/database.sqlite';
            self::$pdo = new PDO('sqlite:' . $path);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


            self::$pdo->exec("
                CREATE TABLE IF NOT EXISTS usuarios (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    nome TEXT NOT NULL,
                    email TEXT UNIQUE NOT NULL,
                    senha TEXT NOT NULL
                );
            ");

            self::$pdo->exec("
                CREATE TABLE IF NOT EXISTS categorias_produto (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nome TEXT NOT NULL
                );
            ");

            self::$pdo->exec("
                CREATE TABLE IF NOT EXISTS produtos (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nome TEXT NOT NULL,
                preco REAL NOT NULL,
                estoque INTEGER DEFAULT 0,
                categoria_id INTEGER,
                unidade TEXT DEFAULT 'unidade', -- unidade ou kg
                FOREIGN KEY (categoria_id) REFERENCES categorias_produto(id)
                );
            ");

        }
        return self::$pdo;
    }
}
