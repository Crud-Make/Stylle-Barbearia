# /// script
# requires-python = ">=3.12"
# dependencies = []
# ///
"""Mede o acoplamento entre as partes do sistema e reescreve o mapa em docs/arquitetura.md.

A fonte é o snapshot backend/database/schema/estrutura.sql, que `composer db:schema`
gera com pg_dump depois de rodar as migrations do Laravel num Postgres limpo: as
chaves estrangeiras são as arestas do grafo de dependências. Nada aqui é escrito à
mão, para que o mapa não descole do schema.

Métricas, por tabela:
  Ce (saída)      quantas tabelas ela referencia          — o que ela precisa para existir
  Ca (entrada)    quantas tabelas a referenciam           — quanto quebraria se ela mudasse
  I = Ce/(Ce+Ca)  instabilidade, de 0 (alicerce) a 1 (folha)
  nível           maior distância até uma tabela sem dependências
  alcance         fecho transitivo de saída e de entrada

E por camada, contando só as arestas que cruzam a fronteira, que são as que
dizem o quanto uma parte do sistema depende de outra.

Uso: uv run scripts/mapa_dependencias.py [--conferir]
(regere o snapshot antes, com `composer db:schema` dentro de backend/, se mudou migration)
"""

import argparse
import re
import sys
from functools import cache
from pathlib import Path

RAIZ = Path(__file__).resolve().parent.parent
SNAPSHOT = RAIZ / "backend" / "database" / "schema" / "estrutura.sql"
DOC = RAIZ / "docs" / "arquitetura.md"

INICIO = "<!-- inicio:mapa-gerado -->"
FIM = "<!-- fim:mapa-gerado -->"

# (id sem acento para o Mermaid, rótulo, tabelas). A primeira camada que casar vence.
CAMADAS = [
    ("equipe", "Equipe e regras", {
        "profissionais", "horarios_trabalho", "regras_comissao",
        "regras_comissao_faixas", "metas", "regras_bonus"}),
    ("catalogo", "Catálogo", {
        "servicos", "produtos", "planos", "plano_servicos", "estilos_de_corte"}),
    ("agenda", "Agenda", {
        "clientes", "agendamentos", "agendamento_servicos", "bloqueios_agenda", "indicacoes",
        "pagamentos_do_link", "eventos_de_pagamento"}),
    ("caixa", "Caixa", {
        "atendimentos", "atendimento_servicos", "vendas", "assinaturas",
        "assinatura_usos", "fiados", "despesas", "avaliacoes", "caixas",
        "movimentos_expositor", "movimentos_loja", "fechamentos_mensais"}),
    ("config", "Configuração", {"configuracoes"}),
    ("infra", "Infraestrutura do Laravel", {
        "users", "password_reset_tokens", "sessions", "passkeys", "cache", "cache_locks",
        "jobs", "job_batches", "failed_jobs", "migrations"}),
]
SEM_CAMADA = ("outras", "—")

# O que o "on delete" diz sobre a natureza do vínculo.
VINCULO = {
    "cascade": "parte de — some junto",
    "set null": "solta — o registro sobrevive sem ela",
    "restrict": "protegida — impede apagar o destino",
    "no action": "protegida — impede apagar o destino",
}
VINCULO_PADRAO = "protegida — impede apagar o destino"


def ler_sql() -> str:
    return SNAPSHOT.read_text()


def sem_schema(nome: str) -> str:
    """public.tabela -> tabela. Outros schemas ficam qualificados: são dependências externas."""
    return nome.removeprefix("public.")


