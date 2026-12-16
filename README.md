MODÉLLE — Plataforma de Cadastro de Modelos e Oportunidades

Por: Thainá Silva Pereira
Matrícula: 20251243021

Plataforma web para conectar modelos e marcas, permitindo cadastro de perfis profissionais, divulgação de oportunidades e gerenciamento de candidaturas.

O projeto foi desenvolvido com PHP, MySQL, HTML, CSS e JavaScript, utilizando Docker para facilitar a execução do ambiente.

1. Sobre o projeto

O MODÉLLE é uma plataforma que aproxima profissionais da área da moda e empresas que procuram modelos para trabalhos e campanhas.

O sistema possui três tipos de usuários:

Modelo: cria um perfil profissional e pode se candidatar às oportunidades.
Marca: cadastra sua empresa e publica oportunidades de trabalho.
Administrador: acompanha os dados gerais da plataforma.
Principais funcionalidades
Cadastro de modelos.
Cadastro de marcas e empresas.
Login e encerramento de sessão.
Autenticação utilizando sessões PHP.
Consulta pública de modelos.
Busca de modelos por nome, cidade e categoria.
Visualização de perfis profissionais.
Publicação de oportunidades.
Candidatura de modelos às oportunidades.
Consulta de candidaturas.
Painel administrativo.
Estatísticas gerais da plataforma.
Armazenamento dos dados no MySQL.
2. Tecnologias utilizadas
Tecnologia	Utilização
HTML5	Estrutura das páginas
CSS3	Estilização e responsividade
JavaScript	Interatividade e comunicação com a API
PHP 8.3	Backend e regras de negócio
MySQL 8.4	Banco de dados
PDO	Comunicação PHP com MySQL
Apache	Servidor web
Docker	Containerização da aplicação
Docker Compose	Orquestração dos containers

O projeto não utiliza frameworks como Laravel, Symfony, React, Vue ou Bootstrap.

3. Arquitetura da aplicação

O sistema utiliza uma arquitetura em que o frontend e o backend são executados pelo mesmo container Apache.

O navegador apresenta a interface HTML, CSS e JavaScript. O JavaScript realiza requisições HTTP para os endpoints PHP, que processam as operações e acessam o banco de dados.

text
┌─────────────────────────────┐
│          NAVEGADOR          │
│                             │
│       HTML + CSS + JS       │
│                             │
│       localhost:8080        │
└──────────────┬──────────────┘
               │
               │ HTTP / JSON
               ▼
┌─────────────────────────────┐
│       APACHE + PHP 8.3      │
│                             │
│       Frontend + API        │
│                             │
│       localhost:8080        │
└──────────────┬──────────────┘
               │
               │ PDO
               ▼
┌─────────────────────────────┐
│          MYSQL 8.4          │
│                             │
│       Banco MODÉLLE         │
│                             │
│        Container db         │
└─────────────────────────────┘

4. Estrutura do projeto
text
Cadastro-de-Modelos/
│
├── backend/
│   ├── Dockerfile
│   ├── database/
│   │   └── schema.sql
│   └── public/
│       ├── index.php
│       └── .htaccess
│
├── frontend/
│   ├── index.html
│   ├── app.js
│   └── style.css
│
├── docker-compose.yml
├── README.md
└── ERROS.md

Responsabilidade dos arquivos
Arquivo	Responsabilidade
docker-compose.yml	Configuração dos containers
backend/Dockerfile	Configuração do PHP e Apache
backend/database/schema.sql	Criação das tabelas
backend/public/index.php	Processamento das rotas e API
backend/public/.htaccess	Reescrita das URLs
frontend/index.html	Estrutura visual
frontend/app.js	Interações e comunicação com a API
frontend/style.css	Identidade visual e layout
ERROS.md	Registro de problemas e soluções
5. Como executar o projeto
Pré-requisitos
Docker instalado.
Docker Compose disponível.
Navegador atualizado.
Git (opcional, para clonar o repositório).
Clonar o repositório
bash
git clone URL_DO_REPOSITORIO


Entre na pasta:

bash
cd Cadastro-de-Modelos

Iniciar a aplicação

Na raiz do projeto, execute:

bash
docker compose up --build -d


O Docker irá:

Criar o container do MySQL.
Inicializar o banco de dados.
Criar as tabelas definidas no schema.sql.
Construir a imagem PHP com Apache.
Iniciar a aplicação.
Acessar o site

Abra no navegador:

text
http://localhost:8080

Verificar os containers
bash
docker compose ps

Visualizar os logs
bash
docker compose logs -f app


Para acompanhar o banco:

bash
docker compose logs -f db

Parar a aplicação
bash
docker compose down


Para apagar também os dados armazenados no volume do banco:

bash
docker compose down -v


Atenção: o segundo comando apaga os dados persistidos do MySQL.

6. Banco de dados

O projeto utiliza MySQL 8.4.

O banco padrão é:

text
modelle


As tabelas principais são:

usuarios

Armazena as informações de acesso dos usuários.

Campos principais:

id
nome
email
senha
tipo
criado_em
modelos

Armazena os dados profissionais dos modelos.

Campos principais:

id
usuario_id
cidade
idade
altura
bio
experiencia
categoria
foto
aprovado
criado_em
marcas

Armazena os dados das empresas cadastradas.

Campos principais:

id
usuario_id
empresa
site
descricao
oportunidades

Armazena os trabalhos publicados pelas marcas.

Campos principais:

id
marca_id
titulo
tipo
descricao
cidade
data_trabalho
status
criado_em
candidaturas

Relaciona modelos às oportunidades.

Campos principais:

