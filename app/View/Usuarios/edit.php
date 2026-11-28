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
    <title>Editar usuário | Controle de Registros da Clínica</title>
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
                <h1>Editar usuário</h1>
                <p>Atualize os dados e o status de acesso.</p>
            </div>
            <div class="user"><i class="bi bi-person-circle"></i><span><?= $h($nomeUsuario) ?></span></div>
        </header>

        <section class="students-panel">
            <?php if ($erro): ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?= $h($erro) ?></div><?php endif; ?>
            <div class="panel-header"><div><h2>Dados do usuário</h2><p>Altere as informações abaixo. A senha atual será mantida.</p></div></div>
            <form method="POST" action="<?= $baseUrl ?>/usuarios/update" class="student-form">
                <input type="hidden" name="id" value="<?= (int)$usuario['id'] ?>">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nome">Nome completo</label>
                        <input type="text" id="nome" name="nome" value="<?= $h($usuario['nome']) ?>" maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" value="<?= $h($usuario['email']) ?>" maxlength="150" required>
                    </div>
                    <div class="form-group">
                        <label>Perfil de acesso</label>
                        <input type="text" value="<?= $usuario['perfil'] === 'ADMIN' ? 'Administrador' : 'Recepcionista' ?>" disabled>
                        <small>O perfil é definido no cadastro. Para este projeto, a edição mantém o perfil original.</small>
                    </div>
                    <div class="form-group">
                        <label for="status">Status de acesso</label>
                        <select id="status" name="status" required>
                            <option value="ATIVO" <?= $usuario['status'] === 'ATIVO' ? 'selected' : '' ?>>Ativo</option>
                            <option value="INATIVO" <?= $usuario['status'] === 'INATIVO' ? 'selected' : '' ?>>Inativo</option>
                        </select>
                        <small>Usuários inativos não devem utilizar o sistema.</small>
                    </div>
                </div>
                <div class="form-actions">
                    <a href="<?= $baseUrl ?>/usuarios" class="btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                    <button type="submit" class="btn-primary"><i class="bi bi-check-lg"></i> Salvar alterações</button>
                </div>
            </form>
        </section>
    </main>
</div>
<style>.form-group small{color:#718096;font-size:12px;line-height:1.5}</style>
</body>
</html>
