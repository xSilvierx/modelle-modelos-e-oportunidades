#!/usr/bin/env sh
set -eu
BASE="${BASE_URL:-http://localhost:8080}"
echo "Verificando MODÉLLE em $BASE"
curl -fsS "$BASE/health"
echo
echo "Página inicial:"
curl -fsS "$BASE/" | grep -q 'MODÉLLE' && echo 'OK - frontend disponível'
echo "API de modelos:"
curl -fsS "$BASE/api/models"
echo
echo "Teste concluído. Para validar cadastro e busca, use o formulário no navegador."
