# Exemplos e critérios de revisão

Entrada: formulário mostra “enviado” mesmo com API retornando 500.
Achado esperado: falha funcional confirmada, reproduzir resposta 500 em ambiente controlado; corrigir sucesso condicionado à resposta e mostrar opção de tentar novamente. Retestar sucesso e erro.
Contracaso: nenhuma ferramenta de medição disponível. Não produzir “Lighthouse 98”; registrar desempenho não medido e evidências disponíveis no código.

Estes são cenários de aceitação, não registros de execução ou resultados obtidos.
