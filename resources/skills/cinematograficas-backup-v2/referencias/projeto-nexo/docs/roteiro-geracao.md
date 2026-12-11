# Direção do filme NEXO

O filme final e a referência já estão em source/. Os prompts abaixo documentam a direção visual. Não é necessário gerar mídia para rodar o projeto. Para extrair frames do vídeo incluído, use npm run frames:extract. Para nova geração, consulte os custos do modelo antes de cada chamada; resultados variam e podem exigir revisão.

## Prompt base (anexar a todas as tomadas)

> Hyper-realistic premium automotive commercial, modern dark graphite semi-truck tractor with matching box trailer, no logos, no text, no brand marks, consistent vehicle design, cinematic anamorphic look, shallow depth of field, physically accurate reflections, slow smooth camera motion, no cuts, 16:9.

## Tomadas

| # | Frames | Prompt específico |
|---|---|---|
| 1 | 000–059 | Dawn inside a gigantic modern distribution center. Camera starts extremely close to the truck's headlight, chrome and cab details catching cool industrial lights and warm sunrise through open dock doors, then slowly dollies back to reveal the full truck parked. Truck stays still. |
| 2 | 060–119 | The same truck begins to roll slowly out of the distribution center. Camera tracks alongside its flank in a smooth lateral move; industrial interior gives way to an open modern road at early morning. |
| 3 | 120–179 | The truck cruises a wide highway surrounded by mountains and natural landscape. Low front three-quarter angle emphasizing scale; warm sun glints across the graphite bodywork; background moves smoothly. |
| 4 | 180–239 | Camera slowly pushes in toward the cab while the truck drives; clean composition with negative space on the right for UI overlays. Daylight. No screens, no graphics. |
| 5 | 240–299 | Camera rises gradually into an aerial drone perspective; the truck travels a large highway toward a modern logistics hub; reveal infrastructure scale and road network. |
| 6 | 300–359 | The truck arrives and enters a large distribution center; camera settles into a wide cinematic hero framing, truck centered in the lower-middle, generous empty space above and below for title and buttons. Motion eases to a stop. |

Negativo (se o modelo aceitar): `text, letters, logo, watermark, subtitles, UI, people faces close-up, cuts, camera shake, morphing vehicle, changing truck color`.

## Checagem antes de extrair

- O caminhão mantém cor, rodas, cabine e proporções em todas as cenas.
- Nenhum texto/logo nos frames.
- Movimento lento: entre dois frames consecutivos não pode haver salto (o scroll expõe qualquer corte).
- Cena 6 termina com espaço livre para o título e os botões.
