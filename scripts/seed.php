<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Execução permitida apenas via CLI.\n");
}

require dirname(__DIR__) . '/vendor/autoload.php';

use Config\Database;

$force = in_array('--force', $argv ?? [], true);
$appEnv = strtolower((string) (getenv('APP_ENV') ?: 'development'));

if ($appEnv === 'production' && !$force) {
    fwrite(STDERR, "Seeds de demonstração bloqueados em APP_ENV=production. Use --force apenas se souber o que está fazendo.\n");
    exit(1);
}

$seedsDir = dirname(__DIR__) . '/database/seeds';

/**
 * Executa um arquivo SQL de seed idempotente.
 */
function runSqlFile(PDO $pdo, string $path): void
{
    $sql = file_get_contents($path);
    if ($sql === false || trim($sql) === '') {
        throw new RuntimeException('Seed vazio ou ilegível: ' . basename($path));
    }
    $pdo->exec($sql);
    echo 'seed SQL executado: ' . basename($path) . "\n";
}

/**
 * Cria um usuário fictício se o e-mail ainda não existir.
 * Retorna o ID do usuário e uma senha gerada caso tenha sido criada aleatoriamente.
 *
 * @return array{id: int, generated_password: ?string}
 */
function ensureUser(PDO $pdo, string $nome, string $email, string $perfil, ?string $envPassword, string $envVarName): array
{
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $existingId = $stmt->fetchColumn();

    if ($existingId !== false) {
        return ['id' => (int) $existingId, 'generated_password' => null];
    }

    $generated = null;
    if ($envPassword !== null) {
        if (mb_strlen($envPassword) < 10 || strlen($envPassword) > 72) {
            throw new RuntimeException(
                "A variável {$envVarName} deve ter pelo menos 10 caracteres e no máximo 72 bytes."
            );
        }
        $plain = $envPassword;
    } else {
        $plain = bin2hex(random_bytes(8));
        $generated = $plain;
    }

    $insert = $pdo->prepare(
        'INSERT INTO usuarios (nome, email, senha_hash, perfil, ativo) VALUES (?, ?, ?, ?, 1)'
    );
    $insert->execute([$nome, $email, password_hash($plain, PASSWORD_DEFAULT), $perfil]);

    return ['id' => (int) $pdo->lastInsertId(), 'generated_password' => $generated];
}

function equipmentIdBySerial(PDO $pdo, string $serial): ?int
{
    $stmt = $pdo->prepare('SELECT id FROM equipamentos WHERE numero_serie = ? LIMIT 1');
    $stmt->execute([$serial]);
    $id = $stmt->fetchColumn();
    return $id === false ? null : (int) $id;
}

