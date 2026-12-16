# MODÉLLE — Plataforma de Modelos e Oportunidades

**Por:** Thainá Silva Pereira  
**Matrícula:** 20251243021

Plataforma web para conectar modelos profissionais e marcas/empresas, permitindo a criação de perfis, divulgação de oportunidades de trabalho e gerenciamento de candidaturas.

O projeto tem finalidade educacional e demonstra a integração entre HTML, CSS, JavaScript, PHP, MySQL e Docker, sem utilização de frameworks de frontend ou backend.

---

## 1. Visão geral

O MODÉLLE possui três tipos de usuários:

- **Modelo:** cria seu perfil profissional, disponibiliza informações para busca e candidata-se às oportunidades.
- **Marca/Empresa:** cria uma conta empresarial, publica oportunidades e acompanha as candidaturas recebidas.
- **Administrador:** acompanha os indicadores da plataforma e possui permissões administrativas.

### Funcionalidades

- Cadastro e login de modelos.
- Cadastro e login de marcas.
- Autenticação por sessão PHP.
- Senhas armazenadas com `password_hash()`.
- Listagem pública de modelos.
- Pesquisa por nome, cidade e categoria.
- Filtros por experiência e altura na API.
- Painel individual de usuários.
- Publicação de oportunidades por marcas.
- Candidaturas de modelos às oportunidades.
- Consulta de candidaturas.
- Painel administrativo com indicadores.
- Persistência de informações no MySQL.
- Armazenamento de uploads em volume Docker.

---

## 2. Tecnologias utilizadas

| Camada | Tecnologia |
|---|---|
| Frontend | HTML5 |
| Estilização | CSS3 |
| Interatividade | JavaScript puro |
| Backend | PHP 8.3 |
| Servidor web | Apache |
| Banco de dados | MySQL 8.4 |
| Comunicação | HTTP e JSON |
| Conexão com banco | PDO |
| Containerização | Docker Compose |
| Persistência | Volumes Docker |

**Não são utilizados:** Laravel, Symfony, React, Vue, jQuery, Bootstrap, Composer ou npm.

---

## 3. Arquitetura da aplicação

O projeto utiliza frontend e backend separados logicamente, mas hospedados no mesmo container Apache.

### Arquitetura geral

```text
                   NAVEGADOR
                      |
                      |
               http://localhost:8080
                      |
              +-------------------+
              |      Apache       |
              |                   |
              |   index.html      |
              |   style.css       |
              |   app.js          |
              |                   |
              |   index.php       |
              |   API PHP         |
              +-------------------+
                      |
                   PDO / SQL
                      |
              +-------------------+
              |      MySQL        |
              |      8.4          |
              +-------------------+
                      |
                  mysql_data
```

O frontend realiza requisições HTTP utilizando `fetch()`.

O backend recebe as requisições, verifica os dados, executa as operações no banco e devolve respostas JSON.

### Comunicação

Exemplo de cadastro:

```text
Navegador
   |
   | POST /api/register
   | Content-Type: application/json
   |
   v
index.php
   |
   v
Validação dos dados
   |
   v
PDO
   |
   v
MySQL
   |
   v
Resposta JSON
   |
   v
Navegador
```

---

## 4. Docker e portas

O projeto utiliza dois serviços:

| Serviço | Imagem | Porta |
|---|---|---|
| app | PHP 8.3 + Apache | 8080 |
| db | MySQL 8.4 | 3307 |

O acesso à aplicação é realizado por:

```text
http://localhost:8080
```

O banco pode ser acessado externamente pela porta 3307, quando necessário.

Dentro da rede Docker, o backend acessa o banco pelo hostname `db`, na porta interna `3306`.

### Configuração do Docker Compose

O arquivo `docker-compose.yml` define:

