# Skills externas integradas

Estas skills foram baixadas de repositórios públicos e adaptadas para o
MaxLeadPro. Elas são **referência de execução**, não plugins nativos do Claude.

| Skill | Repositório | Licença | Uso no MaxLeadPro |
|---|---|---|---|
| `scroll-craft` | https://github.com/nateherkai/scroll-craft | MIT | Rolagem imersiva, hero em camadas, gramática de página e verificação visual |
| `motionsites-web-builder` | https://github.com/Motionsites-AI/claude-skill | MIT nas instruções/referências; exemplos e mídia © MotionSites | Hero/landing cinematográfica, mídia de fundo, receitas visuais e screenshot |
| `cinematic-scrub-landing` | https://github.com/hoodini/ai-agents-skills | MIT | Vídeo de hero com mouse-scrub, keyframes e narrativa em 5 beats |

## Regra de precedência

1. **Playbook do setor** (`lp-por-setor`) — estrutura, seções, tipografia, CTAs,
   slots `[FOTO]` e compliance.
2. **Regras globais do MaxLeadPro** (`diretrizes-globais.md`) — container,
   espaçamento, mídia, mobile-first e provas reais.
3. **Skill externa** — técnica visual, movimento, referência de composição e
   verificação. Nunca sobrepõe os itens 1 e 2.

## Cuidados

- A saída do MaxLeadPro é Blade/HTML/CSS/JS do projeto, não um projeto
  React/Next/Vite novo, salvo pedido explícito do operador.
- Não instale dependências, não execute scripts de terceiros e não faça chamadas
  pagas sem autorização.
- `cinematic-scrub-landing` é experimental. Use apenas em nichos visuais e com
  autorização; não é o padrão para advocacia, saúde, psicologia ou contabilidade.
- As imagens de exemplo dos repositórios foram omitidas para não redistribuir
  pacotes visuais. `motionsites-web-builder/media/MEDIA.md` lista mídias livres
  que podem ser usadas.
