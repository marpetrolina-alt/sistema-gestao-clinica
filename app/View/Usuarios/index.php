<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Usuário';
$baseUrl = $baseUrl ?? rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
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
    <title>Usuários | Controle de Registros da Clínica</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/css/alunos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
                <a href="<?= $baseUrl ?>/pacientes"><i class="bi bi-people-fill"></i> Pacientes</a>
                <a href="<?= $baseUrl ?>/atendimentos"><i class="bi bi-clipboard2-check-fill"></i> Atendimentos</a>
                <a href="<?= $baseUrl ?>/usuarios" class="active"><i class="bi bi-person-badge-fill"></i> Usuários</a>
            </nav>
        </div>
        <div class="logout">
            <a href="<?= $baseUrl ?>/logout"><i class="bi bi-box-arrow-right"></i> Sair</a>
        </div>
    </aside>
    <main class="content">
        <header class="topbar">
            <div>
                <h1>Usuários</h1>
                <p>Gerencie as pessoas que possuem acesso ao sistema da clínica.</p>
            </div>
            <div class="user"><i class="bi bi-person-circle"></i><span><?= $h($nomeUsuario) ?></span></div>
        </header>

        <section class="students-panel">
            <?php if ($erro): ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?= $h($erro) ?></div><?php endif; ?>
            <?php if ($sucesso): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= $h($sucesso) ?></div><?php endif; ?>

            <div class="panel-header">
                <div><h2>Usuários cadastrados</h2><p>Cadastre, edite e controle o acesso ao sistema.</p></div>
                <a href="<?= $baseUrl ?>/usuarios/create" class="btn-primary"><i class="bi bi-person-plus-fill"></i> Cadastrar usuário</a>
            </div>

            <div class="table-container">
                <table>
                    <thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Status</th><th>Ações</th></tr></thead>
                    <tbody>
                    <?php if (empty($usuarios)): ?>
                        <tr><td colspan="6" class="empty"><i class="bi bi-people"></i><strong>Nenhum usuário cadastrado</strong><span>Cadastre um usuário para conceder acesso ao sistema.</span></td></tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td><?= (int)$usuario['id'] ?></td>
                                <td class="student-name"><i class="bi bi-person-circle"></i><?= $h($usuario['nome']) ?></td>
                                <td><?= $h($usuario['email']) ?></td>
                                <td><span class="role-badge"><?= $usuario['perfil'] === 'ADMIN' ? 'Administrador' : 'Recepcionista' ?></span></td>
                                <td><span class="status-badge <?= $usuario['status'] === 'ATIVO' ? 'status-ativo' : 'status-inativo' ?>"><?= $usuario['status'] === 'ATIVO' ? 'Ativo' : 'Inativo' ?></span></td>
                                <td class="actions">
                                    <a class="btn-edit" title="Editar usuário" href="<?= $baseUrl ?>/usuarios/edit?id=<?= (int)$usuario['id'] ?>"><i class="bi bi-pencil-fill"></i></a>
                                    <?php if ((int)$usuario['id'] !== (int)($_SESSION['usuario_id'] ?? 0)): ?>
                                        <a class="btn-delete" title="Excluir usuário" href="<?= $baseUrl ?>/usuarios/delete?id=<?= (int)$usuario['id'] ?>" onclick="return confirm('Deseja realmente excluir este usuário? Esta ação não poderá ser desfeita.');"><i class="bi bi-trash3-fill"></i></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <p class="form-help" style="margin-top:16px">Para suspender temporariamente um acesso, edite o usuário e altere o status para Inativo. O cadastro será preservado.</p>
        </section>
    </main>
</div>
<style>
.role-badge{display:inline-block;padding:5px 10px;border-radius:20px;background:#eaf2f8;color:#315d78;font-size:11px;font-weight:700}
.status-badge{display:inline-block;padding:5px 10px;border-radius:20px;font-size:11px;font-weight:700}
.status-ativo{background:#e5f3ec;color:#287b57}
.status-inativo{background:#fcebea;color:#a34d49}
.form-help{color:#718096;font-size:12px}
</style>
</body>
</html>
