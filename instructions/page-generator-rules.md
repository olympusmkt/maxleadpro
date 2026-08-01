# Regras e Diretrizes para o Gerador de Páginas (Template Base)

Este documento atua como um guia absoluto para a criação e adaptação de novas Landing Pages baseadas no arquivo `template-base.html`. Toda vez que um novo cliente for processado, estas regras devem ser rigorosamente seguidas.

## 1. Mapeamento de Nicho e Palavras-chave
Antes de alterar o HTML, defina o nicho do novo cliente (Ex: Advocacia, Odontologia, Empreiteira, etc).
- **Ação Obrigatória**: Faça uma varredura (Search & Replace) pelas palavras originais do template (Estética, Suplementação, Paciente, Pele, Corpo, Dra. Andyara, Clínica, Farmacêutica) e garanta que sejam substituídas pelos termos adequados ao novo nicho (ex: Direito, Patrimônio, Cliente, Processo, Escritório, Advogado).
- **Atenção aos Detalhes**: Revise tags `<meta>`, `og:title`, `og:description`, `keywords`, e caminhos de imagens. Nenhuma referência ao template anterior deve sobrar.

## 2. Adaptação do Design System (Cores)
O design deve refletir a psicologia do nicho do cliente. Ajuste as variáveis CSS no `:root`:
- **Advocacia/Consultoria**: Azul Marinho/Escuro (`#1a365d`), Dourado (`#c5a059`), Cinza Chumbo.
- **Odontologia/Saúde**: Azul Claro/Ciano, Branco Puro, Tons sutis de Verde.
- **Construção/Engenharia**: Amarelo/Laranja, Preto, Cinza Metálico.
**Regra**: Altere `--premium-primary`, `--rosa-quartzo`, `--premium-gold-mid` e `--premium-accent` no CSS do `index.html` gerado para transformar completamente a estética da página.

## 3. Substituição Funcional de Blocos
O `template-base.html` possui blocos semânticos que NÃO DEVEM ser removidos, mas sim REESCRITOS:
- **Hero Section**: Mude o subtítulo e a copy de introdução para focar no "Problema > Solução" que o cliente do nosso Lead procura. (ex: De "cuidado que valoriza sua beleza" para "Atuação séria que garante seus direitos").
- **Marquee (Letreiro Rolante)**: Substitua as frases por 6 a 8 palavras-chave curtas dos serviços oferecidos.
- **Serviços (Services Grid)**: Adapte a quantidade de cards para corresponder à quantidade de serviços que o cliente oferece. Se o cliente tiver poucos serviços informados, pesquise serviços correlatos ao nicho dele para preencher a grid mantendo a beleza do template.
- **Bento Grid (Diferenciais)**: Transforme os diferenciais técnicos originais em diferenciais competitivos do negócio do cliente (ex: Atendimento Online, Sigilo, Rapidez, Segurança).

## 4. Complementação de Prova Social e Engajamento
Se a página do cliente extraído não tiver depoimentos ou dúvidas frequentes, **crie** com base no contexto dele:
- **Testimonials (Depoimentos)**: Escreva de 3 a 5 depoimentos fictícios (ou adapte reais) simulando clientes extremamente satisfeitos com os serviços principais oferecidos pelo nicho.
- **FAQ (Dúvidas Frequentes)**: Identifique as 3 principais objeções ou dúvidas de quem contrata aquele serviço (ex: "Quais documentos preciso?", "O processo é demorado?") e escreva as respostas de forma a quebrar objeções.

## 5. Revisão Pós-Geração
- Substitua URLs do WhatsApp pelo número correto captado do cliente.
- Troque os endereços no rodapé e no iframe de mapa (se existir).
- Verifique se a legibilidade dos textos claros em fundos escuros continua acessível após a troca de cores.
- **Importante**: Na seção `Diferenciais do Atendimento` (frequentemente com ícones de wifi ou climatização), certifique-se de substituir pelo contexto corporativo (ex: "Equipe Especializada", "Foco em Resultados").
- **Seção de Estatísticas (Stats)**: Revisão atenta para siglas de conselhos regionais (ex: CRF, CRM, CRO) trocando-os adequadamente para o novo conselho de classe (ex: OAB, CREA, etc). Jamais deixe um registro incompatível com o nicho (como "CRF" para advogados).
- **Tags de Meta & OpenGraph**: O `og:image` e `twitter:image` devem utilizar a imagem do cliente (logo ou ícone) para que a prévia do WhatsApp/Redes Sociais mostre a identidade correta.
- **Textos Flutuantes/CSS**: Revise o pseudo-elemento `.cta-box::before` no CSS para alterar o grande texto de fundo (ex: "DRA. ANDYARA") pelo Nome do Cliente ou Iniciais (ex: "AILTON ÁLVARO").

## 6. Tratamento de Imagens e Assets Faltantes
Caso o diretório `extracoes/{cliente}/fotos/` não possua os assets necessários capturados da página original do cliente, é obrigatório o uso de imagens de banco de imagens (stock photos) ou placeholders que respeitem rigorosamente os seguintes perfis:

- **Logo Principal (Header, Footer e Meta Tags):**
  - **Uso:** `<header>`, `<footer>`, `og:image`, `twitter:image`.
  - **Ação:** O atributo `src` deve apontar para o caminho local: `fotos/logo-cliente.png`. **É obrigatório** configurar a tag `<img>` com o atributo `onerror` para exibir um placeholder temporário que mostre as dimensões desejadas, por exemplo: `onerror="this.onerror=null; this.src='https://placehold.co/400x150?text=Logo+do+Cliente+(400x150)';"` e adicionar o comentário HTML informando o tamanho: `<!-- [IMAGEM PADRÃO - TAMANHO: 400x150] Salve a logo... -->`. Dessa forma, o layout não quebra e você saberá exatamente qual formato procurar antes de jogar a foto na pasta.

- **Imagem de Destaque / Profissional (Hero, Quem Somos, e Áreas de Atuação):**
  - **Uso:**
    1. `section.hero` (Banner inicial, que transmite a primeira impressão).
    2. `section#sobre` (Bloco Quem Somos/Features da clínica/escritório).
    3. `section#areas-atuacao` (Imagem que ilustra os serviços/prática).
  - **Perfil:** Imagens verticais ou quadradas, de alta qualidade.
  - **Ação:** O atributo `src` deve apontar para o caminho local: `fotos/foto-principal.jpg`. **É obrigatório** configurar a tag com um fallback de erro demonstrando as dimensões exatas: `onerror="this.onerror=null; this.src='https://placehold.co/800x1200?text=Foto+Principal+(800x1200)';"` e colocar o comentário HTML `<!-- [IMAGEM PADRÃO - TAMANHO: 800x1200] ... -->`. Assim que o arquivo for salvo, a imagem local prevalecerá sobre o placeholder automaticamente.
