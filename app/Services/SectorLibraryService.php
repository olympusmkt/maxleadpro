<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Catálogo de setores (nichos) usado para deixar as páginas geradas
 * dentro do contexto real do cliente.
 *
 * ─ Imagens: arquivos em public/images/setores seguindo o padrão
 *   {setor}-hero.jpg, {setor}-sobre.jpg, {setor}-servicos.jpg, {setor}-cta.jpg
 *   (aceita .jpg, .jpeg, .png, .webp e .avif).
 *
 * ─ Conteúdo: cada setor traz serviços, benefícios, headline e textos
 *   padrão que são usados apenas quando o site do cliente não oferece
 *   material suficiente.
 *
 * Para adicionar um novo setor basta:
 *   1. criar as imagens com o prefixo do slug dentro de public/images/setores;
 *   2. (opcional) adicionar o slug em SECTORS com palavras-chave e playbook.
 * Arquivos novos são descobertos automaticamente pelo nome.
 */
class SectorLibraryService
{
    public const DEFAULT_SECTOR = 'generico';

    /**
     * Setores conhecidos. A ordem importa: setores mais específicos primeiro.
     */
    public static function sectors(): array
    {
        return [
            'advogado' => [
                'label' => 'Advocacia',
                'accent' => '#1E3A5F',
                'icon' => 'fa-scale-balanced',
                'keywords' => ['advogado', 'advocacia', 'juridico', 'juridica', 'direito', 'jurisconsulto', 'superendividamento', 'oab'],
                'hero_tag' => 'Advocacia & Consultoria Jurídica',
                'headline' => 'Segurança jurídica para decidir com tranquilidade',
                'about_title' => 'Estratégia jurídica com atendimento próximo',
                'about_text' => 'Atuamos de forma preventiva e contenciosa, traduzindo o juridiquês em decisões claras. Cada caso é analisado individualmente, com transparência sobre prazos, riscos e caminhos possíveis.',
                'benefits' => [
                    'Análise técnica e individualizada de cada caso',
                    'Comunicação clara sobre prazos e próximos passos',
                    'Atuação preventiva para reduzir riscos jurídicos',
                    'Sigilo absoluto e atendimento personalizado',
                ],
                'services' => [
                    ['Consultoria Jurídica', 'Orientação estratégica para pessoas físicas e empresas antes de qualquer decisão importante.'],
                    ['Ações Cíveis e Contratos', 'Elaboração, revisão e defesa em contratos, cobranças e relações civis.'],
                    ['Direito Trabalhista', 'Defesa de empregados e empregadores com foco em acordos seguros e compliance.'],
                    ['Direito de Família', 'Divórcio, guarda, alimentos e inventário conduzidos com discrição e sensibilidade.'],
                    ['Direito Empresarial', 'Estruturação societária, contratos e proteção patrimonial para o seu negócio.'],
                    ['Superendividamento', 'Renegociação de dívidas e defesa do consumidor para recuperar o equilíbrio financeiro.'],
                ],
            ],
            'dentista' => [
                'label' => 'Odontologia',
                'accent' => '#0EA5E9',
                'icon' => 'fa-tooth',
                'keywords' => ['dentista', 'odontologia', 'odonto', 'dental', 'implante', 'ortodontia', 'invisalign', 'endodontia', 'periodontia', 'clinica odontologica'],
                'hero_tag' => 'Odontologia & Estética Dental',
                'headline' => 'Seu sorriso cuidado por especialistas',
                'about_title' => 'Tecnologia e cuidado em cada detalhe',
                'about_text' => 'Unimos diagnóstico preciso, tecnologia atual e um atendimento acolhedor para que cada consulta seja tranquila. O plano de tratamento é explicado etapa por etapa, sem surpresas.',
                'benefits' => [
                    'Diagnóstico digital e plano de tratamento transparente',
                    'Materiais de alta qualidade e protocolos atualizados',
                    'Ambiente acolhedor e equipe especializada',
                    'Parcelamento e horários flexíveis',
                ],
                'services' => [
                    ['Avaliação Odontológica', 'Exame completo, radiografia digital e plano de tratamento personalizado.'],
                    ['Implantes Dentários', 'Reposição de dentes com implantes de titânio e acompanhamento pós-operatório.'],
                    ['Clareamento Dental', 'Protocolos seguros para um sorriso mais claro mantendo a saúde do esmalte.'],
                    ['Ortodontia & Invisalign', 'Alinhadores e aparelhos modernos para corrigir o sorriso com conforto.'],
                    ['Próteses e Reabilitação', 'Recuperação estética e funcional da mordida com próteses sob medida.'],
                    ['Prevenção & Limpeza', 'Profilaxia, aplicação de flúor e orientação para evitar problemas futuros.'],
                ],
            ],
            'estetica' => [
                'label' => 'Estética & Harmonização',
                'accent' => '#C2557A',
                'icon' => 'fa-spa',
                'keywords' => ['estetica', 'harmonizacao', 'botox', 'preenchimento', 'laser', 'depilacao', 'skin', 'facial', 'corporal', 'biomedico esteta', 'esteticista'],
                'hero_tag' => 'Estética Avançada & Bem-estar',
                'headline' => 'Realce sua melhor versão com naturalidade',
                'about_title' => 'Beleza com técnica, segurança e naturalidade',
                'about_text' => 'Cada protocolo é desenhado para valorizar os traços únicos de cada pessoa. Trabalhamos com avaliação criteriosa, produtos certificados e acompanhamento próximo em todas as etapas.',
                'benefits' => [
                    'Avaliação personalizada antes de qualquer procedimento',
                    'Protocolos seguros com produtos certificados',
                    'Resultados naturais e progressivos',
                    'Acompanhamento e orientação pós-procedimento',
                ],
                'services' => [
                    ['Harmonização Facial', 'Avaliação completa para equilibrar proporções com resultados sutis e naturais.'],
                    ['Toxina Botulínica', 'Suavização de linhas de expressão com técnica precisa e acompanhamento.'],
                    ['Preenchimento Facial', 'Restauração de volume e contorno com ácido hialurônico de alta qualidade.'],
                    ['Limpeza de Pele Profunda', 'Extração, hidratação e protocolos para devolver viço e saúde à pele.'],
                    ['Depilação a Laser', 'Tecnologia segura para redução definitiva dos pelos com conforto.'],
                    ['Protocolos Corporais', 'Tratamentos estéticos para contorno, celulite e firmeza da pele.'],
                ],
            ],
            'psicologo' => [
                'label' => 'Psicologia',
                'accent' => '#7C6FA8',
                'icon' => 'fa-brain',
                'keywords' => ['psicologo', 'psicologa', 'psicologia', 'terapia', 'psicanalise', 'psicoterapia', 'saude mental', 'ansiedade', 'depressao'],
                'hero_tag' => 'Psicologia Clínica & Acolhimento',
                'headline' => 'Um espaço seguro para se escutar',
                'about_title' => 'Terapia com escuta, respeito e método',
                'about_text' => 'O atendimento é conduzido em um ambiente sigiloso e sem julgamentos. Juntos, construímos caminhos para lidar com ansiedade, relações, luto, autoestima e os desafios de cada fase da vida.',
                'benefits' => [
                    'Escuta acolhedora e totalmente sigilosa',
                    'Atendimento individual, de casal ou online',
                    'Plano terapêutico construído com você',
                    'Flexibilidade de horários e sessões remotas',
                ],
                'services' => [
                    ['Terapia Individual', 'Sessões para compreender emoções, padrões e ampliar recursos internos.'],
                    ['Terapia de Casal', 'Espaço neutro para melhorar comunicação, vínculos e resolução de conflitos.'],
                    ['Ansiedade & Depressão', 'Acompanhamento estruturado para reduzir sintomas e recuperar qualidade de vida.'],
                    ['Infantojuvenil', 'Atendimento lúdico e orientação de pais para crianças e adolescentes.'],
                    ['Terapia Online', 'Sessões por vídeo com o mesmo cuidado e sigilo do atendimento presencial.'],
                    ['Avaliação Psicológica', 'Instrumentos técnicos para laudos, orientação profissional e diagnóstico.'],
                ],
            ],
            'medico' => [
                'label' => 'Saúde & Medicina',
                'accent' => '#0D9488',
                'icon' => 'fa-stethoscope',
                'keywords' => ['medico', 'medica', 'medicina', 'clinica', 'clinico', 'cardiologista', 'dermatologista', 'ginecologista', 'ortopedista', 'pediatra', 'saude', 'exames'],
                'hero_tag' => 'Saúde & Atendimento Especializado',
                'headline' => 'Cuidado especializado para a sua saúde',
                'about_title' => 'Atendimento humano com precisão técnica',
                'about_text' => 'Valorizamos o tempo e a história de cada paciente. As consultas são conduzidas com escuta atenta, explicações claras e acompanhamento contínuo, sempre com base em evidências científicas.',
                'benefits' => [
                    'Consultas com tempo adequado e escuta atenta',
                    'Diagnóstico baseado em evidências e exames precisos',
                    'Acompanhamento contínuo do tratamento',
                    'Equipe multidisciplinar e estrutura moderna',
                ],
                'services' => [
                    ['Consulta Especializada', 'Avaliação clínica completa com histórico detalhado e plano de cuidado.'],
                    ['Check-up Preventivo', 'Conjunto de exames e avaliações para detectar riscos precocemente.'],
                    ['Exames Complementares', 'Solicitação e interpretação de exames com explicação acessível.'],
                    ['Procedimentos Clínicos', 'Procedimentos ambulatoriais realizados com segurança e conforto.'],
                    ['Acompanhamento Contínuo', 'Retornos programados para ajustar o tratamento e monitorar resultados.'],
                    ['Telemedicina', 'Consultas por vídeo para quem precisa de agilidade sem sair de casa.'],
                ],
            ],
            'beleza' => [
                'label' => 'Beleza & Salão',
                'accent' => '#C084FC',
                'icon' => 'fa-scissors',
                'keywords' => ['salao', 'cabelereiro', 'cabeleireiro', 'beleza', 'barbearia', 'manicure', 'unhas', 'maquiagem', 'sobrancelha', 'estudio de beleza', 'penteados'],
                'hero_tag' => 'Beleza & Cuidado Pessoal',
                'headline' => 'Seu estilo nas mãos de quem entende',
                'about_title' => 'Beleza que valoriza a sua identidade',
                'about_text' => 'Do corte à coloração, cada atendimento começa com uma conversa para entender o que combina com você. Trabalhamos com produtos profissionais e técnicas atualizadas para um resultado que dura.',
                'benefits' => [
                    'Consultoria de imagem antes do serviço',
                    'Profissionais especializados e em atualização constante',
                    'Produtos de alta performance e acabamento impecável',
                    'Agendamento prático e atendimento pontual',
                ],
                'services' => [
                    ['Corte & Finalização', 'Cortes personalizados para o formato do rosto e rotina de cada cliente.'],
                    ['Coloração & Mechas', 'Técnicas modernas de cor, iluminado e correção de tom com proteção do fio.'],
                    ['Tratamento Capilar', 'Hidratação, reconstrução e cronograma para devolver saúde aos fios.'],
                    ['Manicure & Pedicure', 'Cuidado completo das unhas com acabamento duradouro e higiene rigorosa.'],
                    ['Design de Sobrancelhas', 'Mapeamento facial e design que harmoniza o olhar com naturalidade.'],
                    ['Maquiagem & Penteados', 'Produção completa para noivas, formaturas e eventos especiais.'],
                ],
            ],
            'arquiteto' => [
                'label' => 'Arquitetura & Interiores',
                'accent' => '#4B5563',
                'icon' => 'fa-couch',
                'keywords' => ['arquiteto', 'arquiteta', 'arquitetura', 'interiores', 'design de interiores', 'decoracao', 'paisagismo', 'urbanismo'],
                'hero_tag' => 'Arquitetura & Design de Interiores',
                'headline' => 'Espaços que traduzem a sua forma de viver',
                'about_title' => 'Projetos autorais do conceito à entrega',
                'about_text' => 'Desenvolvemos projetos que unem estética, funcionalidade e viabilidade de execução. Da primeira conversa ao acompanhamento de obra, cada decisão é documentada para o resultado sair como planejado.',
                'benefits' => [
                    'Briefing detalhado e projeto sob medida',
                    'Renderizações 3D antes da execução',
                    'Compatibilização com fornecedores e obra',
                    'Acompanhamento para preservar o projeto original',
                ],
                'services' => [
                    ['Projeto Arquitetônico', 'Estudo de layout, volumetria e documentação completa para construir ou reformar.'],
                    ['Design de Interiores', 'Ambientes funcionais com soluções de mobiliário, iluminação e acabamentos.'],
                    ['Projeto de Reforma', 'Planejamento de obra com cronograma, escopo e controle de custos.'],
                    ['Visualização 3D', 'Imagens realistas para aprovar cada ambiente antes de executar.'],
                    ['Aprovação Legal', 'Documentação e acompanhamento junto à prefeitura e condomínio.'],
                    ['Acompanhamento de Obra', 'Visitas técnicas e orientação para garantir fidelidade ao projeto.'],
                ],
            ],
            'imobiliaria' => [
                'label' => 'Imóveis & Locação',
                'accent' => '#0F766E',
                'icon' => 'fa-house-chimney',
                'keywords' => ['imobiliaria', 'imovel', 'imoveis', 'corretor', 'corretora', 'aluguel', 'locacao', 'incorporadora', 'condominio'],
                'hero_tag' => 'Imóveis para Comprar, Vender e Alugar',
                'headline' => 'O imóvel certo, com a segurança que você precisa',
                'about_title' => 'Negociação imobiliária sem dor de cabeça',
                'about_text' => 'Conhecemos a região, o mercado e cada detalhe do processo. Da busca ao contrato, cuidamos da documentação, da análise de crédito e do pós-venda para que a decisão seja tranquila.',
                'benefits' => [
                    'Portfólio atualizado com opções reais',
                    'Análise de crédito e documentação acompanhadas',
                    'Visitas agendadas no seu tempo',
                    'Assessoria completa até as chaves na mão',
                ],
                'services' => [
                    ['Compra de Imóveis', 'Seleção de opções alinhadas ao seu perfil, orçamento e localização.'],
                    ['Venda de Imóveis', 'Avaliação, anúncio profissional e negociação para vender com segurança.'],
                    ['Locação Residencial', 'Contratos, análise de inquilinos e administração da locação.'],
                    ['Avaliação de Imóveis', 'Estudo comparativo de mercado para chegar ao preço justo.'],
                    ['Financiamento', 'Apoio na simulação, documentação e aprovação junto ao banco.'],
                    ['Administração de Imóveis', 'Gestão de aluguéis, manutenção e repasses com transparência.'],
                ],
            ],
            'contador' => [
                'label' => 'Contabilidade',
                'accent' => '#1D4ED8',
                'icon' => 'fa-calculator',
                'keywords' => ['contador', 'contadora', 'contabilidade', 'contabil', 'fiscal', 'tributario', 'imposto de renda', 'irpf', 'escritorio contabil'],
                'hero_tag' => 'Contabilidade & Gestão Fiscal',
                'headline' => 'Sua empresa em dia, com decisões mais seguras',
                'about_title' => 'Contabilidade consultiva, não apenas obrigações',
                'about_text' => 'Vamos além das guias e declarações: interpretamos os números da sua empresa para apoiar decisões de crescimento, redução de impostos e organização financeira.',
                'benefits' => [
                    'Atendimento próximo e linguagem acessível',
                    'Planejamento tributário para pagar o justo',
                    'Prazos e obrigações sempre em dia',
                    'Relatórios gerenciais claros',
                ],
                'services' => [
                    ['Abertura de Empresa', 'Escolha do regime, constituição e enquadramento mais vantajoso.'],
                    ['Contabilidade Mensal', 'Escrituração, apuração de impostos e envio de obrigações acessórias.'],
                    ['Imposto de Renda', 'Declaração de pessoa física e jurídica com revisão de dados.'],
                    ['Folha de Pagamento', 'Admissões, rescisões, pró-labore e encargos processados corretamente.'],
                    ['Planejamento Tributário', 'Comparativo de regimes e estratégias legais para reduzir a carga fiscal.'],
                    ['Regularização de CNPJ', 'Resolução de pendências fiscais, parcelamentos e declarações atrasadas.'],
                ],
            ],
            'consultoria' => [
                'label' => 'Consultoria & Negócios',
                'accent' => '#C8794A',
                'icon' => 'fa-briefcase',
                'keywords' => ['consultoria', 'consultor', 'consultora', 'gestao', 'estrategia', 'negocios', 'financeira', 'financas', 'mentoria', 'coaching', 'credito', 'rating'],
                'hero_tag' => 'Consultoria Estratégica & Resultados',
                'headline' => 'Transforme diagnóstico em crescimento previsível',
                'about_title' => 'Método prático, decisões orientadas a dados',
                'about_text' => 'Entendemos o contexto do seu negócio, desenhamos o plano de ação e acompanhamos a execução. O objetivo é sair do diagnóstico com clareza e chegar em resultados mensuráveis.',
                'benefits' => [
                    'Diagnóstico profundo antes de propor soluções',
                    'Plano de ação com metas e indicadores',
                    'Acompanhamento próximo da execução',
                    'Soluções adaptadas ao tamanho do seu negócio',
                ],
                'services' => [
                    ['Diagnóstico Empresarial', 'Análise 360º de processos, finanças, vendas e posicionamento.'],
                    ['Planejamento Estratégico', 'Definição de objetivos, metas e prioridades para os próximos ciclos.'],
                    ['Otimização de Processos', 'Mapeamento e redesenho de rotinas para ganhar eficiência e reduzir custos.'],
                    ['Gestão Financeira', 'Fluxo de caixa, precificação, margem e controle de resultados.'],
                    ['Estruturação Comercial', 'Funil, metas, script de vendas e indicadores de performance.'],
                    ['Treinamentos & Mentoria', 'Capacitação da equipe e acompanhamento de lideranças.'],
                ],
            ],
            'tecnologia' => [
                'label' => 'Tecnologia & Software',
                'accent' => '#2563EB',
                'icon' => 'fa-code',
                'keywords' => ['tecnologia', 'software', 'sistema', 'desenvolvimento', 'programacao', 'aplicativo', 'startup', 'saas', 'automacao', 'iot'],
                'hero_tag' => 'Tecnologia sob medida para o seu negócio',
                'headline' => 'Sistemas que simplificam e escalam a sua operação',
                'about_title' => 'Desenvolvimento ágil com foco em resultado',
                'about_text' => 'Projetamos soluções digitais que resolvem problemas reais: menos planilhas, mais automação e integração. Trabalhamos com entregas incrementais e acompanhamento próximo do time.',
                'benefits' => [
                    'Escopo claro e entregas incrementais',
                    'Código documentado e fácil de evoluir',
                    'Integração com as ferramentas que você já usa',
                    'Suporte técnico após a entrega',
                ],
                'services' => [
                    ['Desenvolvimento Web', 'Sites, portais e plataformas responsivas com alta performance e SEO técnico.'],
                    ['Aplicativos Mobile', 'Apps nativos ou híbridos para Android e iOS com experiência fluida.'],
                    ['Sistemas Sob Medida', 'ERPs, CRMs e painéis administrativos desenhados para o seu processo.'],
                    ['Automação de Processos', 'Robôs e integrações para eliminar tarefas manuais repetitivas.'],
                    ['Integrações & APIs', 'Conexão segura entre sistemas, pagamentos e serviços externos.'],
                    ['Suporte & Evolução', 'Manutenção, monitoramento e evolução contínua da solução.'],
                ],
            ],
            'marketing' => [
                'label' => 'Marketing & Performance',
                'accent' => '#EA580C',
                'icon' => 'fa-chart-line',
                'keywords' => ['marketing', 'trafego', 'trafego pago', 'publicidade', 'agencia', 'seo', 'social media', 'midia', 'anuncios', 'performance', 'branding', 'digital'],
                'hero_tag' => 'Marketing Digital & Performance',
                'headline' => 'Mais alcance, mais contatos, mais vendas',
                'about_title' => 'Estratégia orientada a números reais',
                'about_text' => 'Cada campanha nasce de um diagnóstico e é otimizada com dados. Trabalhamos criatividade e performance juntas para atrair o público certo e gerar oportunidades qualificadas.',
                'benefits' => [
                    'Planejamento baseado em dados e testes',
                    'Relatórios claros de investimento e retorno',
                    'Criativos alinhados à identidade da marca',
                    'Otimização contínua de campanhas',
                ],
                'services' => [
                    ['Tráfego Pago', 'Campanhas no Google, Meta e TikTok com segmentação e otimização diária.'],
                    ['SEO & Conteúdo', 'Estratégia orgânica para aparecer no Google com intenção de compra.'],
                    ['Gestão de Redes Sociais', 'Conteúdo, calendário e relacionamento com a comunidade da marca.'],
                    ['Branding & Posicionamento', 'Identidade, narrativa e diferenciais que fazem a marca ser lembrada.'],
                    ['Landing Pages', 'Páginas de conversão rápidas, integradas a formulários e WhatsApp.'],
                    ['Analytics & BI', 'Painéis e métricas para acompanhar resultados com clareza.'],
                ],
            ],
            'educacao' => [
                'label' => 'Educação & Cursos',
                'accent' => '#E0A23E',
                'icon' => 'fa-graduation-cap',
                'keywords' => ['escola', 'curso', 'educacao', 'ensino', 'professor', 'treinamento', 'preparatorio', 'faculdade', 'idiomas', 'reforco', 'mentoria educacional'],
                'hero_tag' => 'Educação & Desenvolvimento',
                'headline' => 'Aprender com método muda o resultado',
                'about_title' => 'Ensino próximo, prático e transformador',
                'about_text' => 'Nossas turmas são conduzidas por profissionais com experiência de mercado. O conteúdo é aplicado de forma prática, com acompanhamento individual e materiais atualizados.',
                'benefits' => [
                    'Metodologia prática e focada no aluno',
                    'Professores com experiência real de mercado',
                    'Material atualizado e suporte contínuo',
                    'Turmas presenciais e online',
                ],
                'services' => [
                    ['Cursos Presenciais', 'Turmas reduzidas com prática guiada e certificado de conclusão.'],
                    ['Cursos Online', 'Aulas gravadas e encontros ao vivo para estudar no seu ritmo.'],
                    ['Mentoria Individual', 'Acompanhamento personalizado para acelerar o seu desenvolvimento.'],
                    ['Preparatório', 'Revisão intensiva e simulados para provas e concursos.'],
                    ['Reforço Escolar', 'Apoio pedagógico para superar dificuldades específicas.'],
                    ['Treinamento Corporativo', 'Capacitação sob medida para equipes e lideranças.'],
                ],
            ],
            'veterinario' => [
                'label' => 'Veterinária & Pet',
                'accent' => '#16A34A',
                'icon' => 'fa-paw',
                'keywords' => ['veterinario', 'veterinaria', 'pet', 'animal', 'animais', 'clinica veterinaria', 'consultorio veterinario', 'petshop', 'banho e tosa', 'veterinario'],
                'hero_tag' => 'Veterinária & Cuidado Animal',
                'headline' => 'Saúde e carinho para quem faz parte da família',
                'about_title' => 'Cuidado veterinário com amor e técnica',
                'about_text' => 'Atendemos com a mesma dedicação que você dedica ao seu pet. Consultas tranquilas, diagnóstico preciso e orientação clara para tutores em todas as fases da vida do animal.',
                'benefits' => [
                    'Atendimento acolhedor para pets e tutores',
                    'Diagnóstico e exames no mesmo local',
                    'Acompanhamento vacinal e preventivo',
                    'Emergências com equipe preparada',
                ],
                'services' => [
                    ['Consultas Veterinárias', 'Avaliação clínica completa com histórico e orientações para o tutor.'],
                    ['Vacinação', 'Protocolo vacinal para cães e gatos com carteira atualizada.'],
                    ['Exames Laboratoriais', 'Coleta e interpretação de exames com agilidade e precisão.'],
                    ['Cirurgias', 'Procedimentos eletivos e de urgência com monitoramento anestésico.'],
                    ['Banho & Tosa', 'Cuidado estético com produtos adequados e equipe treinada.'],
                    ['Odontologia Veterinária', 'Limpeza, tratamento e prevenção de problemas dentários.'],
                ],
            ],
            'fisioterapia' => [
                'label' => 'Fisioterapia & Pilates',
                'accent' => '#0F766E',
                'icon' => 'fa-person-walking',
                'keywords' => ['fisioterapia', 'fisioterapeuta', 'pilates', 'pilates clinico', 'reabilitacao', 'rpg', 'fisioterapia esportiva', 'crefito', 'clinica de fisioterapia', 'estudio de pilates', 'consultorio de fisioterapia'],
                'hero_tag' => 'Fisioterapia & Movimento',
                'headline' => 'Recupere o movimento e viva sem dor',
                'about_title' => 'Reabilitação com atenção individual',
                'about_text' => 'Cada plano começa por uma avaliação funcional completa e é ajustado à sua evolução, com sessões individuais e acompanhamento próximo.',
                'benefits' => [
                    'Avaliação funcional individualizada',
                    'Sessões sem superlotação',
                    'Equipamentos modernos e Pilates clínico',
                    'Acompanhamento contínuo da evolução',
                ],
                'services' => [
                    ['Fisioterapia Ortopédica', 'Tratamento de dores articulares, musculares e lesões com plano individualizado.'],
                    ['Pilates Clínico', 'Exercícios terapêuticos para força, mobilidade e controle postural.'],
                    ['Reabilitação Pós-Operatória', 'Acompanhamento gradual para recuperar movimento e confiança.'],
                    ['RPG / Coluna', 'Reeducação postural para dores lombares, cervicais e desequilíbrios.'],
                    ['Fisioterapia Esportiva', 'Prevenção e recuperação de lesões para voltar à atividade com segurança.'],
                    ['Atendimento Domiciliar', 'Sessões em casa para quem tem dificuldade de locomoção.'],
                ],
            ],
            'nutricao' => [
                'label' => 'Nutrição & Emagrecimento',
                'accent' => '#8B5E3C',
                'icon' => 'fa-apple-whole',
                'keywords' => ['nutricao', 'nutricionista', 'dieta', 'reeducacao alimentar', 'nutricao esportiva', 'crn', 'saude intestinal', 'emagrecimento saudavel', 'consultorio de nutricao'],
                'hero_tag' => 'Nutrição & Qualidade de Vida',
                'headline' => 'Nutrição personalizada para a sua rotina',
                'about_title' => 'Nutrição que cabe na vida real',
                'about_text' => 'O acompanhamento é construído a partir da sua rotina, preferências e orçamento, com ajustes contínuos e sem dietas genéricas.',
                'benefits' => [
                    'Plano alimentar adaptado à sua rotina',
                    'Acompanhamento presencial ou online',
                    'Suporte entre consultas',
                    'Foco em saúde e constância, sem extremos',
                ],
                'services' => [
                    ['Emagrecimento Saudável', 'Plano individualizado, sem restrições extremas, com foco em constância.'],
                    ['Hipertrofia e Nutrição Esportiva', 'Estratégia alimentar para performance, recuperação e ganho de massa.'],
                    ['Saúde Intestinal e Metabólica', 'Cuidado nutricional para desconfortos digestivos e exames alterados.'],
                    ['Reeducação Alimentar', 'Mudança gradual de hábitos, com cardápio possível e sustentável.'],
                    ['Saúde da Mulher e Gestação', 'Acompanhamento em gestação, amamentação e climatério.'],
                    ['Nutrição na Infância', 'Orientação alimentar para crianças e adolescentes com a família.'],
                ],
            ],
            'academia' => [
                'label' => 'Fitness & Bem-estar',
                'accent' => '#DC2626',
                'icon' => 'fa-dumbbell',
                'keywords' => ['academia', 'fitness', 'personal', 'crossfit', 'musculacao', 'pilates', 'yoga', 'treino', 'funcional', 'emagrecimento', 'estudio de treinamento'],
                'hero_tag' => 'Treinamento & Qualidade de Vida',
                'headline' => 'Treine com acompanhamento e evolua de verdade',
                'about_title' => 'Resultado com método e segurança',
                'about_text' => 'Nossos treinos são planejados por profissionais que acompanham sua evolução. Avaliação física, periodização e orientação constante para você treinar com segurança e chegar mais rápido ao objetivo.',
                'benefits' => [
                    'Avaliação física e plano individualizado',
                    'Professores presentes em todos os treinos',
                    'Estrutura completa e equipamentos modernos',
                    'Acompanhamento de evolução e metas',
                ],
                'services' => [
                    ['Musculação', 'Treino periodizado para força, hipertrofia e condicionamento.'],
                    ['Personal Trainer', 'Acompanhamento individual com foco no seu objetivo específico.'],
                    ['Treino Funcional', 'Circuitos dinâmicos para condicionamento, mobilidade e resistência.'],
                    ['Emagrecimento', 'Protocolo combinando treino, avaliação e orientação nutricional.'],
                    ['Avaliação Física', 'Bioimpedância, medidas e histórico para acompanhar a evolução.'],
                    ['Pilates & Mobilidade', 'Aulas para postura, flexibilidade e prevenção de lesões.'],
                ],
            ],
            'restaurante' => [
                'label' => 'Gastronomia & Alimentação',
                'accent' => '#B45309',
                'icon' => 'fa-utensils',
                'keywords' => ['restaurante', 'lanchonete', 'pizzaria', 'hamburgueria', 'cafe', 'cafeteria', 'gastronomia', 'delivery', 'boteco', 'padaria', 'sushi', 'churrascaria', 'confeitaria'],
                'hero_tag' => 'Gastronomia & Experiência',
                'headline' => 'Sabor que transforma o seu dia',
                'about_title' => 'Ingredientes selecionados, receitas com identidade',
                'about_text' => 'Cozinhamos com ingredientes frescos e receitas próprias, cuidando de cada detalhe do preparo à mesa. Atendemos no salão, para retirada e por delivery com o mesmo padrão.',
                'benefits' => [
                    'Ingredientes frescos e selecionados',
                    'Receitas autorais e preparo artesanal',
                    'Ambiente confortável para famílias',
                    'Delivery rápido e embalagem térmica',
                ],
                'services' => [
                    ['Almoço Executivo', 'Pratos completos com ingredientes frescos e opções do dia.'],
                    ['Delivery', 'Entrega rápida com embalagem térmica e pedidos pelo WhatsApp.'],
                    ['Eventos & Encomendas', 'Buffets e encomendas personalizadas para festas e reuniões.'],
                    ['Reservas', 'Mesas reservadas para casais, famílias e encontros de negócios.'],
                    ['Cardápio Executivo', 'Menu sazonal com opções para todos os gostos e restrições.'],
                    ['Happy Hour', 'Drinks, petiscos e música em um ambiente descontraído.'],
                ],
            ],
            'automotivo' => [
                'label' => 'Automotivo',
                'accent' => '#1F2937',
                'icon' => 'fa-car',
                'keywords' => ['oficina', 'mecanica', 'automotiva', 'carro', 'veiculo', 'funilaria', 'pneus', 'auto center', 'concessionaria', 'automoveis', 'estetica automotiva'],
                'hero_tag' => 'Serviços Automotivos',
                'headline' => 'Seu carro em boas mãos, sem surpresas',
                'about_title' => 'Diagnóstico honesto e serviço bem feito',
                'about_text' => 'Antes de qualquer reparo explicamos o que foi encontrado, o que é urgente e quanto custa. Trabalhamos com peças de qualidade e garantia no serviço para você rodar com segurança.',
                'benefits' => [
                    'Orçamento claro antes de iniciar o serviço',
                    'Peças de qualidade e garantia',
                    'Equipe técnica especializada',
                    'Prazos combinados e acompanhamento',
                ],
                'services' => [
                    ['Revisão Preventiva', 'Checklist completo para evitar panes e manter a garantia do veículo.'],
                    ['Mecânica Geral', 'Motor, suspensão, freios e câmbio diagnosticados com precisão.'],
                    ['Elétrica Automotiva', 'Bateria, alternador, sensores e sistema de injeção eletrônica.'],
                    ['Funilaria & Pintura', 'Reparo de amassados e repintura com acabamento original.'],
                    ['Alinhamento & Balanceamento', 'Estabilidade, desgaste uniforme dos pneus e segurança na direção.'],
                    ['Diagnóstico Eletrônico', 'Leitura de códigos e análise computadorizada do veículo.'],
                ],
            ],
            'moda' => [
                'label' => 'Moda & Vestuário',
                'accent' => '#DB2777',
                'icon' => 'fa-shirt',
                'keywords' => ['moda', 'roupa', 'loja de roupa', 'boutique', 'vestuario', 'fashion', 'feminina', 'masculina', 'calcados', 'acessorios', 'estilista'],
                'hero_tag' => 'Moda & Estilo',
                'headline' => 'Peças que traduzem o seu estilo',
                'about_title' => 'Curadoria de peças para o dia a dia e ocasiões especiais',
                'about_text' => 'Selecionamos coleções com caimento, tecidos e acabamento que fazem diferença. Nossa equipe ajuda você a montar looks que funcionam no seu corpo, na sua rotina e no seu orçamento.',
                'benefits' => [
                    'Curadoria de peças e novidades semanais',
                    'Consultoria de estilo personalizada',
                    'Provador confortável e atendimento próximo',
                    'Peças para diferentes ocasiões e tamanhos',
                ],
                'services' => [
                    ['Coleções', 'Novidades selecionadas para acompanhar as tendências sem perder a identidade.'],
                    ['Consultoria de Estilo', 'Montagem de looks e orientação para valorizar o seu perfil.'],
                    ['Looks para Eventos', 'Produção completa para casamentos, formaturas e festas.'],
                    ['Ajustes & Alterações', 'Ajustes de caimento para a peça vestir perfeitamente.'],
                    ['Encomendas', 'Peças sob encomenda e reservas de lançamentos.'],
                    ['Atendimento VIP', 'Atendimento exclusivo com hora marcada e assessoria de imagem.'],
                ],
            ],
            'obras' => [
                'label' => 'Construção & Reforma',
                'accent' => '#92400E',
                'icon' => 'fa-hammer',
                'keywords' => ['reforma', 'construcao', 'construtora', 'obra', 'pedreiro', 'marcenaria', 'moveis planejados', 'planejados', 'gesso', 'pintura', 'eletricista', 'encanador', 'serralheria', 'vidracaria'],
                'hero_tag' => 'Construção, Reforma & Planejados',
                'headline' => 'Do projeto à entrega, com prazo e acabamento',
                'about_title' => 'Obra organizada e acabamento impecável',
                'about_text' => 'Planejamos cada etapa com medição precisa, cronograma e acompanhamento. Você acompanha o andamento e recebe o ambiente pronto, limpo e dentro do combinado.',
                'benefits' => [
                    'Medição e projeto detalhados',
                    'Cronograma claro e cumprimento de prazos',
                    'Materiais de qualidade e acabamento fino',
                    'Garantia e suporte pós-entrega',
                ],
                'services' => [
                    ['Móveis Planejados', 'Projetos sob medida para cozinha, quarto, sala e escritório.'],
                    ['Marcenaria', 'Peças artesanais e sob medida com acabamento profissional.'],
                    ['Reformas', 'Reestruturação de ambientes com planejamento e controle de custos.'],
                    ['Gesso & Iluminação', 'Forros, sancas e projetos de iluminação que valorizam o ambiente.'],
                    ['Pintura & Acabamento', 'Preparação de superfície e pintura com acabamento uniforme.'],
                    ['Instalação & Montagem', 'Montagem de móveis e instalação de esquadrias, vidros e metais.'],
                ],
            ],
            'energia-solar' => [
                'label' => 'Energia Solar',
                'accent' => '#D97706',
                'icon' => 'fa-solar-panel',
                'keywords' => ['solar', 'energia solar', 'fotovoltaico', 'painel solar', 'energia renovavel', 'sustentavel'],
                'hero_tag' => 'Energia Solar & Economia',
                'headline' => 'Reduza sua conta de luz com energia limpa',
                'about_title' => 'Projeto e homologação completos',
                'about_text' => 'Analisamos seu consumo, dimensionamos o sistema ideal e cuidamos de toda a homologação junto à concessionária. Você acompanha a geração e a economia pelo aplicativo.',
                'benefits' => [
                    'Estudo de consumo e simulação de economia',
                    'Equipamentos certificados e garantia estendida',
                    'Homologação junto à concessionária incluída',
                    'Monitoramento remoto da geração',
                ],
                'services' => [
                    ['Projeto Fotovoltaico', 'Dimensionamento técnico e simulação de retorno do investimento.'],
                    ['Instalação', 'Instalação segura com equipe certificada e padrões da concessionária.'],
                    ['Homologação', 'Processo completo de aprovação e conexão com a rede.'],
                    ['Manutenção', 'Limpeza, inspeção e correção para manter a geração máxima.'],
                    ['Monitoramento', 'Acompanhamento remoto da produção e alertas de desempenho.'],
                    ['Financiamento', 'Simulação de linhas de crédito para viabilizar o projeto.'],
                ],
            ],
            'turismo' => [
                'label' => 'Turismo & Hotelaria',
                'accent' => '#0891B2',
                'icon' => 'fa-plane',
                'keywords' => ['turismo', 'hotel', 'pousada', 'viagem', 'agencias de viagem', 'pacote', 'passeio', 'transfer', 'hospedagem'],
                'hero_tag' => 'Turismo & Experiências',
                'headline' => 'Sua próxima viagem começa aqui',
                'about_title' => 'Viagens planejadas nos mínimos detalhes',
                'about_text' => 'Montamos roteiros que combinam com o seu ritmo e orçamento. Cuidamos de passagens, hospedagem, traslados e passeios para você aproveitar cada momento sem preocupação.',
                'benefits' => [
                    'Roteiros personalizados',
                    'Reservas e documentação organizadas',
                    'Suporte durante toda a viagem',
                    'Parcerias com hotéis e operadores',
                ],
                'services' => [
                    ['Pacotes de Viagem', 'Roteiros completos para destinos nacionais e internacionais.'],
                    ['Passagens Aéreas', 'Emissão e remarcação com as melhores tarifas.'],
                    ['Hospedagem', 'Seleção de hotéis e pousadas alinhados ao seu perfil.'],
                    ['Passeios', 'Experiências locais com guias e ingressos garantidos.'],
                    ['Eventos & Grupos', 'Planejamento de viagens corporativas, formaturas e grupos.'],
                    ['Transfer', 'Transporte privativo do aeroporto ao destino com conforto.'],
                ],
            ],
            'industria' => [
                'label' => 'Indústria & Distribuição',
                'accent' => '#475569',
                'icon' => 'fa-industry',
                'keywords' => ['industria', 'industrial', 'fabrica', 'distribuidora', 'atacado', 'logistica', 'transporte', 'fornecedor', 'manufatura'],
                'hero_tag' => 'Indústria, Distribuição & Logística',
                'headline' => 'Produção confiável para a sua demanda',
                'about_title' => 'Capacidade, controle e pontualidade',
                'about_text' => 'Combinamos estrutura produtiva e controle de qualidade para atender pedidos com consistência. Cada lote é acompanhado desde a matéria-prima até a entrega.',
                'benefits' => [
                    'Controle de qualidade em cada lote',
                    'Capacidade produtiva para escalar pedidos',
                    'Logística própria e prazos confiáveis',
                    'Atendimento B2B próximo',
                ],
                'services' => [
                    ['Produção Sob Demanda', 'Fabricação alinhada ao volume e à especificação do cliente.'],
                    ['Distribuição & Atacado', 'Fornecimento recorrente com reposição programada.'],
                    ['Logística', 'Armazenagem, roteirização e entrega com rastreio.'],
                    ['Controle de Qualidade', 'Inspeção e testes em cada etapa da produção.'],
                    ['Customização', 'Adaptação de produtos, embalagens e specs do cliente.'],
                    ['Prazos & Cotações', 'Planejamento de entregas e propostas comerciais ágeis.'],
                ],
            ],
            'generico' => [
                'label' => 'Serviços Especializados',
                'accent' => '#0F766E',
                'icon' => 'fa-star',
                'keywords' => [],
                'hero_tag' => 'Serviços Especializados',
                'headline' => 'Atendimento de excelência do início ao fim',
                'about_title' => 'Compromisso com o resultado de cada cliente',
                'about_text' => 'Trabalhamos com método, transparência e atenção aos detalhes. Cada atendimento é planejado para entregar o que importa: qualidade, agilidade e tranquilidade.',
                'benefits' => [
                    'Diagnóstico transparente antes de qualquer contratação',
                    'Equipe especializada e atualizada',
                    'Atendimento ágil com acompanhamento do início ao fim',
                    'Soluções pensadas para gerar resultado concreto',
                ],
                'services' => [
                    ['Diagnóstico Especializado', 'Análise completa para identificar oportunidades e o melhor plano de ação.'],
                    ['Atendimento Personalizado', 'Soluções sob medida para o perfil e os objetivos de cada cliente.'],
                    ['Execução de Alta Performance', 'Processos estruturados com foco em qualidade e previsibilidade.'],
                    ['Acompanhamento Contínuo', 'Suporte próximo em todas as etapas, inclusive no pós-atendimento.'],
                    ['Tecnologia & Inovação', 'Metodologias atualizadas aplicadas com rigor e transparência.'],
                    ['Consultoria Especializada', 'Orientação técnica clara para decisões mais seguras.'],
                ],
            ],
        ];
    }