id
oportunidade_id
modelo_id
mensagem
status
criado_em
Relacionamentos
Um usuário possui um perfil de modelo ou marca.
Uma marca pode publicar várias oportunidades.
Um modelo pode realizar várias candidaturas.
Uma oportunidade pode receber várias candidaturas.
Uma candidatura pertence a um modelo e a uma oportunidade.
As chaves estrangeiras utilizam ON DELETE CASCADE para manter a integridade dos dados.
7. API — Endpoints

A API é responsável por receber as requisições do JavaScript, processar os dados e retornar respostas JSON.

Saúde da aplicação
Método	Rota	Descrição
GET	/health	Verifica se a aplicação está funcionando
Autenticação
Método	Rota	Descrição
POST	/api/register	Cadastra modelo ou marca
POST	/api/login	Realiza login
POST	/api/logout	Encerra a sessão
GET	/api/me	Consulta o usuário autenticado
Modelos
Método	Rota	Descrição
GET	/api/models	Lista modelos aprovados
GET	/api/models/mine	Consulta o próprio perfil
DELETE	/api/models/{id}	Remove um modelo (administrador)
Oportunidades
Método	Rota	Descrição
GET	/api/opportunities	Lista oportunidades abertas
POST	/api/opportunities	Publica uma oportunidade
POST	/api/opportunities/{id}/apply	Realiza candidatura
Candidaturas
Método	Rota	Descrição
GET	/api/applications	Consulta candidaturas do usuário
Administração
Método	Rota	Descrição
GET	/api/admin/stats	Consulta estatísticas da plataforma
8. Segurança e validações

O projeto implementa mecanismos básicos de segurança:

Senhas armazenadas com password_hash().
Verificação de senhas com password_verify().
Consultas SQL preparadas com PDO.
Controle de acesso conforme o tipo de usuário.
Sessões PHP para autenticação.
Validação de dados no backend.
Proteção contra SQL Injection por meio de prepared statements.
Escape de conteúdo exibido com JavaScript.
Cabeçalho X-Content-Type-Options: nosniff.

A API retorna códigos HTTP para indicar o resultado das operações, como:

Código	Significado
200	Operação realizada
201	Cadastro realizado
401	Usuário não autenticado
403	Acesso não autorizado
404	Recurso não encontrado
409	Conflito de dados
422	Dados inválidos
500	Erro interno
9. Fluxo de utilização
Modelo
Acessa o site.
Cria uma conta selecionando o tipo Modelo.
Preenche nome, e-mail, senha, cidade, idade e altura.
Realiza login.
Visualiza seu perfil.
Consulta oportunidades disponíveis.
Envia candidaturas.
Acompanha suas candidaturas no painel.
Marca
Acessa o site.
Cria uma conta selecionando Marca / Empresa.
Informa os dados da empresa.
Realiza login.
Acessa o painel da marca.
Publica oportunidades.
Acompanha as candidaturas recebidas.
Administrador
Realiza login com uma conta administrativa.
Acessa o painel administrativo.
Consulta estatísticas de modelos, marcas, oportunidades e candidaturas.
Possui permissões administrativas previstas na API.
10. Testes e verificação

O projeto ainda não possui uma suíte automatizada de testes formalmente implementada.

Para verificar manualmente o funcionamento:

A aplicação inicia corretamente pelo Docker.
O banco de dados fica saudável.
A página inicial abre.
O cadastro de modelo funciona.
O cadastro de marca funciona.
O login funciona.
O logout funciona.
A busca de modelos funciona.
A publicação de oportunidades funciona.
A candidatura funciona.
A consulta de candidaturas funciona.
O painel administrativo apresenta as estatísticas.
Os dados permanecem salvos após reiniciar os containers.
11. Limitações atuais

O MODÉLLE é um projeto de estudo e desenvolvimento.

Algumas funcionalidades ainda podem ser aprimoradas:

Recuperação de senha.
Edição completa do perfil.
Upload e gerenciamento de fotos dos modelos.
Aprovação administrativa de perfis.
Edição e encerramento de oportunidades.
Aceitação e recusa de candidaturas.
Notificações.
Paginação de resultados.
Testes automatizados.
Proteção adicional contra CSRF.
Configuração de HTTPS para publicação.

O sistema não deve ser utilizado em produção sem uma revisão de segurança, configuração adequada de HTTPS, backups e proteção das contas administrativas.

12. Problemas conhecidos e soluções

Os problemas encontrados durante o desenvolvimento e suas respectivas soluções estão documentados em:

ERROS.md

Esse arquivo registra os erros, suas causas e os procedimentos utilizados para resolvê-los.

13. Objetivos de aprendizagem

O desenvolvimento do MODÉLLE permite praticar:

Desenvolvimento frontend com HTML, CSS e JavaScript.
Desenvolvimento backend com PHP.
Comunicação entre frontend e backend por HTTP e JSON.
Criação e utilização de APIs REST.
Integração PHP e MySQL com PDO.
Modelagem de banco de dados relacional.
Autenticação e gerenciamento de sessões.
Controle de acesso por perfil de usuário.
Utilização de Docker e Docker Compose.
Organização de código e separação de responsabilidades.
Versionamento de projetos com Git e GitHub.
14. Considerações finais

O MODÉLLE foi desenvolvido com o objetivo de criar uma plataforma funcional de conexão entre modelos e marcas, colocando em prática conhecimentos de desenvolvimento web, banco de dados, APIs e infraestrutura.

O projeto demonstra a integração entre tecnologias tradicionais da web, sem depender de frameworks pesados.

MODÉLLE — Conectando talentos e oportunidades.