def mapear(sql: str):
    """Devolve (dependências internas, views, dependências externas, conexões).

    Lê o formato do pg_dump: cada tabela num "CREATE TABLE public.x (...);" e cada chave
    estrangeira num "ALTER TABLE ONLY public.x ADD CONSTRAINT ... FOREIGN KEY (...) REFERENCES ...;".
    """
    tabelas: dict[str, set[str]] = {}
    externas: dict[str, set[str]] = {}
    conexoes: list[dict] = []
    obrigatorias: dict[str, set[str]] = {}

    for m in re.finditer(r"^CREATE TABLE ([\w.]+) \((.*?)^\);", sql, re.M | re.S):
        nome = sem_schema(m.group(1))
        tabelas[nome] = set()
        obrigatorias[nome] = {
            c.group(1) for c in re.finditer(r"^\s+(\w+) .*\bNOT NULL\b", m.group(2), re.M)
        }

    fk = re.compile(
        r"^ALTER TABLE ONLY ([\w.]+)\s+ADD CONSTRAINT \w+ FOREIGN KEY \(([^)]*)\) "
        r"REFERENCES ([\w.]+)\([^)]*\)(?: ON DELETE (CASCADE|SET NULL|RESTRICT|NO ACTION))?[^;]*;",
        re.M,
    )
    for m in fk.finditer(sql):
        nome, colunas, alvo = sem_schema(m.group(1)), m.group(2), sem_schema(m.group(3))
        if alvo == nome:
            continue
        (externas.setdefault(nome, set()) if "." in alvo else tabelas[nome]).add(alvo)
        apagar = (m.group(4) or "").lower()
        conexoes.append({
            "origem": nome,
            "coluna": colunas,
            "alvo": alvo,
            "obrigatoria": all(c.strip() in obrigatorias[nome] for c in colunas.split(",")),
            "vinculo": VINCULO.get(apagar, VINCULO_PADRAO),
        })

    # Views com GROUP BY pela chave primária saem em duas partes no pg_dump: um esqueleto
    # em "CREATE VIEW" e a definição real em "CREATE OR REPLACE VIEW". Vale a união.
    views: dict[str, set[str]] = {}
    for m in re.finditer(r"^CREATE (?:OR REPLACE )?VIEW ([\w.]+) AS\n(.*?);$", sql, re.M | re.S):
        lidas = {sem_schema(t) for t in re.findall(r"\bpublic\.\w+", m.group(2))}
        views.setdefault(sem_schema(m.group(1)), set()).update(t for t in lidas if t in tabelas)

    return tabelas, views, externas, conexoes


def camada(tabela: str) -> tuple[str, str]:
    for cid, rotulo, membros in CAMADAS:
        if tabela in membros:
            return cid, rotulo
    return SEM_CAMADA


def ordem_camada(tabela: str) -> int:
    ids = [c[0] for c in CAMADAS]
    cid = camada(tabela)[0]
    return ids.index(cid) if cid in ids else len(ids)


def medir(tabelas: dict[str, set[str]]) -> list[dict]:
    entradas: dict[str, set[str]] = {t: set() for t in tabelas}
    for origem, alvos in tabelas.items():
        for alvo in alvos:
            entradas[alvo].add(origem)

    @cache
    def nivel(t: str) -> int:
        return 1 + max((nivel(d) for d in tabelas[t]), default=-1)

    def fecho(inicio: str, grafo: dict[str, set[str]]) -> int:
        vistos, pilha = set(), [inicio]
        while pilha:
            for v in grafo[pilha.pop()]:
                if v not in vistos:
                    vistos.add(v)
                    pilha.append(v)
        return len(vistos)

    linhas = []
    for t in tabelas:
        ce, ca = len(tabelas[t]), len(entradas[t])
        linhas.append({
            "tabela": t,
            "camada": camada(t)[1],
            "ce": ce,
            "ca": ca,
            "i": ce / (ce + ca) if ce + ca else 0.0,
            "nivel": nivel(t),
            "abaixo": fecho(t, tabelas),
            "acima": fecho(t, entradas),
        })
    return linhas


def tabela_md(cabecalho: list[str], linhas: list[list[str]], alinhamento: str) -> str:
    assert len(cabecalho) == len(alinhamento), "alinhamento não bate com as colunas"
    sep = ["---" if a == "e" else "---:" for a in alinhamento]
    corpo = "\n".join("| " + " | ".join(l) + " |" for l in linhas)
    return f"| {' | '.join(cabecalho)} |\n| {' | '.join(sep)} |\n{corpo}"


