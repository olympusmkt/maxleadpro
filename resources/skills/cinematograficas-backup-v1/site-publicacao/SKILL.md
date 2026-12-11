---
name: site-publicacao
description: "Prepara e publica sites em GitHub, Vercel e domínio autorizado, verificando build, ambiente e entrega. Use para deploy, publicação ou checklist de handoff; preparação não implica autorização para publicar ou alterar DNS."
---

# Publicação e entrega de sites

Transforme o projeto pronto em uma entrega verificável. Leia instruções do repositório, status do Git, scripts e configuração. Preserve alterações do usuário. Identifique conta, repositório, projeto, branch e ambiente antes de qualquer mudança remota.

## Preparar
Execute instalação conforme o lockfile e os checks relevantes disponíveis. Não invente script de build quando o projeto não o possui. Confira rotas, assets, URLs de API, formulários, metadados e licenças dos arquivos entregues.
Liste nomes e finalidade das variáveis necessárias em `.env.example`, sem valores secretos. Separe variáveis expostas no cliente das privadas do servidor. Verifique ignores e arquivos versionados para impedir inclusão de credenciais. Nunca copie um `.env` real para ZIP de entrega.
Consulte [references/fontes.md](references/fontes.md) e a documentação atual do provedor para comandos e comportamento. Use a hospedagem existente se o usuário não pediu migração.

## Publicar no escopo autorizado
Quando houver autorização de deploy, confirme pelo contexto o destino concreto e faça primeiro preview quando útil. Não interprete “preparar para publicar” como autorização de produção. Se produção já foi explicitamente autorizada, não peça aprovação redundante.
Vincule variáveis ao ambiente correto; alterações de ambiente podem exigir novo deploy. Para domínio, inspecione registros existentes e apresente as mudanças exatas. Preserve MX/TXT e outros serviços; não substitua toda a zona DNS para conectar um site. Mudanças externas dependem da autorização correspondente.

## Verificar e entregar
Verifique o status final do deploy, a URL realmente retornada, rotas internas e fluxo principal no ambiente publicado. HTTP 200 sozinho não comprova formulário funcional. Registre testes não executados e dependências pendentes.
Entregue `entrega-site.md` com URL, ambiente, commit quando disponível, arquivos/repositório, instruções de manutenção, responsáveis e recuperação para uma versão anterior. Não prometa propagação instantânea de DNS nem domínio ativo sem verificar. Se não foi possível publicar, entregue o build/preparação e o bloqueio específico, sem inventar URL.

## Exemplos de aplicação
Leia [references/exemplos.md](references/exemplos.md) para um caso concreto e os limites da entrega.
