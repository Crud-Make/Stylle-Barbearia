# /// script
# requires-python = ">=3.12"
# dependencies = ["openpyxl"]
# ///
"""Extrai e normaliza os dados de PLANILHA(1).xlsx.

Gera:
  data/*.csv         dados limpos, um arquivo por tabela (e os agregados que não viram tabela)
  supabase/seed.sql  carga inicial para o schema de supabase/migrations

Uso: uv run scripts/extrair_planilha.py
"""

import csv
import re
import unicodedata
import uuid
import warnings
from datetime import date, datetime, time, timedelta
from pathlib import Path

import openpyxl

RAIZ = Path(__file__).resolve().parent.parent
PLANILHA = RAIZ / "PLANILHA(1).xlsx"
DATA = RAIZ / "data"
SEED = RAIZ / "supabase" / "seed.sql"

# A planilha não traz datas nos atendimentos, na agenda nem nas vendas semanais.
# Semana corrente deduzida: o Luan tem segunda a quarta preenchidas, as avaliações
# são de 08 e 09/09 e o arquivo foi salvo na quinta, 10/09/2026.
SEGUNDA_ATUAL = date(2026, 9, 7)
DATA_REFERENCIA = date(2026, 9, 10)  # usada quando a planilha não informa a data
# Na aba VENDAS, a "semana 3" é a semana corrente (semanas 1 e 2 estão "fechadas").
SEMANAS_VENDAS = {n: SEGUNDA_ATUAL + timedelta(weeks=n - 3) for n in range(1, 5)}
FUSO = "-03:00"
DURACAO_AGENDAMENTO = timedelta(minutes=30)  # a agenda tem horários de 30 em 30 no mínimo
NOTA_DATA = "importado da planilha; data aproximada"

DIAS = {"SEGUNDA": 0, "TERCA": 1, "QUARTA": 2, "QUINTA": 3, "SEXTA": 4, "SABADO": 5, "DOMINGO": 6}
PAGAMENTOS = {"pix": "pix", "din": "dinheiro", "cart": "cartao"}

# Grafias diferentes da mesma pessoa, confirmadas por aparecerem no mesmo dia e barbeiro.
ALIAS_CLIENTES = {"adryel": "adriel", "caique": "kaique", "alan": "allan", "mamaao": "mamao", "davi\\davizin": "davi"}
NAO_E_NOME = {"senhor", "kids", "x", "0"}

PROFISSIONAIS = [
    # nome, papel, faz_atendimento, nível
    ("Luan", "dono", True, None),
    ("Eduardo", "barbeiro", True, 3),
    ("Neto", "barbeiro", True, 1),
    ("Ariele", "atendente", False, None),
    ("Alessandra", "atendente", False, None),  # "ALEXSANDRA" na planilha
]

# Nome na planilha -> (nome no catálogo, categoria, duração estimada em minutos)
SERVICOS = {
    "CABELO": ("Cabelo", "comum", 60),
    "BARBA": ("Barba", "comum", 30),
    "PEZINHO": ("Pezinho", "comum", 15),
    "SOBRANCELHAS": ("Sobrancelha", "comum", 15),
    "HIDRATAÇAO BARBA": ("Hidratação de barba", "comum", 30),
    "MATIZAÇAO": ("Matização", "extra", 30),
    "PIGMENTACAO": ("Pigmentação", "extra", 30),
    "ALISANTE": ("Alisante", "extra", 30),
    "HIDRATAÇAO": ("Hidratação", "extra", 30),
    "RECOSTRUÇAO": ("Reconstrução", "extra", 30),
    "CAMUFLAGEM": ("Camuflagem", "extra", 30),
    "EPILACAO NARIZ": ("Epilação de nariz", "extra", 15),
    "EPILAÇAO OUVIDO": ("Epilação de ouvido", "extra", 15),
    "LUZES": ("Luzes", "extra", 120),
    "LUZES PLATINADA": ("Luzes platinadas", "extra", 120),
    "DESCOLORAÇAO": ("Descoloração", "extra", 120),
    "NEVOU": ("Nevou", "extra", 120),
}