try {
    $pdo = Database::getInstance();

    // 1. Categorias e equipamentos fictícios (SQL idempotente)
    runSqlFile($pdo, $seedsDir . '/001_categorias.sql');
    runSqlFile($pdo, $seedsDir . '/002_equipamentos.sql');

    // 2. Usuários fictícios (sem senhas fracas fixas no código)
    $envAdminEmail = getenv('SEED_ADMIN_EMAIL');
    $adminEmail = ($envAdminEmail !== false && trim($envAdminEmail) !== '')
        ? trim($envAdminEmail)
        : 'admin@rastreio-ti.local';
    $adminPass = getenv('SEED_ADMIN_PASSWORD');
    $demoPass = getenv('SEED_DEMO_PASSWORD');

    if ($adminEmail !== 'admin@rastreadorti.local') {
        $legacyCheck = $pdo->prepare("SELECT id FROM usuarios WHERE email = 'admin@rastreadorti.local' AND ativo = 1 LIMIT 1");
        $legacyCheck->execute();
        if ($legacyCheck->fetchColumn() !== false) {
            fwrite(
                STDERR,
                "Aviso: o usuário legado 'admin@rastreadorti.local' ainda está ativo. "
                . "Use SEED_ADMIN_EMAIL=admin@rastreadorti.local ou desative-o e troque a senha padrão.\n"
            );
        }
    }

    $admin = ensureUser(
        $pdo,
        'Administrador Demo',
        $adminEmail,
        'admin',
        $adminPass !== false && $adminPass !== '' ? $adminPass : null,
        'SEED_ADMIN_PASSWORD'
    );
    $colab1 = ensureUser(
        $pdo,
        'Ana Souza (Fictícia)',
        'ana.souza@exemplo.local',
        'colaborador',
        $demoPass !== false && $demoPass !== '' ? $demoPass : null,
        'SEED_DEMO_PASSWORD'
    );
    $colab2 = ensureUser(
        $pdo,
        'Lucas Ferreira (Fictício)',
        'lucas.ferreira@exemplo.local',
        'colaborador',
        $demoPass !== false && $demoPass !== '' ? $demoPass : null,
        'SEED_DEMO_PASSWORD'
    );

    if ($admin['generated_password'] !== null) {
        echo "Admin criado: {$adminEmail} | senha temporária gerada: {$admin['generated_password']}\n";
    } else {
        echo "Admin verificado: {$adminEmail}\n";
    }
    if ($colab1['generated_password'] !== null) {
        echo "Colaborador demo criado: ana.souza@exemplo.local | senha temporária: {$colab1['generated_password']}\n";
    }
    if ($colab2['generated_password'] !== null) {
        echo "Colaborador demo criado: lucas.ferreira@exemplo.local | senha temporária: {$colab2['generated_password']}\n";
    }

    // 3. Empréstimos fictícios consistentes com os status de 002_equipamentos.sql
    // Datas relativas mantêm coerência temporal independentemente do dia de execução.
    $loans = [
        [
            'serial' => 'RTI-NB-002',
            'colaborador_id' => $colab1['id'],
            'data_entrega' => date('Y-m-d', strtotime('-10 days')) . ' 09:30:00',
            'previsao' => date('Y-m-d', strtotime('+14 days')),
            'data_devolucao' => null,
            'obs_entrega' => 'Notebook e fonte conferidos na retirada (dados fictícios).',
            'obs_devolucao' => null,
            'status' => 'ativo',
        ],
        [
            'serial' => 'RTI-NB-003',
            'colaborador_id' => $colab2['id'],
            'data_entrega' => date('Y-m-d', strtotime('-30 days')) . ' 14:00:00',
            'previsao' => date('Y-m-d', strtotime('-10 days')),
            'data_devolucao' => null,
            'obs_entrega' => 'Entrega para atividade externa com devolução atrasada (dados fictícios).',
            'obs_devolucao' => null,
            'status' => 'ativo',
        ],
        [
            'serial' => 'RTI-PR-002',
            'colaborador_id' => $colab1['id'],
            'data_entrega' => date('Y-m-d', strtotime('-60 days')) . ' 10:00:00',
            'previsao' => date('Y-m-d', strtotime('-45 days')),
            'data_devolucao' => date('Y-m-d', strtotime('-46 days')) . ' 16:45:00',
            'obs_entrega' => 'Headset entregue na caixa original.',
            'obs_devolucao' => 'Devolvido sem avarias.',
            'status' => 'devolvido',
        ],
    ];

    $checkLoan = $pdo->prepare('SELECT id FROM emprestimos WHERE equipamento_id = ? AND status = ? LIMIT 1');
    $insertLoan = $pdo->prepare(
        'INSERT INTO emprestimos (
            equipamento_id, colaborador_id, responsavel_entrega_id,
            data_entrega, data_devolucao_prevista, data_devolucao,
            observacoes_entrega, observacoes_devolucao, status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );

    foreach ($loans as $loan) {
        $eqId = equipmentIdBySerial($pdo, $loan['serial']);
        if ($eqId === null) {
            continue;
        }
        $checkLoan->execute([$eqId, $loan['status']]);
        if ($checkLoan->fetchColumn() !== false) {
            continue;
        }
        $insertLoan->execute([
            $eqId,
            $loan['colaborador_id'],
            $admin['id'],
            $loan['data_entrega'],
            $loan['previsao'],
            $loan['data_devolucao'],
            $loan['obs_entrega'],
            $loan['obs_devolucao'],
            $loan['status'],
        ]);
        echo "empréstimo demo criado: {$loan['serial']} ({$loan['status']})\n";
    }

    // 4. Manutenções fictícias (consistentes com RTI-RD-001 = manutencao)
    $maintenances = [
        [
            'serial' => 'RTI-RD-001',
            'descricao' => 'Falha intermitente na fonte interna; encaminhado para substituição (dados fictícios).',
            'data_inicio' => date('Y-m-d', strtotime('-12 days')),
            'data_fim' => null,
            'custo' => null,
            'status' => 'em_andamento',
        ],
        [
            'serial' => 'RTI-SV-001',
            'descricao' => 'Limpeza preventiva e atualização de firmware (dados fictícios).',
            'data_inicio' => date('Y-m-d', strtotime('-90 days')),
            'data_fim' => date('Y-m-d', strtotime('-88 days')),
            'custo' => 180.00,
            'status' => 'concluida',
        ],
    ];

    $checkMaint = $pdo->prepare('SELECT id FROM manutencoes WHERE equipamento_id = ? AND status = ? LIMIT 1');
    $insertMaint = $pdo->prepare(
        'INSERT INTO manutencoes (equipamento_id, descricao, data_inicio, data_fim, custo, status)
         VALUES (?, ?, ?, ?, ?, ?)'
    );

    foreach ($maintenances as $m) {
        $eqId = equipmentIdBySerial($pdo, $m['serial']);
        if ($eqId === null) {
            continue;
        }
        $checkMaint->execute([$eqId, $m['status']]);
        if ($checkMaint->fetchColumn() !== false) {
            continue;
        }
        $insertMaint->execute([$eqId, $m['descricao'], $m['data_inicio'], $m['data_fim'], $m['custo'], $m['status']]);
        echo "manutenção demo criada: {$m['serial']} ({$m['status']})\n";
    }

    echo "Seeds concluídos com sucesso (idempotente).\n";
    exit(0);
} catch (Throwable $error) {
    fwrite(STDERR, 'Erro ao executar seeds: ' . $error->getMessage() . "\n");
    exit(1);
}
