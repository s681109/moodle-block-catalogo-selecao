# Histórico de alterações — Vitrine do catálogo de seleção

O repositório não utiliza tags de distribuição. O histórico Git da branch estável correspondente ao Moodle é a referência detalhada.

## Fundação independente para Moodle 5.1 — 18/12/2026

- Criado o componente `block_catalogoselecao`, derivado da última versão estável da vitrine original para Moodle 5.1.
- A dependência e a renderização passaram a usar exclusivamente `local_catalogoselecao`.
- Renomeados componente, namespace, capability, configurações, idiomas, teste Behat e comando de posicionamento.
- O bloco original `block_catalogo_publico` permanece preservado em seu próprio repositório e não é alterado por esta linha.

## Consolidação documental — 16/12/2026

- Documentadas as branches de distribuição, a dependência do catálogo e as formas suportadas de posicionar a vitrine.

## Moodle 5.1 — `MOODLE_501_STABLE`

- Versão `2026121500`, release `0.1.0`.
- Vitrine reutiliza a descoberta pública do `local_catalogoselecao`, sem duplicar regras de curso, filtros ou templates de catálogo.

## Moodle 4.5 — `MOODLE_405_STABLE`

- Versão `2026120101`, release `0.1.0 Moodle 4.5`.
- Mantém o contrato de integração com o catálogo na API do Moodle 4.5.

## Validação mais recente

A validação focal em 16/12/2026 confirmou a apresentação integrada da vitrine com o catálogo e a operação dos filtros e da página de detalhes no Moodle 5.1. Para produção, use a branch compatível e execute o procedimento documentado de implantação com backup e reversão.