- Banco MySQL.
- Criação automática do banco `modelle`.
- Usuário e senha do banco por variáveis de ambiente.
- Volume persistente `mysql_data`.
- Volume persistente `uploads`.
- Healthcheck do banco.
- Inicialização do aplicativo após o banco ficar saudável.

### Inicialização

Na raiz do projeto:

```bash
docker compose up --build
```

Para verificar os containers:

```bash
docker compose ps
```

Para acompanhar os logs:

```bash
docker compose logs -f app
```

```bash
docker compose logs -f db
```

Para parar:

```bash
docker compose down
```

Para apagar também os dados persistidos:

```bash
docker compose down -v
```

> **Atenção:** o último comando remove os volumes do Docker e apaga os dados armazenados neles.

---

## 5. Estrutura dos arquivos

Estrutura identificada a partir dos arquivos apresentados:

```text
Cadastro-de-Modelos/
│
├── docker-compose.yml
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
└── ERROS.md
```

> **Observação:** essa é a estrutura funcional conhecida, não necessariamente a listagem completa de todos os arquivos existentes.

### Responsabilidade dos arquivos

| Arquivo | Responsabilidade |
|---|---|
| `docker-compose.yml` | Configuração dos containers |
| `backend/Dockerfile` | Construção da imagem PHP e Apache |
| `backend/database/schema.sql` | Criação das tabelas |
| `backend/public/index.php` | Processamento das requisições e API |
| `backend/public/.htaccess` | Regras de encaminhamento do Apache |
| `frontend/index.html` | Estrutura visual da aplicação |
| `frontend/style.css` | Estilização |
| `frontend/app.js` | Comunicação com a API e interações |
| `ERROS.md` | Registro de problemas encontrados e respectivas soluções |

---

## 6. Banco de dados

O sistema utiliza MySQL 8.4.

O banco padrão é:

```sql
modelle
```

O banco possui cinco tabelas principais.

### 6.1 usuarios

Armazena as informações de autenticação.

| Campo | Descrição |
|---|---|
| id | Identificador |
| nome | Nome do usuário |
| email | E-mail único |
| senha | Hash da senha |
| tipo | modelo, marca ou admin |
| criado_em | Data de criação |

### 6.2 modelos

Armazena os dados profissionais dos modelos.

| Campo | Descrição |
|---|---|
| id | Identificador |
| usuario_id | Referência ao usuário |
| cidade | Cidade |
| idade | Idade |
| altura | Altura |
| bio | Descrição profissional |
| experiencia | Nível de experiência |
| categoria | Categoria profissional |
| foto | Caminho da fotografia |
| aprovado | Situação de aprovação |
| criado_em | Data de cadastro |

### 6.3 marcas

Armazena informações empresariais.

| Campo | Descrição |
|---|---|
| id | Identificador |
| usuario_id | Referência ao usuário |
| empresa | Nome da empresa |
| site | Site da empresa |
| descricao | Descrição empresarial |

### 6.4 oportunidades

Armazena oportunidades publicadas pelas marcas.

| Campo | Descrição |
|---|---|
| id | Identificador |
| marca_id | Marca responsável |
| titulo | Título da oportunidade |
| tipo | Tipo de trabalho |
| descricao | Descrição |
| cidade | Localização |
| data_trabalho | Data prevista |
| status | Aberta ou encerrada |
| criado_em | Data de publicação |

### 6.5 candidaturas

Relaciona modelos e oportunidades.

| Campo | Descrição |
|---|---|
| id | Identificador |
| oportunidade_id | Oportunidade |
| modelo_id | Modelo interessado |
| mensagem | Mensagem da candidatura |
| status | Pendente, aceita ou recusada |
| criado_em | Data da candidatura |

### Relacionamentos

```text
usuarios
   |
   | 1:1
   |
   +------ modelos
   |
   +------ marcas

marcas
   |
   | 1:N
   |
   +------ oportunidades
                |
                | 1:N
                |
                +------ candidaturas
                             |
                             |
                             +------ modelos
```

