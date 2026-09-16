#!/usr/bin/env bash
# Build do Laravel Cloud. No painel, em Settings > Deployments > Build commands, fica só: bash scripts/cloud-build.sh
#
# O Cloud roda o build com backend/ como raiz. O build padrão dele (npm run build aqui) quebraria:
# backend/package.json é symlink para o frontend/, e o vite.config.ts mora lá. Então o Vite roda
# no frontend/, publica em backend/public/build e o Wayfinder gera as rotas chamando o artisan daqui.
set -euo pipefail

composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

cd ../frontend
# --include=dev: vite-plus e o plugin do Wayfinder são devDependencies e o build precisa deles.
npm ci --include=dev
npm run build
