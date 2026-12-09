<!-- Site Cinematográfico · © 2026 Labrego IA · LBG-SC-2026-v1 -->
# Direção de arte: o site não pode ter cara de IA

## O que denuncia "feito por IA" (proibido)

**Visual**
- Gradiente roxo/azul neon genérico, "blob" desfocado no fundo, brilho em tudo.
- Imagem retangular solta com canto arredondado e sombra. Toda imagem de seção usa `.arte` com máscara (`--direita`, `--esquerda` ou `--fundo`).
- Ícone de emoji, ícone genérico de biblioteca em todo card, grade de 3 cards idênticos com ícone + título + 2 linhas repetida várias vezes.
- Tudo centralizado. Alterne: texto à esquerda / arte à direita, depois o inverso, depois cheio.
- Fonte Inter/Roboto/Poppins em título. Título pede serifa ou grotesca com personalidade.
- Texto solto sobre foto. Todo texto mora num `.painel` (cartão de vidro), inclusive os momentos da abertura.
- Pilha de títulos (sobretítulo + título + subtítulo dizendo a mesma coisa). Um título por seção; o rótulo numérico `01`, `02` basta como marcador.

**Copy**
- Palavras banidas: "transforme", "revolucione", "eleve", "desbloqueie", "potencialize", "jornada", "solução completa", "inovador", "de ponta", "experiência única", "no próximo nível", "não é apenas X, é Y".
- Travessão (—) em excesso, listas de três adjetivos, pergunta retórica no título.
- Números, prêmios, clientes ou depoimentos inventados. Se o usuário não deu, não existe.
- Escreva como o dono do negócio falaria com um cliente bom: concreto, com substantivos do nicho (o nome do prato, a técnica, o bairro, o material).

## Estrutura de seções (bem definidas)

Cada seção tem: 1 rótulo numérico, 1 título (h2), 1 bloco de texto ou lista, 1 arte própria. Altura mínima de uma tela no desktop. Ordem sugerida, adapte ao nicho:

1. **Abertura cinematográfica** (vídeo na rolagem, 3 momentos de texto, CTA no último)
2. **Sobre / Manifesto** (arte à direita)
3. **O que fazemos** (arte de fundo dissolvida + cartões)
4. **Como funciona / Processo / Cardápio / Portfólio** (arte à esquerda)
5. **Prova** (só com depoimentos/números reais; se não houver, omitir)
6. **Contato** (formulário + arte suave de fundo)
7. **Rodapé** (painel com nome, cidade e ano da marca do projeto)

## Paleta e fontes

- Parta da identidade do cliente. Sem identidade, derive do conceito: 1 fundo (quase preto quente ou off-white), 1 texto, 1 acento. Nada de 5 cores.
- `--fundo` no CSS precisa ser **exatamente** a cor citada nos prompts das imagens; é isso que faz a imagem sumir no fundo.
- Tema escuro → `--mistura: lighten`. Tema claro → `--mistura: multiply`.
- Pares de fontes Google que funcionam:
  - Sofisticado/gastronomia/moda: **Fraunces** + **Inter Tight**
  - Arquitetura/tecnologia premium: **Instrument Serif** + **Geist** (ou **Manrope**)
  - Saúde/estética/bem-estar: **Cormorant Garamond** + **Figtree**
  - Esporte/automotivo/indústria: **Archivo** (expandida, 600) + **Archivo** 400
  - Infantil/afetivo: **Bricolage Grotesque** + **Nunito Sans**
- Troque o `<link>` das fontes no `index.html` e os tokens `--fonte-titulo`/`--fonte-texto`.

## Ritmo da abertura

- `--altura` da `.cine` entre 380vh e 500vh: menos é apressado, mais cansa.
- 3 momentos: (1) quem é / frase de efeito com h1, (2) o diferencial concreto, (3) convite + botão.
- Os momentos acompanham o roteiro do vídeo: o texto entra quando a imagem chega naquilo de que ele fala.

## Logo

- Com logo: SVG ou PNG transparente no topo (34px de altura) e no rodapé. Logo escura em tema escuro: aplique `filter: invert(1)` só se a marca for monocromática; senão, peça a versão clara.
- Sem logo: nome em `.marca-texto` com a fonte de título. Não invente logo com IA.

## Checklist visual (olhe os prints antes de entregar)

- [ ] Nenhuma imagem mostra canto, borda ou recorte reto.
- [ ] Nenhum texto fora de painel.
- [ ] Contraste do texto legível sobre o vídeo em todos os momentos.
- [ ] Em 390px de largura nada estoura para o lado e o botão de WhatsApp não cobre o botão de enviar.
- [ ] O vídeo anda suave nos dois sentidos de rolagem.
