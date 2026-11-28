<?php

require_once __DIR__ . '/../Models/Usuario.php';

class UsuarioController
{
    private Usuario $model;
    private string $baseUrl;

    public function __construct($pdo)
    {
        $this->model = new Usuario($pdo);
        $this->baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    }

    private function iniciarSessao(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function verificarAcesso(): void
    {
        $this->iniciarSessao();

        if (empty($_SESSION['usuario_id'])) {
            header('Location: ' . $this->baseUrl . '/login');
            exit;
        }

        if (($_SESSION['usuario_perfil'] ?? '') !== 'ADMIN') {
            header('Location: ' . $this->baseUrl . '/dashboard');
            exit;
        }
    }

    private function redirecionar(string $rota): void
    {
        header('Location: ' . $this->baseUrl . $rota);
        exit;
    }

    public function index(): void
    {
        $this->verificarAcesso();
        $usuarios = $this->model->listar();
        $baseUrl = $this->baseUrl;
        require __DIR__ . '/../View/Usuarios/index.php';
    }

    public function create(): void
    {
        $this->verificarAcesso();
        $baseUrl = $this->baseUrl;
        require __DIR__ . '/../View/Usuarios/create.php';
    }

    public function store(): void
    {
        $this->verificarAcesso();

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $status = $_POST['status'] ?? '';
        $perfil = $_POST['perfil'] ?? '';

        if ($nome === '') {
            $_SESSION['erro'] = 'O nome é obrigatório.';
            $this->redirecionar('/usuarios/create');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erro'] = 'Digite um e-mail válido.';
            $this->redirecionar('/usuarios/create');
        }

        if ($this->model->buscarPorEmail($email)) {
            $_SESSION['erro'] = 'Já existe um usuário cadastrado com este e-mail.';
            $this->redirecionar('/usuarios/create');
        }

        if (strlen($senha) < 6) {
            $_SESSION['erro'] = 'A senha deve ter pelo menos 6 caracteres.';
            $this->redirecionar('/usuarios/create');
        }

        if (!in_array($status, ['ATIVO', 'INATIVO'], true)) {
            $_SESSION['erro'] = 'Status inválido.';
            $this->redirecionar('/usuarios/create');
        }

        if (!in_array($perfil, ['ADMIN', 'RECEPCIONISTA'], true)) {
            $_SESSION['erro'] = 'Perfil inválido.';
            $this->redirecionar('/usuarios/create');
        }

        $this->model->cadastrar([
            'nome' => $nome,
            'email' => $email,
            'senha' => password_hash($senha, PASSWORD_DEFAULT),
            'status' => $status,
            'perfil' => $perfil
        ]);

        $_SESSION['sucesso'] = 'Usuário cadastrado com sucesso!';
        $this->redirecionar('/usuarios');
    }

    public function edit(): void
    {
        $this->verificarAcesso();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $usuario = $id ? $this->model->buscar($id) : false;

        if (!$usuario) {
            $_SESSION['erro'] = 'Usuário não encontrado.';
            $this->redirecionar('/usuarios');
        }

        $baseUrl = $this->baseUrl;
        require __DIR__ . '/../View/Usuarios/edit.php';
    }

    public function update(): void
    {
        $this->verificarAcesso();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $status = $_POST['status'] ?? '';

        if (!$id || !$this->model->buscar($id)) {
            $_SESSION['erro'] = 'Usuário não encontrado.';
            $this->redirecionar('/usuarios');
        }

        if ($nome === '') {
            $_SESSION['erro'] = 'O nome é obrigatório.';
            $this->redirecionar('/usuarios/edit?id=' . $id);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erro'] = 'Informe um endereço de e-mail válido.';
            $this->redirecionar('/usuarios/edit?id=' . $id);
        }

        $usuarioExistente = $this->model->buscarPorEmail($email);
        if ($usuarioExistente && (int)$usuarioExistente['id'] !== $id) {
            $_SESSION['erro'] = 'Já existe outro usuário cadastrado com este e-mail.';
            $this->redirecionar('/usuarios/edit?id=' . $id);
        }

        if (!in_array($status, ['ATIVO', 'INATIVO'], true)) {
            $_SESSION['erro'] = 'Status inválido.';
            $this->redirecionar('/usuarios/edit?id=' . $id);
        }

        $this->model->atualizar($id, [
            'nome' => $nome,
            'email' => $email,
            'status' => $status
        ]);

        $_SESSION['sucesso'] = 'Usuário atualizado com sucesso!';
        $this->redirecionar('/usuarios');
    }

    public function delete(): void
    {
        $this->verificarAcesso();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['erro'] = 'Usuário inválido.';
            $this->redirecionar('/usuarios');
        }

        if ((int)($_SESSION['usuario_id'] ?? 0) === $id) {
            $_SESSION['erro'] = 'Você não pode excluir o próprio usuário enquanto estiver conectado.';
            $this->redirecionar('/usuarios');
        }

        $usuario = $this->model->buscar($id);
        if (!$usuario) {
            $_SESSION['erro'] = 'Usuário não encontrado.';
            $this->redirecionar('/usuarios');
        }

        $this->model->excluir($id);
        $_SESSION['sucesso'] = 'Usuário excluído com sucesso.';
        $this->redirecionar('/usuarios');
    }
}
