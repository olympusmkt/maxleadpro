<!-- Site Cinematográfico · © 2026 Labrego IA · LBG-SC-2026-v1 -->
# Prompts e modelos

Escreva os prompts em **inglês** (os modelos rendem mais) e a copy do site em português.

## Escolha do modelo de vídeo

A lista muda; confirme com `or_video.py --listar` antes. Padrões em out/2026:

| Nicho / o que aparece | Modelo | Por quê |
|---|---|---|
| Padrão, arquitetura, paisagem, interiores, luxo | `google/veo-3.1` (1080p, 8s) | melhor física de luz e câmera estável |
| Pessoas, tecido, comida, líquidos, movimento orgânico | `bytedance/seedance-2.0` (1080p, até 15s) | movimento natural, bom com 1º quadro |
| Produto girando, macro, joia, cosmético | `kwaivgi/kling-v3.0-pro` (720p) | consistência do objeto |
| Orçamento curto / teste | `google/veo-3.1-fast` ou `bytedance/seedance-2.0-fast` | barato para validar roteiro |

8 segundos bastam: 160 frames numa rolagem de ~4 telas. Sempre 16:9; o celular recorta no centro, então mantenha o assunto no **terço central**.

## Escolha do modelo de imagem

| Uso | Modelo |
|---|---|
| Padrão (quadro-chave e seções) | `google/gemini-3-pro-image` |
| Fotorrealismo de produto/pessoa | `openai/gpt-image-2` |
| Estética editorial, textura | `black-forest-labs/flux.2-pro` |

Use o **mesmo modelo** para todas as imagens do site, para manter o DNA visual.

## Bloco de estilo (repita em todos os prompts do site)

Monte uma vez a partir do brief e cole no fim de cada prompt:

```
STYLE: <clima em 3 palavras>, cinematic still, <lente: 35mm/50mm/85mm>, <luz: soft window light / golden hour / low-key chiaroscuro>, color palette <hex do fundo>, <hex acento>, film grain, shallow depth of field, editorial photography, no text, no letters, no logo, no watermark, no frame, no border.
```

## Quadro-chave (1º frame do vídeo)

```
Wide establishing shot of <cena do conceito>, <sujeito principal> placed in the center third, generous negative space, background falls off into <cor do fundo em palavras> (<hex>). <detalhes do nicho: materiais, objetos, lugar>. STYLE: ...
```

## Vídeo (imagem para vídeo)

Regras: um plano só, sem cortes; movimento de câmera lento e contínuo; nada aparece "do nada"; sem texto; sem pessoas olhando para a câmera.

```
Single continuous shot, no cuts. The camera <slow dolly-in / slow orbit 40 degrees to the right / slow crane up / push through> <trajeto>. First third: <o que se vê>. Middle: <revelação>. Final third: <imagem de fechamento que combina com o CTA>. Smooth, steady, cinematic motion, constant speed, no camera shake, no text, no logos, no people looking at the camera. Lighting stays consistent. STYLE: ...
```

Movimentos que funcionam bem na rolagem (a rolagem pode ir e voltar, então o movimento precisa fazer sentido nos dois sentidos):
- **Dolly-in** atravessando um espaço (porta → salão → mesa).
- **Órbita** lenta em volta do produto/prato.
- **Crane up** revelando o lugar de cima.
- **Macro → aberto** (detalhe de textura que vira o ambiente).

Evite: zoom digital, pessoas andando em direção à câmera (fica estranho ao voltar), explosões de partícula, transformações.

## Imagens que se fundem ao fundo

Objetivo: o CSS dissolve a borda, mas a imagem precisa nascer pronta para isso.

```
<sujeito/objeto da seção>, isolated, emerging from a seamless <cor do fundo em palavras> (<hex>) background, the edges of the frame dissolve into pure <cor do fundo>, subject placed <on the left / on the right / in the center>, lots of empty <cor> space around it, <luz> rim light, no horizon line, no walls, no floor edge. STYLE: ...
```

- Arte à direita (`.arte--direita`): sujeito **à direita**, espaço vazio à esquerda (onde fica o painel de texto). Aspect 16:9 ou 3:2.
- Arte à esquerda: o espelho.
- Arte de fundo (`.arte--fundo`): composição central, textura ou ambiente difuso, "out of focus, atmospheric". Aspect 16:9.
- Tema claro: troque "dissolve into darkness" por "fades into a seamless warm off-white (<hex>) haze, high key".

## Exemplo completo (restaurante de alta gastronomia, tema escuro #0b0a09, acento #c8a46a)

Conceito: "o fogo da cozinha aberta chegando até o prato".

- Quadro-chave: `Wide establishing shot of an open kitchen at night, a single copper pan over a live flame in the center third, chefs blurred in the background, background falls off into deep warm black (#0b0a09). STYLE: intimate, warm, artisanal, cinematic still, 35mm, low-key chiaroscuro, color palette #0b0a09, #c8a46a, film grain, shallow depth of field, editorial photography, no text, no letters, no logo, no watermark, no frame, no border.`
- Vídeo: `Single continuous shot, no cuts. The camera performs a slow dolly-in from the kitchen pass toward the copper pan. First third: flames and steam rising. Middle: the pan comes into sharp focus, sauce glistening. Final third: the camera settles above a finished plate on a dark stone counter. Smooth, steady, cinematic motion, constant speed, no camera shake, no text, no logos, no people looking at the camera. Lighting stays consistent. STYLE: ...`
- Sobre (direita): `Hands of a chef plating with tweezers, isolated, emerging from a seamless deep warm black (#0b0a09) background, the edges of the frame dissolve into pure black, subject placed on the right, lots of empty black space on the left, warm rim light from a candle, no horizon line, no walls, no floor edge. STYLE: ...`
