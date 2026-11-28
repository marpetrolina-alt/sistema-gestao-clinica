<?php

require_once __DIR__ . '/../Models/Atendimento.php';

class AtendimentoController
{
    private Atendimento $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new Atendimento($pdo);
    }

    private function iniciarSessao(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function verificarLogin(): void
    {
        $this->iniciarSessao();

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

    public function index(): void
    {
        $this->verificarLogin();

        $termo = trim($_GET['q'] ?? '');
        $data = trim($_GET['data'] ?? '');

        if ($data !== '') {
            $dataValida = DateTime::createFromFormat('Y-m-d', $data);
            if (!$dataValida || $dataValida->format('Y-m-d') !== $data) {
                $data = '';
            }
        }

        $atendimentos = $this->model->listar($termo, $data);
        require __DIR__ . '/../View/atendimentos/index.php';
    }

    public function historicoPaciente(): void
    {
        $this->verificarLogin();

        $pacienteId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $paciente = $pacienteId ? $this->model->buscarPaciente((int) $pacienteId) : false;

        if (!$paciente) {
            $_SESSION['erro'] = 'Paciente não encontrado.';
            $this->redirecionar('/pacientes');
        }

        $atendimentos = $this->model->listarPorPaciente((int) $pacienteId);
        require __DIR__ . '/../View/atendimentos/historico-paciente.php';
    }

    public function create(): void
    {
        $this->verificarLogin();
        $pacientes = $this->model->listarPacientesAtivos();
        require __DIR__ . '/../View/atendimentos/create.php';
    }

    public function store(): void
    {
        $this->verificarLogin();

        $pacienteId = filter_input(INPUT_POST, 'paciente_id', FILTER_VALIDATE_INT);
        $dataHoraInformada = trim($_POST['data_hora'] ?? '');

        if (!$pacienteId || !$this->model->pacienteAtivoExiste((int) $pacienteId)) {
            $_SESSION['erro'] = 'Selecione um paciente ativo válido.';
            $this->redirecionar('/atendimentos/create');
        }

        $dataHora = DateTime::createFromFormat('Y-m-d\\TH:i', $dataHoraInformada);
        $errosData = DateTime::getLastErrors();
        if (
            !$dataHora ||
            ($errosData !== false && ($errosData['warning_count'] > 0 || $errosData['error_count'] > 0)) ||
            $dataHora->format('Y-m-d\\TH:i') !== $dataHoraInformada
        ) {
            $_SESSION['erro'] = 'Informe uma data e um horário válidos.';
            $this->redirecionar('/atendimentos/create');
        }

        try {
            $usuarioId = (int) $_SESSION['usuario_id'];
            $this->model->registrar((int) $pacienteId, $usuarioId, $dataHora->format('Y-m-d H:i:s'));
            $_SESSION['sucesso'] = 'Atendimento realizado registrado com sucesso.';
            $this->redirecionar('/atendimentos');
        } catch (PDOException $e) {
            error_log('Erro ao registrar atendimento: ' . $e->getMessage());
            $_SESSION['erro'] = 'Não foi possível registrar o atendimento. Verifique os dados e tente novamente.';
            $this->redirecionar('/atendimentos/create');
        }
    }
}
