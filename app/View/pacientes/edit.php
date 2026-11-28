<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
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
    <title>Pacientes - Controle de Registro da Clínica</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/css/alunos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .status-badge{display:inline-block;padding:5px 10px;border-radius:20px;font-size:12px;font-weight:700}
        .status-ativo{background:#dcfce7;color:#166534}
        .status-inativo{background:#fee2e2;color:#991b1b}
        .search-form{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
        .search-form input{padding:12px 14px;border:1px solid #d1d5db;border-radius:9px;min-width:230px}
        .alert{padding:13px 16px;border-radius:9px;margin-bottom:18px}
        .alert-danger{background:#fee2e2;color:#991b1b}
        .alert-success{background:#dcfce7;color:#166534}
        .actions form{display:inline}
        .btn-reactivate{background:#ecfdf5;color:#047857}
        .form-help{color:#6b7280;font-size:12px;line-height:1.5}
        .required-note{font-size:12px;color:#6b7280;margin-bottom:18px}
        @media(max-width:700px){.search-form input{width:100%;min-width:0}.search-form{width:100%}}
    </style>
</head>
<body>
<div class="alunos-layout">
    <aside class="sidebar">
        <div>
            <div class="logo">
                <div class="logo-icon">🧠</div>
                <h2>Clínica</h2>
                <span>Controle de Registros</span>
            </div>
            <nav class="menu">
                <a href="<?= $baseUrl ?>/dashboard"><i class="bi bi-house-door-fill"></i> Dashboard</a>
                <a href="<?= $baseUrl ?>/pacientes" class="active"><i class="bi bi-people-fill"></i> Pacientes</a>
                <a href="<?= $baseUrl ?>/atendimentos"><i class="bi bi-clipboard2-check-fill"></i> Atendimentos</a>
                <a href="<?= $baseUrl ?>/usuarios"><i class="bi bi-person-badge-fill"></i> Usuários</a>
            </nav>
        </div>
        <div class="logout">
            <a href="<?= $baseUrl ?>/logout"><i class="bi bi-box-arrow-right"></i> Sair</a>
        </div>
    </aside>
    <main class="content">
        <header class="topbar">
            <div>
                <h1>Editar paciente</h1>
                <p>Atualize os dados cadastrais do paciente.</p>
            </div>
            <div class="user"><i class="bi bi-person-circle"></i><span><?= $h($nomeUsuario) ?></span></div>
        </header>
        <section class="students-panel">
            <?php if ($erro): ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?= $h($erro) ?></div><?php endif; ?>
            <?php if ($sucesso): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= $h($sucesso) ?></div><?php endif; ?>

            <div class="panel-header">
                <div><h2>Dados do paciente</h2><p>Altere as informações necessárias e salve as mudanças.</p></div>
            </div>
            <p class="required-note">Os campos marcados com * são obrigatórios.</p>
            <form method="POST" action="<?= $baseUrl ?>/pacientes/update" class="student-form">
                <input type="hidden" name="id" value="<?= (int)$paciente['id'] ?>">
                <div class="form-grid">

                <div class="form-group">
                    <label for="nome">Nome completo *</label>
                    <input type="text" id="nome" name="nome" maxlength="120" value="<?= $h($paciente['nome'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="cpf">CPF *</label>
                    <input type="text" id="cpf" name="cpf" maxlength="14" placeholder="000.000.000-00" value="<?= $h($paciente['cpf'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone" maxlength="20" placeholder="(00) 00000-0000" value="<?= $h($paciente['telefone'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" maxlength="150" value="<?= $h($paciente['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="data_nascimento">Data de nascimento</label>
                    <input type="date" id="data_nascimento" name="data_nascimento" value="<?= $h($paciente['data_nascimento'] ?? '') ?>">
                </div>

                </div>
                <div class="form-actions">
                    <a href="<?= $baseUrl ?>/pacientes" class="btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                    <button type="submit" class="btn-primary"><i class="bi bi-check-circle-fill"></i> Atualizar cadastro</button>
                </div>
            </form>
        </section>
    </main>
</div>
</body>
</html>
