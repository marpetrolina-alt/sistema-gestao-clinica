<?php

class DashboardController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function index(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['usuario_id'])) {
            $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
            header('Location: ' . $baseUrl . '/login');
            exit;
        }

        // Indicadores reais, consultados diretamente no banco de dados.
        $totalPacientes = (int) $this->pdo
            ->query("SELECT COUNT(*) FROM pacientes")
            ->fetchColumn();

        $pacientesAtivos = (int) $this->pdo
            ->query("SELECT COUNT(*) FROM pacientes WHERE status = 'ATIVO'")
            ->fetchColumn();

        $pacientesInativos = (int) $this->pdo
            ->query("SELECT COUNT(*) FROM pacientes WHERE status = 'INATIVO'")
            ->fetchColumn();

        $totalAtendimentos = (int) $this->pdo
            ->query("SELECT COUNT(*) FROM atendimentos")
            ->fetchColumn();

        $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $nomeUsuario = $_SESSION['usuario_nome'] ?? 'Usuário';
        $perfilUsuario = $_SESSION['usuario_perfil'] ?? '';

        require __DIR__ . '/../View/dashboard/index.php';
    }
}