    /**
     * Normaliza texto para comparação (sem acentos, minúsculo).
     */
    public static function normalize(?string $text): string
    {
        $text = (string) $text;
        $text = Str::ascii($text);
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^a-z0-9]+/', ' ', $text) ?? '';

        return trim(preg_replace('/\s+/', ' ', $text) ?? '');
    }

    /**
     * Descobre o setor mais provável para um nicho. Pode ser chamado com
     * instância (app(SectorLibraryService::class)) ou estaticamente.
     */
    public static function resolve(?string $niche): array
    {
        $normalized = self::normalize($niche);
        $sectors = self::sectors();
        $bestSlug = null;
        $bestScore = 0;

        foreach ($sectors as $slug => $sector) {
            if ($slug === self::DEFAULT_SECTOR) {
                continue;
            }

            $score = 0;

            // Nome do setor presente no nicho (ex.: "consultoria financeira")
            if ($normalized !== '' && str_contains($normalized, str_replace('-', ' ', $slug))) {
                $score += 60;
            }

            foreach ($sector['keywords'] as $keyword) {
                $normalizedKeyword = self::normalize($keyword);
                if ($normalizedKeyword === '') {
                    continue;
                }

                // Termos curtos (pet, seo, oab...) exigem palavra inteira para
                // não casar com "petróleo", "parceiro" etc.
                $matched = mb_strlen($normalizedKeyword) <= 4
                    ? (bool) preg_match('/(?<![a-z0-9])'.preg_quote($normalizedKeyword, '/').'(?![a-z0-9])/u', $normalized)
                    : str_contains($normalized, $normalizedKeyword);

                if (! $matched) {
                    continue;
                }
                // Palavras mais específicas valem mais que termos genéricos.
                $score += 20 + (mb_strlen($normalizedKeyword) * 4);
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestSlug = $slug;
            }
        }

        // Segunda tentativa: nome de arquivo existente cujo prefixo aparece no nicho.
        if (! $bestSlug) {
            foreach (self::availableVariants() as $slug => $_) {
                $slugWords = str_replace('-', ' ', $slug);
                if ($normalized !== '' && str_contains($normalized, $slugWords)) {
                    $bestSlug = $slug;
                    break;
                }
            }
        }

        $slug = $bestSlug ?: self::DEFAULT_SECTOR;

        return array_merge($sectors[$slug] ?? $sectors[self::DEFAULT_SECTOR], [
            'slug' => $slug,
            'image_base' => $slug,
        ]);
    }

    /**
     * Slug do setor (atalho).
     */
    public static function slug(?string $niche): string
    {
        return self::resolve($niche)['slug'];
    }

    /**
     * Imagens do setor já publicadas em public/images/setores.
     *
     * @return array{hero:?string,sobre:?string,servicos:?string,cta:?string}
     */
    public static function imagesFor(?string $niche): array
    {
        $sector = self::resolve($niche);
        $slug = $sector['slug'];

        $images = [
            'hero' => self::asset($slug, 'hero'),
            'sobre' => self::asset($slug, 'sobre'),
            'servicos' => self::asset($slug, 'servicos'),
            'cta' => self::asset($slug, 'cta'),
        ];

        // Fallback inteligente para o setor genérico, variante por variante.
        if ($slug !== self::DEFAULT_SECTOR) {
            foreach ($images as $variant => $url) {
                if (! $url) {
                    $images[$variant] = self::asset(self::DEFAULT_SECTOR, $variant);
                }
            }
        }

        // Último recurso: reaproveita a hero como sobre/serviços.
        $images['sobre'] = $images['sobre'] ?: $images['hero'];
        $images['servicos'] = $images['servicos'] ?: ($images['sobre'] ?: $images['hero']);
        $images['cta'] = $images['cta'] ?: $images['hero'];

        return $images;
    }

    protected static array $assetCache = [];

    public static function flushAssetCache(): void
    {
        self::$assetCache = [];
    }

    /**
     * URL pública de um asset de setor, se o arquivo existir.
     * Prioriza uploads feitos pelo admin em storage/app/public (persistentes
     * no Docker) e depois o acervo nativo em public/images/setores.
     */
    public static function asset(string $slug, string $variant): ?string
    {
        $slug = preg_replace('/[^a-z0-9\-]/', '', strtolower($slug)) ?: self::DEFAULT_SECTOR;
        $variant = preg_replace('/[^a-z0-9\-]/', '', strtolower($variant)) ?: 'hero';
        $key = $slug.'|'.$variant;

        if (array_key_exists($key, self::$assetCache)) {
            return self::$assetCache[$key];
        }

        $sources = [
            ['dir' => storage_path('app/public/images/setores'), 'url' => '/storage/images/setores'],
            ['dir' => public_path('images/setores'), 'url' => '/images/setores'],
        ];

        foreach ($sources as $source) {
            foreach (['jpg', 'jpeg', 'png', 'webp', 'avif'] as $extension) {
                $file = "{$slug}-{$variant}.{$extension}";
                if (is_file($source['dir'].'/'.$file)) {
                    return self::$assetCache[$key] = $source['url'].'/'.$file;
                }
            }
        }

        return self::$assetCache[$key] = null;
    }

    public static function hasUploadedOverride(string $slug, string $variant): bool
    {
        $slug = preg_replace('/[^a-z0-9\-]/', '', strtolower($slug)) ?: self::DEFAULT_SECTOR;
        $variant = preg_replace('/[^a-z0-9\-]/', '', strtolower($variant)) ?: 'hero';

        foreach (['jpg', 'jpeg', 'png', 'webp', 'avif'] as $extension) {
            if (is_file(storage_path("app/public/images/setores/{$slug}-{$variant}.{$extension}"))) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<int, string>
     */
    public static function uploadedVariants(string $slug): array
    {
        $uploaded = [];
        foreach (['hero', 'sobre', 'servicos', 'cta'] as $variant) {
            if (self::hasUploadedOverride($slug, $variant)) {
                $uploaded[] = $variant;
            }
        }

        return $uploaded;
    }

    /**
     * Todas as variantes de imagem publicadas, agrupadas por slug.
     * Uploads em storage sobrescrevem as imagens nativas.
     *
     * @return array<string, array<string, string>>
     */
    public static function availableVariants(): array
    {
        $found = [];
        $sources = [
            ['dir' => public_path('images/setores'), 'url' => '/images/setores'],
            ['dir' => storage_path('app/public/images/setores'), 'url' => '/storage/images/setores'],
        ];

        foreach ($sources as $source) {
            if (! is_dir($source['dir'])) {
                continue;
            }

            foreach (glob($source['dir'].'/*') ?: [] as $file) {
                $name = basename($file);
                if (! preg_match('/^([a-z0-9\-]+)-(hero|sobre|servicos|cta)\.(jpe?g|png|webp|avif)$/i', $name, $matches)) {
                    continue;
                }
                $found[strtolower($matches[1])][strtolower($matches[2])] = $source['url'].'/'.$name;
            }
        }

        return $found;
    }

    /**
     * Catálogo resumido para exibir na interface (quantas imagens cada setor tem).
     */
    public static function catalog(): array
    {
        $variants = self::availableVariants();
        $sectors = self::sectors();
        $catalog = [];

        foreach ($sectors as $slug => $sector) {
            $files = $variants[$slug] ?? [];
            $uploaded = array_filter($files, fn ($url) => str_starts_with($url, '/storage/'));

            $catalog[] = [
                'slug' => $slug,
                'label' => $sector['label'],
                'accent' => $sector['accent'],
                'icon' => $sector['icon'],
                'images' => array_keys($files),
                'image_count' => count($files),
                'uploaded_count' => count($uploaded),
                'has_uploads' => ! empty($uploaded),
            ];
        }

        // Setores descobertos por arquivo mas ainda sem playbook.
        foreach ($variants as $slug => $files) {
            if (! isset($sectors[$slug])) {
                $uploaded = array_filter($files, fn ($url) => str_starts_with($url, '/storage/'));
                $catalog[] = [
                    'slug' => $slug,
                    'label' => Str::headline(str_replace('-', ' ', $slug)),
                    'accent' => '#64748B',
                    'icon' => 'fa-image',
                    'images' => array_keys($files),
                    'image_count' => count($files),
                    'uploaded_count' => count($uploaded),
                    'has_uploads' => ! empty($uploaded),
                ];
            }
        }

        return $catalog;
    }
}
