# Skill Fragmentada: JS (Interatividade e Lógica LF Resolve)

**Quando usar:** Quando mexer em animações de interface, interações do DOM, fetch API e controle de modais (`lf-resolve.js`).

**Padrões do Projeto:**
- **Vanilla JS puro**, sem jQuery ou React.
- **Scroll Reveal:** Toda a lógica de fade-in ao scroll utiliza o `IntersectionObserver` nas classes `.reveal` (já implementado, não quebre essa estrutura).
- **Controle de Modal (`openOrderModal`, `closeOrderModal`):**
  ```javascript
  function openOrderModal(edition) {
      // Configura select e exibe o DOM element
  }
  ```
- **Fetch API (Envio de Formulário):**
  - O form de captação (Modal) chama o evento `onsubmit="submitConsultation(event)"`.
  - Essa função deve realizar um `fetch` para `./save_lead.php` via método POST, enviando o `FormData`.
  - Tratamento de sucesso deve ocultar o form e exibir a mensagem de sucesso com o link direto do WhatsApp (ex: `<div id="orderSuccess">`).

**Regras Críticas:**
- O projeto usa manipulação direta de estilos inline e classes (ex: `element.classList.add('active')`).
- Sempre previna comportamento padrão em forms: `e.preventDefault()`.
- O Objeto `window.LF_RESOLVE_ASSETS` no HTML alimenta lógicas de imagem no JS (ex: 3D Stage image swapping). Preservar e reutilizar as chaves já definidas.