<?php
use Core\Csrf;
/** @var string $basePath */
/** @var string $route */
/** @var callable $e */
$url = static fn (string $path): string => $e($basePath . '/' . $path);
$isAdmin = ($_SESSION['usuario_perfil'] ?? '') === 'admin';
$csrfToken = Csrf::token();
$items = [
    ['home', 'Dashboard', 'bi-speedometer2', false],
    ['home/equipamentos', 'Equipamentos', 'bi-pc-display', false],
    ['home/emprestimos', 'Empréstimos', 'bi-arrow-left-right', false],
    ['home/manutencoes', 'Manutenções', 'bi-tools', true],
    ['home/categorias', 'Categorias', 'bi-tags', true],
    ['home/relatorios', 'Relatórios', 'bi-file-earmark-text', true],
    ['home/usuarios', 'Usuários', 'bi-people', true],
    ['home/conta', 'Minha conta', 'bi-person-lock', false],
];
?>
<header class="mobile-header d-print-none">
    <button class="menu-toggle" type="button" aria-controls="navegacao-principal" aria-expanded="false" aria-label="Abrir menu"><i class="bi bi-list" aria-hidden="true"></i></button>
    <span class="mobile-brand">Rastreio TI</span>
    <span class="brand-mark" aria-hidden="true">RT</span>
</header>
<nav id="navegacao-principal" class="sidebar" aria-label="Navegação principal">
    <div class="sidebar-heading">
        <a class="sidebar-brand" href="<?= $url('home') ?>"><span class="brand-mark" aria-hidden="true">RT</span><span><strong>Rastreio TI</strong><small>Gestão de Ativos</small></span></a>
        <button class="menu-close" type="button" aria-label="Fechar menu"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
    </div>
    <ul class="sidebar-links">
        <?php foreach ($items as [$path, $label, $icon, $adminOnly]): ?>
            <?php if ($adminOnly && !$isAdmin) { continue; } ?>
            <?php $active = $route === $path || ($path !== 'home' && str_starts_with($route, $path . '/')); ?>
            <li><a class="sidebar-link<?= $active ? ' is-active' : '' ?>" href="<?= $url($path) ?>"<?= $active ? ' aria-current="page"' : '' ?>><i class="bi <?= $e($icon) ?>" aria-hidden="true"></i><span><?= $e($label) ?></span></a></li>
        <?php endforeach; ?>
    </ul>
    <div class="sidebar-footer">
        <p class="sidebar-user"><?= $e($_SESSION['usuario_nome'] ?? '') ?></p>
        <small><?= $isAdmin ? 'Administrador' : 'Colaborador' ?></small>
        <form action="<?= $url('logout') ?>" method="post">
            <input type="hidden" name="csrf" value="<?= $e($csrfToken) ?>">
            <button class="sidebar-logout" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair</button>
        </form>
    </div>
</nav>
