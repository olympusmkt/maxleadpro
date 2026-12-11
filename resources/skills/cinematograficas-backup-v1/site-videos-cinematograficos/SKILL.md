---
name: site-videos-cinematograficos
description: "Cria planos de cena e prompts para vídeos de hero e sequências cinematográficas de sites; gera quando há ferramenta disponível e prepara mídia para integração. Use para câmera, luz, movimento e continuidade; não confunde geração do vídeo com animação por rolagem."
---

# Vídeos cinematográficos para sites

Separe três trabalhos: criação da cena, preparação do vídeo e controle pela página. Esta skill cuida dos dois primeiros; não prometa que uma palavra como “cinematográfico” ou um comando não documentado produz os efeitos dos anúncios.

## Desenhar a cena
Leia a direção visual e confira a mídia de referência. Defina assunto, estado inicial, estado final, câmera, luz, ação, duração pretendida e enquadramento desktop/mobile. Um movimento principal por tomada costuma facilitar continuidade; decomponha cenas complexas em tomadas quando necessário.
Leia [references/cenas.md](references/cenas.md) para exemplos de café, produto e moda. Esses prompts são propostas de criação, não os prompts originais de anúncios nem garantia de reprodução exata.
Use linguagem descritiva. Não trate `/explode`, `dolly-in` ou nomes de efeitos como comandos universais: só use sintaxe de ferramenta após confirmar que ela é suportada.

## Produzir
Escolha ferramenta existente no ambiente e confira seus parâmetros atuais, custo autorizado, limites e suporte a imagens de referência. Sem acesso a geração, entregue storyboard e prompts identificados como não executados.
Para preservar um objeto, prefira referência inicial consistente quando a ferramenta suportar. Revise deformação, alteração de marca, mudanças de iluminação, flicker e continuidade. Em moda, mudanças de roupa devem ser planejadas com cortes/transições; não garantir identidade ou anatomia perfeita.
Prepare poster, versão leve e duração real a partir do arquivo obtido. Se precisar de frames, examine primeiro duração, resolução e taxa do vídeo; escolha quantidade segundo fluidez, peso e dispositivo, sem extrair milhares por padrão. Não sobrescreva a mídia original.

## Entregar
Salve storyboard, prompts efetivamente usados, parâmetros conhecidos, vídeo ou frames gerados, poster e `manifesto-video.md` com dimensões, duração, tamanho e finalidade. Declare o que foi testado e o que depende de revisão visual. Se não gerou mídia, não descreva storyboard como vídeo pronto.

## Diretrizes globais e playbook do setor

Antes de desenhar a cena, consulte `lp-por-setor/references/diretrizes-globais.md`
e a direção de arte do setor em `lp-por-setor/references/estrutura-por-setor.json`.

- Use o clima e a paleta do setor no prompt; evite os elementos listados em
  `imagens.evitar`.
- Para vídeo de hero, mantenha um único plano contínuo, sem cortes e sem áudio.
- Não use listas de cenas no vídeo: isso quebra a continuidade do plano.
- Respeite o CTA e a promessa do setor; nunca invente provas no vídeo.

## Exemplos de aplicação
Leia [references/exemplos.md](references/exemplos.md) para um caso concreto e os limites da entrega.