PRODUTOS = {
    "POMADA GRANDE": "Pomada grande",
    "POMADA PEQUENA": "Pomada pequena",
    "BALM BARBA": "Balm para barba",
    "OLEO BARBA": "Óleo para barba",
    "MINOXIDILL": "Minoxidil",
    "PENTE GARFO": "Pente garfo",
    "BUCHA NUDRED": "Bucha nudred",
    "DERMA ROLLER": "Derma roller",
    "GOLA PACOTE": "Gola (pacote)",
    "GOLA UNIDADE": "Gola (unidade)",
    "leave in": "Leave-in",
    "escova redonda azul": "Escova redonda azul",
    "heiniken": "Heineken",
    "agua com gas": "Água com gás",
    "agua sem gas": "Água sem gás",
    "refrigeante": "Refrigerante",
}
# Nomes usados nas vendas -> produto do catálogo. "agua" sem especificar vira sem gás (mesmo preço).
ALIAS_PRODUTOS = {
    "pomada": "Pomada grande", "ppomada": "Pomada grande", "leavin": "Leave-in", "livin": "Leave-in",
    "leave in": "Leave-in", "minox": "Minoxidil", "escova": "Escova redonda azul", "kit": "Kit",
    "refri": "Refrigerante", "agua": "Água sem gás",
}
PRECO_REFRIGERANTE = 5

PLANOS = [("Master", 200, 4, 60, "I", ["J", "K", "L", "M"], "N"), ("Premium", 110, 2, 30, "P", ["Q", "R"], "S")]


# Utilidades --------------------------------------------------------------------------


def sem_acento(texto: str) -> str:
    return "".join(c for c in unicodedata.normalize("NFD", texto) if unicodedata.category(c) != "Mn")


def chave(texto) -> str:
    return re.sub(r"\s+", " ", sem_acento(str(texto)).strip().lower().rstrip(","))


def titulo(texto: str) -> str:
    return " ".join(p.capitalize() for p in texto.split())


def gid(tipo: str, *partes) -> str:
    """UUID determinístico: rodar o script de novo gera os mesmos ids."""
    return str(uuid.uuid5(uuid.NAMESPACE_URL, "stylle/" + tipo + "/" + "/".join(map(str, partes))))


def ler_hora(valor) -> time | None:
    if isinstance(valor, time):
        return valor
    if isinstance(valor, datetime):
        return valor.time()
    if isinstance(valor, str) and (m := re.search(r"(\d{1,2})\s*[;:]\s*(\d{2})", valor)):
        return time(int(m[1]), int(m[2]))
    return None


def ler_data(valor: str) -> date:
    d, m, a = re.split(r"[\\/]", valor.strip())
    return date(2000 + int(a) if len(a) == 2 else int(a), int(m), int(d))


def momento(dia: date, hora: time) -> str:
    return f"{dia.isoformat()} {hora.strftime('%H:%M')}{FUSO}"


def texto(celula) -> str | None:
    v = celula.value
    if v is None or (isinstance(v, str) and not v.strip()):
        return None
    return str(v).strip()


# Extração ------------------------------------------------------------------------------


