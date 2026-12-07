<?php

namespace App\Services;

use App\Models\TrainingProgress;
use Illuminate\Support\Collection;

class TrainingCurriculumService
{
    public const RANKS = [
        ['name' => 'Recruta Digital', 'min_xp' => 0, 'color' => '#94A3B8', 'icon' => 'fa-seedling'],
        ['name' => 'Hunter de Leads', 'min_xp' => 450, 'color' => '#38BDF8', 'icon' => 'fa-crosshairs'],
        ['name' => 'Estrategista Visual', 'min_xp' => 1100, 'color' => '#22D3EE', 'icon' => 'fa-wand-magic-sparkles'],
        ['name' => 'Closer de Alta Conversão', 'min_xp' => 1900, 'color' => '#7C5CFF', 'icon' => 'fa-bolt'],
        ['name' => 'Especialista Growth', 'min_xp' => 2600, 'color' => '#F59E0B', 'icon' => 'fa-crown'],
        ['name' => 'Mestre Insano 1.0', 'min_xp' => 3100, 'color' => '#10B981', 'icon' => 'fa-trophy'],
    ];

    /**
     * Full 6-module, 18-step curriculum covering Digital Marketing + Sales + 100% of MaxLeadPro.
     */
    public function getModules(): array
    {
        return [
            [
                'slug' => 'm1-fundamentos',
                'number' => 1,
                'title' => 'Fundamentos do Marketing Aplicado às Vendas',
                'subtitle' => 'Psicologia comercial, temperatura de leads (frio/morno/quente) e os 5 Níveis de Consciência.',
                'icon' => 'fa-brain',
                'color' => '#7C5CFF',
                'steps' => [
                    [
                        'slug' => 'm1-ecossistema-insano',
                        'title' => 'A Máquina de Vendas Insana & o MaxLeadPro',
                        'subtitle' => 'Entenda os 5 pilares do ecossistema e por que vender digital exige método.',
                        'duration_min' => 5,
                        'xp_base' => 100,
                        'platform_route' => 'admin.dashboard',
                        'platform_label' => 'Abrir Painel Executivo',
                        'screenshot' => 'images/training/01-dashboard.png',
                        'analogy' => [
                            'market' => 'Pesca Artesanal vs. Barco com Sonar',
                            'text' => 'Vender mandando mensagens aleatórias no Instagram é pescar com anzol no escuro. O MaxLeadPro é o sonar de precisão: ele encontra cardumes (nichos), mede o tamanho de cada peixe (Score 0–100), diz o nível de fome dele (Consciência) e já prepara a isca visual sob medida (Landing Page clonada).',
                        ],
                        'concepts' => [
                            'Marketing Digital gera atenção e desejo; Comercial converte atenção em contrato assinado. Sem ponte entre os dois, você gera curiosos ou queima leads.',
                            'O MaxLeadPro unifica 5 pilares no Painel Executivo: Clientes (MRR), Páginas Geradas, Modelos de LP, Contatos na Base e Templates WhatsApp.',
                            'A jornada guiada no topo do painel (1. Captar → 2. Ranking → 3. Gerar Páginas → 4. Prospectar → 5. Contratos) é a sua esteira diária de produção.',
                        ],
                        'walkthrough' => [
                            'Acesse o Painel Geral (/admin/dashboard) logo ao iniciar o expediente.',
                            'Observe os 5 cards superiores: quantos Contatos existem, quantas Páginas estão prontas e quanto há em Proposta (pipeline).',
                            'Verifique o gráfico "Nível de Consciência" para decidir onde está o dinheiro mais rápido do dia.',
                            'Clique nos leads do "Ranking Prioritário (Tier S/A)" para abrir o Painel Unificado lateral sem sair do dashboard.',
                        ],
                        'script' => [
                            'title' => 'Posicionamento de 15 segundos (Elevator Pitch)',
                            'body' => 'Nós ajudamos empresas locais a transformarem buscas no Google em clientes todos os dias — criando uma estrutura profissional de conversão (site/landing page + posicionamento) que faz o cliente escolher você antes mesmo de ligar para o concorrente.',
                        ],
                        'quiz' => [
                            'question' => 'Qual é o principal papel do Painel Executivo do MaxLeadPro na rotina diária do vendedor?',
                            'options' => [
                                'Apenas guardar notas fiscais antigas da empresa.',
                                'Dar visão imediata dos 5 pilares (Clientes, Páginas, Modelos, Contatos e Templates), do Funil e do Ranking Prioritário para guiar a ação do dia.',
                                'Substituir completamente o contato humano com o cliente.',
                                'Disparar spam em massa para qualquer número sem qualificação.',
                            ],
                            'correct' => 1,
                            'explanation' => 'O Painel Executivo centraliza os 5 pilares e o Ranking de Prioridade para o vendedor focar primeiro nos leads com maior chance de conversão.',
                        ],
                    ],
                    [
                        'slug' => 'm1-temperatura-leads',
                        'title' => 'Leads Frios, Mornos e Quentes na Prática',
                        'subtitle' => 'Como adaptar abordagem, ritmo e oferta sem queimar oportunidades.',
                        'duration_min' => 6,
                        'xp_base' => 100,
                        'platform_route' => 'admin.leads',
                        'platform_label' => 'Ver Base de Leads',
                        'screenshot' => 'images/training/03-leads-ranking.png',
                        'analogy' => [
                            'market' => 'Concessionária de Carros',
                            'text' => 'Se alguém passa na calçada (Lead Frio) e o vendedor já grita "me passa seu CPF para financiar em 60x!", a pessoa atravessa a rua. Para o frio você desperta curiosidade; para o morno (que entrou na loja) você oferece o test-drive; para o quente (que perguntou a parcela) você fecha o contrato.',
                        ],
                        'concepts' => [
                            'LEAD FRIO (Sem Contato / Nível 1–2): Não te conhece e talvez nem saiba que perde clientes por falta de site profissional. Objetivo: gerar micro-compromisso ("posso te mandar uma análise/prévia rápida?").',
                            'LEAD MORNO (Respondeu / Processando / Nível 3–4): Já respondeu ou tem site desatualizado e sabe que precisa melhorar. Objetivo: apresentar o Preview Responsivo gerado no MaxLeadPro e agendar 10 min.',
                            'LEAD QUENTE (Interesse / Proposta Enviada / Nível 5): Já viu valor, perguntou preço ou prazo. Objetivo: ancorar ROI, quebrar objeção final e emitir a Minuta de Contrato na hora.',
                        ],
                        'walkthrough' => [
                            'Em Ranking & Base (/admin/leads), filtre por "Status no Funil" para separar seus leads Frios (Sem Contato) dos Mornos (Respondeu/Interesse).',
                            'Para Frios, combine filtro "Sem Site ou Genérico" + "Com Telefone" para encontrar dores óbvias.',
                            'Para Mornos/Quentes, filtre "Já possui LP gerada" para fazer follow-up direto com link visual.',
                        ],
                        'script' => [
                            'title' => 'Regra de Ouro por Temperatura',
                            'body' => 'FRIO = Permissão ("Posso te mandar um esboço que fiz da sua empresa?"). MORNO = Prova Visual ("Olha como fica no celular — 78% dos seus clientes acessam por lá"). QUENTE = Decisão ("Vamos ativar ainda esta semana para você já captar no próximo mês?").',
                        ],
                        'quiz' => [
                            'question' => 'Qual é o maior erro comercial ao abordar um Lead Frio (Sem Contato) captado no Google Maps?',
                            'options' => [
                                'Mencionar o nome da empresa e o nicho dela.',
                                'Já enviar preço fechado e contrato na primeira mensagem antes de gerar atenção ou mostrar valor.',
                                'Pedir permissão para enviar uma análise visual rápida.',
                                'Verificar se ela possui site ou usa apenas Instagram.',
                            ],
                            'correct' => 1,
                            'explanation' => 'Lead frio ainda não percebeu valor nem confia em você. Pedir dinheiro na primeira mensagem gera bloqueio; o objetivo inicial é despertar curiosidade e obter resposta.',
                        ],
                    ],
                    [
                        'slug' => 'm1-niveis-consciencia',
                        'title' => 'Os 5 Níveis de Consciência no MaxLeadPro',
                        'subtitle' => 'Escala de Eugene Schwartz traduzida diretamente para os badges da plataforma.',
                        'duration_min' => 6,
                        'xp_base' => 100,
                        'platform_route' => 'admin.leads',
                        'platform_label' => 'Filtrar por Consciência',
                        'screenshot' => 'images/training/03-leads-ranking.png',
                        'analogy' => [
                            'market' => 'Medicina & Consultório',
                            'text' => 'O paciente que não sabe que tem pressão alta (Nível 1) precisa de um alerta educativo. O que já sente dor de cabeça (Nível 2) quer entender a causa. O que já sabe que precisa de tratamento (Nível 3–4) quer ver o especialista certo. O que está com a receita na mão (Nível 5) só quer facilidade para começar.',
                        ],
                        'concepts' => [
                            'Nível 1 · Inconsciente (Vermelho): Sem site e perfil incompleto. Abordagem educativa mostrando clientes perdidos no Google.',
                            'Nível 2 · Consciente do Problema (Âmbar): Usa Linktree/Instagram ou tem site fraco. Abordagem de autoridade + perda de credibilidade.',
                            'Nível 3 · Consciente da Solução (Azul): Tem site próprio e já investe minimamente. Abordagem de modernização, velocidade mobile e conversão.',
                            'Nível 4 · Consciente do Produto (Roxo): Já respondeu ou já tem Landing Page gerada no MaxLeadPro. Hora do Preview ao vivo!',
                            'Nível 5 · Pronto para Compra (Verde): Proposta enviada ou cliente fechado. Foco em assinatura da minuta, onboarding e upsell (tráfego/recorrência).',
                        ],
                        'walkthrough' => [
                            'Abra Ranking & Base (/admin/leads) e clique no filtro "Nível de Consciência".',
                            'Clique em qualquer lead para abrir o Painel Unificado lateral: leia o card "Inteligência & Consciência" e a sugestão de "Próxima Ação".',
                            'Use essa leitura para escolher o script certo em vez de usar o mesmo texto para todo mundo.',
                        ],
                        'script' => [
                            'title' => 'Adaptação por Nível de Consciência',
                            'body' => 'Nível 1/2: "Encontrei sua empresa no Google e notei que quem busca por [nicho] hoje cai direto no concorrente que tem site próprio." | Nível 3/4: "Vi que vocês já têm site, então preparei uma versão modernizada focada em WhatsApp para comparar lado a lado."',
                        ],
                        'quiz' => [
                            'question' => 'Um lead aparece no MaxLeadPro com badge "Nível 3 · Consciente da Solução" (já tem site próprio e e-mail). Qual é a abordagem mais assertiva?',
                            'options' => [
                                'Explicar o que é a internet do zero.',
                                'Clonar/redesenhar o site atual no Estúdio de Páginas e apresentar uma comparação lado a lado focada em conversão mobile e WhatsApp.',
                                'Ignorar o lead porque ele já tem site.',
                                'Dizer que o site dele é horrível sem mostrar nenhuma melhoria.',
                            ],
                            'correct' => 1,
                            'explanation' => 'Leads Nível 3 já entendem o valor do digital — eles compram upgrade visual, performance, responsividade mobile e aumento de conversão quando veem a comparação prática.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'm2-captacao-inteligencia',
                'number' => 2,
                'title' => 'Captação Cirúrgica, Ranking & Deduplicação',
                'subtitle' => 'Domine as Etapas 1 e 2 da plataforma para alimentar o funil só com ouro.',
                'icon' => 'fa-crosshairs',
                'color' => '#38BDF8',
                'steps' => [
                    [
                        'slug' => 'm2-captacao-cirurgica',
                        'title' => 'Captação Inteligente no Módulo de Busca',
                        'subtitle' => 'Como escolher nichos de alto ticket e configurar varreduras limpas.',
                        'duration_min' => 5,
                        'xp_base' => 100,
                        'platform_route' => 'admin.capture',
                        'platform_label' => 'Abrir Captação de Leads',
                        'screenshot' => 'images/training/02-capture.png',
                        'analogy' => [
                            'market' => 'Mineração de Ouro',
                            'text' => 'Cavar em qualquer terreno dá muito esforço e pouco retorno. Escolher nichos onde 1 único cliente paga R$ 2.000+ (clínicas médicas/odontológicas, advocacia, energia solar, estética avançada, engenharia, imobiliárias) garante que seu serviço se pague com 1 única venda do cliente.',
                        ],
                        'concepts' => [
                            'Regra do Termo Perfeito: sempre combine [Nicho de Alto Ticket] + [Bairro Nobre ou Cidade] (ex: "clínica de implantes em Campinas SP").',
                            'O módulo de Captação é compatível com Google Places API (New) e Legacy, faz paginação automática até atingir sua meta de leads NOVOS e permite interromper a qualquer momento.',
                            'Toda sessão fica salva em Histórico de Buscas (/admin/search-history) com contagem de novos leads vs. duplicatas ignoradas.',
                        ],
                        'walkthrough' => [
                            'Acesse 1. Captação de Leads (/admin/capture).',
                            'Digite o termo no formato "nicho em cidade/bairro", escolha a meta (ex: 20 novos leads) e intervalo de 1.0s.',
                            'Acompanhe no Terminal Ativo cada empresa salva com Tier (S/A/B/C) e Score calculados na hora.',
                            'Ao concluir, clique em "Avançar para Etapa 2 (Ranking)" para abrir já filtrado pelo lote captado.',
                        ],
                        'script' => [
                            'title' => 'Lista de Nichos de Ouro para Captar Hoje',
                            'body' => '1) Clínicas Odontológicas / Harmonização | 2) Advocacia Especializada (Previdenciário, Trabalhista, Empresarial) | 3) Energia Solar & Engenharia | 4) Estética Avançada & Dermatologia | 5) Fisioterapia, Quiropraxia & Ortopedia | 6) Contabilidade Consultiva.',
                        ],
                        'quiz' => [
                            'question' => 'Qual termo de pesquisa no módulo de Captação tende a gerar os leads mais qualificados e fáceis de fechar?',
                            'options' => [
                                '"loja"',
                                '"clínica odontológica em Jardins São Paulo"',
                                '"empresas brasil"',
                                '"serviços gerais"',
                            ],
                            'correct' => 1,
                            'explanation' => 'Quanto mais específico o nicho (alto ticket) e a região (poder aquisitivo local), mais assertiva é a extração e mais fácil justificar o ROI na venda.',
                        ],
                    ],
                    [
                        'slug' => 'm2-deduplicacao-higiene',
                        'title' => 'Deduplicação Multi-Chave & Base Limpa',
                        'subtitle' => 'Nunca abordar a mesma empresa duas vezes nem perder histórico comercial.',
                        'duration_min' => 5,
                        'xp_base' => 100,
                        'platform_route' => 'admin.leads',
                        'platform_label' => 'Ver Auditoria de Duplicatas',
                        'screenshot' => 'images/training/03-leads-ranking.png',
                        'analogy' => [
                            'market' => 'Atendimento em Hotel 5 Estrelas',
                            'text' => 'Se dois recepcionistas ligam no quarto perguntando a mesma coisa, o hóspede percebe desorganização imediatamente. Com deduplicação por telefone, domínio, e-mail e nome+DDD, o time comercial age com precisão cirúrgica.',
                        ],
                        'concepts' => [
                            'A deduplicação do MaxLeadPro valida 5 chaves: Place ID, Telefone Normalizado (dígitos), Domínio do Website (sem www/http), E-mail em minúsculas e Nome + DDD.',
                            'Se algum lead antigo ou importado duplicar, o painel "Duplicatas Detectadas" permite mesclar em 1 clique preservando o melhor Score, atividades e páginas geradas.',
                            'O botão "Recalcular Ranking" higieniza e-mails, extrai DDDs faltantes e recalcula Scores de toda a base.',
                        ],
                        'walkthrough' => [
                            'Em Ranking & Base (/admin/leads), observe o 4º card superior: "Grupos de Duplicatas".',
                            'Caso exista algum grupo, clique nele para rolar até o painel amarelo e clique em "Mesclar" para consolidar.',
                            'Use "+ Novo Lead Manual" sempre que receber uma indicação ou contato fora do Google Maps — o sistema já bloqueia se for duplicata.',
                        ],
                        'script' => [
                            'title' => 'Checklist de Higiene Semanal',
                            'body' => 'Toda segunda-feira às 9h: 1) Clique em "Recalcular Ranking" na Base de Leads; 2) Zere quaisquer Grupos de Duplicatas; 3) Exporte CSV filtrado se precisar de backup ou envio para tráfego (público semelhante).',
                        ],
                        'quiz' => [
                            'question' => 'Se você tentar cadastrar manualmente um lead com o mesmo telefone ou domínio de outro já salvo na base, o que o MaxLeadPro faz?',
                            'options' => [
                                'Cria um segundo registro duplicado sem avisar.',
                                'Apaga o lead antigo automaticamente.',
                                'Identifica a duplicata pela chave normalizada (telefone/domínio/e-mail) e impede a duplicação, preservando a integridade da base.',
                                'Trava o sistema.',
                            ],
                            'correct' => 2,
                            'explanation' => 'O LeadIntelligenceService normaliza telefones e domínios para garantir correspondência de duplicatas mesmo quando formatados de jeitos diferentes.',
                        ],
                    ],
                    [
                        'slug' => 'm2-ranking-score',
                        'title' => 'Dominando o Ranking (Tier S/A/B/C), Score & AQC',
                        'subtitle' => 'Como priorizar os 20% de leads que geram 80% do faturamento.',
                        'duration_min' => 5,
                        'xp_base' => 100,
                        'platform_route' => 'admin.leads',
                        'platform_label' => 'Explorar Ranking',
                        'screenshot' => 'images/training/09-unified-panel.png',
                        'analogy' => [
                            'market' => 'Triagem de Pronto-Socorro (Protocolo Manchester)',
                            'text' => 'Um hospital não atende por ordem alfabética — atende por prioridade. Vender por ordem alfabética é desperdiçar o melhor horário do dia com leads sem telefone. Comece SEMPRE pelos Tiers S e A.',
                        ],
                        'concepts' => [
                            'O Score de Perfil (0–100) soma 4 pilares transparentes: Completude de Contato (até 45 pts) + Oportunidade Digital (até 30 pts) + Reputação Google (até 15 pts) + Engajamento no Funil (até 10 pts).',
                            'Tier S (80–100): Top oportunidade — tem contato direto + grande potencial de ganho digital. Ataque primeiro!',
                            'Tier A (65–79): Alta prioridade — ótimo equilíbrio de contato e dor digital.',
                            'Tier B (45–64) e Tier C (<45): Base de aquecimento ou enriquecimento secundário.',
                        ],
                        'walkthrough' => [
                            'Na tabela de Leads, mantenha a ordenação "Ranking · Maior Score Primeiro".',
                            'Use filtros combinados: Tier S ou A + "Com Telefone" + "Sem LP gerada".',
                            'Clique em uma linha para abrir o Painel Unificado e veja as 4 barras do Score Breakdown antes de iniciar o contato.',
                        ],
                        'script' => [
                            'title' => 'Regra da Fila de Ouro (Primeira Hora do Dia)',
                            'body' => 'Das 09h às 10h30, trabalhe EXCLUSIVAMENTE leads Tier S e Tier A com telefone válido. Só desça para Tier B depois de esgotar os de maior pontuação.',
                        ],
                        'quiz' => [
                            'question' => 'Na composição do Score de Perfil (0–100) do MaxLeadPro, quais são os 4 critérios avaliados?',
                            'options' => [
                                'Apenas ordem alfabética e data de cadastro.',
                                'Completude de dados, Oportunidade Digital (tipo de site), Reputação (avaliações) e Engajamento no Funil.',
                                'Somente a quantidade de seguidores no TikTok.',
                                'Apenas o valor do ticket já pago.',
                            ],
                            'correct' => 1,
                            'explanation' => 'O Score combina contactabilidade, urgência/oportunidade digital, reputação real no mercado e momento no funil.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'm3-estudio-paginas',
                'number' => 3,
                'title' => 'O Efeito "Test-Drive Visual" (Estúdio de Páginas)',
                'subtitle' => 'Como usar o Sniffer e os 3 modelos responsivos para encantar o cliente antes da proposta.',
                'icon' => 'fa-wand-magic-sparkles',
                'color' => '#22D3EE',
                'steps' => [
                    [
                        'slug' => 'm3-psicologia-test-drive',
                        'title' => 'Psicologia do Test-Drive Visual (Mostrar Antes de Vender)',
                        'subtitle' => 'O segredo da conversão 3x maior da Insane Marketing + MaxLeadPro.',
                        'duration_min' => 5,
                        'xp_base' => 100,
                        'platform_route' => 'admin.page-generator',
                        'platform_label' => 'Abrir Estúdio de Páginas',
                        'screenshot' => 'images/training/04-page-generator.png',
                        'analogy' => [
                            'market' => 'Arquitetura de Luxo & Test-Drive',
                            'text' => 'Imagine dois arquitetos: o primeiro diz "me pague R$ 5.000 que depois eu desenho sua fachada". O segundo já chega com um projeto 3D lindo da SUA casa pronta com suas cores. Quem fecha o contrato? Quando o dono da empresa vê o próprio nome, cores e serviços numa página moderna no celular dele, o cérebro já sente posse (Efeito Dotação).',
                        ],
                        'concepts' => [
                            'Princípio da Reciprocidade + Efeito Dotação: ao entregar uma prévia personalizada gratuitamente, você sai da categoria "vendedor chato" e vira "consultor que já gerou valor".',
                            'O cliente leigo não consegue imaginar "design responsivo e UX"; ele precisa VER a marca dele aplicada.',
                            'No MaxLeadPro, você cria essa prévia em menos de 30 segundos usando dados reais do site do cliente.',
                        ],
                        'walkthrough' => [
                            'Antes de abordar leads Tier S/A com site próprio (ou mesmo sem site), abra o Estúdio de Páginas (/admin/page-generator).',
                            'Gere a prévia personalizada primeiro — assim sua abordagem no WhatsApp já chega com o link vivo da página dele.',
                        ],
                        'script' => [
                            'title' => 'Gatilho de Curiosidade com Prévia Visual',
                            'body' => 'Olá [nome]! Estava analisando empresas de [nicho] e tomei a liberdade de montar um esboço interativo de como ficaria a nova página da sua empresa focada em gerar contatos no WhatsApp — já com a sua identidade. Posso te mandar o link para você ver no seu celular?',
                        ],
                        'quiz' => [
                            'question' => 'Por que gerar uma prévia personalizada da Landing Page ANTES de falar de preço aumenta drasticamente a taxa de conversão?',
                            'options' => [
                                'Porque obriga o cliente a pagar multa se não comprar.',
                                'Porque ativa reciprocidade e o Efeito Dotação: o cliente enxerga o resultado concreto com a própria marca e deixa de comprar uma promessa abstrata.',
                                'Porque substitui a necessidade de fazer follow-up.',
                                'Porque esconde os serviços da empresa.',
                            ],
                            'correct' => 1,
                            'explanation' => 'Transformar uma promessa abstrata em algo tangível com as cores, fotos e nome do cliente reduz o risco percebido e acelera o "sim".',
                        ],
                    ],
                    [
                        'slug' => 'm3-estudio-sniffer',
                        'title' => 'Clonando Sites via Fila de Leads ou URL Direta',
                        'subtitle' => 'Dominando o WebSniffer e a escolha entre os 3 templates de alta conversão.',
                        'duration_min' => 6,
                        'xp_base' => 100,
                        'platform_route' => 'admin.page-generator',
                        'platform_label' => 'Testar Sniffer Agora',
                        'screenshot' => 'images/training/04-page-generator.png',
                        'analogy' => [
                            'market' => 'Alfaiate Sob Medida',
                            'text' => 'O Sniffer tira as medidas exatas do cliente (paleta de cores, logo, fotos reais, textos, serviços e WhatsApp) e veste a empresa em um terno de alta costura (nossos 3 modelos otimizados com imagens em cover e contraste garantido).',
                        ],
                        'concepts' => [
                            'Duas formas de gerar no Estúdio: (1) Aba "Fila de Leads" selecionando 1 ou vários leads da base; ou (2) Aba "Link / URL Direta" colando qualquer site de cliente — mesmo que ainda não esteja cadastrado.',
                            'Modelo 1 · Editorial Premium (template-base): Claro, editorial, alto contraste. Ideal para clínicas, consultórios, advocacia, saúde, beleza e negócios locais.',
                            'Modelo 2 · Corporativo Executive (template-corporate): Dark executivo de alta autoridade. Ideal para B2B, TI, engenharia, consultorias, contabilidade e indústrias.',
                            'Modelo 3 · Landing Express Pro (template-conversion): Enxuto, split-hero direto ao ponto. Ideal para tráfego pago e captação imediata no WhatsApp.',
                        ],
                        'walkthrough' => [
                            'No Estúdio (/admin/page-generator), escolha entre "Fila de Leads" ou "Link / URL Direta".',
                            'Clique nos 3 modelos à esquerda para ver o mockup vivo no canvas à direita antes de gerar.',
                            'Clique em "Extrair Site & Gerar Página". O Sniffer extrai cores, fotos (aplicadas em object-fit: cover), contatos e textos.',
                            'Observe o box verde "Variáveis Extraídas" confirmando a paleta capturada e visualize a página imediatamente no canvas.',
                        ],
                        'script' => [
                            'title' => 'Qual modelo escolher em 5 segundos?',
                            'body' => 'Saúde / Advocacia / Local Premium → Editorial Premium | Tecnologia / B2B / Consultoria → Corporativo Executive | Campanhas de Google Ads / Oferta Direta → Landing Express Pro.',
                        ],
                        'quiz' => [
                            'question' => 'Um cliente te chamou por indicação e passou o site dele pelo WhatsApp, mas ele ainda não está na base de leads. Qual é o caminho mais rápido no MaxLeadPro?',
                            'options' => [
                                'Esperar fazer uma busca no Google Maps para ver se ele aparece.',
                                'Ir ao Estúdio de Páginas → aba "Link / URL Direta", colar a URL do cliente e clicar em "Extrair Site & Gerar Página" (o sistema cadastra sem duplicar, pontua e gera a LP).',
                                'Criar um HTML do zero no Bloco de Notas.',
                                'Pedir para o cliente desenhar o site dele.',
                            ],
                            'correct' => 1,
                            'explanation' => 'A aba Link / URL Direta executa o Sniffer, evita duplicatas por domínio, cria/atualiza o lead com Score e gera a LP responsiva em segundos.',
                        ],
                    ],
                    [
                        'slug' => 'm3-preview-variaveis',
                        'title' => 'Preview Deliberado, Responsividade & Edição de Variáveis',
                        'subtitle' => 'Ajuste fino de textos, cores e fotos para garantir "máxima correspondência".',
                        'duration_min' => 5,
                        'xp_base' => 100,
                        'platform_route' => 'admin.page-generator.generated',
                        'platform_label' => 'Abrir Páginas Geradas',
                        'screenshot' => 'images/training/05-generated-pages.png',
                        'analogy' => [
                            'market' => 'Vitrine de Loja de Shopping',
                            'text' => 'Antes de abrir a porta para o cliente, você dá uma olhada na vitrine para ver se nada ficou torto. Em 1 minuto no Editor de Variáveis, você garante que o título, a foto principal e o botão do WhatsApp estejam impecáveis no Mobile e no Desktop.',
                        ],
                        'concepts' => [
                            'Mais de 75% dos decisores vão abrir seu link pelo WhatsApp no CELULAR. Sempre valide o botão "Mobile (375px)" no Preview Deliberado antes de enviar.',
                            'Em Páginas Geradas (/admin/page-generator/generated), clique em "Variáveis" para editar qualquer título, descrição, cor primária/secundária, logo ou imagem hero — o contraste dos botões é recalculado automaticamente.',
                            'Use o botão Copiar Link para enviar ou deixe o sistema injetar automaticamente via variável [link_pagina] nos templates de WhatsApp.',
                        ],
                        'walkthrough' => [
                            'Acesse Páginas Geradas (/admin/page-generator/generated).',
                            'Clique em "Preview" no card da página e alterne entre Mobile, Tablet, Note e Full.',
                            'Clique em "Variáveis" para refinar o H1 (Título Principal), a Cor Primária ou trocar a imagem Hero se necessário.',
                            'Clique em "Salvar & Atualizar Preview" e copie o link pronto para apresentação.',
                        ],
                        'script' => [
                            'title' => 'Frase matadora ao enviar o link no WhatsApp',
                            'body' => 'Dá uma olhada direto pelo celular mesmo 👇 já deixei adaptado para tela mobile com botão direto pro seu WhatsApp: [link_pagina]. O que achou da primeira impressão?',
                        ],
                        'quiz' => [
                            'question' => 'Antes de enviar o link de uma página gerada para o cliente, qual verificação é obrigatória no Preview Deliberado?',
                            'options' => [
                                'Apenas verificar se abre em monitor 4K.',
                                'Testar a visualização em Mobile (375px) e Desktop, conferindo contraste, foto principal e dados de contato nas Variáveis.',
                                'Desativar o botão do WhatsApp.',
                                'Remover o nome da empresa do título.',
                            ],
                            'correct' => 1,
                            'explanation' => 'Como o link é enviado majoritariamente pelo WhatsApp, a primeira impressão acontece no celular — validar o viewport Mobile 375px garante conversão máxima.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'm4-prospeccao-kanban',
                'number' => 4,
                'title' => 'Prospecção, WhatsApp Spintax & Cadência no Kanban',
                'subtitle' => 'Como sair do "visualizou e não respondeu" para reuniões agendadas todos os dias.',
                'icon' => 'fa-comments-dollar',
                'color' => '#10B981',
                'steps' => [
                    [
                        'slug' => 'm4-abordagem-fria',
                        'title' => 'Abordagem de Leads Frios & Proteção Anti-Spam (Spintax)',
                        'subtitle' => 'A regra dos 3 segundos e como usar os cenários inteligentes do MaxLeadPro.',
                        'duration_min' => 6,
                        'xp_base' => 100,
                        'platform_route' => 'admin.messages',
                        'platform_label' => 'Abrir Templates WhatsApp',
                        'screenshot' => 'images/training/07-message-templates.png',
                        'analogy' => [
                            'market' => 'Cartão de Visita vs. Panfleto no Semáforo',
                            'text' => 'Textão gigante com 10 emojis parece panfleto de semáforo: vai direto pro lixo. Mensagem curta, humana, citando o nome da empresa e terminando com uma pergunta leve de "sim/não" gera taxa de resposta 4x maior.',
                        ],
                        'concepts' => [
                            'Regra dos 3 Segundos: o lead decide nos 3 primeiros segundos se você é humano ou robô. Use abertura natural com Spintax: {Olá|Oi|Tudo bem} [nome]!',
                            'O MaxLeadPro escolhe automaticamente o cenário ideal (Sem Site, Site Genérico, Sem E-mail, Perfil Completo) e rotaciona pelo template menos usado para proteger seu chip.',
                            'Se o lead já tiver Landing Page gerada, a variável [link_pagina] injeta o link automaticamente.',
                        ],
                        'walkthrough' => [
                            'Acesse Templates WhatsApp (/admin/messages) e revise os 6 cenários pré-configurados.',
                            'Teste no celular virtual (Preview WhatsApp) como o Spintax alterna as variações.',
                            'Clique nos botões "+ [nome]", "+ [nicho]" e "+ [link_pagina]" para criar variações com a voz da sua agência.',
                        ],
                        'script' => [
                            'title' => 'Script Frio Campeão (Sem Site / Linktree)',
                            'body' => '{Olá|Oi} [nome], tudo {bem|certo}? Estava pesquisando empresas de [nicho] no Google e vi o perfil de vocês. Notei que vocês ainda não têm um site próprio focado em captar clientes no WhatsApp — montei um esboço rápido com o nome da empresa só para te mostrar o potencial. Posso te mandar o link?',
                        ],
                        'quiz' => [
                            'question' => 'Para que serve a sintaxe Spintax como "{Olá|Oi|Bom dia}" nos Templates de WhatsApp do MaxLeadPro?',
                            'options' => [
                                'Para deixar o texto em negrito.',
                                'Para rotacionar variações naturais de texto a cada disparo, evitando mensagens idênticas repetitivas e protegendo o número contra bloqueio.',
                                'Para traduzir a mensagem para inglês.',
                                'Para apagar o número do lead.',
                            ],
                            'correct' => 1,
                            'explanation' => 'O Spintax gera combinações únicas em cada disparo, combinando naturalidade humana com proteção anti-spam.',
                        ],
                    ],
                    [
                        'slug' => 'm4-abordagem-morna-quente',
                        'title' => 'Abordagem Consultiva para Leads Mornos & Quentes',
                        'subtitle' => 'Transformando "já tenho site" e respostas curtas em diagnóstico lucrativo.',
                        'duration_min' => 5,
                        'xp_base' => 100,
                        'platform_route' => 'admin.prospecting',
                        'platform_label' => 'Abrir Funil Kanban',
                        'screenshot' => 'images/training/06-prospecting-kanban.png',
                        'analogy' => [
                            'market' => 'Personal Trainer na Academia',
                            'text' => 'Quem já malha (já tem site) não precisa ser convencido de que saúde importa — precisa ver onde está perdendo resultado por execução antiga. Mostre o "antes x depois" sem criticar o passado dele.',
                        ],
                        'concepts' => [
                            'Nunca ataque o site atual do cliente (pode ter sido feito por um amigo ou por ele mesmo). Elogie o que existe e apresente uma "evolução focada em conversão mobile".',
                            'Para leads com Perfil Completo (Tier S/A + site próprio): oferte Redesign de Alta Conversão + Tráfego Pago (Google/Meta Ads).',
                            'Quando o lead responder "pode mandar" ou "como funciona?", envie o link da LP gerada + um áudio curto de 30s explicando 2 pontos fortes.',
                        ],
                        'walkthrough' => [
                            'No Kanban (/admin/prospecting), filtre por "Nível de Consciência = Consc. da Solução ou Produto".',
                            'Identifique os cards com o badge roxo "LP Pronta".',
                            'Clique no botão verde "WhatsApp" no card — o sistema registra automaticamente o contato e move o card de "Sem Contato" para "Contato Inicial".',
                        ],
                        'script' => [
                            'title' => 'Script Morno (Lead já possui site)',
                            'body' => '{Olá|Oi} [nome]! Vi o site de vocês buscando por [nicho] e gostei muito da proposta. Como trabalhamos com conversão digital, fiz uma simulação rápida modernizando a versão mobile e destacando o botão do WhatsApp para aumentar os pedidos de orçamento: [link_pagina]. Se fizer sentido, te explico em 5 min como colocamos isso no ar.',
                        ],
                        'quiz' => [
                            'question' => 'Qual é a postura correta ao abordar um lead que já possui site próprio?',
                            'options' => [
                                'Dizer que o site atual dele está horrível e amador.',
                                'Valorizar a presença atual e apresentar uma simulação modernizada focada em conversão mobile e geração de orçamentos.',
                                'Desistir imediatamente.',
                                'Enviar apenas "oi" e esperar.',
                            ],
                            'correct' => 1,
                            'explanation' => 'Criticar gera defesa emocional. Apresentar uma evolução tangível com respeito abre a porta para uma conversa consultiva.',
                        ],
                    ],
                    [
                        'slug' => 'm4-cadencia-kanban',
                        'title' => 'Cadência Implacável no Kanban & Painel Unificado',
                        'subtitle' => '80% das vendas acontecem entre o 2º e o 5º follow-up — organize sua esteira.',
                        'duration_min' => 5,
                        'xp_base' => 100,
                        'platform_route' => 'admin.prospecting',
                        'platform_label' => 'Gerenciar Kanban',
                        'screenshot' => 'images/training/06-prospecting-kanban.png',
                        'analogy' => [
                            'market' => 'Torre de Controle de Aeroporto',
                            'text' => 'Sem radar, aviões se perdem no ar. No comercial, leads sem coluna definida e sem data de último contato esfriam e morrem. O Kanban é sua torre de controle: nenhum lead fica esquecido.',
                        ],
                        'concepts' => [
                            'As 7 colunas oficiais: Sem Contato → Contato Inicial → Respondeu → Processando → Interesse → Proposta Enviada → Fechado.',
                            'Cadência Insana D+0 / D+2 / D+5 / D+10: D+0 abordagem + permissão; D+2 link da prévia visual; D+5 insight curto de ROI do nicho; D+10 mensagem de encerramento elegante ("posso encerrar seu protótipo por aqui?").',
                            'Automações do Kanban: ao arrastar para "Proposta Enviada", o Painel Unificado abre automaticamente na aba Contrato; ao mover para "Fechado", abre na aba Páginas!',
                        ],
                        'walkthrough' => [
                            'Arraste qualquer card no Kanban (/admin/prospecting) entre colunas — o status, o Score e o Histórico atualizam sem recarregar a página.',
                            'Clique no corpo do card para abrir o Painel Unificado e consultar a aba Histórico.',
                            'Use /admin/prospecting/history no fim do dia para auditar todo o volume de contatos realizados.',
                        ],
                        'script' => [
                            'title' => 'Follow-up D+5 (Quebra de Silêncio com Escassez Leve)',
                            'body' => 'Oi [nome], tudo bem? Passando rapidinho: deixei o protótipo da nova página de vocês salvo aqui no nosso estúdio ([link_pagina]). Como liberamos espaço na agenda da semana que vem, me avisa se faz sentido olharmos juntos ou se prefere deixar para outro momento 😊',
                        ],
                        'quiz' => [
                            'question' => 'O que acontece automaticamente no MaxLeadPro quando você arrasta um lead para a coluna "Proposta Enviada" no Kanban?',
                            'options' => [
                                'O lead é excluído da base.',
                                'O status e o Nível de Consciência (Nível 5) são atualizados, a atividade é logada e o Painel Unificado abre na aba Contrato para registrar o valor da proposta.',
                                'O sistema desconecta o operador.',
                                'Nada muda no banco de dados.',
                            ],
                            'correct' => 1,
                            'explanation' => 'O Kanban conecta prospecção direto ao financeiro: cada mudança atualiza inteligência, logs e abre o painel certo para o próximo passo.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'm5-vendas-objecoes',
                'number' => 5,
                'title' => 'Posicionamento de Produtos & Quebra de Objeções',
                'subtitle' => 'Como vender cada serviço da agência e contornar todas as objeções com maestria.',
                'icon' => 'fa-shield-halved',
                'color' => '#F59E0B',
                'steps' => [
                    [
                        'slug' => 'm5-produtos-servicos',
                        'title' => 'Nossa Esteira de Produtos & Analogia Imobiliária',
                        'subtitle' => 'Como explicar Landing Page, Site, SEO Local e Tráfego Pago em linguagem simples.',
                        'duration_min' => 6,
                        'xp_base' => 100,
                        'platform_route' => 'admin.page-generator',
                        'platform_label' => 'Ver Modelos de Produtos',
                        'screenshot' => 'images/training/05-generated-pages.png',
                        'analogy' => [
                            'market' => 'Mercado Imobiliário & Ponto Comercial',
                            'text' => 'Explique assim ao cliente: Domínio = Terreno próprio; Landing Page / Site = Loja montada com vitrine impecável; Google Meu Negócio & SEO = Fachada iluminada na rua principal; Tráfego Pago (Google/Meta Ads) = Panfletagem ultra-segmentada trazendo gente com cartão na mão direto para a porta; WhatsApp estruturado = Vendedor 24h fechando pedidos.',
                        ],
                        'concepts' => [
                            'Produto 1 · Landing Page de Alta Conversão (Entrada Rápida): Entrega em dias usando o Estúdio MaxLeadPro, foco em WhatsApp e validação rápida.',
                            'Produto 2 · Site Institucional / Redesign Completo: Autoridade máxima para negócios consolidados (Nível 3).',
                            'Produto 3 · Gestão de Tráfego Pago (Recorrência / MRR): Google Ads (captura quem já está pesquisando) + Meta Ads (gera demanda local).',
                            'Produto 4 · Pacote Growth Completo (LP + Tráfego + Otimização Mensal): Maior LTV e estabilidade de MRR para a agência.',
                        ],
                        'walkthrough' => [
                            'Diagnostique o estágio do lead no Painel Unificado (Presença Digital + Nível de Consciência).',
                            'Lead sem site → oferte Landing Page + estrutura básica (porta de entrada) com upsell de tráfego no mês 2.',
                            'Lead com site completo → oferte Redesign focado em conversão + Gestão de Tráfego Pago (recorrência mensal).',
                        ],
                        'script' => [
                            'title' => 'Explicação que o Cliente Entende na Hora',
                            'body' => 'Anunciar sem uma página rápida e persuasiva é como pagar caro por um outdoor e mandar o cliente para uma loja de porta fechada. Por isso nós unimos a vitrine (a página que já desenhei pra você) com o fluxo de clientes qualificados.',
                        ],
                        'quiz' => [
                            'question' => 'Na analogia imobiliária usada para explicar marketing digital ao empresário leigo, o que representa o Tráfego Pago?',
                            'options' => [
                                'O alvará da prefeitura.',
                                'O fluxo constante de pessoas qualificadas sendo direcionadas todos os dias para a porta da sua loja (Landing Page).',
                                'A cor da parede do escritório.',
                                'O fechamento da loja.',
                            ],
                            'correct' => 1,
                            'explanation' => 'A Landing Page é a vitrine/loja preparada para converter; o Tráfego Pago traz o fluxo qualificado todos os dias.',
                        ],
                    ],
                    [
                        'slug' => 'm5-quebra-objecoes-preco',
                        'title' => 'Quebra de Objeções de Preço, Dinheiro e "Vou Pensar"',
                        'subtitle' => 'Transforme "está caro" em matemática simples de retorno sobre investimento (ROI).',
                        'duration_min' => 6,
                        'xp_base' => 100,
                        'platform_route' => 'admin.financial',
                        'platform_label' => 'Abrir Módulo de Contratos',
                        'screenshot' => 'images/training/08-financial.png',
                        'analogy' => [
                            'market' => 'Máquina de Dinheiro & Custo de Oportunidade',
                            'text' => 'Ninguém acha caro pagar R$ 1.500 se tiver clareza de que aquilo traz R$ 6.000 de volta. "Caro" significa apenas que o valor percebido ainda está menor que o preço. Sua missão é traduzir o investimento em NÚMERO DE CLIENTES necessários para se pagar.',
                        ],
                        'concepts' => [
                            'Objeção "Está caro / Sem caixa agora": Use a Matemática do Ticket! "Quanto vale 1 cliente novo para você? Se vale R$ 800, com apenas 2 clientes novos no mês o projeto já se pagou e todo o resto é lucro."',
                            'Objeção "Vou pensar / Falar com meu sócio": Isole a objeção real! "Perfeito, [nome]. Só para eu te ajudar a decidir: o que exatamente te deixou em dúvida — o formato do projeto, o prazo ou o investimento?"',
                            'Nunca dê desconto sem contrapartida (se baixar valor, ajuste escopo ou peça fechamento à vista no dia).',
                        ],
                        'walkthrough' => [
                            'Durante a call, anote o ticket médio do cliente e faça a conta ao vivo com ele.',
                            'Ofereça 2 opções (Ancoragem): Opção A (Completa com Tráfego/Recorrência) e Opção B (Entrada: Landing Page Profissional). O cérebro humano prefere escolher "qual opção" em vez de "sim ou não".',
                        ],
                        'script' => [
                            'title' => 'Scripts de Quebra de Objeção (Preço & "Vou Pensar")',
                            'body' => 'PREÇO: "Concordo que tirar R$ X do bolso sem retorno é caro. Mas hoje, quantos clientes por mês você perde para quem aparece melhor no Google? Se trouxermos apenas 2 clientes novos no mês, o investimento já zera e vira lucro." | VOU PENSAR: "Faz total sentido pensar! Me diz com sinceridade: entre o layout que vimos, o prazo e o valor, qual ponto você gostaria de ajustar para ficar confortável?"',
                        ],
                        'quiz' => [
                            'question' => 'Quando um lead diz "vou pensar e depois te falo", qual é a resposta comercial mais eficiente?',
                            'options' => [
                                'Responder "ok, fico no aguardo" e encerrar a conversa.',
                                'Validar educadamente e isolar a objeção real perguntando qual ponto específico (escopo, prazo ou valor) ainda gera dúvida.',
                                'Oferecer 70% de desconto na hora por desespero.',
                                'Insistir dizendo que ele está errado.',
                            ],
                            'correct' => 1,
                            'explanation' => '"Vou pensar" quase sempre esconde uma objeção real não dita. Isolar com empatia permite resolver a dúvida na hora e fechar.',
                        ],
                    ],
                    [
                        'slug' => 'm5-quebra-objecoes-tecnicas',
                        'title' => 'Quebra de Objeções Técnicas ("Só uso Instagram", "Já tenho site")',
                        'subtitle' => 'Argumentos irrefutáveis com analogias que qualquer dono de negócio entende.',
                        'duration_min' => 5,
                        'xp_base' => 100,
                        'platform_route' => 'admin.page-generator.generated',
                        'platform_label' => 'Ver Galeria de Provas',
                        'screenshot' => 'images/training/05-generated-pages.png',
                        'analogy' => [
                            'market' => 'Casa Alugada vs. Imóvel Próprio',
                            'text' => 'Construir sua empresa só no Instagram é construir uma mansão em terreno alugado: se o algoritmo muda ou a conta cai, você perde tudo. Além disso, no Instagram as pessoas estão se distraindo; no Google + Site próprio, elas estão COM INTENÇÃO DE COMPRA.',
                        ],
                        'concepts' => [
                            '"Só uso Instagram / Indicação": Indicação é ótima, mas não é previsível nem escalável. E quem recebe sua indicação pesquisa seu nome no Google antes de ligar — se não acha site profissional, esfria.',
                            '"Já tenho site": Ótimo! O objetivo não é "ter um site por ter", e sim ter uma página que carrega rápido no celular e transforma visitas em conversas no WhatsApp. Olha a comparação lado a lado que fiz.',
                            '"Meu sobrinho/amigo faz mais barato": Analogia médica — se você precisa de uma cirurgia, escolhe o mais barato ou o especialista que garante resultado? Site lento e sem copy sai caro porque queima seus clientes todos os dias.',
                        ],
                        'walkthrough' => [
                            'Abra lado a lado o site antigo do cliente e o Preview Mobile (375px) gerado no MaxLeadPro.',
                            'Mostre 3 diferenças concretas: clareza da proposta nos primeiros 3 segundos, contraste de leitura e botão de WhatsApp sempre acessível.',
                        ],
                        'script' => [
                            'title' => 'Quebra: "Só uso Instagram e boca a boca"',
                            'body' => 'O boca a boca prova que seu serviço é excelente! O ponto é que 8 em cada 10 pessoas que recebem uma indicação pesquisam o nome da empresa no Google antes de chamar. Ter uma página profissional garante que você não perca essas indicações e ainda abra um segundo canal previsível de vendas.',
                        ],
                        'quiz' => [
                            'question' => 'Qual é o melhor argumento contra a objeção "Não preciso de site, só uso Instagram"?',
                            'options' => [
                                'Dizer que o Instagram vai acabar amanhã.',
                                'Explicar a diferença entre terreno alugado (rede social/distração) e ativo próprio (Google/intenção de compra), além da validação de credibilidade para quem recebe indicação.',
                                'Falar termos técnicos como DNS, SSL e servidor Apache.',
                                'Concordar e desistir da venda.',
                            ],
                            'correct' => 1,
                            'explanation' => 'A analogia de terreno alugado vs. ativo próprio + comportamento de busca no Google conecta diretamente com a dor real do empresário.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'm6-fechamento-escala',
                'number' => 6,
                'title' => 'Fechamento, Contratos, Minuta PDF & Rotina de Escala',
                'subtitle' => 'Da demonstração ao contrato assinado e ao crescimento consistente do MRR.',
                'icon' => 'fa-trophy',
                'color' => '#EC4899',
                'steps' => [
                    [
                        'slug' => 'm6-fechamento-ancoragem',
                        'title' => 'Roteiro da Reunião de Fechamento em 15 Minutos',
                        'subtitle' => 'Estrutura em 4 blocos usando o Preview Responsivo ao vivo.',
                        'duration_min' => 5,
                        'xp_base' => 100,
                        'platform_route' => 'admin.page-generator.generated',
                        'platform_label' => 'Preparar Preview de Reunião',
                        'screenshot' => 'images/training/05-generated-pages.png',
                        'analogy' => [
                            'market' => 'Piloto com Checklist de Decolagem',
                            'text' => 'Pilotos experientes nunca decolam "no improviso". Uma call de 15 minutos com roteiro em 4 blocos mantém você no controle da conversa, evita enrolação e conduz naturalmente ao fechamento.',
                        ],
                        'concepts' => [
                            'Bloco 1 (3 min) · Diagnóstico: "Hoje, de onde vêm a maioria dos seus clientes e qual sua meta de crescimento nos próximos 90 dias?"',
                            'Bloco 2 (5 min) · Demonstração Viva: Compartilhe a tela em Páginas Geradas → Preview (mostre Mobile 375px e Desktop) e destaque cores, fotos e CTA de WhatsApp.',
                            'Bloco 3 (4 min) · Oferta & Ancoragem de ROI: Apresente 2 planos (LP + Recorrência vs. LP Express) e faça a conta de quantos clientes pagam o projeto.',
                            'Bloco 4 (3 min) · Fechamento Assumido: "Entre o plano Mensal Completo e o Express, qual faz mais sentido começarmos hoje?" — e já abra a Minuta do Contrato.',
                        ],
                        'walkthrough' => [
                            'Antes da reunião, abra a aba Páginas Geradas já com o Preview carregado e testado.',
                            'Se o cliente pedir para trocar uma frase ou cor durante a call, abra o modal "Variáveis", altere AO VIVO e clique em Salvar — isso gera efeito "UAU" imediato!',
                        ],
                        'script' => [
                            'title' => 'Pergunta de Fechamento Assumido',
                            'body' => 'Como a base da sua página já está pronta e você gostou do visual, podemos publicar esta semana ainda. Prefere começar com o pacote completo (Página + Tráfego mensal) ou iniciar pela estrutura da Landing Page agora?',
                        ],
                        'quiz' => [
                            'question' => 'Durante a call, o cliente diz "gostei muito, só mudaria o título principal". Qual recurso do MaxLeadPro gera o maior impacto de fechamento na hora?',
                            'options' => [
                                'Dizer que só muda depois que ele pagar 100% adiantado.',
                                'Abrir o botão "Variáveis" em Páginas Geradas, atualizar o título ao vivo em segundos e mostrar o preview atualizado na mesma reunião.',
                                'Encerrar a reunião e remarcar para o mês seguinte.',
                                'Excluir a página.',
                            ],
                            'correct' => 1,
                            'explanation' => 'Editar a variável ao vivo demonstra agilidade extrema e faz o cliente co-criar a própria página — aumentando drasticamente o compromisso de compra.',
                        ],
                    ],
                    [
                        'slug' => 'm6-contratos-minuta',
                        'title' => 'Contratos, Minuta PDF Instantânea & Controle de MRR',
                        'subtitle' => 'Velocidade na formalização evita que o cliente esfrie após o "sim".',
                        'duration_min' => 5,
                        'xp_base' => 100,
                        'platform_route' => 'admin.financial',
                        'platform_label' => 'Abrir Contratos & Ganhos',
                        'screenshot' => 'images/training/08-financial.png',
                        'analogy' => [
                            'market' => 'Ferro Quente na Bigorna',
                            'text' => 'O ferreiro molda o aço enquanto está quente. Se o cliente disse "vamos fechar" às 15h e você só manda o contrato 3 dias depois, o entusiasmo esfriou. No MaxLeadPro, a Minuta sai pronta em 10 segundos.',
                        ],
                        'concepts' => [
                            'Em Contratos & Ganhos (/admin/financial), você pode criar um contrato para QUALQUER lead da base clicando em "+ Novo Contrato / Proposta".',
                            'Preencha Ticket Mensal, Vigência (meses), Data de Início e Escopo — o sistema calcula automaticamente MRR, ARR (projeção anual) e o gráfico de Ganhos por Nicho.',
                            'Clique em "Minuta" para gerar o Contrato de Prestação de Serviços Digitais já preenchido com dados da agência e do cliente, pronto para imprimir ou salvar em PDF.',
                        ],
                        'walkthrough' => [
                            'Acesse 5. Contratos & Ganhos (/admin/financial) ou a aba "Contrato" no Painel Unificado.',
                            'Cadastre o valor mensal, vigência e escopo e defina status como "Ativo" (ou "Proposta" enquanto aguarda assinatura).',
                            'Clique em "Minuta" para gerar o PDF e enviar na mesma hora ao cliente.',
                            'Após assinado, anexe o PDF/DOC no campo de anexo para manter tudo auditável.',
                        ],
                        'script' => [
                            'title' => 'Envio Rápido da Minuta pós-reunião',
                            'body' => 'Excelente decisão, [nome]! Já deixei a minuta do nosso contrato pronta com exatamente o escopo e prazo que combinamos. Estou enviando em PDF aqui — assim que der o ok, já iniciamos a publicação hoje mesmo!',
                        ],
                        'quiz' => [
                            'question' => 'Qual é a vantagem de gerar a Minuta de Contrato diretamente pelo Módulo Financeiro do MaxLeadPro logo após o "sim" do cliente?',
                            'options' => [
                                'Nenhuma, é melhor esperar uma semana.',
                                'Formaliza em segundos enquanto o entusiasmo está no pico, reduz desistências (no-show pós-venda) e já alimenta o MRR/ARR da agência.',
                                'Serve apenas para deletar o lead.',
                                'Impede o cliente de ler o escopo.',
                            ],
                            'correct' => 1,
                            'explanation' => 'Rapidez na formalização elimina o esfriamento pós-reunião e garante visibilidade real de MRR e receita por nicho.',
                        ],
                    ],
                    [
                        'slug' => 'm6-rotina-campeao',
                        'title' => 'Rotina Diária 30-20-10-2 do Vendedor Insano',
                        'subtitle' => 'Consistência matemática que transforma esforço em metas batidas todo mês.',
                        'duration_min' => 5,
                        'xp_base' => 100,
                        'platform_route' => 'admin.dashboard',
                        'platform_label' => 'Voltar ao Painel Geral',
                        'screenshot' => 'images/training/01-dashboard.png',
                        'analogy' => [
                            'market' => 'Atleta de Alta Performance',
                            'text' => 'Campeões não dependem de "estar inspirado" — eles seguem um plano de treino diário mensurável. Vendas é matemática aplicada com constância.',
                        ],
                        'concepts' => [
                            'Fórmula 30-20-10-2 diária no MaxLeadPro: 30 novos leads captados → 20 qualificados (Tier S/A) e/ou LPs geradas → 10 abordagens personalizadas + follow-ups no Kanban → 2 reuniões/propostas enviadas por dia.',
                            'Manhã (09h–12h): Captação + Deduplicação + Geração de Prévias Visuais + Primeiras abordagens nos Tier S/A.',
                            'Tarde (14h–18h): Follow-ups D+2/D+5 no Kanban + Calls de 15 min com Preview Responsivo + Emissão de Minutas.',
                            'Sempre que travar em qualquer etapa, use o botão flutuante "Nova dúvida" aqui no treinamento para registrar e evoluir com a liderança.',
                        ],
                        'walkthrough' => [
                            'Use o stepper do topo (1 → 2 → 3 → 4 → 5) todos os dias como checklist vivo.',
                            'Revise sua taxa de conversão toda sexta no Painel Executivo e no Financeiro.',
                            'Consulte a aba "Guia Visual (Prints)" deste treinamento sempre que quiser relembrar qualquer botão ou filtro.',
                        ],
                        'script' => [
                            'title' => 'Compromisso de Execução Diária',
                            'body' => '30 captados → 20 ranqueados/prévias → 10 abordagens + follow-ups → 2 propostas/dia = 40+ propostas/mês. Com apenas 20% de fechamento, são 8 novos contratos/mês escalando seu MRR!',
                        ],
                        'quiz' => [
                            'question' => 'Na rotina diária 30-20-10-2 com o MaxLeadPro, por que gerar volume consistente de propostas todos os dias garante previsibilidade de faturamento?',
                            'options' => [
                                'Porque transforma vendas em um processo matemático previsível (funil + taxa de conversão), eliminando a montanha-russa de depender só de indicações.',
                                'Porque dispensa atendimento ao cliente.',
                                'Porque funciona apenas um dia por mês.',
                                'Porque substitui a qualificação de leads.',
                            ],
                            'correct' => 0,
                            'explanation' => 'Volume qualificado + prévia visual + follow-up disciplinado cria previsibilidade real de vendas e crescimento composto de MRR.',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Flatten all steps in sequential order with module metadata attached.
     */
    public function getAllSteps(): array
    {
        $all = [];
        $globalIndex = 1;
        foreach ($this->getModules() as $mod) {
            foreach ($mod['steps'] as $step) {
                $step['module_slug'] = $mod['slug'];
                $step['module_number'] = $mod['number'];
                $step['module_title'] = $mod['title'];
                $step['module_color'] = $mod['color'];
                $step['global_order'] = $globalIndex++;
                $all[] = $step;
            }
        }
        return $all;
    }

    public function findStep(string $stepSlug): ?array
    {
        foreach ($this->getAllSteps() as $step) {
            if ($step['slug'] === $stepSlug) {
                return $step;
            }
        }
        return null;
    }

    /**
     * Visual Reinforcement Guide with real captured screenshots ("prints") of every screen.
     */
    public function getVisualGuide(): array
    {
        return [
            [
                'id' => '01-dashboard',
                'step_tag' => 'Visão Geral',
                'title' => 'Painel Executivo (5 Pilares)',
                'route' => 'admin.dashboard',
                'image' => 'images/training/01-dashboard.png',
                'summary' => 'Central de comando com os 5 pilares (Clientes, Páginas, Modelos, Contatos e Templates), gráfico do Funil, distribuição de Nível de Consciência e Ranking Prioritário.',
                'how_to_use' => [
                    'Confira os 5 cards do topo para medir saúde da operação (MRR, LPs prontas e base de contatos).',
                    'Clique em qualquer faixa do gráfico de Consciência para abrir a base já filtrada naquele nível.',
                    'Clique diretamente em um lead do Ranking Prioritário (Tier S/A) para abrir o Painel Unificado.',
                ],
                'pro_tip' => 'Comece todo turno verificando "Em Proposta (R$)" e "Duplicatas Detectadas" na faixa operacional.',
            ],
            [
                'id' => '02-capture',
                'step_tag' => 'Etapa 1 · Captar',
                'title' => 'Captação de Leads em Tempo Real',
                'route' => 'admin.capture',
                'image' => 'images/training/02-capture.png',
                'summary' => 'Motor de extração compatível com Google Places API (New) e Legacy, com controle de meta, delay, localização/raio, botão de parada e deduplicação automática.',
                'how_to_use' => [
                    'Informe um termo cirúrgico no formato "[Nicho de alto ticket] em [Bairro/Cidade]".',
                    'Defina a meta de novos leads (ex: 20) e clique em "Iniciar Captação Guiada".',
                    'Acompanhe no Terminal o Tier e o Score de cada empresa salva e clique em "Avançar para Etapa 2" ao terminar.',
                ],
                'pro_tip' => 'Use o histórico à direita para repetir buscas em bairros vizinhos e ampliar a cobertura sem duplicar registros.',
            ],
            [
                'id' => '03-leads-ranking',
                'step_tag' => 'Etapa 2 · Ranking & Base',
                'title' => 'Base de Leads, Filtros Avançados & Duplicatas',
                'route' => 'admin.leads',
                'image' => 'images/training/03-leads-ranking.png',
                'summary' => 'Consulta total ao banco com 10+ filtros combináveis (Tier, Nível de Consciência, Nicho, DDD, Site, Status, Possui LP, Contatos, Score), exportação CSV, cadastro manual e auditoria de duplicatas.',
                'how_to_use' => [
                    'Ordene por "Ranking · Maior Score Primeiro" para focar nos leads Tier S e A.',
                    'Use o botão "Recalcular Ranking" sempre que importar ou atualizar lotes grandes.',
                    'Clique em qualquer linha para abrir o Painel Unificado com breakdown completo do Score.',
                ],
                'pro_tip' => 'Combine "Sem Site ou Genérico" + "Com Telefone" + "Sem LP gerada" para achar a mina de ouro de vendas rápidas.',
            ],
            [
                'id' => '04-page-generator',
                'step_tag' => 'Etapa 3 · Estúdio',
                'title' => 'Estúdio de Páginas (Fila de Leads & URL Direta)',
                'route' => 'admin.page-generator',
                'image' => 'images/training/04-page-generator.png',
                'summary' => 'Gere landing pages responsivas selecionando leads da fila OU colando qualquer URL direta. O WebSniffer extrai cores, logo, fotos (object-fit: cover) e textos automaticamente.',
                'how_to_use' => [
                    'Escolha a origem: aba "Fila de Leads" ou aba "Link / URL Direta".',
                    'Selecione um dos 3 modelos (Editorial Premium, Corporativo Executive ou Landing Express Pro) e veja o mockup ao vivo.',
                    'Teste a responsividade nos botões Mobile (375px), Tablet, Note e Full antes de expandir ou copiar o link.',
                ],
                'pro_tip' => 'Para indicações fora do Google Maps, cole a URL direto na aba "Link / URL Direta" — o lead já entra pontuado e sem duplicar!',
            ],
            [
                'id' => '05-generated-pages',
                'step_tag' => 'Etapa 3 · Galeria',
                'title' => 'Galeria de Páginas Geradas & Editor de Variáveis',
                'route' => 'admin.page-generator.generated',
                'image' => 'images/training/05-generated-pages.png',
                'summary' => 'Visualize todas as LPs criadas com paleta de cores extraída, capa em proporção 16:9, Preview Deliberado multi-dispositivo e Editor de Variáveis ao vivo.',
                'how_to_use' => [
                    'Filtre por cliente, modelo ou nicho na barra superior.',
                    'Clique em "Preview" para abrir o dock responsivo com Mobile/Tablet/Note/Full.',
                    'Clique em "Variáveis" para personalizar textos, cores primárias, logo ou imagem hero ao vivo na frente do cliente.',
                ],
                'pro_tip' => 'Alterar um título ou cor ao vivo durante a call usando "Variáveis" cria efeito imediato de posse e acelera o fechamento.',
            ],
            [
                'id' => '06-prospecting-kanban',
                'step_tag' => 'Etapa 4 · Prospecção',
                'title' => 'Funil Kanban de Prospecção (7 Fases)',
                'route' => 'admin.prospecting',
                'image' => 'images/training/06-prospecting-kanban.png',
                'summary' => 'Operação visual de vendas com drag-and-drop fluido, filtros por nicho/DDD/Score/Consciência, selo de LP Pronta e disparo inteligente no WhatsApp.',
                'how_to_use' => [
                    'Clique em "WhatsApp" no card para gerar o script automático (com Spintax + link da LP) e mover o lead para Contato Inicial.',
                    'Arraste os cards conforme o avanço da negociação — o Score e o Nível de Consciência atualizam automaticamente.',
                    'Ao mover para "Proposta Enviada", aproveite o Painel Unificado que abre automaticamente na aba Contrato.',
                ],
                'pro_tip' => 'Mantenha zero cards parados há mais de 3 dias em "Contato Inicial" ou "Respondeu" usando a cadência D+2/D+5.',
            ],
            [
                'id' => '07-message-templates',
                'step_tag' => 'Etapa 4 · Scripts',
                'title' => 'Templates WhatsApp com Spintax & Preview',
                'route' => 'admin.messages',
                'image' => 'images/training/07-message-templates.png',
                'summary' => 'Biblioteca de scripts organizados por 6 cenários comerciais com rotação automática pelo menor uso, variáveis [nome], [nicho], [link_pagina] e preview de celular ao vivo.',
                'how_to_use' => [
                    'Escolha o cenário alvo (ex: Sem Site, Site Genérico, Perfil Completo).',
                    'Use chaves `{opção 1|opção 2}` para criar variações anti-spam e teste no celular virtual à esquerda.',
                    'Ative ou pause templates conforme a taxa de resposta observada no dia a dia.',
                ],
                'pro_tip' => 'Mantenha pelo menos 3 variações ativas por cenário para reduzir drasticamente qualquer risco de restrição no WhatsApp.',
            ],
            [
                'id' => '08-financial',
                'step_tag' => 'Etapa 5 · Fechamento',
                'title' => 'Contratos, Minuta PDF & Análise de Ganhos',
                'route' => 'admin.financial',
                'image' => 'images/training/08-financial.png',
                'summary' => 'Gestão completa de contratos com MRR, ARR, Ticket Médio, Pipeline em Proposta, gráfico de Ganhos por Nicho e gerador de Minuta pronta para PDF.',
                'how_to_use' => [
                    'Clique em "+ Novo Contrato / Proposta" para vincular valor, vigência e escopo a qualquer lead da base.',
                    'Clique em "Minuta" na tabela para abrir o contrato formatado e salvar em PDF na hora.',
                    'Ao marcar o status como "Ativo", o valor entra automaticamente no MRR e o lead avança para Fechado.',
                ],
                'pro_tip' => 'Envie a Minuta em PDF nos primeiros 10 minutos após o "sim" verbal para blindar o fechamento.',
            ],
            [
                'id' => '09-unified-panel',
                'step_tag' => 'Acesso Rápido',
                'title' => 'Painel Unificado do Lead (4 Abas)',
                'route' => 'admin.leads',
                'image' => 'images/training/09-unified-panel.png',
                'summary' => 'Drawer lateral acessível de qualquer tabela ou card Kanban: reúne Perfil + Breakdown do Score, Páginas Geradas com preview ao vivo, Contrato e Timeline de Histórico.',
                'how_to_use' => [
                    'Clique em qualquer lead no Dashboard, na Base ou no Kanban para abrir o Painel Unificado.',
                    'Na aba Perfil, leia a "Próxima Ação" recomendada e as 4 barras do Score.',
                    'Troque para a aba Páginas ou Contrato para agir sem perder o contexto da tela atual.',
                ],
                'pro_tip' => 'Use o Painel Unificado durante ligações para ter histórico, link da LP e botão de Minuta a 1 clique.',
            ],
        ];
    }

    /**
     * Compute complete gamification profile for a user based on TrainingProgress records.
     */
    public function computeUserStats(Collection $progressRows): array
    {
        $allSteps = $this->getAllSteps();
        $totalSteps = count($allSteps);
        $bySlug = $progressRows->keyBy('step_slug');

        $completedRows = $progressRows->where('status', 'completed');
        $completedCount = $completedRows->count();
        $totalXp = (int) $progressRows->sum('xp_earned');
        $totalBacktracks = (int) $progressRows->sum('backtracks_count');
        $perfectFlowSteps = $completedRows->where('backtracks_count', 0)->count();
        $difficultiesCount = $progressRows->where('difficulty_flagged', true)->count();

        $quizAnswered = $progressRows->whereNotNull('quiz_correct');
        $quizCorrectCount = $quizAnswered->where('quiz_correct', true)->count();
        $assertivenessPct = $quizAnswered->count() > 0
            ? (int) round(($quizCorrectCount / $quizAnswered->count()) * 100)
            : 100;

        $completionPct = $totalSteps > 0 ? (int) round(($completedCount / $totalSteps) * 100) : 0;

        // Flow Integrity Score: penalizes unnecessary backtracks, rewards linear mastery
        $flowEfficiencyPct = $completedCount > 0
            ? (int) round(($perfectFlowSteps / $completedCount) * 100)
            : 100;

        // Determine Rank & Next Rank
        $currentRank = self::RANKS[0];
        $nextRank = self::RANKS[1] ?? null;
        foreach (self::RANKS as $idx => $rank) {
            if ($totalXp >= $rank['min_xp']) {
                $currentRank = $rank;
                $nextRank = self::RANKS[$idx + 1] ?? null;
            }
        }

        $rankProgressPct = 100;
        if ($nextRank) {
            $span = max(1, $nextRank['min_xp'] - $currentRank['min_xp']);
            $rankProgressPct = min(100, (int) round((($totalXp - $currentRank['min_xp']) / $span) * 100));
        }

        // Unlockable Badges
        $m3Done = collect($allSteps)->where('module_slug', 'm3-estudio-paginas')
            ->every(fn ($s) => ($bySlug[$s['slug']]->status ?? null) === 'completed');
        $m5Done = collect($allSteps)->where('module_slug', 'm5-vendas-objecoes')
            ->every(fn ($s) => ($bySlug[$s['slug']]->status ?? null) === 'completed');

        $badges = [
            [
                'id' => 'primeiro_passo',
                'title' => 'Primeiro Passo',
                'desc' => 'Concluiu a primeira etapa da jornada.',
                'icon' => 'fa-flag-checkered',
                'color' => '#38BDF8',
                'unlocked' => $completedCount >= 1,
            ],
            [
                'id' => 'fluxo_perfeito',
                'title' => 'Fluxo Perfeito',
                'desc' => 'Completou 5+ passos sem clicar em "Voltar".',
                'icon' => 'fa-bolt',
                'color' => '#22D3EE',
                'unlocked' => $perfectFlowSteps >= 5,
            ],
            [
                'id' => 'atirador_elite',
                'title' => 'Assertividade Elite',
                'desc' => 'Manteve ≥ 90% de acertos em 6+ quizzes.',
                'icon' => 'fa-bullseye',
                'color' => '#10B981',
                'unlocked' => $quizAnswered->count() >= 6 && $assertivenessPct >= 90,
            ],
            [
                'id' => 'mestre_sniffer',
                'title' => 'Mestre do Sniffer',
                'desc' => 'Dominou 100% do Módulo 3 (Estúdio de Páginas).',
                'icon' => 'fa-wand-magic-sparkles',
                'color' => '#7C5CFF',
                'unlocked' => $m3Done,
            ],
            [
                'id' => 'quebra_objecoes',
                'title' => 'Quebrador de Objeções',
                'desc' => 'Dominou 100% do Módulo 5 (Playbook Comercial).',
                'icon' => 'fa-shield-halved',
                'color' => '#F59E0B',
                'unlocked' => $m5Done,
            ],
            [
                'id' => 'certificado_insano',
                'title' => 'Mestre Insano 1.0',
                'desc' => 'Concluiu 100% de todas as 18 etapas do treinamento.',
                'icon' => 'fa-trophy',
                'color' => '#EC4899',
                'unlocked' => $completedCount >= $totalSteps && $totalSteps > 0,
            ],
        ];

        return [
            'total_steps' => $totalSteps,
            'completed_steps' => $completedCount,
            'completion_pct' => $completionPct,
            'total_xp' => $totalXp,
            'assertiveness_pct' => $assertivenessPct,
            'quiz_correct' => $quizCorrectCount,
            'quiz_total' => $quizAnswered->count(),
            'total_backtracks' => $totalBacktracks,
            'perfect_flow_steps' => $perfectFlowSteps,
            'flow_efficiency_pct' => $flowEfficiencyPct,
            'difficulties_count' => $difficultiesCount,
            'rank' => $currentRank,
            'next_rank' => $nextRank,
            'rank_progress_pct' => $rankProgressPct,
            'badges' => $badges,
            'badges_unlocked' => collect($badges)->where('unlocked', true)->count(),
        ];
    }
}
