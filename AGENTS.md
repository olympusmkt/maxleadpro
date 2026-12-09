# MaxLeadPro — instruções do agente

## Segurança de secrets (prioridade máxima)

Estas regras valem para qualquer tarefa neste repositório.

### Onde secrets podem ficar

- **Local:** `.env` (nunca versionado).
- **Servidor:** `/home/deployer/projects/maxleadpro/.env` (nunca versionado).
- **Vercel/deploy externo:** variáveis de ambiente do painel do provedor.
- **Chaves configuradas pelo admin:** `storage/app/ai/settings.json` (ignorado).
- **Exemplo versionável:** `.env.example`, apenas com placeholders
  (`your_key_here`, vazio ou valor fictício).

### O que nunca fazer

- Nunca imprimir, colar no chat, documentar ou commitar o valor de uma chave.
- Nunca colocar chave em Blade, HTML, JS, CSS, `public/`, `resources/`,
  `NEXT_PUBLIC_*`, `VITE_*` ou qualquer arquivo servido ao navegador.
- Nunca usar `env('...')` fora de `config/`. Use `config('services...')`.
- Nunca criar scripts de teste/verificação na raiz do projeto. Use
  `storage/app/tmp/` ou o diretório temporário do sistema e **apague** o script
  na mesma tarefa. Se precisar manter, use apenas placeholders e nunca um secret.
- Nunca rodar `git add -A`, `git add .` ou `git commit -a` sem revisar
  `git status` e `git diff` arquivo por arquivo.
- Nunca fazer `git push` sem autorização explícita do operador.

### Google Maps

- A chave fica **somente** em `GOOGLE_MAPS_API_KEY` no `.env` (local/servidor).
- O backend lê via `config('services.google.maps_key')`.
- Todas as chamadas ao Google Maps/Places são server-side. O front-end não
  recebe, injeta ou referencia a chave.
- Placeholder permitido: `GOOGLE_MAPS_API_KEY=your_key_here`.

### Checklist antes de concluir qualquer tarefa

1. `git status --porcelain` — revise cada arquivo modificado/novo.
2. `git diff` — confirme que não há chave, token, senha ou URL privada.
3. Varra o repositório por padrões de secret (sem imprimir o valor):
   - `AIza[0-9A-Za-z_-]{20,}` (Google)
   - `sk-or-v1-`, `sk-` (OpenAI/OpenRouter/DeepSeek)
   - `ghp_`, `github_pat_` (GitHub)
   - `AKIA[0-9A-Z]{16}` (AWS)
   - `-----BEGIN .*PRIVATE KEY-----`
4. Confirme que `.env`, `.env-vercel`, `storage/app/ai` e scripts temporários
   estão ignorados ou foram apagados.
5. Se um secret foi exposto: **rotacione imediatamente**, remova o arquivo e
   avalie a limpeza do histórico (`git filter-repo`/BFG) com autorização.

### Regra de ouro

Se estiver em dúvida se algo é secreto, **não escreva no arquivo, não commite e
não mostre no chat**. Pergunte ao operador e use um placeholder.
