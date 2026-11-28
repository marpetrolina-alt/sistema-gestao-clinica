<?php
require_once __DIR__ . "/../Models/Usuario.php";

class AuthController
{
    private $model;

    public function __construct($pdo)
    {
        $this->model = new Usuario($pdo);
    }

    private function baseUrl(): string
    {
        return rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    }

    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        require __DIR__ . "/../View/auth/login.php";
    }

    public function autenticar()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $usuario = $this->model->buscarPorEmail($email);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            // Impede acesso com conta explicitamente inativa, quando a coluna existir.
            if (isset($usuario['status']) && strtoupper((string)$usuario['status']) !== 'ATIVO') {
                $_SESSION['erro_login'] = 'Esta conta está inativa. Procure o administrador do sistema.';
                $_SESSION['email_login'] = $email;
                header("Location: " . $this->baseUrl() . "/login");
                exit;
            }

            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_perfil'] = $usuario['perfil'] ?? '';

            header("Location: " . $this->baseUrl() . "/dashboard");
            exit;
        }

        $_SESSION['erro_login'] = 'E-mail ou senha inválidos. Confira os dados e tente novamente.';
        $_SESSION['email_login'] = $email;
        header("Location: " . $this->baseUrl() . "/login");
        exit;
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();

        header("Location: " . $this->baseUrl() . "/login");
        exit;
    }
}
