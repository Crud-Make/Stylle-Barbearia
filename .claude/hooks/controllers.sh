#!/usr/bin/env bash
# Hook PostToolUse do Claude Code: depois de editar um controller em backend/app/Http/Controllers,
# roda o teste de arquitetura que proíbe montar consulta no controller (tests/Arch/ControllersTest.php).
# Filtro, ordem e eager loading vão para escopo #[Scope] do Model. Falha volta para o agente (exit 2).
set -uo pipefail

arquivo=$(jq -r '.tool_response.filePath // .tool_input.file_path // empty')

case "$arquivo" in
    */backend/app/Http/Controllers/*.php) ;;
    *) exit 0 ;;
esac

raiz=$(cd "$(dirname "$arquivo")" && git rev-parse --show-toplevel 2>/dev/null) || exit 0
cd "$raiz/backend" || exit 0

if ! saida=$(vendor/bin/pest tests/Arch/ControllersTest.php --compact 2>&1); then
    {
        echo "Separação de responsabilidades: ${arquivo#"$raiz"/} monta consulta no controller."
        echo "Mova filtro, ordenação e eager loading para um escopo #[Scope] do Model e chame só o escopo + get/paginate."
        echo "$saida" | grep -oE 'app/Http/Controllers/[^"\\]+' | head -20
    } >&2
    exit 2
fi

exit 0
