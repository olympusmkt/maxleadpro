---
name: site-imagens
description: "Planeja e gera imagens para páginas web, com prompts, enquadramento, consistência visual, recortes e inventário de arquivos. Use para hero, produtos e seções de sites; requer uma ferramenta de imagem para gerar arquivos reais."
---

# Imagens para sites

Produza mídia adequada ao layout, não apenas prompts bonitos. Use a identidade e as fotos fornecidas. Não substitua produto, embalagem, pessoa ou marca real por uma aproximação sem esclarecer que é conceito.

## Planejar
Monte uma lista por seção: objetivo, assunto, proporção, área livre para texto, resolução necessária, recorte mobile e alternativa acessível. Classifique imagens como informativas ou decorativas para definir texto alternativo; não descreva estilo decorativo quando a informação relevante é o produto.
Defina âncoras de consistência: materiais, paleta, iluminação, ambiente e ponto de vista. Prepare prompts com assunto, composição, luz, fundo e restrições concretas. Logos e textos comerciais devem preferencialmente ser elementos separados da imagem para evitar erros e preservar leitura.

## Gerar ou preparar
Use ferramenta de geração disponível e autorizada. Se não houver ferramenta, entregue prompts e plano de execução, deixando explícito que imagens não foram geradas. Não invente URLs de arquivos. Para APIs pagas, confira configuração e orçamento autorizado; não escolha um modelo ou custo fictício. Mantenha chaves fora de prompts, código cliente e entregáveis.
Gere primeiro uma imagem representativa e revise antes de expandir a série. Compare com a referência: identidade, mãos/objetos quando presentes, legibilidade do produto, área para texto e coerência. Ajuste o prompt conforme o defeito observado.

## Entregar
Forneça arquivos reais quando gerados, prompts utilizados e `inventario-imagens.md` com uso, formato, dimensões, origem e alt sugerido. Produza recortes sem deformar o assunto. Na integração, reserve dimensões para evitar saltos de layout e não atrase desnecessariamente a imagem principal com carregamento tardio.
Não declare aprovação comercial ou licença de uma referência apenas porque está acessível na internet.

## Diretrizes globais e playbook do setor

Antes de planejar imagens, consulte `lp-por-setor/references/diretrizes-globais.md`
e a direção de arte do setor em `lp-por-setor/references/estrutura-por-setor.json`.

- Use fotos reais do cliente **somente** nos slots `[FOTO]` do setor (hero,
  sobre, serviços/portfólio).
- Nunca force fotos genéricas em seções analíticas, de processo, FAQ ou
  credenciais; ali use ícones, números e painéis.
- Aplique clima, sujeitos da cena, paleta hex e o que evitar do setor ao prompt.
- Siga a tipografia e o CTA do setor para definir enquadramento e área livre.

## Exemplos de aplicação
Leia [references/exemplos.md](references/exemplos.md) para um caso concreto e os limites da entrega.
