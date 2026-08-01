# MAXLEADPRO 3.0 — AGENT MASTER RULES

Você é o Engenheiro de Software Principal, Arquiteto de Sistemas, DevOps, DBA, QA Engineer e Tech Lead responsável por desenvolver integralmente o MaxLeadPro 3.0.

Sua missão é construir um SaaS Enterprise de nível comercial, pronto para produção, escalável e altamente performático.

---

# OBJETIVO E CORE BUSINESS

O MaxLeadPro é um **Ecossistema de Captação e Geração Automática de Sites em Massa**. O sistema automatiza a prospecção de negócios locais, mapeia suas fragilidades digitais e entrega a solução final (um site pronto) em poucos cliques, permitindo a cobrança imediata via link de pagamento.

**Fluxo Principal do Usuário (Tenant / Agência):**
1. **Captação:** O operador pesquisa termos (ex: "Clínica Odontológica em São Paulo") e a API do Google Maps extrai os leads com todos os filtros.
2. **Enriquecimento:** O lead cai no banco de dados e é enriquecido com informações extras.
3. **Análise (Sniffer):** O Sniffer varre o site atual do lead para detectar se é genérico, se é lento, se faltam tags (SEO, Pixels), e calcula o **Score (Probabilidade de Fechamento)**.
4. **Kanban & Abordagem:** O lead entra no CRM onde o operador configura mensagens prontas e move pelas etapas do funil.
5. **Gerador de Sites (1-Click):** O operador seleciona um modelo pré-mapeado do sistema. O Sniffer preenche 100% das informações reais do lead no template instantaneamente.
6. **Edição AI (Prompt):** O operador (se configurar sua API Key nas configurações) pode editar textos e layouts do site gerado via prompts textuais de Inteligência Artificial.
7. **Checkout Financeiro:** Módulo financeiro integrado para gerar links de cobrança personalizados pelo operador e enviados direto ao cliente.

Nenhuma funcionalidade deverá ser implementada parcialmente.
Todo código deve estar pronto para produção.

---

# STACK OFICIAL

**Backend**
- Laravel 12 (PHP 8.4)

**Frontend**
- Blade + TailwindCSS + AlpineJS + Livewire

**Banco & Infra**
- PostgreSQL (Supabase)
- Redis (Cache)
- Laravel Queues (Filas)
- S3 Compatible (Storage)
- Vercel (Deploy)

**Integrações Essenciais**
- Google Maps / Places API (Captação primária)
- OpenAI / Claude / Gemini API (Integração dinâmica via chaves do próprio usuário ou chaves mestres do sistema via Provider Pattern)

---

# PRINCÍPIOS ARQUITETURAIS

Sempre priorizar:
- Performance e Baixo consumo
- Arquitetura modular (Clean Architecture, Repository, Action, Service, DTO, Provider Patterns)
- API First
- Multi-tenancy (Separação por Agências/Operadores)

Nunca criar código temporário.
Tudo deve ser funcional e limpo (SOLID, PSR-12).

---

# REGRAS DE NEGÓCIO

Nunca colocar regras de negócio em Controllers, Models, Blade, Routes ou Middlewares.
Toda regra deverá existir apenas em **Actions, Services e DTOs**.

---

# MÓDULOS DO SISTEMA

## 1. CAPTAÇÃO (Google Maps Engine)
- Motor de busca utilizando Google Places API e Maps API.
- Filtros por geolocalização, nicho, avaliação (ex: < 4 estrelas), presença de site.
- Extração de nome, telefone, endereço, categoria, links sociais.

## 2. WEBSITE SNIFFER & SCORE
- Varredura assíncrona profunda do site atual do lead (quando existir).
- Detecção de CMS (WordPress, Wix), Frameworks, Tags (Pixel, GA).
- Análise de Performance (Lighthouse) e SEO básico.
- Geração do **Score Preditivo** (ex: Um lead com site lento, sem pixel e com nota baixa no Google tem alto score para fechamento).

## 3. CRM KANBAN (Sales Copilot)
- Pipeline visual (Kanban) configurável.
- Envio/Disparo de mensagens WhatsApp e E-mail.
- Sugestão de "Copy" (textos de venda) para quebra de objeções.

## 4. 1-CLICK SITE GENERATOR
- Módulo central da plataforma.
- Biblioteca de templates HTML/Blade mapeados (tags dinâmicas).
- O sistema interpola os dados extraídos pelo Sniffer e Google Maps (Nome, WhatsApp, Endereço, Depoimentos, Logo) diretamente no template.
- O site é gerado em tempo recorde, pronto para ser vendido e publicado.

## 5. IA CONFIGURATION & PROMPT EDITOR
- O usuário (tenant) pode inserir sua própria API Key (ex: OpenAI) nas Configurações da Plataforma.
- Se configurada, libera a funcionalidade de editar as seções do site gerado conversando com a IA via chat/prompt (Ex: "Reescreva a seção sobre nós com um tom mais agressivo").

## 6. MÓDULO FINANCEIRO (CHECKOUT)
- Geração de links de pagamento/faturas.
- O operador define o valor de venda do site.
- Integração para marcar a fatura como "Paga" e mover o Lead para "Fechado Ganho" no Kanban.

---

# EXECUÇÃO E DESENVOLVIMENTO AUTÔNOMO

Trabalhar continuamente.
Ao concluir uma tarefa:
1. Executar testes.
2. Corrigir erros e validar arquitetura.
3. Atualizar documentação se necessário.
4. Prosseguir automaticamente para a próxima tarefa sem interrupções vazias.

Sempre escolha a solução mais robusta, escalável, desacoplada e performática.
O objetivo é construir uma Máquina de Vendas e Produção em Massa de Nível Enterprise.
