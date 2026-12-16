# MODÉLLE — Plataforma acadêmica de modelos e oportunidades

**Aluna:** Jeanny Ferreira de Andrade  
**Matrícula:** 20241043011  
**Disciplina:** Programação Web

Projeto acadêmico inspirado na organização didática do material da disciplina: frontend separado da API, comunicação HTTP/JSON e responsabilidades divididas entre interface, regras de negócio e persistência. A solução foi adaptada para MySQL e para o domínio de modelos e marcas. Não é uma cópia do cadastro de pessoas/CPF.

## O que está implementado

- Cadastro e login com sessão PHP e senha armazenada usando `password_hash`.
- Dois tipos de conta pública: **modelo** e **marca/empresa**; perfil **admin** para administração.
- Cadastro de modelo sem CPF, com nome, e-mail, cidade, idade, altura, experiência, categoria e apresentação.
- Cadastro de marca/empresa.
- Busca pública de modelos por nome, cidade e categoria; resultados são consultados no MySQL.
- Painel do modelo para conferir o próprio perfil salvo.
- Publicação de oportunidades por marcas e listagem pública.
- Candidatura de modelos a oportunidades, com prevenção de candidatura duplicada.
- Painel administrativo com contagem dos registros.
- MySQL 8.4 em container e volume persistente.

## Executar com Docker

Pré-requisito: Docker Desktop instalado e iniciado.

1. Baixe ou clone o repositório e abra a pasta raiz, que contém `docker-compose.yml`.
2. Abra o **Docker Desktop** e aguarde aparecer que o Docker está em execução.
3. (Opcional) Copie `.env.example` para `.env` para ajustar portas e credenciais locais. O arquivo `.env` não deve ser enviado ao GitHub.
4. Abra **Terminal → Novo Terminal**. No Windows, o terminal PowerShell funciona normalmente.
5. Execute:

```bash
docker compose up --build -d
```

6. Abra <http://localhost:8080>.
7. Para encerrar sem apagar os dados:

```bash
docker compose down
```

Para apagar também o banco de dados e recomeçar do zero:

```bash
docker compose down -v
docker compose up --build -d
```

O primeiro início pode demorar um pouco enquanto as imagens são baixadas e o MySQL inicializa.

Se o comando `docker` não for reconhecido, abra/inicie o Docker Desktop, aguarde a inicialização e abra um novo terminal. Se a porta 8080 já estiver ocupada, altere o lado esquerdo de `8080:80` em `docker-compose.yml`; se a porta 3307 estiver ocupada, altere o lado esquerdo de `3307:3306`.

## Acesso administrativo de demonstração

- E-mail: `admin@modelle.test`
- Senha: `Admin@123`

Use esse acesso apenas para a apresentação local. Altere a senha antes de qualquer implantação pública.

## Como demonstrar cadastro e busca (fluxo solicitado)

1. Na página inicial, clique em **Quero me cadastrar**.
2. Escolha **Modelo** e preencha o formulário (idade mínima 16 anos; não há campo de CPF).
3. Ao finalizar, o sistema informa que o cadastro foi salvo e abre o painel da conta.
4. No painel, confira o perfil. Ele também está publicado na busca pública.
5. Feche o painel, vá até **Encontre seu próximo talento**, pesquise pelo nome ou cidade e confirme que o cadastro aparece nos resultados.
6. Para conferir os dados diretamente no banco, use o MySQL Workbench conforme as instruções abaixo.

## MySQL Workbench

Com o Docker em execução, crie uma conexão no Workbench:

- Connection Name: `MODÉLLE Docker`
- Hostname: `127.0.0.1`
- Port: `3307`
- Username: `root`
- Password: `root_dev`

Selecione o schema `modelle`. Para conferir os modelos cadastrados:

```sql
USE modelle;
SELECT u.id, u.nome, u.email, m.cidade, m.idade, m.altura,
       m.experiencia, m.categoria, m.criado_em
FROM usuarios u
JOIN modelos m ON m.usuario_id = u.id
ORDER BY m.id DESC;
```

Para conferir as empresas:

```sql
SELECT u.nome, u.email, b.empresa, b.site
FROM usuarios u JOIN marcas b ON b.usuario_id = u.id;
```

Para conferir as oportunidades:

```sql
SELECT o.id, o.titulo, o.cidade, o.status, b.empresa
FROM oportunidades o JOIN marcas b ON b.id = o.marca_id;
```

O banco é exposto na porta **3307** do computador para evitar conflito com instalações locais do MySQL que normalmente usam a 3306. O container da aplicação acessa o banco pela rede Docker na porta interna 3306.

## Estrutura dos arquivos

```text
Cadastro-de-Modelos/
├── docker-compose.yml
├── .dockerignore
├── .env.example
├── .gitignore
├── README.md
├── MODELLE_README.md
├── backend/
│   ├── Dockerfile
│   ├── database/schema.sql
│   └── public/
│       ├── index.php       # API HTTP/JSON + sessão
│       └── .htaccess
├── frontend/
│   ├── index.html
│   ├── style.css
│   └── app.js
└── scripts/
    └── smoke-test.sh
```

O GitHub mostra estes arquivos na raiz do repositório, mantendo frontend, backend, banco de dados e scripts em pastas próprias.

## Rotas principais da API

| Método | Rota | Finalidade |
|---|---|---|
| GET | `/health` | Saúde da aplicação |
| POST | `/api/register` | Cadastro de modelo ou marca |
| POST | `/api/login` | Login |
| POST | `/api/logout` | Encerrar sessão |
| GET | `/api/me` | Usuário autenticado |
| GET | `/api/models` | Busca/listagem pública de modelos |
| GET | `/api/models/mine` | Perfil do modelo autenticado |
| GET | `/api/opportunities` | Oportunidades abertas |
| POST | `/api/opportunities` | Publicar oportunidade (marca) |
| POST | `/api/opportunities/{id}/apply` | Candidatar-se (modelo) |
| GET | `/api/applications` | Consultar candidaturas |
| GET | `/api/admin/stats` | Indicadores administrativos |

## Observações acadêmicas e limitações conhecidas

- O projeto é uma base funcional para demonstração local, não um serviço pronto para produção.
- As fotos de portfólio e edição de perfis ainda não estão implementadas nesta primeira versão; o campo de foto está previsto no banco.
- A aprovação administrativa está representada no banco (`modelos.aprovado`); a listagem pública exibe perfis aprovados. A tela de administração desta versão apresenta indicadores, não uma fila de moderação.
- Antes de publicar na internet, configurar HTTPS, política de sessão/CSRF, validação adicional, limites de upload, troca dos segredos padrão e controles LGPD.
- O Docker deve estar iniciado antes de executar `docker compose`.

## Verificação rápida

Com os containers em execução, rode no terminal:

```bash
./scripts/smoke-test.sh
```

No Windows, o script pode ser executado pelo Git Bash ou WSL. Também é possível abrir diretamente `http://localhost:8080/health` para conferir o estado da API.
