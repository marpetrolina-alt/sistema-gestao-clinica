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
    <title>Cadastrar usuário | Controle de Registros da Clínica</title>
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
                <h1>Cadastrar usuário</h1>
                <p>Adicione uma pessoa autorizada a acessar o sistema.</p>
            </div>
            <div class="user"><i class="bi bi-person-circle"></i><span><?= $h($nomeUsuario) ?></span></div>
        </header>

        <section class="students-panel">
            <?php if ($erro): ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?= $h($erro) ?></div><?php endif; ?>
            <div class="panel-header"><div><h2>Dados do usuário</h2><p>Informe os dados de acesso e escolha o perfil.</p></div></div>
            <form method="POST" action="<?= $baseUrl ?>/usuarios/store" class="student-form">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nome">Nome completo</label>
                        <input type="text" id="nome" name="nome" placeholder="Digite o nome completo" maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" placeholder="usuario@email.com" maxlength="150" required>
                    </div>
                    <div class="form-group">
                        <label for="senha">Senha</label>
                        <input type="password" id="senha" name="senha" placeholder="Mínimo de 6 caracteres" minlength="6" required>
                        <small>Use uma senha com pelo menos 6 caracteres.</small>
                    </div>
                    <div class="form-group">
                        <label for="perfil">Perfil de acesso</label>
                        <select id="perfil" name="perfil" required>
                            <option value="RECEPCIONISTA" selected>Recepcionista</option>
                            <option value="ADMIN">Administrador</option>
                        </select>
                        <small>Administradores podem gerenciar usuários. Recepcionistas não acessam este módulo.</small>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="ATIVO" selected>Ativo</option>
                            <option value="INATIVO">Inativo</option>
                        </select>
                    </div>
                </div>
                <div class="form-actions">
                    <a href="<?= $baseUrl ?>/usuarios" class="btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                    <button type="submit" class="btn-primary"><i class="bi bi-person-plus-fill"></i> Cadastrar usuário</button>
                </div>
            </form>
        </section>
    </main>
</div>
<style>.form-group small{color:#718096;font-size:12px;line-height:1.5}</style>
</body>
</html>
