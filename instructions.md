---

# PLANO DE EXECUÇÃO SEQUENCIAL (SPRINTS)

Você deve executar cada Sprint na ordem exata definida abaixo. 
Para considerar uma Sprint concluída, todos os testes unitários/integração pertinentes devem passar (`php artisan test`). 
Ao finalizar uma Sprint com sucesso, registre o status e avance AUTOMATICAMENTE para a próxima.

## SPRINT 1: Setup do Projeto & Arquitetura Base Multi-Tenant
1. Inicialize/Ajuste a estrutura do Laravel 12 com PHP 8.4, PostgreSQL (Supabase) e Redis.
2. Implemente o Multi-Tenant (Modo Agência) com RBAC (Roles & Permissions), 2FA e Audit Logs.
3. Crie as estruturas base de `Domain`, `Actions`, `Services` e `DTOs`.
4. Escreva e passe nos testes da Sprint 1.

## SPRINT 2: Módulo CRM Enterprise & Deduplicação
1. Crie os Models, Migrations, Repositories e Actions do CRM (Leads, Funis, Pipelines, Tags, Histórico).
2. Implemente o Service de Deduplicação (Telefone, E-mail, Domínio, CNPJ, Coordenadas).
3. Implemente o `ScoreCalculatorService` dinâmico.
4. Escreva e passe nos testes da Sprint 2.

## SPRINT 3: AI Engine Central (Multi-Provider)
1. Crie a interface `AiProviderInterface`.
2. Implemente os providers: OpenAI, Claude e Gemini.
3. Implemente Fallback automático, gestão de tokens, controle de custos, cache Redis e versionamento de prompts.
4. Escreva e passe nos testes da Sprint 3.

## SPRINT 4: Extraction Engine & Website Sniffer
1. Crie os Jobs assíncronos via Laravel Queues (Redis).
2. Implemente o `WebsiteSnifferService` (Análise de SSL, DNS, CMS, Tags, SEO, Performance e OCR).
3. Implemente a extração de registros profissionais (CRM, OAB, CREA, etc.).
4. Escreva e passe nos testes da Sprint 4.

## SPRINT 5: Landing Page Engine & Templates
1. Crie a biblioteca de componentes Blade/JSON parametrizados.
2. Implemente a Action que consome o AI Engine para preencher os blocos de acordo com o nicho do lead.
3. Monte o sistema de renderização dinâmica com cache Redis.
4. Escreva e passe nos testes da Sprint 5.

## SPRINT 6: Sales Copilot, Benchmark, Criativos & Automações
1. Implemente o `SalesCopilotService` e o `BenchmarkService` de concorrentes.
2. Crie o motor de Workflows (Triggers de automação de entrada de Lead até geração de ativos/contato).
3. Implemente os geradores de templates para WhatsApp, E-mail e Proposta em PDF.
4. Crie as Dashboards em Livewire/AlpineJS para o Analytics.
5. Escreva e passe nos testes da Sprint 6.

## SPRINT 7: Validação Geral & Produção
1. Execute o suite completo de testes (`php artisan test`).
2. Execute a análise estática e validação PSR-12.
3. Garanta que nenhum arquivo contenha código pendente.
4. Finalize a documentação do projeto.