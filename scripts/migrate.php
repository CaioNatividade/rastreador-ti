<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Execução permitida apenas via CLI.\n");
}

require dirname(__DIR__) . '/vendor/autoload.php';

use Config\Database;

$statusOnly = in_array('--status', $argv ?? [], true);
$migrationsDir = dirname(__DIR__) . '/database/migrations';

if (!is_dir($migrationsDir)) {
    fwrite(STDERR, "Diretório de migrations não encontrado: {$migrationsDir}\n");
    exit(1);
}

$files = glob($migrationsDir . '/*.sql') ?: [];
sort($files, SORT_STRING);

try {
    $pdo = Database::getInstance();

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS schema_migrations (
            id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            migration     VARCHAR(191) NOT NULL UNIQUE,
            executada_em  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $applied = $pdo->query('SELECT migration FROM schema_migrations')->fetchAll(PDO::FETCH_COLUMN);
    $appliedSet = array_fill_keys(array_map('strval', $applied), true);

    if ($statusOnly) {
        foreach ($files as $file) {
            $name = basename($file);
            $label = isset($appliedSet[$name]) ? '[OK]      ' : '[PENDENTE]';
            echo "{$label} {$name}\n";
        }
        exit(0);
    }

    $executedCount = 0;
    $recordStmt = $pdo->prepare('INSERT INTO schema_migrations (migration) VALUES (?)');

    foreach ($files as $file) {
        $name = basename($file);
        if (isset($appliedSet[$name])) {
            echo "skip (já aplicada): {$name}\n";
            continue;
        }

        $sql = file_get_contents($file);
        if ($sql === false || trim($sql) === '') {
            throw new RuntimeException("Migration vazia ou ilegível: {$name}");
        }

        // DDL em MySQL/MariaDB realiza commit implícito; não envolve em transação.
        $pdo->exec($sql);
        $recordStmt->execute([$name]);
        echo "aplicada: {$name}\n";
        $executedCount++;
    }

    echo "Concluído. Migrations aplicadas agora: {$executedCount}.\n";
    exit(0);
} catch (Throwable $error) {
    fwrite(STDERR, 'Erro ao executar migrations: ' . $error->getMessage() . "\n");
    exit(1);
}
