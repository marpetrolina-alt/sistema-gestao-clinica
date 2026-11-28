<?php

class Aluno
{
    private $pdo;


    // CONSTRUTOR

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


    // CREATE - CADASTRAR ALUNO

    public function cadastrar($dados)
    {
        $sql = $this->pdo->prepare("
            INSERT INTO alunos
            (
                nome,
                cpf,
                telefone,
                email,
                data_nascimento,
                foto
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        return $sql->execute([
            $dados['nome'],
            $dados['cpf'],
            $dados['telefone'],
            $dados['email'],
            $dados['data_nascimento'],
            $dados['foto']
        ]);
    }


    // READ - LISTAR ALUNOS

    public function listar()
    {
        $sql = $this->pdo->query("
            SELECT *
            FROM alunos
            ORDER BY nome
        ");

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    // READ - BUSCAR ALUNO POR ID

    public function buscar($id)
    {
        $sql = $this->pdo->prepare("
            SELECT *
            FROM alunos
            WHERE id = ?
        ");

        $sql->execute([$id]);

        return $sql->fetch(PDO::FETCH_ASSOC);
    }


    // UPDATE - ATUALIZAR ALUNO

    public function atualizar($id, $dados)
    {
        $sql = $this->pdo->prepare("
            UPDATE alunos
            SET
                nome = ?,
                cpf = ?,
                telefone = ?,
                email = ?,
                data_nascimento = ?,
                foto = ?
            WHERE id = ?
        ");

        return $sql->execute([
            $dados['nome'],
            $dados['cpf'],
            $dados['telefone'],
            $dados['email'],
            $dados['data_nascimento'],
            $dados['foto'],
            $id
        ]);
    }


    // DELETE - EXCLUIR ALUNO

    public function excluir($id)
    {
        $sql = $this->pdo->prepare("
            DELETE FROM alunos
            WHERE id = ?
        ");

        return $sql->execute([$id]);
    }
}