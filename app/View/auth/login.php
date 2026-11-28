<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$erroLogin = $_SESSION['erro_login'] ?? '';
$emailLogin = $_SESSION['email_login'] ?? ($_COOKIE['lembrar_email'] ?? '');
unset($_SESSION['erro_login'], $_SESSION['email_login']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Clínica de Psicanálise</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl) ?>/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">
        <div class="login-header">
            <div class="login-icon" aria-hidden="true">⚕️</div>
            <h1>Clínica de Psicanálise</h1>
            <p>Sistema de Gestão Administrativa</p>
        </div>
        <p class="welcome">Bem-vindo!<br>Faça login para continuar.</p>
        <?php if ($erroLogin !== ''): ?>
            <div class="login-error" role="alert">
                <?= htmlspecialchars($erroLogin) ?>
            </div>
        <?php endif; ?>
        <form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/login/autenticar" class="login-form">
            <div class="form-group">
                <label for="email">E-mail</label>
                <div class="inputForm">
                    <i class="bi bi-envelope-fill"></i>
                    <input class="input" type="email" id="email" name="email"
                           placeholder="Digite seu e-mail"
                           value="<?= htmlspecialchars($emailLogin) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <div class="inputForm">
                    <i class="bi bi-lock-fill"></i>
                    <input class="input" type="password" id="senha" name="senha"
                           placeholder="Digite sua senha" required>
                </div>
            </div>
            <div class="remember">
                <label><input type="checkbox" name="lembrar" value="1"> Lembrar meu e-mail</label>
            </div>
            <button class="btn-login" type="submit">Entrar</button>
        </form>
    </div>
</div>
<style>
.login-error {
    margin: 0 0 18px;
    padding: 12px 14px;
    border: 1px solid #f3b5b5;
    border-radius: 8px;
    background: #fff1f1;
    color: #9b1c1c;
    font-size: 14px;
}
</style>
</body>
</html>
