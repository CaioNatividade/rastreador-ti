<?php

use Core\Csrf;

/** @var array<int, array<string, mixed>> $equipamentos */
/** @var string|null $mensagem */
/** @var bool $mensagemErro */
/** @var string $basePath */

$statusLabels = [
    'disponivel' => ['Disponível', 'text-bg-success'],
    'em_uso' => ['Em uso', 'text-bg-primary'],
    'manutencao' => ['Manutenção', 'text-bg-warning'],
    'baixado' => ['Baixado', 'text-bg-danger'],
];

$isAdmin = ($_SESSION['usuario_perfil'] ?? '') === 'admin';
$csrfToken = Csrf::token();
?>
<div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">Equipamentos</h1>
        <p class="text-muted mb-0">Ativos cadastrados no inventário.</p>
    </div>

    <?php if ($isAdmin): ?>
        <a class="btn btn-success" href="<?= htmlspecialchars($basePath) ?>/home/equipamentos/novo">
            <i class="bi bi-plus-lg"></i> Novo equipamento
        </a>
    <?php endif; ?>
</div>

<?php $filterRoute = 'home/equipamentos'; require __DIR__ . '/components/filtro-equipamentos.php'; ?>
<?php if (($_SESSION['usuario_perfil'] ?? '') !== 'admin'): ?><p class="alert alert-info">Exibindo somente equipamentos com empréstimo ativo em seu nome.</p><?php endif; ?>
<?php if ($mensagem !== null): ?>
    <div class="alert alert-<?= $mensagemErro ? 'danger' : 'success' ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($mensagem) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 equipment-table">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-3">Nome</th>
                        <th>Marca / Modelo</th>
                        <th>Categoria</th>
                        <th>Número de série</th>
                        <th>Status</th>
                        <th>Data de aquisição</th>
                        <th class="text-end pe-3">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($equipamentos === []): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <?= ($query !== '' || $filterStatus !== '') ? 'Nenhum equipamento encontrado para os filtros aplicados.' : 'Nenhum equipamento cadastrado.' ?>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($equipamentos as $equipamento): ?>
                            <?php
                            [$statusText, $statusClass] = $statusLabels[$equipamento['status']]
                                ?? ['Desconhecido', 'text-bg-secondary'];
                            ?>
                            <tr>
                                <td class="ps-3 fw-semibold" data-label="Nome">
                                    <?= htmlspecialchars($equipamento['nome']) ?>
                                </td>
                                <td data-label="Marca / Modelo">
                                    <?= htmlspecialchars($equipamento['marca'] ?? '-') ?>
                                    /
                                    <?= htmlspecialchars($equipamento['modelo'] ?? '-') ?>
                                </td>
                                <td data-label="Categoria"><?= htmlspecialchars($equipamento['categoria_nome']) ?></td>
                                <td data-label="Número de série"><code><?= htmlspecialchars($equipamento['numero_serie']) ?></code></td>
                                <td data-label="Status"><span class="badge <?= $statusClass ?>"><?= $statusText ?></span></td>
                                <td data-label="Data de aquisição">
                                    <?= $equipamento['data_aquisicao'] !== null
                                        ? htmlspecialchars(date('d/m/Y', strtotime($equipamento['data_aquisicao'])))
                                        : '-' ?>
                                </td>
                                <td class="text-end pe-3 text-nowrap" data-label="Ações">
                                    <?php if ($isAdmin): ?>
                                        <a class="btn btn-sm btn-outline-primary" href="<?= htmlspecialchars($basePath) ?>/home/equipamentos/editar?id=<?= (int) $equipamento['id'] ?>" aria-label="Editar <?= htmlspecialchars($equipamento['nome']) ?>">
                                            <i class="bi bi-pencil"></i> Editar
                                        </a>
                                        <form class="d-inline" action="<?= htmlspecialchars($basePath) ?>/home/equipamentos/excluir" method="post" data-confirm-delete data-nome="<?= htmlspecialchars($equipamento['nome'], ENT_QUOTES, 'UTF-8') ?>" data-serie="<?= htmlspecialchars($equipamento['numero_serie'], ENT_QUOTES, 'UTF-8') ?>" onsubmit="return confirm('Deseja realmente excluir este equipamento?');">
                                            <input type="hidden" name="id" value="<?= (int) $equipamento['id'] ?>">
                                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                                            <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i> Excluir</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<dialog class="delete-dialog" aria-labelledby="delete-title" aria-describedby="delete-description">
    <h2 id="delete-title" class="h4">Confirmar exclusão</h2>
    <p id="delete-description">Deseja excluir <strong data-delete-name></strong> (série: <span data-delete-serial></span>)? Esta ação é permanente.</p>
    <div class="d-flex flex-wrap gap-2"><button type="button" class="btn btn-outline-secondary" data-delete-cancel>Cancelar</button><button type="button" class="btn btn-danger" data-delete-confirm>Excluir equipamento</button></div>
</dialog>
