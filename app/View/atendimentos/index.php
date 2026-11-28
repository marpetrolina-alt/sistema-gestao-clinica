<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Usuário';
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$h = static fn($valor) => htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
$erro = $_SESSION['erro'] ?? null;
$sucesso = $_SESSION['sucesso'] ?? null;
unset($_SESSION['erro'], $_SESSION['sucesso']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atendimentos - Controle de Registro da Clínica</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/css/alunos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .alert{padding:13px 16px;border-radius:9px;margin-bottom:18px}
        .alert-danger{background:#fee2e2;color:#991b1b}
        .alert-success{background:#dcfce7;color:#166534}
        .search-form{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:22px}
        .search-form input{padding:12px 14px;border:1px solid #d1d5db;border-radius:9px;min-width:210px}
        .privacy-note{background:#eff6ff;color:#1e40af;padding:12px 15px;border-radius:9px;margin:0 0 18px;line-height:1.5}
        @media(max-width:700px){.search-form input{width:100%;min-width:0}}
    </style>
</head>
<body>
<div class="alunos-layout">
    <aside class="sidebar">
        <div>
            <div class="logo"><div class="logo-icon">🧠</div><h2>Clínica</h2><span>Controle de Registros</span></div>
            <nav class="menu">
                <a href="<?= $baseUrl ?>/dashboard"><i class="bi bi-house-door-fill"></i> Dashboard</a>
                <a href="<?= $baseUrl ?>/pacientes"><i class="bi bi-people-fill"></i> Pacientes</a>
                <a href="<?= $baseUrl ?>/atendimentos" class="active"><i class="bi bi-clipboard2-check-fill"></i> Atendimentos</a>
                <a href="<?= $baseUrl ?>/usuarios"><i class="bi bi-person-badge-fill"></i> Usuários</a>
            </nav>
        </div>
        <div class="logout"><a href="<?= $baseUrl ?>/logout"><i class="bi bi-box-arrow-right"></i> Sair</a></div>
    </aside>
    <main class="content">
        <header class="topbar">
            <div><h1>Atendimentos</h1><p>Histórico administrativo dos atendimentos realizados.</p></div>
            <div class="user"><i class="bi bi-person-circle"></i><span><?= $h($nomeUsuario) ?></span></div>
        </header>
        <section class="students-panel">
            <?php if ($erro): ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?= $h($erro) ?></div><?php endif; ?>
            <?php if ($sucesso): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= $h($sucesso) ?></div><?php endif; ?>
            <div class="privacy-note"><i class="bi bi-shield-lock-fill"></i> Este módulo registra somente dados administrativos. Não inclua relatos, conteúdos ou anotações das sessões.</div>
            <div class="panel-header">
                <div><h2>Histórico de atendimentos</h2><p>Consulte os registros por paciente ou data.</p></div>
                <a href="<?= $baseUrl ?>/atendimentos/create" class="btn-primary"><i class="bi bi-plus-circle-fill"></i> Registrar atendimento</a>
            </div>
            <form method="GET" action="<?= $baseUrl ?>/atendimentos" class="search-form">
                <input type="search" name="q" value="<?= $h($termo) ?>" placeholder="Nome do paciente">
                <input type="date" name="data" value="<?= $h($data) ?>" aria-label="Filtrar por data">
                <button type="submit" class="btn-primary"><i class="bi bi-search"></i> Filtrar</button>
                <?php if ($termo !== '' || $data !== ''): ?><a href="<?= $baseUrl ?>/atendimentos" class="btn-secondary">Limpar</a><?php endif; ?>
            </form>
            <div class="table-container">
                <table>
                    <thead><tr><th>Data e horário</th><th>Paciente</th><th>Responsável pelo registro</th></tr></thead>
                    <tbody>
                    <?php if (empty($atendimentos)): ?>
                        <tr><td colspan="3" class="empty"><i class="bi bi-clipboard2-x"></i><strong>Nenhum atendimento encontrado.</strong><span>Registre um atendimento realizado para começar o histórico.</span></td></tr>
                    <?php else: ?>
                        <?php foreach ($atendimentos as $atendimento): ?>
                            <tr>
                                <td><?= $h(date('d/m/Y H:i', strtotime($atendimento['data_hora']))) ?></td>
                                <td class="student-name"><i class="bi bi-person-circle"></i><?= $h($atendimento['paciente_nome']) ?></td>
                                <td><?= $h($atendimento['responsavel_nome'] ?: 'Usuário não identificado') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>
