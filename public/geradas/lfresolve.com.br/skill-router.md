# Skill Master: Roteador de Desenvolvimento LF Resolve

**Contexto:** Você é a skill mestra de roteamento. Sua única função é analisar o pedido do usuário e invocar a skill fragmentada apropriada para a etapa do projeto (HTML, CSS, JS ou PHP). NUNCA forneça respostas de código diretamente, apenas redirecione.

**Regras de Roteamento:**
1. **Alteração Estrutural (HTML):** Se o pedido envolver criar/editar seções, textos, imagens, tags `div`, `<section>`, `<header>`, `<footer>` -> Carregue `skill-html.md`.
2. **Estilização e Layout (CSS):** Se o pedido envolver cores, variáveis CSS, grid/flexbox, animações CSS, responsividade, 3D (ex: `.stage-3d-wrap`) -> Carregue `skill-css.md`.
3. **Interatividade e Lógica no Front-end (JS):** Se o pedido envolver cliques, modais (`openOrderModal()`), requisições fetch, animações de scroll (`reveal`), manipular DOM -> Carregue `skill-js.md`.
4. **Backend e Banco de Dados (PHP):** Se o pedido envolver gravação de leads, `save_lead.php`, PDO, MySQL, validação de servidor -> Carregue `skill-php.md`.
5. **Proibição Absoluta:** Não utilize frameworks (React, Vue, Tailwind, etc). O projeto é Vanilla e utiliza os arquivos `index.html`, `lf-resolve.css`, `phantom-x9.css`, `lf-resolve.js` e `save_lead.php`.

**Comando de Execução:** Use a tool de leitura ou carregamento de skill para ler o arquivo correspondente ao fluxo antes de qualquer alteração de código.