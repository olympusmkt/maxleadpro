---
name: Landing pages por setor
description: Estrutura, paleta e seções de alta conversão para landing pages de serviços, por especialidade (advocacia, odontologia, estética, psicologia, saúde, beleza, arquitetura e imóveis).
---

# Landing pages por setor

Use este playbook **antes de escrever copy ou propor layout**. A estrutura da
página deve seguir o setor do cliente, não um modelo genérico.

## Como usar

1. Identifique o setor pelo nicho/lead (ex.: "advogado", "clínica odontológica",
   "harmonização facial", "psicóloga", "salão de beleza", "arquiteta",
   "imobiliária").
2. Leia `references/diretrizes-globais.md` para as regras de layout,
   tipografia, CTA, mídia e compliance que valem para todos os setores.
3. Leia `references/estrutura-por-setor.md` para a estrutura legível e
   `references/estrutura-por-setor.json` para a versão estruturada, com
   `objetivo_conversao`, `compliance`, `tipografia`, `cta_principal`, `menus`,
   `secoes_detalhadas`, `processo`, `diferenciais`, `faq` e slots de foto.
4. Proponha as seções na ordem indicada, adaptando os nomes ao negócio real.
5. Respeite a paleta e a tipografia sugeridas quando o cliente não tiver
   identidade definida.
6. Use fotos reais apenas nos slots `[FOTO]`; processo, FAQ, diferenciais e
   credenciais usam ícones, números e painéis.
7. Nunca invente provas: prêmios, números, depoimentos e registros
   (OAB, CRO, CRP, CRM/RQE, CAU, CRECI) só entram se existirem de verdade.

## Regras rápidas por setor

- **Advocacia:** autoridade, discrição e conformidade com o Código de Ética da
  OAB. Evite promessa de resultado. Tipografia serifada.
- **Odontologia:** confiança e conforto; evite "antes e depois" agressivo sem
  conformidade com o CFO. Tipografia sans-serif.
- **Estética:** desejo + segurança técnica (biossegurança e credenciais).
- **Psicologia:** acolhimento, sigilo e primeiro contato fácil; sem depoimentos
  de pacientes.
- **Saúde/medicina:** credibilidade científica, CRM/RQE e agilidade.
  Tipografia serifada.
- **Beleza/salão:** portfólio visual forte e agendamento em um clique.
- **Arquitetura:** portfólio como protagonista e processo criativo claro.
  Tipografia serifada.
- **Imóveis:** busca rápida, oportunidades e captação de proprietários;
  CRECI obrigatório.
- **Fisioterapia/Pilates:** alívio de dor e reabilitação; sem promessa de cura
  ou prazo de alta. CREFITO.
- **Nutrição:** saúde e constância, sem terrorismo nutricional; sem antes/depois
  ou promessa de quilos/dias. CRN.
- **Veterinária/Pet:** cuidado com cães e gatos, manejo cat friendly; sem preços
  de procedimentos clínicos como promoção. CRMV.
- **Contabilidade:** economia tributária legal, rotina digital e atendimento
  humano; sem promessa de sonegação. CRC.
- **Construção/Reformas:** previsibilidade de prazo e gestão de custos; foco em
  segurança e normas técnicas. CREA/CAU.
- **Educação/Cursos:** metodologia, estrutura real e acolhimento; sem provas
  sociais ou taxas de aprovação inventadas.

## Estrutura obrigatória

Toda página deve ter, no mínimo: hero com promessa + CTA, prova/credenciais,
serviços ou especialidades, processo ou diferenciais, e um fechamento com CTA
(WhatsApp e/ou formulário). FAQ é obrigatório em setores regulados (advocacia,
odontologia, psicologia, saúde) e recomendado nos demais.

## Direção de arte para imagens (OpenRouter)

Cada setor do JSON traz também `paleta_hex`, `rotulos`, `faq` e `imagens`
(sujeitos, clima e o que evitar). Use isso nos prompts de imagem/vídeo:

```text
Sector mood: [clima do setor]. Scene ideas: [sujeitos]. Color palette: [hex].
Avoid: [evitar]. photorealistic, cinematic lighting, editorial photography,
no text, no letters, no logo, no watermark, no frame, no border.
```

O backend acrescenta essa direção automaticamente nos prompts quando ela ainda
não estiver presente. Ao propor imagens, já escreva o prompt com a paleta e o
clima do setor.

## O que não fazer

- Copiar a estrutura de outro setor só porque o layout é bonito.
- Inventar depoimentos, prêmios, números de registro ou casos.
- Usar "antes e depois" ou promessa de cura sem respaldo do conselho de classe.
