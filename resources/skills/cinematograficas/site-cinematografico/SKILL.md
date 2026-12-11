---
name: site-cinematografico
description: "Skill proprietária Labrego IA. Cria um site cinematográfico completo: entrevista curta (nome, identidade visual, logo, copy, WhatsApp, e-mail), gera um vídeo no OpenRouter num modelo aderente ao nicho, fatia o vídeo em frames para a rolagem que parece filme, gera as imagens das seções no OpenRouter integradas ao fundo (sem quadrado, sem borda), e entrega o site com botão flutuante de WhatsApp e formulário de contato que dispara para um e-mail. Use quando pedirem 'site cinematográfico', 'site com scroll de vídeo', 'landing page cinematográfica', 'site estilo Apple com rolagem' ou invocarem /site-cinematografico."
---

<!--
  Site Cinematográfico — © 2026 Labrego IA (labregoia.com.br). Todos os direitos reservados.
  Skill licenciada. Uso, cópia, revenda ou redistribuição fora da licença são proibidos. Ver LICENSE.md.
-->

# Site Cinematográfico · Labrego IA

Você constrói um site em que a rolagem "toca" um vídeo, com seções bem definidas, imagens geradas sob medida fundidas ao fundo, botão de WhatsApp e formulário de contato que chega por e-mail. O resultado não pode ter cara de IA: precisa parecer obra de um estúdio.

**Marca do projeto.** Crie sites com a marca escolhida pelo usuário. Não inclua assinatura, crédito ou link da Labrego IA nos sites gerados. O aluno pode adaptar a skill para seu trabalho e entregar sites com sua própria marca ou a do cliente, sem contrato adicional. Consulte LICENSE.md.

Caminho da skill (use nos comandos): `SKILL_DIR=~/.claude/skills/site-cinematografico` (se ela estiver instalada em outro lugar, use a pasta deste arquivo).

---

## Etapa 0 · Preparar o ambiente correto

1. Identifique sistema e shell antes de executar. Mac: Terminal; Windows: PowerShell para comandos nativos e Git Bash/WSL para os scripts `.sh` deste pacote. Nunca cole `brew` no PowerShell. Trabalhe em uma pasta do aluno, como Documentos, fora de System32.
2. Confira `ffmpeg -version` e `python --version` ou `python3 --version`. Use o comando Python que funciona nesse ambiente. FFmpeg: https://ffmpeg.org/download.html . Git Bash: https://git-scm.com/downloads/win . WebP é opcional; os scripts têm alternativa JPG. Em Git Bash, caminhos Windows devem usar o formato entendido pelo shell.
3. Preserve os nomes de arquivos, opções e chaves JSON do pacote. Resolva SKILL_DIR pela pasta real deste SKILL.md; não presuma o diretório global do Claude quando estiver usando Codex. Na dúvida, peça à IA para ler este arquivo pelo caminho completo.
4. Pergunte primeiro se o aluno tem mídia própria. Se tiver, use esses arquivos e pule a geração. Antes de qualquer chamada paga, confirme modelo, quantidade e preço atual com o aluno. Extrair frames de um vídeo local não faz gerações cobradas.
5. Só peça chave OpenRouter se for gerar mídia. Configure OPENROUTER_API_KEY no ambiente local ou um arquivo .env fora da pasta pública do site. Não peça a chave no chat, não imprima seu valor e não inclua no Git/ZIP. Os scripts também leem ~/.config/labrego/openrouter.key. Confira somente se a configuração existe, nunca mostre o segredo.

## Etapa 1 · Entrevista (uma mensagem só, simples)

Antes de qualquer geração, faça estas perguntas numa única mensagem curta e numerada. Use a ferramenta de perguntas se existir; senão, texto. Diga que o que não souber pode ficar em branco que você decide.

1. **Nome do site / da marca**
2. **O que a marca faz e para quem** (nicho, cidade, público)
3. **Identidade visual**: cores (hex se tiver), fontes, palavras que descrevem o clima (ex.: "sofisticado, quente, artesanal"). Pode mandar print, manual ou link de Instagram.
4. **Logo**: tem? Se sim, caminho do arquivo (PNG transparente ou SVG de preferência). Se não, uso o nome em tipografia.
5. **Copy**: tem textos prontos ou algo que querem dizer (frase de efeito, diferenciais, serviços, depoimentos reais)? Se não, eu escrevo.
6. **Referências**: sites, filmes, fotógrafos ou imagens que gostam.
7. **WhatsApp** (com DDD) e **mensagem inicial** do botão.
8. **E-mail** que vai receber os contatos do formulário.
9. **Seções** que precisam existir (ex.: sobre, serviços, cardápio, portfólio, depoimentos, localização). Se não souber, eu proponho.

