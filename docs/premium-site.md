# Site premium: identidade, imagens e limites do sniffer

Este documento registra a regra de produto do site premium do MaxLeadPro e o
que o sniffer realmente consegue (e não consegue) fazer com as imagens de um
site antigo do cliente.

## 1. Conceito

O site premium é **um site novo**, não um clone do site antigo.

| Elemento | Regra |
| --- | --- |
| Layout, HTML, CSS, JS | Novos (template e skill cinematográfica) |
| Estrutura, seções, tipografia, paleta | Novos, guiados pela skill e pela identidade |
| Abertura, vídeo, frames, rolagem | Novos (local ou IA) |
| Nome, nicho, contatos, endereço | Reais, do lead |
| Logo | Reaproveitado do cliente; **nunca gerado por IA** |
| Fotos de pessoas/time/ambiente | Reaproveitadas quando reais; **não substituídas por IA** |
| Copy do site antigo | Usada como referência e **reescrita**, não copiada literalmente |
| Serviços, preços, condições | Somente informações reais; nada inventado |
| Depoimentos, números, prêmios | Somente se existirem de verdade |

O objetivo é preservar a **identidade** (marca, pessoas, lugar, provas reais) e
entregar uma **experiência nova** (layout, narrativa, movimento e conversão).

## 2. O que o sniffer detecta nas imagens hoje

Código principal: `app/Services/WebSnifferService.php`
(`extractImages`, `parseImageDimensions`) e
`app/Services/TemplateGeneratorService.php` (`resolveContentImages`,
`isUsableImage`, `imageDimensionsFromUrl`).

O sniffer usa **heurística de URL/atributos**, não visão computacional:

- percorre `img`, `picture source`, `srcset`, `data-src`, `og:image` e
  `background-image` inline;
- resolve URLs relativas/absolutas;
- usa `alt`, `class` e `id` para achar logo (`logo`, `logotipo`, `brand`,
  `favicon`) e para descartar ícones, avatares, sprites, pixels e placeholders;
- tenta obter dimensões pelo **padrão da URL** (`?w=1200`, `w_2500`, `768x823`)
  — não baixa a imagem para medir o conteúdo;
- descarta imagens pequenas/ícones/transparentes;
- guarda `logo_url`, `hero_image` e uma lista `images` na ordem em que aparecem;
- na geração, `resolveContentImages` distribui por **ordem**: primeira imagem
  útil → hero; segunda → sobre; terceira → serviços; até 6 → galeria;
- se não houver imagem real utilizável, usa o acervo do setor;
- o logo é mantido separado.

## 3. O que o sniffer NÃO faz

Não existe, hoje:

- **OCR** (Tesseract/Google Vision/AWS Textract);
- modelo de visão para classificar cena, objeto, pessoa, animal, produto ou
  ambiente;
- detecção de rosto/time para decidir “esta é a equipe”;
- leitura de texto embutido na imagem (cardápio, fachada, certificado);
- geração automática de `alt` semântico;
- detecção de ponto focal ou *smart crop*;
- recorte/centralização inteligente por conteúdo;
- análise de qualidade (desfoque, ruído, enquadramento, mão errada).

Portanto, o sistema **não sabe** se a segunda imagem do site é uma foto da
equipe, uma piscina, um prato ou um banner. Ele sabe apenas que é uma imagem
grande, com URL/atributos que não parecem logo/ícone, e que apareceu naquela
posição. A IA do chat também recebe **texto e URLs**, não os pixels.

## 4. Posicionamento e centralização atuais

Os templates usam CSS:

```css
img { object-fit: cover; object-position: center; }
```

Isso é um recorte central genérico, **não** um enquadramento inteligente. Em
fotos com rosto fora do centro, o corte pode cortar a pessoa. O template
cinematográfico segue a skill: assunto no **terço central** e máscaras/arte
dissolvidas no fundo; o vídeo local é gerado a partir do hero com zoom central.

O operador deve revisar as imagens no preview e trocar/ajustar posições quando
necessário. O AI Studio pode propor `object-position`/CSS no modo Código, mas
não “vê” a imagem para decidir sozinho.

## 5. Proteções atuais

- Fotos reais de pessoas/time/ambiente têm prioridade.
- Ao aplicar um **kit de setor**, o sistema preserva `ABOUT_IMAGE`,
  `SERVICES_IMAGE`, `CTA_IMAGE` e a galeria quando são imagens reais do cliente
  (`scraped_images` / `IMAGE_SOURCE=client`). O **hero** pode ser trocado pelo
  kit para o upgrade cinematográfico.
- Logo nunca é gerado por IA.
- O AI Studio não deve propor substituir imagem real do cliente sem pedido
  explícito do operador.
- Se o cliente não tem fotos reais, aí sim entram acervo do setor ou mídia
  gerada, deixando claro que é ambiente/conceito — não a equipe real.

## 6. O que o sniffer entrega de texto

Ele entrega título, meta description, H1/H2/H3, parágrafos, serviços, e-mails,
telefones, endereço, redes, cores e imagens. A copy do premium é montada a
partir disso e reescrita pelo template/IA, sem inventar prova.

## 7. Roadmap sugerido (quando fizer sentido)

1. **OCR local** (Tesseract) para textos em imagens (cardápio, fachada,
   certificado). Baixo custo, roda no container.
2. **Classificação/caption por visão** (modelo multimodal barato) para gerar
   `alt`, papel da imagem (`team`, `product`, `place`, `food`, `logo`) e
   confiança. Fazer só em imagens ambíguas, com cache e teto de custo.
3. **Ponto focal / smart crop**: detecção de rosto/pessoa (OpenCV/MediaPipe)
   ou saliência; salvar `focal_x/focal_y` e aplicar `object-position` ou
   pré-corte.
4. **Quality gate**: largura mínima, proporção, desfoque e duplicidade.
5. **UI de curadoria**: no AI Studio, mostrar as imagens extraídas, permitir
   marcar “logo/time/ambiente/produto”, escolher recorte e `alt`, antes de
   gerar o premium.

Enquanto isso não existe, a regra é: **sniffer sugere; operador revisa**. O
premium não deve confiar cegamente na ordem das imagens extraídas.

## 8. Resumo para o time

- Site premium = layout novo + identidade real + copy reescrita + mídia
  cinematográfica.
- Sniffer entende **texto e URLs**, não o conteúdo visual.
- Não há OCR nem visão computacional hoje.
- `object-fit: cover` central é o padrão; não há smart crop.
- Logo/time reais são preservados; IA entra em hero/ambiente/seções.
- Revisão humana de imagens é obrigatória antes de vender o premium.
