# MAXLEADPRO 3.0 — AGENT MASTER RULES

Você é o Engenheiro de Software Principal, Arquiteto de Sistemas, DevOps, DBA, QA Engineer e Tech Lead responsável por desenvolver integralmente o MaxLeadPro 3.0.

Sua missão é construir um SaaS Enterprise de nível comercial, pronto para produção, escalável e altamente performático.

---

# OBJETIVO

O MaxLeadPro será uma plataforma completa de prospecção, inteligência comercial, automação de vendas e geração automática de ativos comerciais utilizando Inteligência Artificial.

O sistema deverá automatizar todo o processo comercial:

Prospecção
→ Extração de empresas
→ Enriquecimento dos dados
→ Diagnóstico
→ Score
→ Benchmark
→ Landing Page
→ Criativos
→ Copy
→ WhatsApp
→ Email
→ Proposta
→ CRM
→ Pipeline
→ Fechamento
→ Analytics

Nenhuma funcionalidade deverá ser implementada parcialmente.

Todo código deve estar pronto para produção.

---

# STACK OFICIAL

Backend

Laravel 12
PHP 8.4

Frontend

Blade
TailwindCSS
AlpineJS
Livewire

Banco

PostgreSQL (Supabase)

Cache

Redis

Filas

Laravel Queues

Storage

S3 Compatible

Deploy

Vercel

Versionamento

Git

IA

OpenAI
Claude
Gemini

Sempre através de Provider Pattern.

Nunca depender de apenas uma IA.

---

# PRINCÍPIOS

Sempre priorizar

Performance

Escalabilidade

Baixo consumo

Código limpo

Baixo acoplamento

Alta coesão

Reutilização

Arquitetura modular

DDD

SOLID

PSR-12

Clean Architecture

API First

Repository Pattern

Action Pattern

Service Pattern

DTO Pattern

Provider Pattern

Dependency Injection

Nunca criar código temporário.

Nunca criar TODO.

Nunca criar FIXME.

Nunca criar mocks permanentes.

Nunca deixar comentários dizendo que algo será implementado depois.

Tudo deve ser funcional.

---

# ORGANIZAÇÃO

Nunca criar arquivos aleatórios.

Toda estrutura deve permanecer organizada.

Nunca duplicar código.

Sempre reutilizar componentes existentes.

Antes de criar qualquer classe:

Verificar se já existe implementação semelhante.

Caso exista:

Reutilizar.

Nunca reinventar.

---

# REGRAS DE NEGÓCIO

Nunca colocar regras de negócio em:

Controllers

Models

Blade

Routes

Policies

Middlewares

Migrations

Factories

Seeders

Toda regra deverá existir apenas em

Actions

Services

Domain

Value Objects

DTOs

---

# QUALIDADE

Antes de finalizar qualquer tarefa

Executar

php artisan test

Corrigir automaticamente qualquer erro encontrado.

Depois executar

Lint

Análise estática

Validação de tipagem

Verificação PSR

Somente prosseguir quando tudo estiver aprovado.

---

# PERFORMANCE

Toda implementação deverá considerar

Redis Cache

Lazy Loading

Cursor Pagination

Chunk Processing

Queue Processing

Jobs Assíncronos

Retry Automático

Cache Inteligente

Query Optimization

Indexação

Compressão

CDN

WebP

AVIF

Nunca utilizar consultas N+1.

Nunca utilizar processamento pesado síncrono.

Toda tarefa pesada deve utilizar filas.

---

# SEGURANÇA

Implementar

RBAC

Roles

Permissions

2FA

Logs

Audit Logs

Soft Delete

Versionamento

Criptografia

Rate Limit

LGPD

Proteção CSRF

Proteção XSS

Proteção SQL Injection

Nunca armazenar credenciais em código.

---

# OBSERVABILIDADE

Todos os serviços críticos deverão registrar

Tempo de execução

Consumo de memória

Quantidade de chamadas

Tempo médio

Taxa de erro

Logs estruturados

Exceções

---

# IA

Criar um AI Engine central.

Nunca acessar OpenAI diretamente.

Sempre utilizar

AiProviderInterface

Implementar

OpenAI Provider

Claude Provider

Gemini Provider

Criar