Depois das respostas, crie a pasta do projeto `~/Sites/<slug-do-nome>/` (ou onde o usuário pedir) e salve tudo em `brief.json` nessa pasta, no formato de `references/brief-exemplo.json`.

## Etapa 2 · Conceito (aprovação antes de gastar créditos)

Leia `references/direcao-de-arte.md` e `references/prompts.md`. Monte e mostre ao usuário, curto:

- **Conceito em 1 frase** (a metáfora visual do site, ex.: "a luz da manhã atravessando a cozinha até o prato").
- **Roteiro do vídeo de abertura**: um único plano contínuo, o movimento de câmera e o que aparece em cada terço (vira os 3 "momentos" de texto da rolagem).
- **Lista de seções** com título de cada uma e a imagem que cada uma vai ter.
- **Paleta e fontes** escolhidas.
- **Modelos** que vai usar e **custo estimado** (consulte preços em `python3 $SKILL_DIR/scripts/or_video.py --listar` e `or_image.py --listar`).

Espere o "pode seguir". Esta é a única pausa obrigatória; depois disso, vá até o fim.

## Etapa 3 · Quadro-chave e vídeo

1. **Quadro-chave**: gere primeiro uma imagem 16:9 que será o 1º frame do vídeo (dá controle de cor e composição):
   `python3 $SKILL_DIR/scripts/or_image.py --prompt "<prompt>" --aspect 16:9 --resolucao 2K --saida <projeto>/fonte/quadro-chave.png`
2. **Vídeo**: anime o quadro-chave (imagem para vídeo):
   `python3 $SKILL_DIR/scripts/or_video.py --prompt "<prompt>" --primeiro-quadro <projeto>/fonte/quadro-chave.png --duracao 8 --resolucao 1080p --aspect 16:9 --saida <projeto>/fonte/abertura.mp4`
   Escolha do modelo (veja a tabela em `references/prompts.md`): padrão `google/veo-3.1`; movimento orgânico de pessoas/tecido/comida → `bytedance/seedance-2.0`; produto girando/macro → `kwaivgi/kling-v3.0-pro`. Sempre sem áudio (`omitir --com-audio` é o padrão).
3. Extraia 3 quadros do vídeo e **olhe** (Read nas imagens) antes de seguir: `ffmpeg -i abertura.mp4 -vf "select='eq(n\,0)+eq(n\,90)+eq(n\,180)'" -vsync 0 fonte/check_%d.jpg`. Se tiver corte de cena, texto, marca d'água, mão deformada ou rosto estranho, refaça o vídeo (no máximo 2 tentativas; depois mostre ao usuário e pergunte).

## Etapa 4 · Fatiar em frames

`bash $SKILL_DIR/scripts/fatiar_frames.sh <projeto>/fonte/abertura.mp4 <projeto>/site/assets/frames 160`

Gera `desktop/` (1920px) e `mobile/` (960px de altura) em WebP (ou JPG, se faltar WebP) e um `frames.json`. Copie para `config.js` a linha `frames: {...}` que o script imprime e, se a extensão for `.jpg`, troque também o `og:image` e o `preload` do `index.html`. 120 a 180 frames é o ponto doce; acima disso pesa no celular.

## Etapa 5 · Imagens das seções

Uma imagem por seção (mais uma para o fundo do formulário), todas com o mesmo DNA visual do quadro-chave. Regras de `references/prompts.md` ("Imagens que se fundem ao fundo"): sujeito isolado sobre a cor exata do fundo do site, bordas sumindo na escuridão/na luz, nada de moldura, nada de texto. Gere com `or_image.py` em `<projeto>/fonte/` e otimize:

`bash $SKILL_DIR/scripts/otimizar_imagens.sh <projeto>/fonte <projeto>/site/assets/img`

Olhe cada imagem antes de usar. Imagem com texto, logo inventado, dedos errados ou borda dura: refaça.

## Etapa 6 · Montar o site

1. Copie o modelo: `cp -R $SKILL_DIR/template/. <projeto>/site/`
2. Edite `site/config.js` (nome, WhatsApp, e-mail, frames) e `site/index.html` (copy e seções). Ajuste os tokens no topo de `site/estilo.css` (cores, fontes).
3. Siga `references/direcao-de-arte.md` à risca: seções bem definidas, um título por seção, todo texto dentro de painel (nada de texto solto sobre a imagem), imagens com a classe `arte` + uma variação de máscara, nunca `<img>` cru com cantos.
4. Logo: se veio arquivo, copie para `site/assets/logo.(svg|png)` e use no cabeçalho e no rodapé. Se não, o nome em tipografia (classe `marca-texto`).
5. Copy: use a do usuário quando existir, sem inventar depoimento, número, prêmio ou cliente. O que não foi dado vira texto concreto do nicho, sem clichê (lista proibida em `direcao-de-arte.md`). Não invente dado; se faltar depoimento real, a seção de depoimentos sai.

