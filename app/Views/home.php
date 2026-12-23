<?php

/** @var array<int, array<string, mixed>> $equipamentosRecentes */
/** @var array{total: int, disponiveis: int, em_uso: int, manutencao: int} $resumo */

$statusLabels = [
    'disponivel' => ['Disponível', 'text-bg-success'],
    'em_uso' => ['Em uso', 'text-bg-primary'],
    'manutencao' => ['Manutenção', 'text-bg-warning'],
    'baixado' => ['Baixado', 'text-bg-danger'],
];
?>
<div class="container-fluid">
    <div class="mb-4">
        <h1 class="mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Visão geral do inventário de equipamentos.</p>
    </div>

    <div class="row g-4">
        <div class="col-sm-6 col-xl">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body border-start border-5 border-primary rounded">
                    <h6 class="text-muted text-uppercase">Total de ativos</h6>
                    <span class="fs-2 fw-semibold"><?= $resumo['total'] ?></span>
                    <a class="stretched-link d-block text-nowrap" href="<?= htmlspecialchars($basePath) ?>/home/equipamentos">Ver inventário →</a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body border-start border-5 border-success rounded">
                    <h6 class="text-muted text-uppercase">Disponíveis</h6>
                    <span class="fs-2 fw-semibold"><?= $resumo['disponiveis'] ?></span>
                    <a class="stretched-link d-block" href="<?= htmlspecialchars($basePath) ?>/home/equipamentos?status=disponivel">Filtrar disponíveis →</a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body border-start border-5 border-primary rounded">
                    <h6 class="text-muted text-uppercase">Em uso</h6>
                    <span class="fs-2 fw-semibold"><?= $resumo['em_uso'] ?></span>
                    <a class="stretched-link d-block" href="<?= htmlspecialchars($basePath) ?>/home/emprestimos">Ver empréstimos →</a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body border-start border-5 border-warning rounded">
                    <h6 class="text-muted text-uppercase">Em manutenção</h6>
                    <span class="fs-2 fw-semibold"><?= $resumo['manutencao'] ?></span>
                    <a class="stretched-link d-block" href="<?= htmlspecialchars($basePath) ?>/home/equipamentos?status=manutencao">Filtrar manutenção →</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl"><a class="card h-100 shadow-sm dashboard-alert-link" href="<?= htmlspecialchars($basePath) ?>/home/emprestimos"><div class="card-body border-start border-5 border-danger rounded"><p class="text-uppercase mb-2">Atrasados</p><span class="fs-2 fw-semibold"><?= (int) $atrasados ?></span><span class="d-block">Ver empréstimos →</span></div></a></div>
    </div>

    <div class="alert alert-info dashboard-summary mt-4">
        <?= ($_SESSION['usuario_perfil'] ?? '') === 'admin' ? 'Inventário completo' : 'Equipamentos sob sua responsabilidade' ?>.
        <a href="<?= htmlspecialchars($basePath) ?>/home/emprestimos">Empréstimos ativos: <?= (int) $emprestimosAtivos ?> — Atrasados: <?= (int) $atrasados ?></a>
    </div>

    <div class="card shadow-sm border-0 mt-5">
        <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <h2 class="h5 mb-0">Equipamentos cadastrados recentemente</h2>
            <a class="btn btn-outline-primary btn-sm" href="<?= htmlspecialchars($basePath) ?>/home/equipamentos">Ver todos os equipamentos →</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">Equipamento</th>
                            <th>Categoria</th>
                            <th>Número de série</th>
                            <th>Status</th>
                            <th>Data de cadastro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($equipamentosRecentes === []): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    Nenhum equipamento cadastrado.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($equipamentosRecentes as $equipamento): ?>
                                <?php
                                [$statusText, $statusClass] = $statusLabels[$equipamento['status']]
                                    ?? ['Desconhecido', 'text-bg-secondary'];
                                $nomeModelo = trim(
                                    $equipamento['nome']
                                    . ($equipamento['modelo'] ? ' — ' . $equipamento['modelo'] : '')
                                );
                                ?>
                                <tr>
                                    <td class="ps-3 fw-semibold"><?= htmlspecialchars($nomeModelo) ?></td>
                                    <td><?= htmlspecialchars($equipamento['categoria_nome']) ?></td>
                                    <td><code><?= htmlspecialchars($equipamento['numero_serie']) ?></code></td>
                                    <td><span class="badge <?= $statusClass ?>"><?= $statusText ?></span></td>
                                    <td><?= htmlspecialchars(date('d/m/Y', strtotime($equipamento['criado_em']))) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
