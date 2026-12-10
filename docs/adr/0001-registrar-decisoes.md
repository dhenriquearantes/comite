# 0001: Registrar decisões de arquitetura

- **Status:** aceita
- **Data:** 2026-12-09

## Contexto
No trabalho, as pessoas editavam o código, apareciam problemas e ninguém sabia quem tinha feito aquilo, por que fez nem qual era o impacto.

## Opções consideradas
1. **Deixar na cabeça das pessoas.** Descartada: se perde quando alguém esquece ou sai.
2. **Confiar nas mensagens de commit.** Descartada: hoje estão genéricas e mostram o que mudou, não o porquê.
3. **Registrar ADRs no repositório, em `docs/adr/`.**

## Decisão
Registrar as decisões em `docs/adr/`, junto no código, para entender o que eu estava pensando naquele momento.

## Consequências
- Vou poder consultar o que anotei e usar como guia para o futuro.
- Vou precisar parar e pensar no impacto futuro, mesmo quando só quero resolver um problema rápido.