<?php

class Paciente
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(string $termo = ''): array
    {
        $sql = "SELECT id, nome, cpf, telefone, email, data_nascimento, status
                FROM pacientes";
        $params = [];

        if ($termo !== '') {
            $sql .= " WHERE nome LIKE :termo OR cpf LIKE :termo";
            $params[':termo'] = '%' . $termo . '%';
        }

        $sql .= " ORDER BY nome ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM pacientes WHERE id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cpfEmUso(string $cpf, ?int $ignorarId = null): bool
    {
        $sql = "SELECT id FROM pacientes WHERE cpf = :cpf";
        $params = [':cpf' => $cpf];

        if ($ignorarId !== null) {
            $sql .= " AND id <> :id";
            $params[':id'] = $ignorarId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (bool) $stmt->fetchColumn();
    }

    public function cadastrar(array $dados): bool
    {
        $sql = "INSERT INTO pacientes
                    (nome, cpf, telefone, email, data_nascimento, status)
                VALUES
                    (:nome, :cpf, :telefone, :email, :data_nascimento, 'ATIVO')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome' => $dados['nome'],
            ':cpf' => $dados['cpf'],
            ':telefone' => $dados['telefone'] ?: null,
            ':email' => $dados['email'] ?: null,
            ':data_nascimento' => $dados['data_nascimento'] ?: null
        ]);
    }

    public function atualizar(int $id, array $dados): bool
    {
        $sql = "UPDATE pacientes
                SET nome = :nome,
                    cpf = :cpf,
                    telefone = :telefone,
                    email = :email,
                    data_nascimento = :data_nascimento
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome' => $dados['nome'],
            ':cpf' => $dados['cpf'],
            ':telefone' => $dados['telefone'] ?: null,
            ':email' => $dados['email'] ?: null,
            ':data_nascimento' => $dados['data_nascimento'] ?: null,
            ':id' => $id
        ]);
    }

    // Mantém o histórico e os vínculos com atendimentos.
    public function desativar(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE pacientes SET status = 'INATIVO' WHERE id = :id"
        );

        return $stmt->execute([':id' => $id]);
    }

    public function reativar(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE pacientes SET status = 'ATIVO' WHERE id = :id"
        );

        return $stmt->execute([':id' => $id]);
    }
}
