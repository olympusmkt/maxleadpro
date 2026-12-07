# Skill Fragmentada: HTML (Estrutura LF Resolve)

**Quando usar:** Na criação ou alteração da estrutura de `index.html`.

**Padrões do Projeto:**
- **Semântica:** HTML5 puro. Tags `<section>`, `<header>`, `<footer>`, `<nav>`.
- **Layout de Seção:** Toda seção usa a estrutura padrão:
  ```html
  <section class="NOME_DA_SECAO" id="ID_DA_SECAO">
      <div class="container">
          <!-- Conteúdo -->
      </div>
  </section>
  ```
- **Classes Core:**
  - `container`: Limita a largura do conteúdo (`max-width: 1240px`).
  - `reveal`: Classe mandatória para elementos que devem animar ao scroll via JS.
  - `btn`, `btn-primary`, `btn-outline`: Botões padronizados.
- **Cabeçalho de Seção Padrão:**
  ```html
  <div class="section-header reveal">
      <span class="hero-tag">Tag / Label</span>
      <h2>Título Principal <span>Destaque</span></h2>
      <p>Subtítulo descritivo.</p>
  </div>
  ```
- **Interatividade Base:** Botões que abrem o modal devem usar `onclick="openOrderModal('Assunto')"` (ex: `<button type="button" class="btn btn-primary" onclick="openOrderModal('Diagnóstico')">`).

**Regras Críticas:**
- Nunca adicione frameworks externos.
- Mantenha IDs únicos e referenciáveis pelos scripts (ex: `orderModal`, `orderForm`, `menuToggle`).
- Preserve a ordem de inclusão de scripts e CSS no `<head>` e no final do `<body>`.