<?php
$h = static fn($valor) => htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Controle de Registros da Clínica</title>
    <link rel="stylesheet" href="<?= $h($baseUrl) ?>/css/dashboard.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<div class="dashboard-layout">
    <aside class="sidebar">
        <div>
            <div class="brand">
                <div class="brand-icon"><i class="bi bi-heart-pulse-fill"></i></div>
                <h2>Clínica</h2>
                <span>Controle de Registros</span>
            </div>
            <nav class="menu">
                <a class="active" href="<?= $h($baseUrl) ?>/dashboard"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
                <a href="<?= $h($baseUrl) ?>/pacientes"><i class="bi bi-people-fill"></i> Pacientes</a>
                <a href="<?= $h($baseUrl) ?>/atendimentos"><i class="bi bi-clipboard2-check-fill"></i> Atendimentos</a>
                <?php if ($perfilUsuario === 'ADMIN'): ?>
                    <a href="<?= $h($baseUrl) ?>/usuarios"><i class="bi bi-person-badge-fill"></i> Usuários</a>
                <?php endif; ?>
            </nav>
        </div>
        <div class="sidebar-footer">
            <div class="sidebar-note"><i class="bi bi-shield-check"></i><span>Acesso administrativo</span></div>
            <a class="logout" href="<?= $h($baseUrl) ?>/logout"><i class="bi bi-box-arrow-left"></i> Sair do sistema</a>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <span class="eyebrow">PAINEL ADMINISTRATIVO</span>
                <h1>Visão geral</h1>
                <p>Bem-vindo(a), <?= $h($nomeUsuario) ?>. Aqui está o resumo dos registros da clínica.</p>
            </div>
            <div class="user-chip">
                <span class="user-avatar"><i class="bi bi-person-fill"></i></span>
                <span><strong><?= $h($nomeUsuario) ?></strong><small><?= $perfilUsuario === 'ADMIN' ? 'Administrador' : 'Recepção' ?></small></span>
            </div>
        </header>

        <section class="welcome-banner">
            <div>
                <span class="banner-label">CONTROLE DE REGISTROS</span>
                <h2>Organização e acompanhamento em um só lugar.</h2>
                <p>Gerencie os cadastros dos pacientes e consulte os atendimentos realizados.</p>
            </div>
            <div class="banner-art"><i class="bi bi-heart-pulse"></i></div>
        </section>

        <section class="section-heading">
            <div><h2>Resumo do sistema</h2><p>Indicadores atualizados a partir do banco de dados.</p></div>
            <span class="updated-label"><i class="bi bi-arrow-repeat"></i> Dados atuais</span>
        </section>

        <section class="stats-grid">
            <article class="stat-card">
                <div class="stat-icon icon-blue"><i class="bi bi-people-fill"></i></div>
                <div><span class="stat-label">Total de pacientes</span><strong><?= number_format($totalPacientes, 0, ',', '.') ?></strong><small>Cadastros existentes</small></div>
            </article>
            <article class="stat-card">
                <div class="stat-icon icon-green"><i class="bi bi-person-check-fill"></i></div>
                <div><span class="stat-label">Pacientes ativos</span><strong><?= number_format($pacientesAtivos, 0, ',', '.') ?></strong><small>Cadastros ativos</small></div>
            </article>
            <article class="stat-card">
                <div class="stat-icon icon-amber"><i class="bi bi-person-dash-fill"></i></div>
                <div><span class="stat-label">Pacientes inativos</span><strong><?= number_format($pacientesInativos, 0, ',', '.') ?></strong><small>Cadastros inativados</small></div>
            </article>
            <article class="stat-card">
                <div class="stat-icon icon-purple"><i class="bi bi-clipboard2-check-fill"></i></div>
                <div><span class="stat-label">Atendimentos registrados</span><strong><?= number_format($totalAtendimentos, 0, ',', '.') ?></strong><small>Registros realizados</small></div>
            </article>
        </section>

        <section class="section-heading quick-heading">
            <div><h2>Acesso rápido</h2><p>Escolha uma área para continuar.</p></div>
        </section>
        <section class="quick-grid">
            <a class="quick-card" href="<?= $h($baseUrl) ?>/pacientes">
                <span class="quick-icon"><i class="bi bi-people"></i></span>
                <span><strong>Pacientes</strong><small>Consultar e gerenciar cadastros</small></span>
                <i class="bi bi-arrow-up-right"></i>
            </a>
            <a class="quick-card" href="<?= $h($baseUrl) ?>/atendimentos">
                <span class="quick-icon quick-icon-teal"><i class="bi bi-clipboard2-check"></i></span>
                <span><strong>Atendimentos</strong><small>Registrar e consultar atendimentos</small></span>
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </section>

        <footer class="page-footer">Sistema acadêmico de controle de registros da clínica.</footer>
    </main>
</div>
</body>
</html>
