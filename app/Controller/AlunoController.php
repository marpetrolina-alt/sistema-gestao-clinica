<?php

require_once __DIR__ . "/../Models/Aluno.php";

class AlunoController
{
    private $model;


    // VERIFICAR LOGIN

    private function verificarLogin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario_id'])) {

            header(
                "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/login"
            );

            exit;
        }
    }


    // CONSTRUTOR

    public function __construct($pdo)
    {
        $this->model = new Aluno($pdo);
    }


    // CREATE - EXIBIR FORMULÁRIO DE CADASTRO

    public function create()
    {
        $this->verificarLogin();

        require __DIR__ . "/../View/alunos/create.php";
    }


    // CREATE - SALVAR NOVO ALUNO

    public function store()
    {
        $this->verificarLogin();

        $_POST['cpf'] = trim($_POST['cpf']);

        // Foto inicialmente vazia
        $_POST['foto'] = null;


        // VERIFICA SE UMA FOTO FOI ENVIADA

        if (
            isset($_FILES['foto']) &&
            $_FILES['foto']['error'] === UPLOAD_ERR_OK
        ) {

            // EXTENSÃO ORIGINAL

            $extensao = strtolower(
                pathinfo(
                    $_FILES['foto']['name'],
                    PATHINFO_EXTENSION
                )
            );


            // EXTENSÕES PERMITIDAS

            $extensoesPermitidas = [
                'jpg',
                'jpeg',
                'png',
                'webp'
            ];


            if (in_array($extensao, $extensoesPermitidas, true)) {

                // GERA NOME ÚNICO

                $nomeFoto =
                    uniqid('aluno_', true)
                    . '.'
                    . $extensao;


                // REMOVE PONTOS DO NOME

                $nomeFoto = str_replace(
                    '.',
                    '_',
                    $nomeFoto
                );


                // ADICIONA A EXTENSÃO NOVAMENTE

                $nomeFoto .= '.' . $extensao;


                // PASTA DE DESTINO

                $pastaDestino =
                    __DIR__
                    . "/../../public/uploads/alunos/";


                // CAMINHO COMPLETO

                $caminhoDestino =
                    $pastaDestino
                    . $nomeFoto;


                // MOVE O ARQUIVO

                if (
                    move_uploaded_file(
                        $_FILES['foto']['tmp_name'],
                        $caminhoDestino
                    )
                ) {

                    // SALVA O NOME DA FOTO

                    $_POST['foto'] = $nomeFoto;
                }
            }
        }


        // CADASTRA O ALUNO

        $this->model->cadastrar($_POST);


        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/alunos"
        );

        exit;
    }


    // READ - LISTAR ALUNOS

    public function index()
    {
        $this->verificarLogin();

        $alunos = $this->model->listar();

        require __DIR__ . "/../View/alunos/index.php";
    }


    // UPDATE - EXIBIR FORMULÁRIO DE EDIÇÃO

    public function edit()
    {
        $this->verificarLogin();

        $id = $_GET['id'];

        $aluno = $this->model->buscar($id);

        require __DIR__ . "/../View/alunos/edit.php";
    }


    // UPDATE - ATUALIZAR ALUNO E FOTO

    public function update()
    {
        $this->verificarLogin();

        $id = $_POST['id'];

        $_POST['cpf'] = trim($_POST['cpf']);


        // BUSCA OS DADOS ATUAIS DO ALUNO

        $alunoAtual = $this->model->buscar($id);


        // POR PADRÃO, MANTÉM A FOTO ATUAL

        $_POST['foto'] = $alunoAtual['foto'];


        // VERIFICA SE UMA NOVA FOTO FOI ENVIADA

        if (
            isset($_FILES['foto']) &&
            $_FILES['foto']['error'] === UPLOAD_ERR_OK
        ) {

            // EXTENSÃO DA NOVA FOTO

            $extensao = strtolower(
                pathinfo(
                    $_FILES['foto']['name'],
                    PATHINFO_EXTENSION
                )
            );


            // EXTENSÕES PERMITIDAS

            $extensoesPermitidas = [
                'jpg',
                'jpeg',
                'png',
                'webp'
            ];


            if (in_array($extensao, $extensoesPermitidas, true)) {

                // GERA UM NOVO NOME ÚNICO

                $nomeFoto =
                    uniqid('aluno_', true)
                    . '.'
                    . $extensao;


                // REMOVE OS PONTOS DO NOME

                $nomeFoto = str_replace(
                    '.',
                    '_',
                    $nomeFoto
                );


                // ADICIONA A EXTENSÃO

                $nomeFoto .= '.' . $extensao;


                // PASTA DE DESTINO

                $pastaDestino =
                    __DIR__
                    . "/../../public/uploads/alunos/";


                // CAMINHO DA NOVA FOTO

                $caminhoDestino =
                    $pastaDestino
                    . $nomeFoto;


                // MOVE A NOVA FOTO

                if (
                    move_uploaded_file(
                        $_FILES['foto']['tmp_name'],
                        $caminhoDestino
                    )
                ) {

                    // ATUALIZA O NOME DA FOTO

                    $_POST['foto'] = $nomeFoto;
                }
            }
        }


        // ATUALIZA O ALUNO

        $this->model->atualizar(
            $id,
            $_POST
        );


        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/alunos"
        );

        exit;
    }


    // DELETE - EXCLUIR ALUNO

    public function delete()
    {
        $this->verificarLogin();

        $id = $_GET['id'];

        $this->model->excluir($id);


        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/alunos"
        );

        exit;
    }
}