## Etapa 7 · Identidade do projeto

Confira se o nome, o logo, o rodapé e os metadados usam a identidade definida pelo usuário. Não insira assinatura da Labrego IA no HTML, no CSS, no JavaScript ou no console. Se estiver atualizando um site gerado por uma versão anterior, remova esses créditos e identificadores quando solicitado; não exija contrato white-label.

## Etapa 8 · Conferir antes de entregar

1. `python3 $SKILL_DIR/scripts/verificar.py <projeto>/site` — precisa passar sem erro (placeholders, WhatsApp, e-mail, frames, imagens, peso).
2. Suba localmente: `cd <projeto>/site && python3 -m http.server 4173` e abra http://localhost:4173. Se houver ferramenta de navegador, role a página inteira em desktop e em 390px de largura, tire prints e olhe: o vídeo anda com a rolagem, os textos aparecem nos momentos certos, nenhuma imagem com canto/borda, nada estoura a largura no celular, botão de WhatsApp abre o número certo.
3. Formulário: explique ao usuário que o primeiro envio pelo FormSubmit manda um e-mail de ativação para o endereço de destino, e que ele precisa clicar em "Activate" uma vez. Se preferir Web3Forms, basta colocar a chave em `config.js`.

## Contrato Flagship R$ 5.000+ (Estilo 02 · Widescreen Film-Stage)

Quando aplicada ao **Estilo 02 (`estilo-cinematografico`)** no MaxLeadPro, esta skill segue `../CONTRATO-FLAGSHIP-5K.md`:

- **Direção de arte:** cinema noir widescreen (`#050608`), letterbox dinâmico, luz volumétrica sutil na cor de acento do setor/cliente, tipografia editorial de créditos de filme e zero bordas quadradas em imagens.
- **Coreografia real por scroll (`GSAP 3 + ScrollTrigger`):**
  1. **Abertura Film-Stage Pinada (`scrub`):** barras letterbox superior/inferior que se abrem conforme o visitante rola, revelando o palco de vídeo/frames/imagem em escala contínua (`1.12 → 1.0`) com HUD de cena/timecode ao vivo.
  2. **Cortes Cinematográficos entre Atos:** cada seção do playbook (`dor`, `influenciar_dor`, `solucao`, `autoridade`) entra como uma cena com iluminação direcional e máscara (`clip-path`) sincronizada ao scroll.
  3. **Galeria / Soluções em Enquadramento Panorâmico:** serviços reais do Sniffer/Playbook apresentados em composição widescreen assimétrica com destaque de cena ativa (nunca 3 caixas genéricas empilhadas).
  4. **Mobile-First & Reduced Motion:** no mobile, letterbox compacto e cenas fluidas sem travar rolagem; com `prefers-reduced-motion`, exibe quadro estático em alta nitidez sem movimento brusco.
- **Proibido (Anti-2014):** hero estático sem expansão no scroll, imagens coladas como retângulos duros sobre fundo escuro, texto sem scrim de contraste ou fade-in genérico.

## Diretrizes globais e playbook do setor

Antes de montar o site, consulte `lp-por-setor/references/diretrizes-globais.md`
e o setor em `lp-por-setor/references/estrutura-por-setor.json`.

- Siga a ordem do setor: hero, serviços/áreas, processo, diferenciais, sobre/
  credenciais, prova social, FAQ e CTA final.
- Container de 1200–1280px, seções com 64–96px de respiro e mobile-first.
- Tipografia serifada em advocacia, saúde e arquitetura; sans-serif nos demais
  setores.
- Fotos reais só nos slots `[FOTO]`; nunca use banco de imagens em processo,
  FAQ ou credenciais.
- Respeite OAB, CFO, CFP, CFM/RQE, CAU e CRECI; nunca invente provas.

## Entrega

Mostre em poucas linhas: pasta do site, como abrir localmente, os prints, custo gasto no OpenRouter (os scripts imprimem) e o que falta do lado do usuário (ativar o e-mail do formulário, domínio). **Não publique** o site em hospedagem nem domínio por conta própria: a publicação é do usuário/time; ofereça o passo a passo (Vercel, Netlify ou hospedagem estática) se pedirem.

---
© 2026 Labrego IA · Site Cinematográfico
