<?php

class Atendimento
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(string $termo = '', string $data = ''): array
    {
        $sql = "SELECT a.id, a.data_hora, p.id AS paciente_id, p.nome AS paciente_nome,
                       u.nome AS responsavel_nome
                FROM atendimentos a
                INNER JOIN pacientes p ON p.id = a.paciente_id
                LEFT JOIN usuarios u ON u.id = a.usuario_id
                WHERE 1 = 1";
        $params = [];

        if ($termo !== '') {
            $sql .= " AND p.nome LIKE :termo";
            $params[':termo'] = '%' . $termo . '%';
        }

        if ($data !== '') {
            $sql .= " AND DATE(a.data_hora) = :data";
            $params[':data'] = $data;
        }

        $sql .= " ORDER BY a.data_hora DESC, a.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPaciente(int $pacienteId): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, nome, cpf, status FROM pacientes WHERE id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $pacienteId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listarPorPaciente(int $pacienteId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.id, a.data_hora, u.nome AS responsavel_nome
             FROM atendimentos a
             LEFT JOIN usuarios u ON u.id = a.usuario_id
             WHERE a.paciente_id = :paciente_id
             ORDER BY a.data_hora DESC, a.id DESC"
        );
        $stmt->execute([':paciente_id' => $pacienteId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPacientesAtivos(): array
    {
        $stmt = $this->pdo->query(
            "SELECT id, nome FROM pacientes WHERE status = 'ATIVO' ORDER BY nome ASC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function pacienteAtivoExiste(int $pacienteId): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT id FROM pacientes WHERE id = :id AND status = 'ATIVO' LIMIT 1"
        );
        $stmt->execute([':id' => $pacienteId]);

        return (bool) $stmt->fetchColumn();
    }

    public function registrar(int $pacienteId, int $usuarioId, string $dataHora): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO atendimentos (paciente_id, usuario_id, data_hora)
             VALUES (:paciente_id, :usuario_id, :data_hora)"
        );

        return $stmt->execute([
            ':paciente_id' => $pacienteId,
            ':usuario_id' => $usuarioId,
            ':data_hora' => $dataHora
        ]);
    }
}
