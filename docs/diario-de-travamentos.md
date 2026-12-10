# Diário de travamentos

## 09/12/26: o commit sumiu depois do rebase

- **Contexto:** exercício de conflito, com duas branches mudando o título do README.
- **O que tentei:** o Git mostrou `CONFLICT (content): Merge conflict in README.md`. Resolvi pelo editor de merge do vscode escolhendo a versão da main, porque achei esteticamente melhor.
- **O que descobri:** minha versão ficou igual à da main, então o commit ficou vazio e o Git o descartou. Por isso não havia diferença para abrir o pr.
- **Situação:** resolvido. Voltei com `git reset --hard`, refiz o rebase, escolhi um título diferente e entrou pelo pr 2.