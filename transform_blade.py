import re

filepath = r'd:/Aplicacoes/maxleadpro/resources/views/gerador-template/template-base.blade.php'
with open(filepath, 'r', encoding='utf-8') as f:
    html = f.read()

# 1. First, replace all {{TAG}} with {{ $copyData['TAG'] ?? '' }}
# except if it's already a blade tag (to prevent double replacement if script is run twice)
html = re.sub(r'\{\{([A-Z0-9_]+)\}\}', r"{{ $copyData['\1'] ?? '' }}", html)

# 2. Wrap Service Cards
# Service cards look like <div class="service-card reveal...">...</div>
# We need to find all service-card blocks.
# A simple way without a full HTML parser is to use regex matching blocks.
# We will match <div class="service-card[a-zA-Z0-9 \-]*".*?</div> but we have to be careful with nested divs.
# Actually, it's easier to find the {{ $copyData['SERVICO_CARD_X_TITULO'] ?? '' }} and wrap the surrounding service-card.
import bs4

soup = bs4.BeautifulSoup(html, 'html.parser')

# Clean up static hardcoded links
for img in soup.find_all('img'):
    if img.get('src') and 'andyara' in img.get('src').lower():
        img['src'] = 'fotos/cliente-img-0.png'
for a in soup.find_all('a'):
    if a.get('href') and 'draandyara' in a.get('href').lower():
        a['href'] = '#'

for link in soup.find_all('link'):
    if link.get('href') and 'andyara' in link.get('href').lower():
        link['href'] = '/favicon.ico'

# Wrap service cards
for card in soup.find_all('div', class_='service-card'):
    card_html = str(card)
    m = re.search(r"\$copyData\['(SERVICO_CARD_\d+_TITULO)'\]", card_html)
    if m:
        tag = m.group(1)
        # We replace the card with an if block in the final string later, or insert text nodes.
        # Beautiful soup modifies the tree.
        new_tag_start = bs4.Comment(f" IF_{tag} ")
        new_tag_end = bs4.Comment(f" ENDIF_{tag} ")
        card.insert_before(new_tag_start)
        card.insert_after(new_tag_end)

# Wrap testimonials
for test in soup.find_all('div', class_='testimonial-item'):
    test_html = str(test)
    m = re.search(r"\$copyData\['(DEPOIMENTO_\d+_TEXTO)'\]", test_html)
    if m:
        tag = m.group(1)
        new_tag_start = bs4.Comment(f" IF_{tag} ")
        new_tag_end = bs4.Comment(f" ENDIF_{tag} ")
        test.insert_before(new_tag_start)
        test.insert_after(new_tag_end)
        
# Wrap FAQ items
for faq in soup.find_all('div', class_='faq-item'):
    faq_html = str(faq)
    m = re.search(r"\$copyData\['(FAQ_\d+_PERGUNTA)'\]", faq_html)
    if m:
        tag = m.group(1)
        new_tag_start = bs4.Comment(f" IF_{tag} ")
        new_tag_end = bs4.Comment(f" ENDIF_{tag} ")
        faq.insert_before(new_tag_start)
        faq.insert_after(new_tag_end)

# Wrap benefits
for ben in soup.find_all('div', class_='benefit-card'):
    ben_html = str(ben)
    m = re.search(r"\$copyData\['(BENEFICIO_\d+)'\]", ben_html)
    if m:
        tag = m.group(1)
        new_tag_start = bs4.Comment(f" IF_{tag} ")
        new_tag_end = bs4.Comment(f" ENDIF_{tag} ")
        ben.insert_before(new_tag_start)
        ben.insert_after(new_tag_end)

# output html and then replace comments with blade directives
final_html = str(soup)
final_html = re.sub(r'<!--\s*IF_([A-Z0-9_]+)\s*-->', r"@if(!empty($copyData['\1']))", final_html)
final_html = re.sub(r'<!--\s*ENDIF_([A-Z0-9_]+)\s*-->', r"@endif", final_html)

# Also fix some leftover hardcoded meta properties
final_html = re.sub(r'https://draandyaranunes\.com\.br/?', '', final_html)

# BS4 escapes Blade tags like {{ $copyData['X'] ?? '' }} to {{ $copyData['X'] ?? '' }} so we don't need to do anything if it's fine, but BS4 might turn & into &amp; inside ?? '' or something.
final_html = final_html.replace('&lt;', '<').replace('&gt;', '>')

with open(filepath, 'w', encoding='utf-8') as f:
    f.write(final_html)

print('Success')
