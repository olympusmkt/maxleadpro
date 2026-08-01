import re

filepath = r'd:/Aplicacoes/maxleadpro/resources/views/gerador-template/template-base.blade.php'
with open(filepath, 'r', encoding='utf-8') as f:
    html = f.read()

# 1. Replace the entire services section (from first service-card under "Estética Avançada" to end of that grid)
# The grid starts at <div class="services-grid" style="margin-bottom: 50px;">
# We will find that grid and replace its contents.
def generate_services():
    res = ""
    for i in range(1, 11):
        delay = f" delay-{i%5}" if i > 1 else ""
        res += f"""
@if(!empty($copyData['SERVICO_CARD_{i}_TITULO']))
<div class="service-card reveal{delay}">
    <div class="service-icon"><i class="fas fa-check"></i></div>
    <h3>{{{{ $copyData['SERVICO_CARD_{i}_TITULO'] ?? '' }}}}</h3>
    <p style="margin-bottom: 10px; font-size: 14px; text-align: left;">
        {{{{ $copyData['SERVICO_CARD_{i}_TEXTO'] ?? '' }}}}
    </p>
</div>
@endif
"""
    return res

html = re.sub(
    r'(<div class="services-grid" style="margin-bottom: 50px;">).*?(</div>\s*<div class="cta-box reveal" style="padding: 40px;)',
    r'\1\n' + generate_services().replace('\\', '\\\\') + r'\2',
    html,
    flags=re.DOTALL
)

# 2. Replace Testimonials
def generate_testimonials():
    res = ""
    for i in range(1, 6):
        res += f"""
@if(!empty($copyData['DEPOIMENTO_{i}_TEXTO']))
<div class="testimonial-item" style="width: 100%; flex-shrink: 0; padding: 0 15px; box-sizing: border-box;">
    <i class="fas fa-quote-left" style="font-size: 40px; color: var(--premium-primary); margin-bottom: 30px;"></i>
    <p>{{{{ $copyData['DEPOIMENTO_{i}_TEXTO'] ?? '' }}}}</p>
    <div class="client-info">
        <h5>{{{{ $copyData['DEPOIMENTO_{i}_NOME'] ?? '' }}}}</h5>
        <span>{{{{ $copyData['DEPOIMENTO_{i}_TIPO'] ?? '' }}}}</span>
    </div>
</div>
@endif
"""
    return res

html = re.sub(
    r'(<div class="testimonial-track" id="testTrack" style="display: flex; transition: transform 0.5s ease-in-out;">).*?(</div>\s*<!-- Navigation dots -->)',
    r'\1\n' + generate_testimonials().replace('\\', '\\\\') + r'\n\2',
    html,
    flags=re.DOTALL
)

# 3. Replace FAQ
def generate_faqs():
    res = ""
    for i in range(1, 4):
        res += f"""
@if(!empty($copyData['FAQ_{i}_PERGUNTA']))
<div class="faq-item">
    <div class="faq-question">
        {{{{ $copyData['FAQ_{i}_PERGUNTA'] ?? '' }}}}
        <i class="fas fa-chevron-down"></i>
    </div>
    <div class="faq-answer">
        {{{{ $copyData['FAQ_{i}_RESPOSTA'] ?? '' }}}}
    </div>
</div>
@endif
"""
    return res

html = re.sub(
    r'(<div class="faq-container reveal">).*?(</div>\s*</div>\s*</section>)',
    r'\1\n' + generate_faqs().replace('\\', '\\\\') + r'\n\2',
    html,
    flags=re.DOTALL
)

# 4. Remove all hardcoded extra cards like Diferenciais do Atendimento (lines 264 to 295)
# Let's replace the whole section if we want, or make them dynamic. The user didn't complain about these specifically, but let's make them dynamic too.
# Actually, the user complained about "Estética", so let's find any remaining "Estética" and remove it.
html = re.sub(r'Estética Avançada &amp;\s*Saúde Integrada', '{{ $copyData["MENU_2"] ?? "" }}', html, flags=re.IGNORECASE)
html = re.sub(r'Estética', '{{ $copyData["MENU_2"] ?? "" }}', html, flags=re.IGNORECASE)
html = re.sub(r'estética', '{{ $copyData["MENU_2"] ?? "" }}', html, flags=re.IGNORECASE)
html = re.sub(r'estético', 'serviço', html, flags=re.IGNORECASE)
html = re.sub(r'estéticos', 'serviços', html, flags=re.IGNORECASE)

with open(filepath, 'w', encoding='utf-8') as f:
    f.write(html)

print("Done")
