# CLAUDE.md - Diretrizes Arquiteturais e Guia de Engenharia para Claude Code

Este arquivo estabelece os padrões arquiteturais rigorosos, regras de código, fluxo de desenvolvimento agêntico e quality gates para a aplicação no ecossistema **Laravel 13 + Inertia v3 + React 19 + TypeScript** containerizado via **Docker**.

---

## 1\. Visão Geral da Arquitetura &amp; Stack Tecnológica

* **Arquitetura Base**: Monolito Modular Elegante (Laravel 13 + Inertia v3 + React 19 + TypeScript).
* **Infraestrutura &amp; Containerização**: Toda a aplicação e suas dependências são orquestradas via **Docker / Docker Compose** (`docker-compose`), isolando a aplicação web PHP, banco de dados PostgreSQL, Redis (para cache, locks e filas) e ambiente de testes de carga (Locust).
* **Camada de Persistência**: PostgreSQL em container. O Laravel conecta-se diretamente ao banco via Eloquent (`DB_CONNECTION=pgsql`).
* **Segurança e Autorização**: Centralizada rigorosamente na aplicação Laravel via **Laravel Policies**, **Gates** e **Form Requests**. A IA e componentes externos **nunca** devem ser tratados como fronteiras de segurança.
* **Interface &amp; Realtime**: React 19 com TypeScript via Inertia v3\. Atualizações em tempo real do progresso de tarefas/agentes são transmitidas via WebSockets / Server-Sent Events (SSE) integrados ao ecossistema Laravel/Redis. PWA configurado no frontend React.
* **Pagamentos &amp; Assinaturas**: Gerenciados via **Laravel Cashier (Stripe)** no backend PHP.

---

## 2\. Capacitação Agêntica &amp; Laravel Boost (Agent-Ready Stack)

O ecossistema é projetado para ser **Agent-Ready**, maximizando a precisão do desenvolvimento assistido por IA (Claude Code e sub-agentes).

### Configuração do Laravel Boost

* **Pacote Obrigatório**: `laravel/boost` instalado como dependência de desenvolvimento (`composer require laravel/boost --dev` e `php artisan boost:install`).
* **Base de Conhecimento Vetorizada**: Fornece mais de 17.000 documentações atualizadas e vetorizadas do ecossistema Laravel, permitindo que os agentes gerem código idiomaticamente correto e alinhado com a versão exata utilizada.
* **Ferramental para Agentes**: Os agentes utilizam ferramentas do Boost para inspecionar schemas de banco, executar consultas de validação via Tinker, verificar pacotes ativos e analisar logs de execução.
* **Diretrizes Customizadas de IA**: Regras de projeto e convenções específicas devem ser mantidas na pasta `.ai/guidelines/*` (arquivos `.md` ou `.blade.php`), estendendo automaticamente as orientações fornecidas ao Claude Code durante a execução.

---

## 3\. Padrões Arquiteturais Rigorosos &amp; CQRS

Ao projetar qualquer módulo, feature ou workflow agêntico, aplique os **5 Níveis de Zoom** (Contexto Geral -&gt; Arquitetura -&gt; Componentes -&gt; Comportamento/Sequência -&gt; Contratos/Interfaces) combinados com o padrão rigoroso de **CQRS (Command Query Responsibility Segregation)**.

```
[ Frontend / Agente ]
       │
       ├─► [ QUERIES ] ────► Query Handlers / Read Services ──► Eloquent Read Models / DTOs (Com Cache &amp; Eager Loading)
       │
       └─► [ COMMANDS ] ───► Form Requests ──► Command Handlers / Laravel Jobs ──► Filas (Redis) ──► Mutação de Estado + Eventos

```

### Regras do CQRS Rigoroso

#### 1\. Camada de Comando (Commands / Escrita &amp; Mutações)

* **Objetivo**: Qualquer operação que altere o estado do sistema (criação, edição, exclusão, disparo de pipelines de agentes) é tratada estritamente como um **Command**.
* **Validação Rígida de Entrada**: Todo comando passa por um **Laravel Form Request** ou **Spatie Data DTO** com regras de validação determinísticas antes de qualquer execução.
* **Execução Assíncrona via Filas**: Chamadas pesadas e fluxos de agentes **nunca** executam na requisição HTTP síncrona. O Controller responde imediatamente HTTP 202 Accepted com o ID da operação e dispara um **Laravel Job** na fila do Redis.
* **Garantia de Idempotência**: Todo Command mutável exige uma chave de idempotência (ex: UUID de transação/job) para impedir execuções duplicadas ou cobranças indevidas.
* **Tratamento de Falhas e Mensagens Mortas (DLQ)**: Configuração de **Dead Letter Queue (DLQ)** no Redis/Laravel Queues para isolar Commands ou outputs de agentes corrompidos sem travar a fila principal de processamento.