As chaves estrangeiras utilizam `ON DELETE CASCADE`, permitindo que registros dependentes sejam removidos junto com seus registros principais.

A tabela `candidaturas` possui uma restrição `UNIQUE` para impedir que o mesmo modelo se candidate duas vezes à mesma oportunidade.

---

## 7. API REST

A API é implementada em PHP no arquivo:

```text
backend/public/index.php
```

O frontend utiliza o endereço relativo:

```javascript
const API = 'api';
```

Portanto, as requisições são realizadas na mesma origem da aplicação.

### 7.1 Rotas disponíveis

| Método | Endpoint | Descrição |
|---|---|---|
| GET | `/health` | Verifica a aplicação |
| POST | `/api/register` | Cadastra usuário |
| POST | `/api/login` | Realiza login |
| POST | `/api/logout` | Encerra sessão |
| GET | `/api/me` | Consulta usuário autenticado |
| GET | `/api/models` | Lista modelos |
| GET | `/api/models/mine` | Consulta perfil próprio |
| DELETE | `/api/models/{id}` | Remove perfil de modelo (admin) |
| GET | `/api/opportunities` | Lista oportunidades abertas |
| POST | `/api/opportunities` | Publica oportunidade |
| POST | `/api/opportunities/{id}/apply` | Realiza candidatura |
| GET | `/api/applications` | Consulta candidaturas |
| GET | `/api/admin/stats` | Consulta indicadores administrativos |

### 7.2 Cadastro de modelo

**Requisição:**

```http
POST /api/register
Content-Type: application/json
```

**Exemplo:**

```json
{
  "nome": "Maria da Silva",
  "email": "maria@example.com",
  "senha": "SenhaSegura123",
  "tipo": "modelo",
  "cidade": "São Paulo",
  "idade": 22,
  "altura": 1.70,
  "experiencia": "Iniciante",
  "categoria": "Moda",
  "bio": "Modelo profissional"
}
```

O backend:

1. Valida os dados recebidos.
2. Verifica a idade mínima.
3. Verifica cidade e altura.
4. Gera o hash da senha.
5. Insere o usuário.
6. Insere o perfil de modelo.
7. Finaliza a transação.
8. Cria a sessão do usuário.

### 7.3 Cadastro de marca

**Exemplo:**

```json
{
  "nome": "Responsável pela empresa",
  "email": "contato@example.com",
  "senha": "SenhaSegura123",
  "tipo": "marca",
  "empresa": "Empresa Exemplo",
  "site": "https://example.com",
  "descricao": "Empresa de moda"
}
```

### 7.4 Login

**Requisição:**

```http
POST /api/login
Content-Type: application/json
```

**Exemplo:**

```json
{
  "email": "maria@example.com",
  "senha": "SenhaSegura123"
}
```

A API consulta o usuário e verifica a senha com `password_verify()`.

Se os dados forem válidos, a sessão PHP é criada.

### 7.5 Listagem de modelos

**Requisição:**

```http
GET /api/models
```

**Filtros disponíveis:**

```text
/api/models?nome=Maria
/api/models?cidade=São Paulo
/api/models?categoria=Moda
/api/models?experiencia=Iniciante
/api/models?altura_min=1.60&altura_max=1.80
```

Os filtros são combináveis.

### 7.6 Publicação de oportunidade

**Requisição:**

```http
POST /api/opportunities
Content-Type: application/json
```

**Exemplo:**

```json
{
  "titulo": "Campanha de moda",
  "tipo": "Editorial",
  "descricao": "Seleção de modelos para campanha.",
  "cidade": "São Paulo",
  "data_trabalho": "2027-01-20"
}
```

Apenas uma marca autenticada ou um administrador pode executar essa operação.

### 7.7 Candidatura

**Requisição:**

```http
POST /api/opportunities/1/apply
Content-Type: application/json
```

**Exemplo:**