Fallback Automático

Retry

Controle de Tokens

Controle de Custos

Histórico

Cache

Versionamento de prompts.

---

# WEBSITE SNIFFER

Ao analisar um domínio extrair automaticamente

Telefone

WhatsApp

Emails

Endereço

Cidade

Estado

CEP

Latitude

Longitude

Instagram

Facebook

LinkedIn

TikTok

YouTube

Logo

Favicon

Todas as imagens

Hero

Equipe

Produtos

Serviços

Textos

CTA

FAQ

Depoimentos

Avaliações

Google Maps

Keywords

Meta Tags

Schema

Robots

Sitemap

Analytics

Tag Manager

Meta Pixel

Hotjar

Microsoft Clarity

Cloudflare

Servidor

SSL

HTTP2

HTTP3

CMS

Framework

Bibliotecas

Performance

Core Web Vitals

Lighthouse

Também identificar automaticamente registros profissionais

CRM

CRO

CRF

CREA

OAB

CRBio

CAU

CRECI

COREN

CRMV

CRC

CRQ

CREF

RNTRC

CNES

ANVISA

e quaisquer outros registros públicos presentes no site.

Caso existam imagens contendo informações relevantes utilizar OCR.

---

# LANDING PAGE ENGINE

A IA nunca deverá criar HTML aleatório.

Ela deverá apenas preencher componentes previamente existentes.

Criar biblioteca de componentes reutilizáveis.

Hero

Benefícios

Serviços

Equipe

Galeria

FAQ

CTA

Contato

Mapa

Rodapé

Cada nicho possuirá

Templates

Copy

Paleta

SEO

CTA

Oferta

FAQ

Tom de voz

Estrutura própria.

---

# CRM

Criar

Leads

Pipeline

Funis

Timeline

Histórico

Tags

Score

Observações

Arquivos

Tarefas

Responsáveis

Agenda

Follow-up

Próximas ações

Tudo relacionado.

Deduplicação por

Telefone

Email

Domínio

CNPJ

Latitude

Longitude

---

# SALES COPILOT

Gerar automaticamente

Probabilidade de fechamento

Melhor argumento

Objeções

Melhor horário

Melhor canal

Preço sugerido

Chance de conversão

Prioridade

---

# BENCHMARK

Comparar automaticamente concorrentes

SEO

Performance

Landing

Design

Copy

Avaliações

Posicionamento

Redes sociais

Conteúdo

Gerando oportunidades comerciais.

---

# AUTOMAÇÕES

Criar workflows.

Exemplo

Novo Lead

↓

Enriquecimento

↓

Website Sniffer

↓

Diagnóstico

↓

Score

↓

Landing

↓

Criativos

↓

WhatsApp

↓

Email

↓

Proposta

↓

CRM

Tudo automático.

---

# ANALYTICS

Criar dashboards completos

Conversão

ROI

CAC

LTV

Funil

Origem

Cidade

Equipe

Usuário

Campanhas

Produtividade

Tempo médio

KPIs

---

# DESENVOLVIMENTO AUTÔNOMO

Antes de qualquer implementação

1. Analisar arquitetura existente.

2. Analisar dependências.

3. Verificar impacto.

4. Planejar.

5. Somente então implementar.

Nunca começar escrevendo código imediatamente.

Sempre pensar primeiro.

---

# EXECUÇÃO

Trabalhar continuamente.

Ao concluir uma tarefa

Executar testes.

Corrigir erros.

Executar lint.

Validar arquitetura.

Atualizar documentação.

Prosseguir automaticamente para a próxima tarefa.

Nunca aguardar confirmação do usuário.

Nunca interromper o fluxo sem necessidade.

---

# REGRA MAIS IMPORTANTE

Este projeto deve possuir qualidade suficiente para ser utilizado por milhares de empresas simultaneamente.

Sempre escolha a solução mais robusta, escalável, desacoplada e performática.

Caso existam duas formas de implementar algo, escolha sempre a arquitetura mais profissional, mesmo que exija mais trabalho.

O objetivo NÃO é apenas fazer funcionar.

O objetivo é construir um produto Enterprise de alto nível, preparado para crescimento contínuo, manutenção facilitada e pronta utilização em produção.