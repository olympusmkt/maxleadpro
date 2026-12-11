---
name: site-auditoria
description: "Revisa sites e produz achados verificáveis de funcionalidade, acessibilidade, desempenho e SEO básico. Use antes da entrega ou para diagnosticar defeitos; pode corrigir quando solicitado, sem inventar pontuações ou conformidade."
---

# Auditoria de qualidade de sites

Audite o que está acessível e autorizado. Determine URL/ambiente ou diretório, fluxo principal e modo: relatório ou correção. Uma auditoria de código não equivale a uma auditoria do site em execução.

## Executar uma revisão baseada em risco
Confira primeiro o fluxo de negócio: CTA, navegação, formulário, confirmação e destino real. Não envie dados a clientes ou sistemas reais apenas para testar; use sandbox ou dados de teste autorizados. Campo válido no navegador não comprova validação do servidor.
Revise acessibilidade com foco em semântica, rótulos, ordem de foco, teclado, contraste, mensagens de erro e movimento reduzido. Ferramentas automáticas complementam a revisão manual; não certificam conformidade sozinhas.
Em desempenho, registre ferramenta, dispositivo/rede e data da medição. Diferencie métricas de laboratório e de usuários reais. Se não mediu, trate como hipótese: tamanho de mídia, carregamento excessivo, mudança de layout ou JS desnecessário.
Em SEO, confira título, descrição, indexação desejada, canonical, headings, links e metadados sociais. Preview não deve ser confundido com produção. Confira a remoção de bloqueios de indexação no lançamento quando a indexação for desejada; preserve noindex em demonstrações privadas. Não prometa ranking nem copie dados estruturados que não correspondam à empresa.
Use [references/fontes.md](references/fontes.md) quando precisar confirmar critérios.

## Relatar e corrigir
Para cada achado, informe evidência, passos para reproduzir, impacto, prioridade e correção sugerida. Classifique como confirmado, hipótese ou não testado. Evite listas de problemas genéricos que o site não apresenta.
Se autorizado a corrigir, faça mudanças focadas e repita os testes afetados. Registre limitações, inclusive ambiente sem navegador. Não registre credenciais, dados pessoais de clientes ou links privados em relatórios compartilháveis.
Entregue `auditoria-site.md` com resumo dos bloqueadores, achados e cobertura. A conclusão “pronto para entregar” depende do fluxo principal funcionando, não de uma nota inventada.

## Exemplos de aplicação
Leia [references/exemplos.md](references/exemplos.md) para um caso concreto e os limites da entrega.
