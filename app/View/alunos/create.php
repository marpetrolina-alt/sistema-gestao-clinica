<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Usuário';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastrar Aluno - Academia</title>

    <link rel="stylesheet"
          href="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/css/alunos.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="alunos-layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                🏋
            </div>

            <h2>Academia</h2>

            <span>Sistema de Controle</span>

        </div>

        <nav class="menu">

            <a href="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/dashboard">

                <i class="bi bi-house-door-fill"></i>

                Dashboard

            </a>

            <a href="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/alunos"
               class="active">

                <i class="bi bi-people-fill"></i>

                Alunos

            </a>

            <a href="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios">

                <i class="bi bi-person-badge-fill"></i>

                Usuários

            </a>

            <a href="#">

                <i class="bi bi-camera-fill"></i>

                Reconhecimento

            </a>

            <a href="#">

                <i class="bi bi-bar-chart-fill"></i>

                Relatórios

            </a>

        </nav>

        <div class="logout">

            <a href="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/logout">

                <i class="bi bi-box-arrow-right"></i>

                Sair

            </a>

        </div>

    </aside>


    <!-- CONTEÚDO -->

    <main class="content">

        <header class="topbar">

            <div>

                <h1>Cadastrar Aluno</h1>

                <p>Adicione um novo aluno ao sistema.</p>

            </div>

            <div class="user">

                <i class="bi bi-person-circle"></i>

                <span>
                    <?= htmlspecialchars($nomeUsuario) ?>
                </span>

            </div>

        </header>


        <!-- FORMULÁRIO -->

        <section class="students-panel">

            <div class="panel-header">

                <div>

                    <h2>Dados do Aluno</h2>

                    <p>
                        Preencha as informações abaixo para cadastrar um novo aluno.
                    </p>

                </div>

            </div>


            <form method="POST"
                  action="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/alunos/store"
                  class="student-form"
                  enctype="multipart/form-data">

                <div class="form-grid">


                    <!-- NOME -->

                    <div class="form-group">

                        <label for="nome">
                            Nome completo
                        </label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            placeholder="Digite o nome completo"
                            required
                        >

                    </div>


                    <!-- CPF -->

                    <div class="form-group">

                        <label for="cpf">
                            CPF
                        </label>

                        <input
                            type="text"
                            id="cpf"
                            name="cpf"
                            placeholder="000.000.000-00"
                            required
                        >

                    </div>


                    <!-- TELEFONE -->

                    <div class="form-group">

                        <label for="telefone">
                            Telefone
                        </label>

                        <input
                            type="text"
                            id="telefone"
                            name="telefone"
                            placeholder="(00) 00000-0000"
                        >

                    </div>


                    <!-- E-MAIL -->

                    <div class="form-group">

                        <label for="email">
                            E-mail
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="aluno@email.com"
                        >

                    </div>


                    <!-- DATA DE NASCIMENTO -->

                    <div class="form-group">

                        <label for="data_nascimento">
                            Data de nascimento
                        </label>

                        <input
                            type="date"
                            id="data_nascimento"
                            name="data_nascimento"
                        >

                    </div>


                    <!-- FOTO -->

                    <div class="form-group">

                        <label for="foto">
                            Foto do aluno
                        </label>

                        <div class="input-file-custom">

    <input
        type="file"
        id="foto"
        name="foto"
        accept="image/jpeg,image/png,image/webp"
    >

    <label for="foto" class="btn-choose-photo">

        <i class="bi bi-camera-fill"></i>

        <span id="nomeArquivo">
            Escolha aqui sua foto!
        </span>

    </label>

</div>


                        <!-- PRÉVIA DA FOTO -->

                        <div class="photo-preview">

                            <img
                                id="previewFoto"
                                src=""
                                alt="Prévia da foto do aluno"
                            >

                            <span id="textoPreview">
                                Nenhuma foto selecionada
                            </span>


                            <!-- BOTÃO REMOVER FOTO -->

                            <button
                                type="button"
                                id="removerFoto"
                                class="btn-remove-photo"
                                style="display: none;"
                            >

                                <i class="bi bi-trash3-fill"></i>

                                Remover foto

                            </button>

                        </div>

                    </div>


                </div>


                <!-- BOTÕES DO FORMULÁRIO -->

                <div class="form-actions">

                    <a
                        href="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/alunos"
                        class="btn-secondary"
                    >

                        <i class="bi bi-arrow-left"></i>

                        Voltar

                    </a>


                    <button
                        type="submit"
                        class="btn-primary"
                    >

                        <i class="bi bi-person-plus-fill"></i>

                        Cadastrar Aluno

                    </button>

                </div>

            </form>

        </section>

    </main>

</div>


<!-- JAVASCRIPT DA PRÉVIA DA FOTO -->

<script>

    const inputFoto = document.getElementById('foto');
    const previewFoto = document.getElementById('previewFoto');
    const textoPreview = document.getElementById('textoPreview');
    const removerFoto = document.getElementById('removerFoto');
     const nomeArquivo = document.getElementById('nomeArquivo');


    // QUANDO UMA FOTO FOR ESCOLHIDA

    inputFoto.addEventListener('change', function () {

        const arquivo = this.files[0];


        if (arquivo) {

            const leitor = new FileReader();


            leitor.onload = function (evento) {

                previewFoto.src = evento.target.result;

                previewFoto.style.display = 'block';
               
                nomeArquivo.textContent = arquivo.name;


                // FADE PARA APARECER

                setTimeout(function () {

                    previewFoto.style.opacity = '1';

                }, 10);


                textoPreview.style.display = 'none';

                removerFoto.style.display = 'inline-flex';

            };


            leitor.readAsDataURL(arquivo);

        }

    });


    // QUANDO CLICAR EM REMOVER FOTO

    removerFoto.addEventListener('click', function () {
    nomeArquivo.textContent = 'Escolha aqui sua foto!';

        // LIMPA O ARQUIVO SELECIONADO

        inputFoto.value = '';


        // FADE PARA DESAPARECER

        previewFoto.style.opacity = '0';


        // ESCONDE O BOTÃO

        removerFoto.style.display = 'none';


        // ESPERA O FADE TERMINAR

        setTimeout(function () {

            previewFoto.src = '';

            previewFoto.style.display = 'none';

            textoPreview.style.display = 'block';

        }, 250);

    });

</script>

</body>

</html>