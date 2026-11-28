<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Usuário';
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$h = static fn($valor) => htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico do paciente - Clínica</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/css/alunos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .patient-summary{background:#fff;border-radius:12px;padding:20px;margin-bottom:20px;border:1px solid #e5e7eb}
        .patient-summary h2{margin:0 0 8px;color:#1f2937}
        .patient-summary p{margin:4px 0;color:#6b7280}
        .privacy-note{background:#eff6ff;color:#1e40af;padding:12px 15px;border-radius:9px;margin:0 0 18px;line-height:1.5}
        .back-link{display:inline-flex;align-items:center;gap:8px;margin-bottom:18px;text-decoration:none;color:#374151;font-weight:600}
        .history-count{color:#6b7280;font-size:14px;margin-top:5px}
    </style>
</head>
<body>
<div class="alunos-layout">
    <aside class="sidebar">
        <div>
            <div class="logo"><div class="logo-icon">🧠</div><h2>Clínica</h2><span>Controle de Registros</span></div>
            <nav class="menu">
                <a href="<?= $baseUrl ?>/dashboard"><i class="bi bi-house-door-fill"></i> Dashboard</a>
                <a href="<?= $baseUrl ?>/pacientes" class="active"><i class="bi bi-people-fill"></i> Pacientes</a>
                <a href="<?= $baseUrl ?>/atendimentos"><i class="bi bi-clipboard2-check-fill"></i> Atendimentos</a>
                <a href="<?= $baseUrl ?>/usuarios"><i class="bi bi-person-badge-fill"></i> Usuários</a>
            </nav>
        </div>
        <div class="logout"><a href="<?= $baseUrl ?>/logout"><i class="bi bi-box-arrow-right"></i> Sair</a></div>
    </aside>
    <main class="content">
        <header class="topbar">
            <div><h1>Histórico do paciente</h1><p>Consulta dos atendimentos realizados.</p></div>
            <div class="user"><i class="bi bi-person-circle"></i><span><?= $h($nomeUsuario) ?></span></div>
        </header>
        <section class="students-panel">
            <a class="back-link" href="<?= $baseUrl ?>/pacientes"><i class="bi bi-arrow-left"></i> Voltar para pacientes</a>
            <div class="patient-summary">
                <h2><i class="bi bi-person-circle"></i> <?= $h($paciente['nome']) ?></h2>
                <p>CPF: <?= $h($paciente['cpf']) ?></p>
                <p>Status: <?= $h($paciente['status']) ?></p>
                <div class="history-count"><?= count($atendimentos) ?> atendimento(s) registrado(s)</div>
            </div>
            <div class="privacy-note"><i class="bi bi-shield-lock-fill"></i> Esta tela apresenta somente informações administrativas: data, horário e responsável pelo registro. Não inclua conteúdo das sessões.</div>
            <div class="panel-header"><div><h2>Atendimentos realizados</h2><p>Registros em ordem do mais recente para o mais antigo.</p></div></div>
            <div class="table-container">
                <table>
                    <thead><tr><th>Data e horário</th><th>Responsável pelo registro</th></tr></thead>
                    <tbody>
                    <?php if (empty($atendimentos)): ?>
                        <tr><td colspan="2" class="empty"><i class="bi bi-calendar-x"></i><strong>Nenhum atendimento registrado.</strong><span>Os atendimentos deste paciente aparecerão aqui após o registro.</span></td></tr>
                    <?php else: ?>
                        <?php foreach ($atendimentos as $atendimento): ?>
                            <tr>
                                <td><?= $h(date('d/m/Y H:i', strtotime($atendimento['data_hora']))) ?></td>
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
