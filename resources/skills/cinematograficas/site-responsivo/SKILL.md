---
name: site-responsivo
description: "Diagnostica e corrige layouts de sites para celular, tablet e desktop, preservando conteúdo, identidade e funcionalidade. Use para overflow, navegação, recortes, formulários e efeitos inadequados em telas pequenas."
---

# Adaptação de sites para celular

Corrija a causa do problema de layout. Leia os componentes e estilos existentes antes de acrescentar breakpoints. Preserve o conteúdo necessário à tarefa; não esconda uma seção apenas para fazer a tela caber.

## Diagnosticar
Se houver acesso visual autorizado, reproduza o problema e registre largura, orientação e elemento responsável. Se não houver, identifique hipóteses no código e diga o que não foi observado.
Procure larguras mínimas rígidas, imagens sem limite, grid/flex sem encolhimento, textos longos, elementos absolutos, barras fixas e áreas que dependem de hover. Não use `overflow-x: hidden` no documento como correção genérica: ele pode mascarar conteúdo inacessível.
Selecione breakpoints quando o conteúdo deixar de funcionar, preservando as convenções do projeto. Inclua uma largura intermediária, não somente um celular e um desktop.

## Corrigir
Use dimensões fluidas, limites de largura, quebra de texto e reorganização de grid conforme a causa. Garanta ordem de leitura e foco coerentes. Menus devem abrir, fechar, receber teclado e devolver foco quando apropriado.
Adapte a cinematografia: recorte específico, redução de complexidade ou poster estático, mantendo mensagem e CTA. Considere teclado virtual em formulários e barras de navegação móveis. Não presuma que toda pessoa no celular aceita mídia pesada.

## Validar
Revise zoom, texto longo, erro de formulário, orientação e navegação por toque/teclado. Confira que ações importantes continuam acessíveis e que focos não ficam cobertos por elementos fixos.
Entregue lista de causas corrigidas, arquivos alterados e matriz de larguras/estados realmente testados. Não marque uma largura ou interação como testada sem execução correspondente; análise de CSS permite apontar causas prováveis, mas não comprova ausência de overflow renderizado. Respeite proibição de navegador e indique testes visuais pendentes.

## Diretrizes globais e playbook do setor

Consulte `lp-por-setor/references/diretrizes-globais.md` antes de corrigir o
layout.

- Container de 1200–1280px no desktop, grids empilhados e menu colapsável no
  celular.
- CTAs acessíveis sem zoom e WhatsApp flutuante sem cobrir conteúdo.
- Mantenha a ordem e os slots de foto do setor também no mobile.

## Exemplos de aplicação
Leia [references/exemplos.md](references/exemplos.md) para um caso concreto e os limites da entrega.
