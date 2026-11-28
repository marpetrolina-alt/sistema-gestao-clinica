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
                <h1><?= $tituloPagina ?? 'Pacientes' ?></h1>
                <p><?= $subtituloPagina ?? 'Gerenciamento cadastral de pacientes.' ?></p>
            </div>
            <div class="user"><i class="bi bi-person-circle"></i><span><?= $h($nomeUsuario) ?></span></div>
        </header>
        <section class="students-panel">
            <?php if ($erro): ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?= $h($erro) ?></div><?php endif; ?>
            <?php if ($sucesso): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= $h($sucesso) ?></div><?php endif; ?>

            <div class="panel-header">
                <div>
                    <h2>Pacientes cadastrados</h2>
                    <p>Consulte, edite e gerencie os cadastros da clínica.</p>
                </div>
                <a href="<?= $baseUrl ?>/pacientes/create" class="btn-primary">
                    <i class="bi bi-person-plus-fill"></i> Cadastrar paciente
                </a>
            </div>

            <form method="GET" action="<?= $baseUrl ?>/pacientes" class="search-form" style="margin-bottom:22px">
                <input type="search" name="q" value="<?= $h($termo ?? '') ?>" placeholder="Pesquisar por nome ou CPF">
                <button type="submit" class="btn-primary"><i class="bi bi-search"></i> Pesquisar</button>
                <?php if (!empty($termo)): ?>
                    <a href="<?= $baseUrl ?>/pacientes" class="btn-secondary">Limpar</a>
                <?php endif; ?>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>CPF</th>
                            <th>Telefone</th>
                            <th>E-mail</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($pacientes)): ?>
                        <tr><td colspan="6" class="empty">
                            <i class="bi bi-person-lines-fill"></i>
                            <strong>Nenhum paciente encontrado.</strong>
                            <span>Cadastre um paciente ou altere os termos da pesquisa.</span>
                        </td></tr>
                    <?php else: ?>
                        <?php foreach ($pacientes as $paciente): ?>
                            <tr>
                                <td class="student-name"><i class="bi bi-person-circle"></i><?= $h($paciente['nome']) ?></td>
                                <td><?= $h($paciente['cpf']) ?></td>
                                <td><?= $h($paciente['telefone'] ?: '—') ?></td>
                                <td><?= $h($paciente['email'] ?: '—') ?></td>
                                <td><span class="status-badge <?= $paciente['status'] === 'ATIVO' ? 'status-ativo' : 'status-inativo' ?>"><?= $h($paciente['status']) ?></span></td>
                                <td class="actions">
                                    <a class="btn-edit" title="Editar cadastro" href="<?= $baseUrl ?>/pacientes/edit?id=<?= (int)$paciente['id'] ?>"><i class="bi bi-pencil-fill"></i></a>
                                    <a class="btn-secondary" style="display:inline-flex;align-items:center;justify-content:center;padding:7px 9px;margin-left:4px" title="Ver histórico de atendimentos" href="<?= $baseUrl ?>/atendimentos/paciente?id=<?= (int)$paciente['id'] ?>"><i class="bi bi-clock-history"></i></a>
                                    <?php if ($paciente['status'] === 'ATIVO'): ?>
                                        <a class="btn-delete" title="Inativar paciente" href="<?= $baseUrl ?>/pacientes/desativar?id=<?= (int)$paciente['id'] ?>" onclick="return confirm('Deseja inativar este paciente? O cadastro e os atendimentos serão preservados.');"><i class="bi bi-person-dash-fill"></i></a>
                                    <?php else: ?>
                                        <a class="btn-reactivate" title="Reativar paciente" href="<?= $baseUrl ?>/pacientes/reativar?id=<?= (int)$paciente['id'] ?>" onclick="return confirm('Deseja reativar este paciente?');"><i class="bi bi-person-check-fill"></i></a>
                                    <?php endif; ?>
                                </td>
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
