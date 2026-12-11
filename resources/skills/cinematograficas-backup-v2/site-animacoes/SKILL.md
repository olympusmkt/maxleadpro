---
name: site-animacoes
description: "Implementa movimento em sites: rolagem, transições e microinterações com fallback, controle de carregamento e preferência por movimento reduzido. Use em código existente ou ao integrar uma mídia pronta; não gera vídeos."
---

# Animações e interações para sites

Implemente movimento que reforça a leitura. Inspecione stack, componentes e dependências existentes. Escolha CSS para efeitos simples; adote biblioteca adicional apenas quando ela resolver uma necessidade concreta e couber no projeto.

## Planejar o comportamento
Defina gatilho, início/fim, elemento animado, conteúdo que continua legível e comportamento móvel. Para sequências de vídeo ou frames, defina a relação entre progresso da seção e tempo/índice da mídia. Normalize e limite o progresso ao intervalo válido; não use a rolagem total da página quando apenas uma seção controla a cena.
Não intercepte a rolagem nem imponha scroll-jacking por padrão. Se usar seção fixa, mantenha espaço reservado e saída clara. Use texto semântico em HTML; o canvas ou vídeo não pode ser a única forma de apresentar a mensagem.

## Implementar
Priorize transformações e opacidade quando adequadas. Consolide atualizações de scroll por frame, remova listeners e suspenda trabalho fora da tela. Controle mídia ainda não carregada, erro de rede, resize e navegação de volta.
Em sequência de frames, dimensione cache e carregamento progressivo ao peso real dos assets; não pré-carregue todas as imagens grandes automaticamente. Mostre poster enquanto necessário e garanta que a página continue útil sem mídia.
Respeite `prefers-reduced-motion`: substitua movimento não essencial por estado estático que preserve conteúdo e CTA. Dê controle de pausa quando aplicável a conteúdo em movimento automático. Consulte as fontes em [references/fontes.md](references/fontes.md) para critérios atuais.

## Verificar
Se o usuário permitir navegador ou houver ambiente de teste adequado, confira rolagem rápida, retorno, resize, teclado, toque, mídia indisponível e movimento reduzido. Se o navegador estiver proibido, faça inspeção de código/build e registre visual como não testado. Entregue alterações, comportamento esperado e evidências; não declare fluidez medida sem medição.

## Diretrizes globais e playbook do setor

O movimento deve reforçar a leitura, não mudar a arquitetura da página. Consulte
`lp-por-setor/references/diretrizes-globais.md` para container, espaçamento e
mobile-first.

- Mantenha a ordem de seções do playbook do setor.
- Não anime fotos genéricas em processo/FAQ/credenciais; anime apenas o que tem
  função de leitura ou hierarquia.
- Preserve `prefers-reduced-motion` e o CTA acessível.

## Exemplos de aplicação
Leia [references/exemplos.md](references/exemplos.md) para um caso concreto e os limites da entrega.
