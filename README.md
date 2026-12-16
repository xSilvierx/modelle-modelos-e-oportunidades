# Cadastro de Modelos

Este repositório contém o projeto acadêmico **MODÉLLE**, uma plataforma demonstrativa para conectar modelos, marcas e oportunidades. A aplicação usa frontend HTML/CSS/JavaScript, API PHP e banco de dados MySQL, executados com Docker Compose.

## Abrir e executar

Os arquivos estão separados por responsabilidade diretamente neste repositório:

- [Frontend](./frontend/)
- [API PHP e configuração do Apache](./backend/public/)
- [Esquema do banco de dados](./backend/database/schema.sql)
- [Docker Compose](./docker-compose.yml)
- [Scripts de verificação](./scripts/)

Para pré-requisitos, configuração, demonstração e detalhes das rotas, consulte o [guia do MODÉLLE](./MODELLE_README.md).

Com o Docker instalado e iniciado, execute na raiz do repositório:

```bash
docker compose up --build -d
```

Depois, abra <http://localhost:8080>. Para encerrar sem apagar os dados, execute `docker compose down`.
