# Como Corrigir as Variáveis de Ambiente na Vercel (Manual)

Quando você importa o arquivo `.env` inteiro de uma vez, a Vercel às vezes se perde com aspas, espaços invisíveis ou variáveis comentadas (com `#`), causando o Erro 500 no Laravel.

A forma mais segura de garantir que o banco de dados e a chave de segurança funcionem é revisar manualmente as variáveis principais.

---

### Passo 1: Acessando o Painel Correto
1. Abra o site da [Vercel](https://vercel.com/) e entre no seu painel.
2. Clique no projeto **`maxleadpro`**.
3. No menu superior, clique na aba **Settings** (Configurações).
4. No menu lateral esquerdo, clique em **Environment Variables** (Variáveis de Ambiente).

---

### Passo 2: Limpando a Bagunça (Opcional, mas Recomendado)
Se você importou o arquivo `.env` e a lista lá embaixo está gigantesca e cheia de coisas como `# CACHE_PREFIX=`, é melhor apagar as variáveis de banco de dados atuais para recadastrá-las limpas.
- Role a página para baixo até ver a lista de variáveis cadastradas.
- Clique nos três pontinhos (`...`) ao lado de cada variável que comece com `DB_` e escolha **Delete**.
- Faça o mesmo com a variável `APP_KEY` (se existir).

---

### Passo 3: Cadastrando as 7 Variáveis de Ouro
Role a página de volta para o topo. Você verá caixinhas para adicionar novas variáveis. 
Adicione **uma por uma** exatamente como está abaixo. Não coloque aspas em NENHUM valor.

| Key (Nome da Variável) | Value (Valor a ser colado) |
| :--- | :--- |
| **`APP_KEY`** | `base64:khviD1IPXEFKjLAb/wWXaUmEffKKlUWuORBoQLPVyMs=` |
| **`DB_CONNECTION`** | `pgsql` |
| **`DB_HOST`** | `db.ravxpiewhiftqouoerpc.supabase.co` |
| **`DB_PORT`** | `5432` |
| **`DB_DATABASE`** | `postgres` |
| **`DB_USERNAME`** | `postgres` |
| **`DB_PASSWORD`** | `MaxLeadTop1$@` |

*Como fazer:* 
1. Cole o nome em "Key".
2. Cole o valor em "Value".
3. Clique no botão preto **Save**.
4. Repita para as 7 variáveis acima.

---

### Passo 4: O Toque Final (Redeploy)
A Vercel **não** aplica as novas variáveis no site que já está no ar. Você precisa forçar um reinício do servidor.

1. No menu superior da Vercel, clique na aba **Deployments**.
2. Clique nos três pontinhos (`...`) ao lado do deployment mais recente (que deve estar no topo).
3. Selecione **Redeploy**.
4. Desmarque a opção *Use existing Build Cache* (se aparecer) e clique em **Redeploy**.

Aguarde o processo carregar (cerca de 1 minuto) e tente acessar o seu site `maxleadpro.vercel.app` novamente!
