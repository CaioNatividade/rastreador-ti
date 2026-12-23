<?php

use Core\Csrf;

$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$emailValue = htmlspecialchars((string) ($email ?? ''));
$csrfToken = Csrf::token();
$sessaoExpirada = ($_GET['sessao'] ?? '') === 'expirada';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Rastreio TI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath) ?>/css/main.css">
</head>

<body class="login-page">
    <aside class="login-intro">
        <span class="brand-mark" aria-hidden="true">RT</span>
        <p class="login-brand">Rastreio TI</p>
        <p>Controle centralizado do inventário, empréstimos, devoluções e manutenções de ativos de tecnologia.</p>
        <ul><li>Indicadores de disponibilidade</li><li>Histórico de movimentações</li><li>Termo de responsabilidade para impressão</li></ul>
        <small>ADS — UNIVASF • Web III</small>
    </aside>
    <main class="login-main">
    <div class="card login-card shadow-sm border-0">
        <div class="card-body p-4">
            <h1 class="h3 mb-2">Entrar no sistema</h1>
            <p class="text-muted mb-4">Informe seu e-mail e senha corporativos. * Campos obrigatórios.</p>

            <form action="<?= htmlspecialchars($basePath) ?>/login/autenticar" method="post">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                <?php if ($sessaoExpirada): ?><div class="alert alert-warning" role="alert">Sua sessão expirou por inatividade. Faça login novamente.</div><?php endif; ?>
                <?php if (!empty($erro)): ?><div class="alert alert-danger" role="alert"><?= htmlspecialchars((string) $erro) ?></div><?php endif; ?>

                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= $emailValue ?>" placeholder="Digite seu e-mail" autocomplete="username" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" id="senha" name="senha" class="form-control" placeholder="Digite sua senha" autocomplete="current-password" required>
                    <button type="button" class="password-toggle" aria-controls="senha" aria-pressed="false" hidden>Mostrar senha</button>
                </div>

                <button type="submit" class="btn btn-primary w-100">Entrar</button>

            </form>
            <p class="small text-muted mt-4 mb-0">Dificuldades no acesso? Solicite redefinição ao administrador de TI.</p>
        </div>
    </div>
    </main>
    <script src="<?= htmlspecialchars($basePath) ?>/js/interface.js" defer></script>
</body>

</html>