def secao_camadas(tabelas) -> str:
    """Acoplamento entre camadas: só as arestas que cruzam a fronteira."""
    ids = [c[0] for c in CAMADAS]
    rotulos = {c[0]: c[1] for c in CAMADAS}
    matriz = {a: {b: 0 for b in ids} for a in ids}
    interno = {a: 0 for a in ids}

    for origem, alvos in tabelas.items():
        ca_orig = camada(origem)[0]
        for alvo in alvos:
            ca_alvo = camada(alvo)[0]
            if ca_orig == ca_alvo:
                interno[ca_orig] += 1
            else:
                matriz[ca_orig][ca_alvo] += 1

    p = ["## 1. Acoplamento entre camadas\n"]
    p.append(
        "Quanto uma parte do sistema depende de outra, contando só as chaves estrangeiras "
        "que **cruzam a fronteira**. O número na seta é a quantidade de dependências.\n"
    )
    p += ["```mermaid", "flowchart LR"]
    for cid in ids:
        p.append(f'  {cid}["{rotulos[cid]}"]')
    for a in ids:
        for b in ids:
            if matriz[a][b]:
                p.append(f"  {a} -->|{matriz[a][b]}| {b}")
    p.append("```\n")

    p.append("**Matriz** — a linha depende da coluna. A diagonal é dependência interna à camada.\n")
    p.append(tabela_md(
        ["Depende de →"] + [rotulos[b] for b in ids] + ["Total sai"],
        [[rotulos[a]] + [
            (f"**{interno[a]}**" if a == b else str(matriz[a][b] or "·")) for b in ids
        ] + [str(sum(matriz[a].values()))] for a in ids],
        "e" + "d" * (len(ids) + 1),
    ))

    p.append("")
    resumo = []
    for cid in ids:
        ce = sum(matriz[cid].values())
        ca = sum(matriz[a][cid] for a in ids)
        resumo.append([
            rotulos[cid],
            str(len([t for t in tabelas if camada(t)[0] == cid])),
            str(interno[cid]), str(ce), str(ca),
            f"{ce / (ce + ca):.2f}" if ce + ca else "—",
        ])
    p.append(tabela_md(["Camada", "Tabelas", "Interno", "Ce", "Ca", "I"], resumo, "eddddd"))
    return "\n".join(p)


def secao_mapa(tabelas) -> str:
    p = ["## 2. Mapa das tabelas\n", "```mermaid", "flowchart TD"]
    for cid, rotulo, membros in CAMADAS:
        presentes = [t for t in tabelas if t in membros]
        if presentes:
            p.append(f'  subgraph {cid}["{rotulo}"]')
            p += [f"    {t}" for t in presentes]
            p.append("  end")
    for origem, alvos in tabelas.items():
        p += [f"  {origem} --> {alvo}" for alvo in sorted(alvos)]
    p.append("```")
    return "\n".join(p)


def secao_conexoes(conexoes) -> str:
    p = ["## 3. Onde cada parte se conecta\n"]
    p.append(
        "Cada chave estrangeira do schema: por qual coluna a ligação passa, se ela é "
        "obrigatória e o que acontece com o registro quando o destino é apagado.\n"
    )
    ordenadas = sorted(conexoes, key=lambda c: (ordem_camada(c["origem"]), c["origem"], c["coluna"]))
    p.append(tabela_md(
        ["De", "Coluna", "Para", "Obrigatória", "Natureza do vínculo"],
        [[f'`{c["origem"]}`', f'`{c["coluna"]}`', f'`{c["alvo"]}`',
          "sim" if c["obrigatoria"] else "não", c["vinculo"]]
         for c in ordenadas],
        "eeeee",
    ))
    return "\n".join(p)


