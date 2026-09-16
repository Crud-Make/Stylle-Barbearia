#!/usr/bin/env bash
# Hook PostToolUse do Claude Code: confere a estrutura de dependências (Deptrac) logo depois de
# cada edição de um .php em backend/app. Leva ~1 s. Violação ou classe sem camada volta para o agente
# (exit 2 + stderr) na hora, antes de ele seguir escrevendo em cima do erro.
set -uo pipefail

arquivo=$(jq -r '.tool_response.filePath // .tool_input.file_path // empty')

case "$arquivo" in
    */backend/app/*.php) ;;
    *) exit 0 ;;
esac

raiz=$(cd "$(dirname "$arquivo")" && git rev-parse --show-toplevel 2>/dev/null) || exit 0
cd "$raiz/backend" || exit 0

saida=$(vendor/bin/deptrac analyse --no-progress 2>&1)
if [ $? -ne 0 ]; then
    {
        echo "Deptrac: a edição em ${arquivo#"$raiz"/} quebrou a estrutura de dependências (backend/deptrac.yaml)."
        echo "Mova o código para a camada certa; não afrouxe o ruleset."
        echo "$saida" | grep -vE '^\s*$' | tail -40
    } >&2
    exit 2
fi

saida=$(vendor/bin/deptrac debug:unassigned 2>&1)
if ! echo "$saida" | grep -q 'There are no unassigned tokens'; then
    {
        echo "Deptrac: classe sem camada depois da edição em ${arquivo#"$raiz"/}."
        echo "Todo namespace de backend/app precisa de camada em backend/deptrac.yaml (veja backend/.ai/guidelines/arquitetura.md)."
        echo "$saida" | tail -20
    } >&2
    exit 2
fi

exit 0
