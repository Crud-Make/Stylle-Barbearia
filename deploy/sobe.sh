#!/usr/bin/env bash
# Atualiza UMA barbearia na VPS com o código desta pasta.
#
#   deploy/sobe.sh instinto
#
# 1. builda o front aqui (o Vite não roda na VPS: lá a RAM é dividida com outros sistemas);
# 2. manda só o código (tar pelo SSH) para /home/barbearias/fonte;
# 3. monta a imagem lá, com prioridade baixa (nice), e marca com o commit;
# 4. roda as migrations no banco DAQUELA barbearia e recria só os containers dela.
#
# Não mexe em outra barbearia, no NM nem no Caddy. O .env de cada barbearia fica só na VPS.
set -euo pipefail

marca="${1:?uso: deploy/sobe.sh <marca>   (ex.: instinto)}"
vps="${VPS:-barbearias@191.252.221.161}"
chave="${CHAVE:-$HOME/.ssh/barbearias-vps}"
raiz="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
tag="$(git -C "$raiz" rev-parse --short HEAD)"
ssh_vps=(ssh -o BatchMode=yes -i "$chave" "$vps")

if [[ -n "$(git -C "$raiz" status --porcelain -- backend frontend/src deploy)" ]]; then
    echo "ERRO: há mudança sem commit; a imagem levaria código que não está em commit nenhum." >&2
    exit 1
fi

echo "==> build do front ($tag)"
npm --prefix "$raiz/frontend" run build >/dev/null

echo "==> enviando o código"
"${ssh_vps[@]}" 'rm -rf ~/fonte.novo && mkdir -p ~/fonte.novo'
tar -C "$raiz" -czf - \
    --exclude='backend/vendor' --exclude='backend/node_modules' --exclude='backend/.env' \
    --exclude='backend/.env.*' --exclude='backend/tests' --exclude='backend/storage/logs/*' \
    --exclude='backend/storage/framework/*/*' --exclude='backend/public/storage' \
    --exclude='backend/public/hot' --exclude='backend/.phpunit.cache' --exclude='backend/.claude' \
    --exclude='backend/.ai' --exclude='backend/package.json' --exclude='backend/package-lock.json' \
    backend deploy .dockerignore \
    | "${ssh_vps[@]}" 'tar -C ~/fonte.novo -xzf - && rm -rf ~/fonte && mv ~/fonte.novo ~/fonte'

echo "==> montando a imagem barbearia:$tag na VPS"
"${ssh_vps[@]}" "cd ~/fonte && nice -n 15 docker build -q -f deploy/Dockerfile -t barbearia:$tag -t barbearia:atual . >/dev/null"

echo "==> migrations e containers de $marca"
"${ssh_vps[@]}" "set -e; cd ~/$marca && cp ~/fonte/deploy/compose.yaml compose.yaml \
    && docker compose -p $marca run --rm -e DB_LIBERAR_ESCRITA_REMOTA=true app php artisan migrate --force --no-interaction \
    && docker compose -p $marca up -d --remove-orphans \
    && docker compose -p $marca ps --format '{{.Service}} {{.Status}}'"

echo "==> $marca no ar com $tag"
