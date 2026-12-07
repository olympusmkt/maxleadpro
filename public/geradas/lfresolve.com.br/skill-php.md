# Skill Fragmentada: PHP (Backend LF Resolve)

**Quando usar:** Quando for mexer no arquivo `save_lead.php` ou lógica de banco de dados/integração.

**Padrões do Projeto:**
- O servidor roda PHP puro (Vanilla PHP). 
- **Banco de Dados (MySQL via PDO):**
  - Conexão gerada através da classe `PDO`.
  - Controle de exceções obrigatório (`try-catch` com `PDOException`).
- **Endpoint `save_lead.php`:**
  - Recebe dados via `POST` (ex: `name`, `phone`, `edition`, `origin`).
  - Prepara `SQL INSERT` e executa binds estruturados (`bindParam`).
  - Retorno OBRIGATÓRIO em formato JSON (ex: `echo json_encode(['status' => 'success']);`).
- **Sanitização Básica:**
  - Sempre utilize os prepared statements (`$stmt->prepare()`) para evitar SQL Injection.

**Regras Críticas:**
- Nunca adicione frameworks como Laravel ou Symfony.
- Certifique-se de configurar o header `Content-Type: application/json` antes de qualquer output.
- Omitir erros sensíveis do output final (JSON); logar internamente se necessário. Não quebre a estrutura do JSON pois o `lf-resolve.js` depende da leitura de `res.json()`.