```json
{
  "mensagem": "Tenho interesse nesta oportunidade."
}
```

O modelo precisa estar autenticado.

A restrição `UNIQUE` do banco impede candidaturas duplicadas.

### 7.8 Indicadores administrativos

**Requisição:**

```http
GET /api/admin/stats
```

**Retorna:**

```json
{
  "modelos": 10,
  "marcas": 5,
  "oportunidades": 8,
  "candidaturas": 12
}
```

> Os números acima são apenas ilustrativos.

---

## 8. Validação e segurança

O backend realiza validações antes de inserir dados no banco.

### Cadastro

- Nome com pelo menos três caracteres.
- E-mail em formato válido.
- Senha com pelo menos oito caracteres.
- Tipos de conta limitados a modelo e marca.
- Idade mínima de 16 anos para modelos.
- Altura entre 1,00 m e 2,30 m.
- Cidade obrigatória para modelos.
- Empresa obrigatória para marcas.

### Banco de dados

O acesso utiliza PDO com prepared statements.

**Exemplo:**

```php
$s = $pdo->prepare(
    'SELECT id, nome FROM usuarios WHERE email = ?'
);

$s->execute([$email]);
```

Isso evita concatenar diretamente os dados recebidos nas instruções SQL.

### Senhas

As senhas são armazenadas utilizando:

```php
password_hash($senha, PASSWORD_DEFAULT);
```

A verificação ocorre com:

```php
password_verify($senha, $hash);
```

### Sessões

O sistema utiliza sessões PHP para identificar o usuário autenticado e verificar seu tipo de conta.

A função `need()` protege endpoints que exigem autenticação ou permissões específicas.

### Observações de segurança

O projeto ainda precisa de melhorias antes de qualquer utilização em produção:

- Implementar proteção CSRF para operações autenticadas.
- Regenerar o identificador da sessão após o login.
- Configurar cookies Secure, HttpOnly e SameSite.
- Restringir CORS às origens realmente necessárias.
- Evitar exposição de e-mails em listagens públicas.
- Implementar limites de requisições.
- Implementar validação segura de uploads.
- Adicionar HTTPS.
- Criar política de backups.
- Revisar permissões administrativas.

> **Privacidade:** informações de perfil, e-mail e outros dados pessoais devem ser tratados conforme a LGPD. Utilize dados fictícios durante o desenvolvimento.

---

## 9. Testes

Não foi apresentada uma suíte automatizada no material disponibilizado. Portanto, esta documentação não considera que o projeto tenha testes automatizados implementados.

### 9.1 Verificação dos containers

```bash
docker compose ps
```

Verifique se:

- O container `db` está saudável.
- O container `app` está em execução.
- As portas estão publicadas corretamente.

### 9.2 Teste de saúde

```bash
curl http://localhost:8080/health
```

**Resposta esperada:**

```json
{
  "status": "ok",
  "app": "MODÉLLE"
}
```

### 9.3 Teste de listagem

```bash
curl http://localhost:8080/api/models
```

### 9.4 Teste de cadastro

Utilize o formulário de cadastro da aplicação e verifique se o usuário foi registrado.

### 9.5 Teste de login

Entre com uma conta cadastrada e verifique se o painel correspondente ao tipo de usuário aparece.

### 9.6 Teste de oportunidades

1. Entre como marca.
2. Publique uma oportunidade.
3. Entre como modelo.
4. Verifique se a oportunidade aparece.
5. Realize uma candidatura.
6. Consulte as candidaturas.

### 9.7 Teste de persistência

1. Cadastre um usuário.
2. Execute `docker compose down`.
3. Inicie novamente com `docker compose up -d`.
4. Verifique se o usuário continua cadastrado.

O volume `mysql_data` deve preservar os dados.

---

## 10. Solução de problemas

