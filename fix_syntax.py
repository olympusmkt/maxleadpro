import re

filepath = r'd:/Aplicacoes/maxleadpro/resources/views/gerador-template/template-base.blade.php'
with open(filepath, 'r', encoding='utf-8') as f:
    html = f.read()

html = html.replace("{{ ['NOME_EMPRESA'] ?? 'Contato' }}", "{{ $copyData['NOME_EMPRESA'] ?? 'Contato' }}")

with open(filepath, 'w', encoding='utf-8') as f:
    f.write(html)
