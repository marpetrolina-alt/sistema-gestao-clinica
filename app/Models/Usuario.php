<?php

class Usuario
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function cadastrar($dados)
    {
        $sql = "INSERT INTO usuarios (nome, email, senha, status, perfil)
                VALUES (:nome, :email, :senha, :status, :perfil)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome' => $dados['nome'],
            ':email' => $dados['email'],
            ':senha' => $dados['senha'],
            ':status' => $dados['status'],
            ':perfil' => $dados['perfil']
        ]);
    }

    public function buscarPorEmail($email)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listar()
    {
        $stmt = $this->pdo->query(
            "SELECT id, nome, email, status, perfil
             FROM usuarios
             ORDER BY id ASC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, nome, email, status, perfil
             FROM usuarios
             WHERE id = :id"
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar($id, $dados)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE usuarios
             SET nome = :nome, email = :email, status = :status
             WHERE id = :id"
        );

        return $stmt->execute([
            ':nome' => $dados['nome'],
            ':email' => $dados['email'],
            ':status' => $dados['status'],
            ':id' => $id
        ]);
    }

    public function excluir($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
