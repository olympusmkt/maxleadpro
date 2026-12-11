# Nove skills complementares para criação de sites

Pacote de instruções em português para agentes de IA. Complementa a skill existente `site-cinematografico`, que não está incluída neste ZIP. As nove novas skills mais a existente formam um conjunto de dez; este pacote não recupera arquivos antigos de uma oferta.

## O que usar

| Skill | Entrega principal | Exemplo de pedido |
|---|---|---|
| site-briefing | Escopo, público, páginas e requisitos | Use site-briefing para organizar o site da minha cafeteria. |
| site-direcao-de-arte | Direção visual, cores, fontes e composição | Use site-direcao-de-arte para definir uma identidade acolhedora. |
| site-copy | Textos, títulos e chamadas para ação | Use site-copy para escrever a página com base no briefing aprovado. |
| site-imagens | Plano e produção de imagens, conforme ferramentas disponíveis | Use site-imagens para criar os visuais da página inicial. |
| site-videos-cinematograficos | Storyboard, prompts e preparação de vídeo | Use site-videos-cinematograficos para planejar uma tomada do produto. |
| site-animacoes | Movimentos e interação com alternativa estática | Use site-animacoes para integrar o vídeo à rolagem. |
| site-responsivo | Ajustes de layout para diferentes tamanhos | Use site-responsivo para corrigir a navegação no celular. |
| site-auditoria | Problemas priorizados e verificações documentadas | Use site-auditoria para revisar o site antes da publicação. |
| site-publicacao | Preparação, publicação autorizada e entrega | Use site-publicacao para preparar um preview deste projeto. |

## Como começar

Extraia o ZIP. Cada pasta contém seu `SKILL.md` e a pasta `references`; mantenha os arquivos juntos. No Codex, coloque as pastas individuais no diretório de skills do usuário, normalmente `~/.codex/skills`. Se o diretório tiver sido personalizado, use o configurado no seu ambiente. Inicie uma nova sessão se necessário para descobrir as skills. Em outro agente, siga o mecanismo de instalação documentado por ele; este pacote não foi validado em todos os agentes.

Abra a pasta do projeto e cite o nome da skill no pedido. Forneça briefing, marca, materiais e restrições. Não envie senhas ou chaves de API na conversa.

A sequência sugerida é briefing, direção de arte, textos, mídia, implementação com a skill existente, animações, responsividade, auditoria e publicação. Use somente as etapas necessárias; não é obrigatório executar todas em cada alteração.

## Ferramentas e limites

Skills são instruções: não incluem créditos, assinatura de hospedagem, ferramenta de geração de imagem/vídeo ou acesso automático a contas. Quando esses recursos não estiverem disponíveis, a entrega será o planejamento ou preparação correspondente, com os limites informados. Publicação e alterações de domínio dependem do escopo autorizado.

## Verificação deste pacote

Estrutura e metadados verificados pelo validador de skills; referências locais verificadas e integridade dos ZIPs conferida. Foi realizado um piloto manual em projeto fictício: verificações de arquivos por HTTP, contraste, mídia sintética e seis testes da lógica de animação passaram. A geração de mídia por IA, a avaliação visual no navegador e o deploy externo não foram testados. Isso não equivale a validação de ponta a ponta ou garantia de resultado.

## Skills externas integradas

Além das skills locais, o MaxLeadPro mapeia três skills externas em
`resources/skills/cinematograficas/externa/`:

- `scroll-craft` — https://github.com/nateherkai/scroll-craft (MIT)
- `motionsites-web-builder` — https://github.com/Motionsites-AI/claude-skill (MIT nas instruções/referências; exemplos e mídia © MotionSites)
- `cinematic-scrub-landing` — https://github.com/hoodini/ai-agents-skills (MIT)

Elas são referências de execução. O playbook por setor e o compliance do
MaxLeadPro continuam prevalecendo sobre qualquer estrutura, ordem ou efeito
sugerido por elas.
