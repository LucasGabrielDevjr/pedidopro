<?php
// Conexão PDO com o banco de dados
try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;port=3307;dbname=cardapio;charset=utf8mb4',
        'erp_user',
        '123456',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("Erro na conexão PDO: " . $e->getMessage());
}