#!/usr/bin/env bash
# Hook PostToolUse do Claude Code: formata e confere as regras do front logo depois de cada edição
# de um .ts/.tsx em frontend/src. Roda o vp check --fix no arquivo (oxfmt + oxlint com as regras de
# frontend/vite.config.ts): tamanho de arquivo (≤ 150 linhas) e de função (≤ 80), imports proibidos
# por camada (página, componente, hook, lib). Erro que o --fix não resolve volta para o agente
# (exit 2 + stderr) na hora, antes de ele seguir escrevendo em cima do problema.
set -uo pipefail

arquivo=$(jq -r '.tool_response.filePath // .tool_input.file_path // empty')

case "$arquivo" in
    */frontend/src/actions/* | */frontend/src/routes/* | */frontend/src/wayfinder/*) exit 0 ;;
    */frontend/src/*.ts | */frontend/src/*.tsx) ;;
    *) exit 0 ;;
esac

[ -f "$arquivo" ] || exit 0

raiz=$(cd "$(dirname "$arquivo")" && git rev-parse --show-toplevel 2>/dev/null) || exit 0
cd "$raiz/frontend" || exit 0

relativo=${arquivo#"$raiz"/frontend/}

if ! saida=$(node_modules/.bin/vp check --fix "$relativo" 2>&1); then
    {
        echo "Regras do front: $relativo não passou no vp check (frontend/vite.config.ts)."
        echo "Arquivo ou função grande demais: quebre em componentes (src/components), hooks (src/hooks) ou funções puras (src/lib)."
        echo "Import proibido: respeite as camadas de backend/.ai/guidelines/frontend.md. Não use oxlint-disable nem afrouxe a config."
        echo "$saida" | sed 's/\x1b\[[0-9;]*m//g' | grep -vE '^\s*$|^note:' | tail -30
    } >&2
    exit 2
fi

exit 0