| Problema | Possível causa | Solução |
|---|---|---|
| Página retorna 404 | Apache está executando o index.php na raiz | Conferir DirectoryIndex e configuração do Apache |
| Erro ao conectar ao banco | Container MySQL indisponível | Executar `docker compose ps` |
| Erro de conexão PDO | Variáveis de ambiente incorretas | Conferir DB_HOST, DB_NAME, DB_USER e DB_PASSWORD |
| Porta 8080 ocupada | Outro serviço utiliza a porta | Alterar APP_PORT |
| Porta 3307 ocupada | Outro MySQL utiliza a porta | Alterar MYSQL_PORT |
| Cadastro não funciona | Dados inválidos | Conferir campos obrigatórios |
| E-mail já cadastrado | Restrição UNIQUE | Utilizar outro e-mail |
| Login recusado | E-mail ou senha incorretos | Conferir credenciais |
| Perfil não aparece | Perfil não aprovado ou filtros ativos | Conferir aprovado e parâmetros da busca |
| Oportunidade não aparece | Status diferente de aberta | Conferir status no banco |
| Alterações não aparecem | Container utiliza arquivos antigos | Executar `docker compose up --build` |
| Upload não funciona | Permissões ou volume incorreto | Conferir pasta uploads |
| Erro 500 | Falha no PHP ou SQL | Consultar logs do container |

### Diagnóstico de erros PHP

```bash
docker compose logs --tail=100 app
```

### Diagnóstico do banco

```bash
docker compose logs --tail=100 db
```

### Acesso ao MySQL

```bash
docker compose exec db mysql -u modelle -p modelle
```

---

## 11. Decisões de desenvolvimento

### PHP sem framework

O PHP puro permite compreender diretamente:

- Requisições HTTP.
- Manipulação de JSON.
- Sessões.
- Conexões PDO.
- Consultas SQL.
- Validação de dados.

### JavaScript sem framework

O frontend utiliza JavaScript nativo e a API Fetch.

Isso demonstra como o navegador pode consumir uma API sem precisar de bibliotecas externas.

### Docker

O Docker facilita a reprodução do ambiente de desenvolvimento e mantém o banco separado da aplicação.

### MySQL

O banco relacional permite organizar usuários, modelos, marcas, oportunidades e candidaturas com chaves estrangeiras e restrições de integridade.

---

## 12. Limitações conhecidas

O projeto é uma aplicação didática e não deve ser considerado pronto para produção.

Limitações identificadas:

- Não possui testes automatizados informados.
- Não possui recuperação de senha.
- Não possui verificação de e-mail.
- Não possui paginação da listagem de modelos.
- Não possui sistema completo de aprovação de perfis.
- Não possui gerenciamento completo de status de oportunidades.
- Não possui edição completa dos dados do perfil.
- Não possui edição ou remoção de oportunidades pela interface.
- Não possui sistema completo de edição de candidaturas.
- Não possui proteção CSRF demonstrada.
- Não possui HTTPS configurado no Docker apresentado.

---

## 13. Considerações finais

O MODÉLLE demonstra a construção de uma aplicação web com tecnologias fundamentais, sem dependência de frameworks.

O projeto permite estudar:

- Estruturação de uma aplicação web.
- Comunicação entre frontend e backend.
- Criação de endpoints REST.
- Operações CRUD.
- Integração PHP e MySQL.
- Autenticação por sessão.
- Controle de acesso por tipo de usuário.
- Relacionamentos entre tabelas.
- Persistência de dados com Docker.
- Tratamento de erros e validação.

A arquitetura pode ser ampliada futuramente com testes automatizados, separação das responsabilidades do backend, melhorias de segurança e novas funcionalidades para modelos e empresas.

---

**Projeto:** MODÉLLE — Cadastro de Modelos  
**Stack:** HTML, CSS, JavaScript, PHP 8.3, Apache, MySQL 8.4 e Docker.  
**Finalidade:** estudo e desenvolvimento de uma plataforma de conexão entre modelos e marcas.