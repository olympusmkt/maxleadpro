import os

filepath = r'd:/Aplicacoes/maxleadpro/resources/views/gerador-template/template-base.html'
with open(filepath, 'r', encoding='utf-8') as f:
    content = f.read()

replacements = {
    'Farmacêutica Esteta': '{{CARGO_ESPECIALIDADE}}',
    'potencializar a sua beleza respeitando a sua fisiologia.': '{{BENEFICIO_EXTRA}}',
    'seguro e eficaz para todos os pacientes.': '{{BENTO_TEXT_2_2}}',
    'Conexão estável e rápida disponível para todos os profissionais e seus pacientes.': '{{DIFERENCIAL_WIFI_TEXTO}}',
    'técnica e sensibilidade estética. Nosso foco é realçar sua beleza natural, promover saúde e gerar resultados seguros e eficazes.': '{{SOBRE_2_PARAGRAFO}}',
    'emagrecimento e nutrição avançada com altíssima absorção.': '{{SERVICO_CARD_3_TEXTO_RESTO}}',
    'Gordura & Emagrecimento': '{{SERVICO_CARD_4_TITULO}}',
    '“Beleza, saúde e autoestima em equilíbrio.”': '{{CTA_INTERMEDIARIA_TEXTO}}',
    'Agende sua consulta e venha conhecer um espaço projetado exclusivamente para a sua beleza e bem-estar em Uberlândia.': '{{PREMIUM_PARAGRAFO_2}}',
    'CONVERSAR COM A DRA. ANDYARA': '{{PREMIUM_BTN_TEXTO}}',
    'O que dizem nossos pacientes': '{{DEPOIMENTOS_TITULO}}',
    '\"O acompanhamento com a Dra. Andyara transformou minha percepção de saúde e minha autoestima.': '{{DEPOIMENTO_1_TEXTO_1}}',
    'Microderme com a Dra. Andyara e a melhora na textura e profundidade foi nítida logo após a': '{{DEPOIMENTO_2_TEXTO_1}}',
    'atencioso e a Dra. explicou cada etapa. O resultado superou minhas expectativas, sinto as': '{{DEPOIMENTO_4_TEXTO_1}}',
    'Sua beleza natural merece uma atenção qualificada': '{{CTA_FINAL_TITULO}}',
    'Especialista em Estética Avançada e Diferenciais focada em resultados reais, longevidade orgânica e elevação contínua da sua autoestima.': '{{FOOTER_SOBRE}}',
    'Diferenciais Injetável': '{{SERVICO_CARD_3_TITULO}}',
    'Estética Avançada & Diferenciais': '{{CARGO_ESPECIALIDADE}}',
    'Diferenciais Estética': '{{SERVICO_CARD_3_TITULO}}'
}

for k, v in replacements.items():
    content = content.replace(k, v)

with open(filepath, 'w', encoding='utf-8') as f:
    f.write(content)

print('Done')
