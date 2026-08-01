<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\MessageTemplate;

class MessageTemplateSeeder extends Seeder
{
    public function run(): void
    {
        MessageTemplate::truncate();

        $templates = [
            // Cenário 1: Sem Site e Sem E-mail (Oportunidade Máxima)
            [
                'scenario' => 'no_website_no_email',
                'content' => "Olá [nome], tudo bem? Estava buscando empresas de [nicho] na região e encontrei vocês no Google. Percebi que vocês ainda não possuem um site nem um e-mail profissional, o que acaba fazendo com que muitos clientes não consigam entrar em contato ou não passem tanta credibilidade. Nós ajudamos empresas como a sua a construir uma presença digital forte. Faz sentido conversarmos rapidinho sobre isso?",
            ],
            [
                'scenario' => 'no_website_no_email',
                'content' => "Oi [nome], tudo ótimo? Encontrei o perfil de vocês pesquisando por [nicho]. Vi que o Google de vocês está bem avaliado, mas a falta de um site próprio e um e-mail com o nome da empresa faz com que vocês percam orçamentos para concorrentes que parecem mais 'oficiais'. Gostaria de te mostrar uma solução simples para resolver isso. Tem 5 minutinhos?",
            ],
            [
                'scenario' => 'no_website_no_email',
                'content' => "Fala [nome], beleza? Estávamos fazendo um mapeamento de empresas de [nicho] e notei que vocês estão sem um site oficial e sem um e-mail próprio para contato. Isso muitas vezes cria um atrito na hora do cliente pedir um orçamento. Nossa agência cria estruturas completas para empresas da região. Podemos bater um papo rápido para eu te mostrar como funciona?",
            ],
            [
                'scenario' => 'no_website_no_email',
                'content' => "Olá [nome]! Notei que a sua empresa atua com [nicho] e tem potencial, mas a ausência de um site e de um e-mail corporativo pode estar deixando dinheiro na mesa. Criamos presenças digitais que transmitem extrema confiança aos clientes. Posso te enviar nosso portfólio para você dar uma olhada?",
            ],
            
            // Cenário 2: Sem Site (Mas tem email)
            [
                'scenario' => 'no_website',
                'content' => "Olá [nome], tudo bem? Notei que vocês atuam no segmento de [nicho] e têm um ótimo perfil, mas percebi que ainda não possuem um site próprio para apresentar os serviços e receber contatos diretos 24h por dia. Ter um site hoje é o principal fator de decisão de compra no Google. Podemos marcar uma breve conversa para eu te mostrar como funciona?",
            ],
            [
                'scenario' => 'no_website',
                'content' => "Oi [nome], tudo bom? Procurando por [nicho] encontrei a empresa de vocês. Vi que vocês já têm um e-mail estruturado, mas a ausência de um site oficial faz o cliente procurar mais informações no vizinho. Nossa agência cria sites de alta conversão justamente para esse cenário. Posso te enviar o portfólio de como ficaria o seu projeto?",
            ],
            [
                'scenario' => 'no_website',
                'content' => "Olá [nome]! Encontrei o contato de vocês no Google pesquisando sobre [nicho]. Uma coisa que chamou a atenção foi a falta de um site da empresa. Muitos clientes hoje em dia desistem da compra se não encontram um site oficial que passe credibilidade. Quer ver alguns exemplos de sites que criamos para empresas parecidas com a sua?",
            ],

            // Cenário 3: Site Genérico (Redes Sociais, Linktree)
            [
                'scenario' => 'generic_website',
                'content' => "Olá [nome], tudo bem? Percebi que vocês estão usando as redes sociais/linktree como o site principal da empresa no Google. Sabia que empresas de [nicho] que possuem um site próprio de alta performance fecham até 3x mais negócios porque passam mais confiança e profissionalismo? Gostaria de te mostrar um modelo de site que faria muito sentido para vocês. Podemos falar?",
            ],
            [
                'scenario' => 'generic_website',
                'content' => "Oi [nome], tranquilo? Encontrei vocês buscando por [nicho]. Vi que o link de vocês aponta para uma página genérica (como Instagram ou Linktree). Isso é legal, mas ter um domínio próprio (site) posiciona vocês como líderes na região no Google. Temos uma estrutura de site focada em conversão perfeita pra você. Faz sentido dar uma olhada?",
            ],
            [
                'scenario' => 'generic_website',
                'content' => "Fala [nome], tudo ótimo? Analisando as empresas de [nicho] da região, vi que vocês utilizam um link genérico no perfil do Google. Um site próprio bem ranqueado passa muito mais credibilidade e captura orçamentos de forma automática. Quer que eu te envie um esboço de como ficaria um site oficial pra vocês?",
            ],

            // Cenário 4: Sem E-mail Profissional (Tem site, mas sem email corporativo)
            [
                'scenario' => 'no_email',
                'content' => "Olá [nome], tudo bem? Entrei no site de vocês agora pesquisando por [nicho] e percebi que vocês ainda não utilizam um e-mail profissional (ex: contato@suaempresa.com.br). O uso de e-mails gratuitos tira um pouco a credibilidade no fechamento de grandes propostas. Nós ajudamos a implementar toda essa infraestrutura de forma bem rápida. Podemos conversar sobre isso?",
            ],
            [
                'scenario' => 'no_email',
                'content' => "Oi [nome], beleza? Vi que o site da sua empresa (no segmento de [nicho]) está bem bacana, mas o e-mail de contato que estão utilizando não é profissional. Isso pode gerar insegurança em alguns clientes. Nós configuramos servidores de e-mail corporativo de forma super ágil. Gostaria de entender como funciona?",
            ],
            [
                'scenario' => 'no_email',
                'content' => "Olá [nome]! O site de vocês ficou ótimo, mas reparei que falta um e-mail com o domínio da empresa para fechar com chave de ouro a parte de credibilidade. Nós da agência somos especialistas em alinhar a presença online de negócios de [nicho]. Posso te mandar uma proposta rápida de configuração de e-mails corporativos?",
            ],

            // Cenário 5: Perfil Completo (Focar em Tráfego/Performance)
            [
                'scenario' => 'complete_profile',
                'content' => "Olá [nome], tudo bem? Encontrei o site de vocês pesquisando por [nicho] e queria parabenizar, a presença digital de vocês está muito bem estruturada! Como a casa já está arrumada, o próximo passo lógico é escalar as vendas. Vocês já estão investindo em anúncios (Google/Meta Ads) para atrair clientes todos os dias? Nós somos especialistas em performance. Podemos marcar uma call?",
            ],
            [
                'scenario' => 'complete_profile',
                'content' => "Oi [nome], tudo ótimo? Analisei a presença online de vocês e vi que vocês já têm uma estrutura excelente para o nicho de [nicho]. Nossa agência atua na injeção de tráfego pago focado exatamente em escalar empresas que já têm a base pronta. Estão abertos a ouvir uma estratégia de aceleração de vendas para o próximo trimestre?",
            ],
            [
                'scenario' => 'complete_profile',
                'content' => "Fala [nome], parabéns pela presença digital da empresa! Notei que vocês têm tudo muito bem ajustado no setor de [nicho]. Agora que a base está pronta, o foco deve ser capturar todos os orçamentos da região através de tráfego pago de alta conversão. Nós operamos campanhas de elite no Google. Faz sentido agendarmos 10 minutos para eu te mostrar nossos resultados?",
            ],

            // Cenário 6: Padrão (Fallback)
            [
                'scenario' => 'default',
                'content' => "Olá [nome], tudo bem? Encontrei o perfil de vocês pesquisando sobre [nicho]. Nós somos uma assessoria de marketing digital focada em ajudar empresas da região a escalarem seu faturamento usando a internet. Notei alguns pontos de melhoria na presença digital de vocês. Podemos conversar brevemente para eu compartilhar essa análise com você?",
            ],
            [
                'scenario' => 'default',
                'content' => "Oi [nome], tudo ótimo? Trabalhamos com o crescimento de empresas através do digital e encontrei seu negócio pesquisando sobre [nicho]. Vi oportunidades claras de melhoria para captar mais clientes na sua região. Tem disponibilidade para uma conversa de 5 minutinhos?",
            ],
            [
                'scenario' => 'default',
                'content' => "Olá [nome]! Pesquisando por [nicho] no Google, me deparei com o perfil da sua empresa. Nossa agência ajuda negócios locais a dominar a internet e atrair orçamentos quentes todos os dias. Eu fiz uma análise rápida do seu perfil e queria te mandar um feedback construtivo. Posso enviar?",
            ]
        ];

        foreach ($templates as $template) {
            MessageTemplate::create(array_merge($template, ['is_active' => true, 'usage_count' => 0]));
        }
    }
}