class Extracao:
    def __init__(self, wb):
        self.wb = wb
        self.tabelas: dict[str, list[dict]] = {}
        self.agregados: dict[str, list[dict]] = {}
        self.clientes: dict[str, dict] = {}
        self.prof = {nome.lower(): gid("profissional", nome.lower()) for nome, *_ in PROFISSIONAIS}

    def cliente(self, nome: str | None, observacao: str | None = None) -> str | None:
        if not nome or chave(nome) in NAO_E_NOME:
            return None
        k = chave(nome)
        k = ALIAS_CLIENTES.get(k, k)
        if k not in self.clientes:
            self.clientes[k] = {"id": gid("cliente", k), "nome": titulo(k), "telefone": None, "observacao": None}
        if observacao:
            self.clientes[k]["observacao"] = observacao
        return self.clientes[k]["id"]

    def tabela(self, nome: str, linhas: list[dict]):
        self.tabelas.setdefault(nome, []).extend(linhas)

    def rodar(self):
        self.equipe_e_regras()
        self.catalogo()
        self.agenda()
        for aba, nome in (("LUAN ", "luan"), ("EDUARDO", "eduardo"), ("NETO", "neto")):
            self.aba_barbeiro(self.wb[aba], nome)
        self.vendas()
        self.total_vendas_mes()
        self.fiados()
        self.assinaturas()
        self.avaliacoes()
        self.atendimentos_semanais()
        self.tabela("clientes", sorted(self.clientes.values(), key=lambda c: c["nome"]))

    def equipe_e_regras(self):
        self.tabela("profissionais", [
            {"id": self.prof[n.lower()], "nome": n, "papel": p, "faz_atendimento": f, "nivel": nv, "ativo": True}
            for n, p, f, nv in PROFISSIONAIS
        ])
        # Aba NETO: "COMISSAO FIXA" 0.4. Aba EDUARDO: "abaixo 30" 0.5, "+30 ATENDIMENTOS" 0.6.
        # O Luan é o dono: sem regra de comissão.
        self.tabela("regras_comissao", [
            {"profissional_id": self.prof["neto"], "periodo": "semanal"},
            {"profissional_id": self.prof["eduardo"], "periodo": "semanal"},
        ])
        self.tabela("regras_comissao_faixas", [
            {"profissional_id": self.prof["neto"], "a_partir_de": 0, "percentual": 40},
            {"profissional_id": self.prof["eduardo"], "a_partir_de": 0, "percentual": 50},
            {"profissional_id": self.prof["eduardo"], "a_partir_de": 30, "percentual": 60},
        ])
        # Metas do bloco "META" de cada aba (contagem da semana) e da aba ATENDIMENTOS (mês).
        self.tabela("metas", [
            {"id": gid("meta", "luan"), "profissional_id": self.prof["luan"], "periodo": "semanal", "atendimentos": 55},
            {"id": gid("meta", "eduardo"), "profissional_id": self.prof["eduardo"], "periodo": "semanal", "atendimentos": 30},
            {"id": gid("meta", "neto"), "profissional_id": self.prof["neto"], "periodo": "semanal", "atendimentos": 12},
            {"id": gid("meta", "loja"), "profissional_id": None, "periodo": "mensal", "atendimentos": 300},
        ])
        # Blocos "50$" nas abas EDUARDO (30 atend., 3 produtos, 1 combo) e NETO (12 atend., 1 produto, 1 extra).
        self.tabela("regras_bonus", [
            {"id": gid("bonus", "eduardo"), "profissional_id": self.prof["eduardo"], "periodo": "semanal", "valor": 50,
             "min_atendimentos": 30, "min_produtos": 3, "min_combos": 1, "min_extras": 0, "ativo": False},
            {"id": gid("bonus", "neto"), "profissional_id": self.prof["neto"], "periodo": "semanal", "valor": 50,
             "min_atendimentos": 12, "min_produtos": 1, "min_combos": 0, "min_extras": 1, "ativo": False},
        ])
        pix = texto(self.wb["VALORES"]["I21"])
        self.tabela("configuracoes", [
            {"chave": "nome_barbearia", "valor": '"Stally\'s Barbearia"'},
            {"chave": "chave_pix", "valor": f'"{pix}"'},
            {"chave": "fuso_horario", "valor": '"America/Sao_Paulo"'},
        ])

    def catalogo(self):
        ws = self.wb["VALORES"]
        servicos, produtos = [], []
        for linha in range(7, 19):
            for col_nome, col_preco in (("I", "J"), ("L", "M")):
                nome = texto(ws[f"{col_nome}{linha}"])
                if nome:
                    rotulo, categoria, duracao = SERVICOS[nome]
                    servicos.append({"id": gid("servico", rotulo), "nome": rotulo, "categoria": categoria,
                                     "preco": ws[f"{col_preco}{linha}"].value, "duracao_min": duracao, "ativo": True})
            for col_nome, col_preco, tipo in (("B", "C", "revenda"), ("E", "F", "expositor")):
                nome = texto(ws[f"{col_nome}{linha}"])
                if nome:
                    rotulo = PRODUTOS[nome]
                    produtos.append({"id": gid("produto", rotulo), "nome": rotulo, "tipo": tipo,
                                     "preco": ws[f"{col_preco}{linha}"].value, "comissao_percentual": None,
                                     "ativo": True})
        # "kit" aparece nas vendas por R$ 110 mas não está na tabela de preços.
        produtos.append({"id": gid("produto", "Kit"), "nome": "Kit", "tipo": "revenda", "preco": 110,
                         "comissao_percentual": None, "ativo": True})
        # Comissão sugerida = a mais comum na aba TOTAL VENDAS MES.
        sugestao = {"Pomada grande": 20, "Leave-in": 25, "Minoxidil": 33.33}
        for p in produtos:
            p["comissao_percentual"] = sugestao.get(p["nome"])
        self.tabela("servicos", servicos)
        self.tabela("produtos", produtos)
        self.produto_id = {p["nome"]: p["id"] for p in produtos}
        corte = gid("servico", "Cabelo")
        self.tabela("planos", [
            {"id": gid("plano", n), "nome": n, "preco": pr, "quantidade_usos": q, "validade_dias": v, "ativo": True}
            for n, pr, q, v, *_ in PLANOS
        ])
        self.tabela("plano_servicos", [{"plano_id": gid("plano", n), "servico_id": corte} for n, *_ in PLANOS])

    def agenda(self):
        """Aba AGENDA SEMANAL: um bloco por barbeiro, colunas nome/hora por dia."""
        ws = self.wb["AGENDA SEMANAL"]
        blocos = {"luan": (3, 4, 14), "eduardo": (18, 19, 29), "neto": (33, 34, 44)}
        dias = [("F", "H"), ("I", "K"), ("L", "N"), ("O", "Q"), ("R", "T"), ("U", "W")]
        self.agendados = []  # usados para casar com os atendimentos
        horarios, bloqueios, agendamentos = [], [], []
        for barbeiro, (_, ini, fim) in blocos.items():
            prof = self.prof[barbeiro]
            for dia_idx, (col_nome, col_hora) in enumerate(dias):
                dia = SEGUNDA_ATUAL + timedelta(days=dia_idx)
                slots, almoco, bloqueados = [], None, []
                anterior = None
                for linha in range(ini, fim + 1):
                    nome, hora_txt = texto(ws[f"{col_nome}{linha}"]), ws[f"{col_hora}{linha}"].value
                    hora = ler_hora(hora_txt)
                    if isinstance(hora_txt, str) and hora_txt.strip().upper() == "X" and anterior:
                        almoco = (time(anterior.hour + 1, anterior.minute), None)
                    if hora:
                        if almoco and almoco[1] is None:
                            almoco = (almoco[0], hora)
                        slots.append(hora)
                        anterior = hora
                    if not nome or nome == "0":
                        continue
                    if chave(nome) == "x":
                        bloqueados.append(hora)
                        continue
                    hora = ler_hora(nome) or hora  # "carina 13;00": a hora escrita no nome prevalece
                    nome_limpo = re.sub(r"\s*\d{1,2}\s*[;:]\s*\d{2}.*$", "", nome).strip()
                    kids = "kids" in chave(nome_limpo)
                    nome_limpo = re.sub(r"(?i)\s*kids\s*", " ", nome_limpo).strip()
                    cliente = self.cliente(nome_limpo, "marcado como kids na agenda" if kids and nome_limpo else None)
                    ag = {"id": gid("agendamento", barbeiro, dia, hora), "profissional_id": prof, "cliente_id": cliente,
                          "inicio": momento(dia, hora),
                          "fim": momento(dia, (datetime.combine(dia, hora) + DURACAO_AGENDAMENTO).time()),
                          "status": "agendado", "observacao": "kids" if kids else None}
                    agendamentos.append(ag)
                    self.agendados.append((barbeiro, dia, chave(nome_limpo), ag, hora))
                if slots:
                    ultimo = max(slots)
                    horarios.append({"id": gid("horario", barbeiro, dia_idx + 1), "profissional_id": prof,
                                     "dia_semana": dia_idx + 1, "inicio": min(slots),
                                     "fim": time(ultimo.hour + 1, ultimo.minute),
                                     "almoco_inicio": almoco[0] if almoco else None,
                                     "almoco_fim": almoco[1] if almoco else None})
                for bloco in self.agrupar(sorted(h for h in bloqueados if h)):
                    bloqueios.append({"id": gid("bloqueio", barbeiro, dia, bloco[0]), "profissional_id": prof,
                                      "inicio": momento(dia, bloco[0]),
                                      "fim": momento(dia, time(bloco[1].hour + 1, bloco[1].minute)),
                                      "motivo": "marcado com x na agenda"})
        self.tabela("horarios_trabalho", horarios)
        self.tabela("bloqueios_agenda", bloqueios)
        self.tabela("agendamentos", agendamentos)

    @staticmethod
    def agrupar(horas: list[time]) -> list[tuple[time, time]]:
        """Junta horários consecutivos de hora em hora: [15h, 16h, 17h] -> (15h, 17h)."""
        blocos = []
        for h in horas:
            if blocos and h.hour == blocos[-1][1].hour + 1:
                blocos[-1] = (blocos[-1][0], h)
            else:
                blocos.append((h, h))
        return blocos

    def aba_barbeiro(self, ws, barbeiro: str):
        prof = self.prof[barbeiro]
        colunas = {}
        for c in ws[5]:
            if isinstance(c.value, str) and (d := chave(c.value).upper()) in DIAS:
                colunas[DIAS[d]] = c.column
        atendimentos = []
        for dia_idx, col in colunas.items():
            dia = SEGUNDA_ATUAL + timedelta(days=dia_idx)
            for linha in range(7, 32):
                nome = texto(ws.cell(linha, col))
                pagamento = texto(ws.cell(linha, col + 1))
                valor = ws.cell(linha, col + 2).value
                if not isinstance(valor, (int, float)):
                    continue
                k = ALIAS_CLIENTES.get(chave(nome), chave(nome)) if nome else None
                ag = next((a for a in self.agendados if a[0] == barbeiro and a[1] == dia
                           and ALIAS_CLIENTES.get(a[2], a[2]) == k), None)
                if ag:
                    ag[3]["status"] = "atendido"
                observacao = None
                if not nome:
                    observacao = "sem nome do cliente na planilha"
                elif chave(nome) in NAO_E_NOME:
                    observacao = f"cliente anotado como '{nome}'"
                atendimentos.append({
                    "id": gid("atendimento", barbeiro, dia, linha), "agendamento_id": ag[3]["id"] if ag else None,
                    "profissional_id": prof, "cliente_id": self.cliente(nome), "data": dia,
                    "hora": ag[4] if ag else None, "valor": valor,
                    "forma_pagamento": PAGAMENTOS[chave(pagamento)] if pagamento else None,
                    "caixinha": 0, "observacao": observacao,
                })
        self.tabela("atendimentos", atendimentos)

        # Bloco GASTOS: rótulo na linha 35, valor e causa a partir da linha 37.
        col_gastos = next(c.column for c in ws[35] if chave(c.value or "") == "gastos")
        despesas = []
        for linha in range(37, 45):
            valor = ws.cell(linha, col_gastos).value
            if isinstance(valor, (int, float)):
                causa = texto(ws.cell(linha, col_gastos + 1))
                despesas.append({"id": gid("despesa", barbeiro, linha), "profissional_id": prof,
                                 "data": SEGUNDA_ATUAL, "valor": valor,
                                 "descricao": f"{causa.lower() if causa else 'sem descrição'} ({NOTA_DATA})",
                                 "descontar_da_comissao": False})
        self.tabela("despesas", despesas)

    def vendas(self):
        ws = self.wb["VENDAS"]
        vendas = []
        # Expositor: pares produto/valor, sem vendedor.
        for semana, (cp, cv) in enumerate((("B", "C"), ("E", "F"), ("H", "I"), ("K", "L")), start=1):
            for linha in range(5, 36):
                produto = texto(ws[f"{cp}{linha}"])
                if not produto:
                    continue
                valor = ws[f"{cv}{linha}"].value
                nome = ALIAS_PRODUTOS[chave(produto)]
                # "refri 10" é o dobro do preço do refrigerante: duas unidades.
                qtd = int(valor // PRECO_REFRIGERANTE) if nome == "Refrigerante" else 1
                vendas.append(self.venda("expositor", semana, linha, nome, None, valor, qtd))
        # Produtos: produto/vendedor/valor.
        for semana, (cp, cvd, cv) in enumerate((("N", "O", "P"), ("R", "S", "T"), ("V", "W", "X"), ("Z", "AA", "AB")),
                                                start=1):
            for linha in range(5, 36):
                produto = texto(ws[f"{cp}{linha}"])
                if not produto:
                    continue
                vendedor = self.prof[chave(ws[f"{cvd}{linha}"].value)]
                vendas.append(self.venda("produto", semana, linha, ALIAS_PRODUTOS[chave(produto)], vendedor,
                                         ws[f"{cv}{linha}"].value, 1))
        self.tabela("vendas", vendas)

    def venda(self, bloco, semana, linha, produto, vendedor, valor, qtd):
        return {"id": gid("venda", bloco, semana, linha), "produto_id": self.produto_id[produto],
                "vendedor_id": vendedor, "cliente_id": None, "data": SEMANAS_VENDAS[semana], "quantidade": qtd,
                "valor_total": valor, "comissao_valor": 0, "forma_pagamento": None,
                "observacao": f"semana {semana} da aba VENDAS; {NOTA_DATA}; comissão não registrada na planilha"}

    def total_vendas_mes(self):
        """Aba TOTAL VENDAS MES: sem data, fica só como agregado (CSV) para a análise."""
        ws = self.wb["TOTAL VENDAS MES"]
        vendas, perdidos = [], []
        for linha in range(6, 37):
            if produto := texto(ws[f"E{linha}"]):
                valor, comissao = ws[f"G{linha}"].value, ws[f"H{linha}"].value
                vendas.append({"produto": ALIAS_PRODUTOS[chave(produto)], "produto_original": produto,
                               "vendedor": titulo(ALIAS_CLIENTES.get(chave(ws[f"F{linha}"].value), chave(ws[f"F{linha}"].value))),
                               "valor": valor, "comissao": comissao,
                               "comissao_percentual": round(comissao / valor * 100, 1)})
            if cliente := texto(ws[f"N{linha}"]):
                self.cliente(cliente)
                perdidos.append({"barbeiro": "Eduardo" if chave(ws[f"M{linha}"].value) == "edu" else ws[f"M{linha}"].value,
                                 "cliente": titulo(cliente), "valor": ws[f"O{linha}"].value})
        self.agregados["total_vendas_mes"] = vendas
        self.agregados["clientes_perdidos"] = perdidos

    def fiados(self):
        ws = self.wb["VALORES"]
        fiados = []
        for linha in range(22, 40):
            if (t := texto(ws[f"B{linha}"])) and (m := re.match(r"^(.*?)\s+(\d+(?:[.,]\d+)?)$", t)):
                fiados.append({"id": gid("fiado", linha), "cliente_id": self.cliente(m[1]),
                               "valor": float(m[2].replace(",", ".")), "data": DATA_REFERENCIA,
                               "descricao": f"débito da aba VALORES ({NOTA_DATA})", "quitado_em": None,
                               "forma_pagamento_quitacao": None})
        self.tabela("fiados", fiados)

    def assinaturas(self):
        ws = self.wb["PLANOS"]
        assinaturas, usos = [], []
        for nome, preco, _, validade, col_cliente, cols_uso, col_vendedor in PLANOS:
            for linha in range(6, 30):
                cliente = texto(ws[f"{col_cliente}{linha}"])
                if not cliente:
                    continue
                datas = [ler_data(v) for c in cols_uso if (v := texto(ws[f"{c}{linha}"]))]
                inicio = min(datas)
                aid = gid("assinatura", nome, linha)
                assinaturas.append({"id": aid, "plano_id": gid("plano", nome), "cliente_id": self.cliente(cliente),
                                    "vendedor_id": self.prof[chave(ws[f"{col_vendedor}{linha}"].value)],
                                    "inicio": inicio, "fim": inicio + timedelta(days=validade), "valor_pago": preco,
                                    "forma_pagamento": None,
                                    "observacao": "início = data do 1º corte; data da compra não registrada"})
                usos += [{"id": gid("uso", nome, linha, i), "assinatura_id": aid, "data": d, "atendimento_id": None}
                         for i, d in enumerate(datas)]
        self.tabela("assinaturas", assinaturas)
        self.tabela("assinatura_usos", usos)

    def avaliacoes(self):
        ws = self.wb["AVALIACOES"]
        # Totais declarados: 18 ao lado de ARIELE (L6) e "8 avaliacoes" acima de ALEXSANDRA (M4).
        self.agregados["avaliacoes_resumo"] = [
            {"atendente": "Ariele", "total_declarado": ws["L6"].value, "detalhadas": 0},
            {"atendente": "Alessandra", "total_declarado": int(re.match(r"\d+", ws["M4"].value)[0]), "detalhadas": 0},
        ]
        avaliacoes = []
        for linha in range(8, 33):
            if cliente := texto(ws[f"M{linha}"]):
                d, m = texto(ws[f"N{linha}"]).split("\\")
                avaliacoes.append({"id": gid("avaliacao", linha), "atendente_id": self.prof["alessandra"],
                                   "cliente_id": self.cliente(cliente), "data": date(2026, int(m), int(d))})
        self.agregados["avaliacoes_resumo"][1]["detalhadas"] = len(avaliacoes)
        self.tabela("avaliacoes", avaliacoes)

    def atendimentos_semanais(self):
        """Aba ATENDIMENTOS: contagens por semana, sem os atendimentos em si."""
        ws = self.wb["ATENDIMENTOS "]
        linhas = []
        for barbeiro, col in (("Luan", "J"), ("Neto", "M"), ("Eduardo", "P")):
            for semana, linha in enumerate(range(7, 11), start=1):
                if (v := ws[f"{col}{linha}"].value) is not None:
                    linhas.append({"barbeiro": barbeiro, "semana": semana,
                                   "semana_inicio": SEGUNDA_ATUAL + timedelta(weeks=semana - 3), "atendimentos": v})
        self.agregados["atendimentos_semanais"] = linhas


# Saída ----------------------------------------------------------------------------------

ORDEM_SEED = [
    "configuracoes", "profissionais", "horarios_trabalho", "regras_comissao", "regras_comissao_faixas", "metas",
    "regras_bonus", "servicos", "produtos", "planos", "plano_servicos", "clientes", "agendamentos",
    "bloqueios_agenda", "atendimentos", "vendas", "assinaturas", "assinatura_usos", "fiados", "despesas",
    "avaliacoes",
]
JSONB = {("configuracoes", "valor")}


def sql_literal(tabela: str, coluna: str, v) -> str:
    if v is None:
        return "null"
    if isinstance(v, bool):
        return "true" if v else "false"
    if isinstance(v, (int, float)):
        return repr(v)
    if isinstance(v, time):
        return f"'{v.strftime('%H:%M')}'"
    if isinstance(v, date):
        return f"'{v.isoformat()}'"
    s = "'" + str(v).replace("'", "''") + "'"
    return s + "::jsonb" if (tabela, coluna) in JSONB else s


def escrever_csv(caminho: Path, linhas: list[dict]):
    with caminho.open("w", newline="", encoding="utf-8") as f:
        w = csv.DictWriter(f, fieldnames=list(linhas[0]))
        w.writeheader()
        w.writerows(linhas)


def escrever_seed(tabelas: dict[str, list[dict]]):
    partes = ["-- Gerado por scripts/extrair_planilha.py a partir de PLANILHA(1).xlsx. Não editar à mão.\n"]
    for nome in ORDEM_SEED:
        linhas = tabelas.get(nome)
        if not linhas:
            continue
        cols = list(linhas[0])
        valores = ",\n".join("  (" + ", ".join(sql_literal(nome, c, l[c]) for c in cols) + ")" for l in linhas)
        partes.append(f"insert into public.{nome} ({', '.join(cols)}) values\n{valores};\n")
    SEED.write_text("\n".join(partes), encoding="utf-8")


def main():
    warnings.filterwarnings("ignore", module="openpyxl")
    ex = Extracao(openpyxl.load_workbook(PLANILHA, data_only=True))
    ex.rodar()
    DATA.mkdir(exist_ok=True)
    for nome, linhas in {**ex.tabelas, **ex.agregados}.items():
        if linhas:
            escrever_csv(DATA / f"{nome}.csv", linhas)
    escrever_seed(ex.tabelas)

    print("Linhas por tabela:")
    for nome in ORDEM_SEED:
        print(f"  {nome:24} {len(ex.tabelas.get(nome, []))}")
    print("Agregados (só CSV):", ", ".join(f"{k} {len(v)}" for k, v in ex.agregados.items()))

    # Conferência com os totais que as fórmulas da planilha calculam.
    print("\nConferência com a planilha (extraído / planilha):")
    at = ex.tabelas["atendimentos"]
    for barbeiro, soma, contagem in (("luan", 800, 16), ("eduardo", 250, 9), ("neto", 90, 3)):
        linhas = [a for a in at if a["profissional_id"] == ex.prof[barbeiro]]
        com_nome = sum(1 for a in linhas if a["observacao"] != "sem nome do cliente na planilha")
        print(f"  {barbeiro:8} R$ {sum(a['valor'] for a in linhas)} / {soma}   atendimentos c/ nome {com_nome} / {contagem}")
    ve = ex.tabelas["vendas"]
    expositor = [sum(v["valor_total"] for v in ve if v["vendedor_id"] is None and v["data"] == SEMANAS_VENDAS[s])
                 for s in (1, 2, 3)]
    produtos = [sum(v["valor_total"] for v in ve if v["vendedor_id"] and v["data"] == SEMANAS_VENDAS[s])
                for s in (1, 2, 3)]
    print(f"  expositor semanas 1-3 {expositor} / [27, 19, 3]   produtos {produtos} / [295, 70, 25]")
    tv = ex.agregados["total_vendas_mes"]
    print(f"  total vendas mês R$ {sum(v['valor'] for v in tv)} / 335   comissão {sum(v['comissao'] for v in tv)} / 85"
          f"   perdidos {sum(p['valor'] for p in ex.agregados['clientes_perdidos'])} / 90")
    print(f"  fiado total R$ {sum(f['valor'] for f in ex.tabelas['fiados'])}")


if __name__ == "__main__":
    main()
