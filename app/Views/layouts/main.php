<?php
/** @var string $view */
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$csrfField = '<input type="hidden" name="csrf" value="' . $e(\Core\Csrf::token()) . '">';
$formOld = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_old']);
$route = trim(is_string($_GET['rota'] ?? null) ? $_GET['rota'] : 'home', '/');
$route = $route === '' ? 'home' : $route;
$titles = ['home' => 'Dashboard', 'home/equipamentos' => 'Equipamentos', 'home/equipamentos/novo' => 'Novo equipamento', 'home/equipamentos/editar' => 'Editar equipamento', 'home/emprestimos' => 'Empréstimos', 'home/manutencoes' => 'Manutenções', 'home/categorias' => 'Categorias', 'home/relatorios' => 'Relatórios', 'home/usuarios' => 'Usuários', 'home/conta' => 'Minha conta'];
$pageTitle = $titles[$route] ?? 'Rastreio TI';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle) ?> — Rastreio TI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath) ?>/css/main.css">
</head>

<body class="app-body">
    <a class="skip-link" href="#conteudo">Pular para o conteúdo principal</a>
    <div class="app-shell">
        <?php require dirname(__DIR__) . '/components/sidebar.php'; ?>

        <main id="conteudo" tabindex="-1" class="app-main flex-grow-1 p-4">
            <?php if (isset($_SESSION['flash'])): $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
                <div role="alert" class="alert alert-<?= $flash['error'] ? 'danger' : 'success' ?>"><?= $e($flash['message']) ?></div>
            <?php endif; ?>
            <?php require $view; ?>
        </main>
    </div>

    <script src="<?= $e($basePath) ?>/js/navigation.js" defer></script>
    <script src="<?= $e($basePath) ?>/js/interface.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
