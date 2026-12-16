Registro de Erros e Soluções — Cadastro de Modelos

Projeto: Cadastro de Modelos (MODÉLLE)
Ambiente: GitHub Codespaces, Docker, PHP 8.3, Apache e MySQL 8.4
Data do registro: 16/12/2026
Status: Problemas identificados e resolvidos.

1. Erro na validação do docker-compose.yml — propriedade retries

Mensagem apresentada:

text
validating docker-compose.yml:
services.db.retries false schema


Causa:

O arquivo docker-compose.yml apresentava uma configuração de healthcheck que precisava ser revisada.

Solução aplicada:

Foi ajustada a configuração do healthcheck do MySQL:

yaml
healthcheck:
  test: ["CMD", "mysqladmin", "ping", "-h", "localhost", "--silent"]
  interval: 5s
  timeout: 3s
  start_period: 20s
  retries: 20


Resultado: configuração corrigida.

2. Erro de indentação no docker-compose.yml

Mensagem apresentada:

text
validating docker-compose.yml:
additional properties 'app', 'healthcheck' not allowed


Causa:

O Docker estava interpretando propriedades como app e healthcheck em níveis incorretos da estrutura YAML.

Isso geralmente acontece quando existe indentação incorreta ou quando os serviços não estão posicionados corretamente dentro de services:.

Solução aplicada:

Foi reestruturado o arquivo docker-compose.yml, organizando corretamente:

services
db
app
healthcheck
volumes

Comando utilizado para validar:

bash
docker compose config


Resultado: arquivo validado sem erros.

3. Erro de digitação no comando Docker

Mensagem apresentada:

text
bash: dcker: command not found


Causa:

O comando foi digitado incorretamente: foi utilizado dcker em vez de docker.

Solução:

Utilizar o comando correto:

bash
docker compose exec app ls -la /var/www/html/


Resultado: comando executado corretamente e arquivos do projeto identificados dentro do container.

4. Erro HTTP 404 ao acessar o sistema

Mensagem apresentada:

text
GET / HTTP/1.1" 404


Causa identificada:

O Apache estava direcionando a requisição da página inicial para o index.php.

Entretanto, o index.php foi desenvolvido para funcionar como API e possui uma resposta 404 para rotas não reconhecidas:

php
out(['error'=>'Rota não encontrada.'],404);


O arquivo index.html existia no diretório /var/www/html/, mas não estava sendo utilizado como página inicial.

Solução aplicada:

Foi ajustado o arquivo:

backend/public/.htaccess

Configuração utilizada:

apache
DirectoryIndex index.html

RewriteEngine On

# Mantém arquivos e pastas existentes
RewriteCond %{REQUEST_FILENAME} -f [OR]
RewriteCond %{REQUEST_FILENAME} -d
RewriteRule ^ - [L]

# Encaminha API e health para o PHP
RewriteRule ^(api/.*|health)$ index.php [QSA,L]


Depois da alteração, o container foi reconstruído:

bash
docker compose up -d --build


Resultado: página inicial passou a ser servida pelo index.html, preservando o direcionamento das rotas da API para o PHP.

5. Verificação dos containers Docker

Situação encontrada:

Foi necessário confirmar se o banco de dados e a aplicação estavam ativos.

Comando utilizado:

bash
docker compose ps


Resultado esperado:

Serviço	Estado
app	Up
db	Up (healthy)

O banco MySQL apresentou o estado:

text
Up (healthy)


A aplicação PHP/Apache também apresentou o estado Up, com a porta 8080 direcionada para a porta 80 do container.

Resultado: containers iniciados e banco de dados saudável.

6. Comandos úteis para manutenção do projeto
Iniciar o projeto
bash
docker compose up -d --build

Verificar os containers
bash
docker compose ps

Visualizar os logs da aplicação
bash
docker compose logs app

Visualizar os logs do banco de dados
bash
docker compose logs db

Acompanhar todos os logs
bash
docker compose logs -f

Validar o Docker Compose
bash
docker compose config

Parar os containers
bash
docker compose down

Reiniciar os containers
bash
docker compose restart

7. Estrutura e funcionamento da aplicação

O projeto utiliza a seguinte arquitetura:

Componente	Tecnologia	Responsabilidade
Frontend	HTML, CSS e JavaScript	Interface do sistema
Backend	PHP 8.3	Processamento e API
Servidor	Apache	Disponibilização da aplicação
Banco de dados	MySQL 8.4	Armazenamento dos dados
Ambiente	Docker Compose	Gerenciamento dos serviços

Endereço local da aplicação:

text
http://localhost:8080


No GitHub Codespaces, o acesso é feito pela porta 8080, utilizando a aba PORTS.

8. Conclusão

Durante a configuração e execução do projeto Cadastro de Modelos, foram identificados e solucionados problemas relacionados à configuração do Docker Compose, indentação YAML, digitação de comandos e direcionamento de rotas no Apache.

Após os ajustes:

O Docker Compose passou a validar corretamente.
O MySQL 8.4 iniciou com estado saudável.
O PHP 8.3 com Apache foi construído.
Os arquivos do frontend foram disponibilizados no servidor.
O direcionamento da página inicial foi corrigido.
As rotas da API foram preservadas.

Status final: ambiente Docker iniciado e problema de acesso à página inicial resolvido.

Documento criado para registrar os erros encontrados, as soluções aplicadas e facilitar futuras manutenções do projeto.