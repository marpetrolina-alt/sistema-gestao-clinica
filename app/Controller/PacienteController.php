<?php

require_once __DIR__ . '/../Models/Paciente.php';

class PacienteController
{
    private Paciente $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new Paciente($pdo);
    }

    private function verificarLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['usuario_id'])) {
            $this->redirecionar('/login');
        }
    }

    private function baseUrl(): string
    {
        return rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    }

    private function redirecionar(string $rota): void
    {
        header('Location: ' . $this->baseUrl() . $rota);
        exit;
    }

    private function validarDados(): array
    {
        $dados = [
            'nome' => trim($_POST['nome'] ?? ''),
            'cpf' => trim($_POST['cpf'] ?? ''),
            'telefone' => trim($_POST['telefone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'data_nascimento' => trim($_POST['data_nascimento'] ?? '')
        ];

        if ($dados['nome'] === '') {
            throw new InvalidArgumentException('Informe o nome completo do paciente.');
        }

        if ($dados['cpf'] === '') {
            throw new InvalidArgumentException('Informe o CPF do paciente.');
        }

        if ($dados['email'] !== '' && !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Informe um endereço de e-mail válido.');
        }

        if ($dados['data_nascimento'] !== '') {
            $data = DateTime::createFromFormat('Y-m-d', $dados['data_nascimento']);
            if (!$data || $data->format('Y-m-d') !== $dados['data_nascimento']) {
                throw new InvalidArgumentException('A data de nascimento informada é inválida.');
            }
        }

        return $dados;
    }

    public function index(): void
    {
        $this->verificarLogin();

        $termo = trim($_GET['q'] ?? '');
        $pacientes = $this->model->listar($termo);

        require __DIR__ . '/../View/pacientes/index.php';
    }

    public function create(): void
    {
        $this->verificarLogin();
        $paciente = [
            'nome' => '',
            'cpf' => '',
            'telefone' => '',
            'email' => '',
            'data_nascimento' => ''
        ];

        require __DIR__ . '/../View/pacientes/create.php';
    }

    public function store(): void
    {
        $this->verificarLogin();

        try {
            $dados = $this->validarDados();

            if ($this->model->cpfEmUso($dados['cpf'])) {
                throw new InvalidArgumentException('Já existe um paciente cadastrado com esse CPF.');
            }

            $this->model->cadastrar($dados);
            $_SESSION['sucesso'] = 'Paciente cadastrado com sucesso!';
            $this->redirecionar('/pacientes');
        } catch (InvalidArgumentException $e) {
            $_SESSION['erro'] = $e->getMessage();
            $_SESSION['dados_paciente'] = $_POST;
            $this->redirecionar('/pacientes/create');
        } catch (PDOException $e) {
            error_log('Erro ao cadastrar paciente: ' . $e->getMessage());
            $_SESSION['erro'] = 'Não foi possível cadastrar o paciente. Confira os dados e tente novamente.';
            $_SESSION['dados_paciente'] = $_POST;
            $this->redirecionar('/pacientes/create');
        }
    }

    public function edit(): void
    {
        $this->verificarLogin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $paciente = $id ? $this->model->buscar($id) : false;

        if (!$paciente) {
            $_SESSION['erro'] = 'Paciente não encontrado.';
            $this->redirecionar('/pacientes');
        }

        require __DIR__ . '/../View/pacientes/edit.php';
    }

    public function update(): void
    {
        $this->verificarLogin();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $pacienteAtual = $id ? $this->model->buscar($id) : false;

        if (!$pacienteAtual) {
            $_SESSION['erro'] = 'Paciente não encontrado.';
            $this->redirecionar('/pacientes');
        }

        try {
            $dados = $this->validarDados();

            if ($this->model->cpfEmUso($dados['cpf'], $id)) {
                throw new InvalidArgumentException('Outro paciente já está cadastrado com esse CPF.');
            }

            $this->model->atualizar($id, $dados);
            $_SESSION['sucesso'] = 'Cadastro do paciente atualizado com sucesso!';
            $this->redirecionar('/pacientes');
        } catch (InvalidArgumentException $e) {
            $_SESSION['erro'] = $e->getMessage();
            $_SESSION['dados_paciente'] = array_merge($_POST, ['id' => $id]);
            $this->redirecionar('/pacientes/edit?id=' . $id);
        } catch (PDOException $e) {
            error_log('Erro ao atualizar paciente: ' . $e->getMessage());
            $_SESSION['erro'] = 'Não foi possível atualizar o cadastro. Tente novamente.';
            $this->redirecionar('/pacientes/edit?id=' . $id);
        }
    }

    public function desativar(): void
    {
        $this->verificarLogin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || !$this->model->buscar($id)) {
            $_SESSION['erro'] = 'Paciente não encontrado.';
            $this->redirecionar('/pacientes');
        }

        $this->model->desativar($id);
        $_SESSION['sucesso'] = 'Paciente inativado. O cadastro e o histórico foram preservados.';
        $this->redirecionar('/pacientes');
    }

    public function reativar(): void
    {
        $this->verificarLogin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || !$this->model->buscar($id)) {
            $_SESSION['erro'] = 'Paciente não encontrado.';
            $this->redirecionar('/pacientes');
        }

        $this->model->reativar($id);
        $_SESSION['sucesso'] = 'Paciente reativado com sucesso!';
        $this->redirecionar('/pacientes');
    }
}