def secao_placar(tabelas) -> str:
    linhas = sorted(medir(tabelas), key=lambda l: (-l["ca"], l["i"], l["tabela"]))
    p = ["## 4. Placar por tabela\n"]
    p.append(
        "`Ce` = de quantas depende · `Ca` = quantas dependem dela · `I` = Ce/(Ce+Ca), "
        "de **0 (alicerce)** a **1 (folha)** · `nível` = profundidade · "
        "`↓`/`↑` = alcance transitivo para baixo e para cima.\n"
    )
    p.append(tabela_md(
        ["Tabela", "Camada", "Ce", "Ca", "I", "Nível", "↓", "↑"],
        [[f'`{l["tabela"]}`', l["camada"], str(l["ce"]), str(l["ca"]),
          f'{l["i"]:.2f}', str(l["nivel"]), str(l["abaixo"]), str(l["acima"])]
         for l in linhas],
        "eedddddd",
    ))
    return "\n".join(p)


def secao_views(views, externas) -> str:
    p = []
    if views:
        p.append("## 5. Views\n")
        p.append("Nada no banco depende de uma view, mas cada uma concentra leitura: "
                 "mexer numa tabela de origem quebra a view em silêncio.\n")
        p += ["```mermaid", "flowchart LR"]
        for v, deps in sorted(views.items()):
            for d in sorted(deps):
                p.append(f"  {d} --> {v}")
        p.append("```\n")
        p.append(tabela_md(
            ["View", "Lê de", "Tabelas"],
            [[f"`{v}`", str(len(deps)), ", ".join(f"`{d}`" for d in sorted(deps))]
             for v, deps in sorted(views.items())],
            "ede",
        ))
    if externas:
        p.append("\n## 6. Dependências externas ao schema\n")
        p.append(tabela_md(
            ["Tabela", "Depende de", "Situação"],
            [[f"`{t}`", ", ".join(f"`{a}`" for a in sorted(alvos)),
              "fora do schema public"]
             for t, alvos in sorted(externas.items())],
            "eee",
        ))
    return "\n".join(p)


def gerar(tabelas, views, externas, conexoes) -> str:
    arestas = sum(len(a) for a in tabelas.values())
    cabecalho = (
        "Gerado por `scripts/mapa_dependencias.py` a partir de `backend/database/schema/estrutura.sql`. "
        "Não editar à mão.\n\n"
        f"**{len(tabelas)} tabelas** · **{len(views)} views** · **{arestas} dependências** "
        f"(média de {arestas / len(tabelas):.1f} por tabela)."
    )
    return "\n\n".join([
        cabecalho,
        secao_camadas(tabelas),
        secao_mapa(tabelas),
        secao_conexoes(conexoes),
        secao_placar(tabelas),
        secao_views(views, externas),
    ])


def main() -> int:
    ap = argparse.ArgumentParser(description=__doc__)
    ap.add_argument("--conferir", action="store_true",
                    help="não escreve; sai com 1 se o documento estiver defasado")
    args = ap.parse_args()

    tabelas, views, externas, conexoes = mapear(ler_sql())
    doc = DOC.read_text()
    if INICIO not in doc or FIM not in doc:
        print(f"marcadores {INICIO} / {FIM} ausentes em {DOC}", file=sys.stderr)
        return 2

    antes, resto = doc.split(INICIO, 1)
    _, depois = resto.split(FIM, 1)
    atualizado = f"{antes}{INICIO}\n{gerar(tabelas, views, externas, conexoes)}\n{FIM}{depois}"

    if args.conferir:
        if atualizado != doc:
            print("docs/arquitetura.md está defasado: rode uv run scripts/mapa_dependencias.py",
                  file=sys.stderr)
            return 1
        print("mapa em dia")
        return 0

    DOC.write_text(atualizado)
    arestas = sum(len(a) for a in tabelas.values())
    print(f"{len(tabelas)} tabelas, {len(views)} views, {arestas} dependências, "
          f"{len(conexoes)} conexões -> {DOC.relative_to(RAIZ)}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