#### 2\. Camada de Consulta (Queries / Leitura)

* **Objetivo**: Operações de leitura e exibição de dados no frontend React/Inertia ou para contextos lidos por agentes.
* **Proibição de Efeitos Colaterais**: Queries devem ser puras e **nunca** alterar o estado do banco de dados ou disparar eventos mutáveis.
* **Otimização Rígida de Banco**:  
  * **Eager Loading Obrigatório**: Proibido problema de N+1 (`Model::with(...)` deve ser usado explicitamente).
  * **Uso de Índices**: Toda consulta de leitura deve ser suportada por índices no PostgreSQL.
  * **Modelos/DTOs de Leitura**: Retorno estruturado em DTOs ou API Resources com tipagem TypeScript sincronizada.
* **Proteção contra Cache Stampede**: Uso de locks de concorrência (`Cache::lock`) ao reidratar chaves de cache críticas de leitura.

---

## 4\. Quality Gates &amp; Métricas de Qualidade Obrigatórias

Nenhum código gerado por IA ou Pull Request pode ser mesclado sem passar rigorosamente pelos 5 Quality Gates:

1. **Estrutura de Dependência &amp; Mapeamento SaaS**:

  * Mantenha a documentação atualizada em `docs/architecture.md` contendo o diagrama Mermaid de acoplamento dos módulos e a tabela de dependências.
  * **Regra de Aceite**: Rejeite e mande refatorar qualquer código que introduza dependências circulares ou acoplamento indevido entre módulos.
  * O sub-agente `doc-cycle-onboard` deve auditar o `git diff` e atualizar a pasta `docs/`.
2. **Complexidade Ciclomática**:

  * O código deve manter baixa complexidade ciclomática. Métodos e funções complexas demais devem ser refatorados em sub-rotinas limpas e coesas.
3. **Cobertura de Testes (TDD)**:

  * **Cobertura Mínima**: Exigida cobertura de testes automatizados de no mínimo **85%**.
  * Não aceite Pull Requests sem a devida suíte de testes unitários e de integração.
4. **Análise Estática &amp; Validação Arquitetural (Deptrac / Pest Arch)**:

  * Valide as regras de dependência entre camadas:  
    * Controllers chamam apenas Query Handlers, Command Handlers ou Form Requests.
    * Commands executam mutações via Jobs de Fila; Queries acessam leitura otimizada.
  * Executar análise via `vendor/bin/deptrac analyse`.
5. **Testes de Carga (Locust via Docker)**:

  * Valide os limites de requisições por segundo (RPS) e tempo de resposta utilizando o container Docker configurado com Locust (`dockerfile.locust` / `docker-compose` com `scripts/locustfile.py`).

---

## 5\. Estratégia de Testes (Evaluations &amp; TDD Agêntico)

* **Testes Determinísticos**:  
  * Valide a ordem de execução das ferramentas e sub-agentes no workflow.
  * Valide schemas de dados rigorosos (Zod no TypeScript / Form Requests e Spatie Data no Laravel).
* **Testes Probabilísticos (Evaluations de IA)**:  
  * Suítes de testes automatizados (PHPUnit/Pest) para validar a precisão da resposta, adequação do tom de voz e ausência de alucinações quando um prompt ou regra de agente é alterado no repositório.

---

## 6\. Ferramental do Claude Code &amp; Comandos Úteis

* **Workflows Dinâmicos (Ultra Code)**:  
  * Para tarefas extensas de refatoração, auditoria ou criação de features completas (Migration + Model + Command/Query + Controller + Job + React), utilize a instrução `ultracode` ou configure `/effort ultracode`.
  * Isso faz o Claude Code orquestrar sub-agentes em background com revisões adversariais sem estourar o contexto da sessão.
* **Pesquisa Aprofundada**:  
  * Utilize `/deep-research