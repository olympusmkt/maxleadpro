# Expansão MaxLeadPro - Plano de Etapas

Este arquivo define todas as etapas necessárias para implementarmos as novas funcionalidades. **Leia com atenção** e, se estiver de acordo, me dê a aprovação para iniciarmos apenas a Fase 1.

---

## Fase 1: Autenticação, Operadores e Unicidade de Leads
**Objetivo:** Transformar a aplicação em um sistema multi-operador seguro e evitar duplicações globais.

1. **[CONCLUÍDO]** Instalar e configurar o pacote oficial `Laravel Breeze` para criar o sistema de Login.
2. **[CONCLUÍDO]** Adaptar o layout padrão de Login/Cadastro para o design premium escuro (Glassmorphism) já utilizado no projeto.
3. **[CONCLUÍDO]** Adicionar o middleware `auth` em todas as rotas de administração (`/admin/*`), bloqueando acessos anônimos.
4. **[CONCLUÍDO]** Alterar a tabela `leads` no banco de dados para incluir a coluna `operator_id` (vinculando quem extraiu), mantendo o `place_id` como chave única.
5. **[CONCLUÍDO]** Ajustar a lógica de extração na API do Google Maps para capturar graciosamente o erro de duplicação: se o lead já existir na plataforma, ele será ignorado da criação principal, mas será salvo em um registro de auditoria (ex: tabela `lead_audits` ou vínculos de extração).
6. **[CONCLUÍDO] (Extra)** Criar módulo de "Gerenciamento de Operadores" com sistema de *roles* (`admin` e `operator`) permitindo que administradores gerenciem o ecossistema interno diretamente pelo painel.

---

## Fase 2: Sessão de Extração e Histórico Filtrado
**Objetivo:** Permitir que o operador visualize apenas os leads recém-extraídos após uma busca, facilitando o gerenciamento do volume gerado.

1. **[CONCLUÍDO]** Criar uma nova tabela `search_sessions` ou adicionar uma coluna `session_id` aos leads.
2. **[CONCLUÍDO]** Ao realizar a busca e salvar os leads, vincular todos eles a um ID único de sessão.
3. **[CONCLUÍDO]** Ao finalizar a extração, o sistema redirecionará automaticamente para uma tela de `Leads` filtrada apenas com os resultados daquela sessão específica.
4. **[CONCLUÍDO]** Refatorar a aba de "Histórico" (ou criar uma nova) para listar todas as Sessões/Buscas já feitas. Ao clicar em uma sessão do histórico, a tabela carregará apenas os leads pertencentes àquela pesquisa.

---

## Fase 3: Auto-Scroll Inteligente no Kanban
**Objetivo:** Melhorar a ergonomia e experiência do usuário no painel de prospecção.

1. Refatorar o script nativo de Drag and Drop (Arrastar e Soltar) presente em `prospecting.blade.php`.
2. Implementar um verificador contínuo da posição do cursor. Se o operador estiver segurando um lead e encostar o mouse nas bordas laterais direita ou esquerda da tela, o painel do Kanban começará a rolar suavemente na direção do cursor.
3. Garantir que a modal de confirmação ("Deseja mudar o status?") permaneça intacta ao soltar o lead na nova coluna.

---

## Fase 4: Configurações e Preferências do Operador
**Objetivo:** Acelerar e dinamizar o preenchimento do formulário de buscas.

1. Adicionar os campos de preferências à tabela `users`: `default_ddd`, `default_uf`, `default_niche`, e `default_quantity`.
2. Criar uma página de "Configurações" (`/admin/settings`) acessível no menu lateral.
3. Conectar a tela de "Extrator Maps" com essas configurações. Ao abrir a extração, os parâmetros já virão pré-selecionados de acordo com a preferência salva pelo operador.

---

## Fase 5: Módulo Financeiro e Preparação Voidpay
**Objetivo:** Gestão de contratos PDF/imagens e base de dados para checkout dinâmico.

1. **Uploads:** Adicionar coluna de anexo no BD financeiro. Como o sistema está na Vercel (arquivos somem ao reiniciar), precisamos configurar o upload para os **Buckets do Supabase Storage**. *(Nota: Precisarei que você crie um Bucket público/privado lá e me passe o nome para eu ligar a API).*
2. Criar botão na tela financeira para permitir o envio do arquivo e um botão/link para visualizar o contrato baixado.
3. **Voidpay:** Criar/adaptar tabelas no banco de dados para suportar a seleção de "Produtos" e "Preços" dinâmicos por Lead, deixando a infraestrutura pronta para a geração de links de checkout automático na próxima etapa do projeto.

---

**Aguardando sua aprovação:** Se o escopo acima estiver perfeitamente alinhado com sua visão, me dê o "Ok" para começarmos exclusivamente pela **Fase 1**. Se quiser ajustar alguma etapa, basta me dizer!
