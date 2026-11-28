# Sistema de Gestão Clínica

Sistema web desenvolvido como projeto acadêmico para auxiliar no gerenciamento administrativo de uma clínica de psicanálise.

## Sobre o projeto

O Sistema de Gestão Clínica tem como objetivo facilitar o cadastro e o gerenciamento de pacientes, o registro de atendimentos realizados e o controle de usuários com diferentes níveis de acesso.

O projeto representa a evolução de uma proposta anterior de sistema de controle de acesso, adaptada para atender às necessidades administrativas de uma clínica.

## Acompanhamento do Projeto

O desenvolvimento e a evolução do Sistema de Gestão Clínica podem ser acompanhados pelo repositório oficial no GitHub.

**Repositório:** [Sistema de Gestão Clínica](https://github.com/marpetrolina-alt/sistema-gestao-clinica)

Nesse espaço estão disponíveis os arquivos do projeto, o histórico de atualizações, os registros de desenvolvimento e a documentação técnica.

O repositório será atualizado conforme o avanço das próximas etapas do projeto.

## Funcionalidades implementadas

- Cadastro, edição e gerenciamento de pacientes.
- Ativação e inativação de cadastros.
- Registro de atendimentos realizados.
- Histórico individual de atendimentos por paciente.
- Dashboard com indicadores administrativos.
- Cadastro e gerenciamento de usuários.
- Controle de acesso por perfil:
  - ADMIN
  - RECEPCIONISTA
- Armazenamento de senhas utilizando hash.

## Tecnologias utilizadas

- PHP
- MySQL
- PDO
- HTML5
- CSS3
- JavaScript
- XAMPP

## Estrutura do projeto

O sistema utiliza uma organização baseada no padrão MVC (Model-View-Controller), separando responsabilidades entre modelos, controladores e visualizações.

Principais diretórios:

- `app/`: controladores, modelos e visualizações.
- `core/`: componentes centrais e conexão com o banco de dados.
- `database/`: arquivos relacionados ao banco de dados.
- `public/`: ponto de entrada e arquivos públicos do sistema.
- `routes/`: definição das rotas da aplicação.

## Equipe de desenvolvimento

- **Marcelo Ferreira Carvalho**
- **Anne Louise da Penha Araújo**
- **Ionaldo Dias de Oliveira**

## Orientação docente

**Professora:** Ana Emília de Melo Queiroz.

## Ambiente de desenvolvimento

O projeto foi desenvolvido utilizando PHP, MySQL e XAMPP.

Para executar localmente, é necessário:

1. Instalar e iniciar o Apache e o MySQL pelo XAMPP.
2. Criar o banco de dados `controle_clinica`.
3. Configurar as credenciais de acesso no arquivo `.env`.
4. Disponibilizar o projeto no diretório `htdocs`.
5. Acessar pelo navegador:

`http://localhost/Controle%20de%20Registro%20da%20Clinica/public/`

## Próximas etapas

### Deploy da aplicação

Em breve, será realizado o deploy do sistema, disponibilizando uma versão hospedada para acesso pela internet.

### Registro Clínico Restrito

Está prevista para uma próxima etapa a análise e possível implementação de um módulo de registro clínico restrito, destinado exclusivamente à profissional responsável pela clínica.

Essa funcionalidade deverá passar previamente por uma análise dos requisitos de privacidade, segurança da informação e conformidade com a Lei Geral de Proteção de Dados (LGPD).

Entre os pontos que deverão ser estudados estão:

- Controle rigoroso de permissões de acesso.
- Proteção de dados pessoais sensíveis.
- Registro de auditoria dos acessos e alterações.
- Armazenamento seguro das informações.
- Definição das bases legais e dos procedimentos adequados de tratamento dos dados.

**Essa funcionalidade ainda não está implementada.**

## Observação

Este é um projeto acadêmico em desenvolvimento. Não deve ser considerado, neste estágio, um sistema de prontuário clínico ou uma solução pronta para uso em produção.

---

Desenvolvido pela equipe acadêmica do Sistema de Gestão Clínica.