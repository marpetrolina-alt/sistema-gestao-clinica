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
    <title>Registrar atendimento - Controle de Registro da Clínica</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/css/alunos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .alert{padding:13px 16px;border-radius:9px;margin-bottom:18px}
        .alert-danger{background:#fee2e2;color:#991b1b}
        .privacy-note{background:#eff6ff;color:#1e40af;padding:12px 15px;border-radius:9px;margin:0 0 20px;line-height:1.5}
        .empty-note{padding:18px;background:#fff7ed;color:#9a3412;border-radius:9px;margin-top:15px}
        .form-help{font-size:12px;color:#6b7280;margin-top:7px;line-height:1.5}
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
        <header class="topbar"><div><h1>Registrar atendimento</h1><p>Registre um atendimento que já foi realizado.</p></div><div class="user"><i class="bi bi-person-circle"></i><span><?= $h($nomeUsuario) ?></span></div></header>
        <section class="students-panel">
            <?php if ($erro): ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?= $h($erro) ?></div><?php endif; ?>
            <div class="privacy-note"><i class="bi bi-shield-lock-fill"></i> Registre apenas paciente, data e horário. Não escreva relatos, conteúdos ou observações sobre a sessão.</div>
            <div class="panel-header"><div><h2>Novo registro</h2><p>O usuário conectado será identificado automaticamente como responsável pelo registro.</p></div></div>
            <?php if (empty($pacientes)): ?>
                <div class="empty-note">Não há pacientes ativos para selecionar. Cadastre ou reative um paciente antes de registrar um atendimento.</div>
            <?php else: ?>
                <form method="POST" action="<?= $baseUrl ?>/atendimentos/store" class="student-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="paciente_id">Paciente *</label>
                            <select id="paciente_id" name="paciente_id" required>
                                <option value="">Selecione um paciente</option>
                                <?php foreach ($pacientes as $paciente): ?>
                                    <option value="<?= (int)$paciente['id'] ?>"><?= $h($paciente['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="data_hora">Data e horário do atendimento *</label>
                            <input type="datetime-local" id="data_hora" name="data_hora" required>
                            <p class="form-help">Informe a data e o horário de um atendimento já realizado.</p>
                        </div>
                    </div>
                    <div class="form-actions">
                        <a href="<?= $baseUrl ?>/atendimentos" class="btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                        <button type="submit" class="btn-primary"><i class="bi bi-check-circle-fill"></i> Salvar atendimento</button>
                    </div>
                </form>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
