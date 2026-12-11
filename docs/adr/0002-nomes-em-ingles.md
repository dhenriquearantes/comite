# 0002: Nomes do código em inglês

- **Status:** aceita
- **Data:** 2026-12-11

## Contexto
No site do comite dão os nomes das classes em pt (`Roteador`, `Resposta`, `ListarEventos`, `EventosEmMemoria`). Eu comecei o modulo 02 escrevendo em ingles (`Router`, `Response`) e segui assim nas classes novas. 

## Opções consideradas
1. **Tudo em português, como no guia.** Descartada: Estava me sentindo incomodado, dai resolvi mudar, depois vou perguntar se pode mesmo.
2. **Tudo em inglês, inclusive as pastas.** Descartada: o site usa os nomes exatos das pastas de contexto e de camada (`Catalogo`, `Dominio`, `Aplicacao`, `Infraestrutura`).
3. **Classes, métodos e variáveis em inglês; pastas e namespaces de contexto e camada em português.**

## Decisão
Classes, métodos e variáveis em inglês (`Router`, `Container`, `ListEvents`, `InMemoryEvents`). As pastas e os namespaces de contexto e camada continuam em português, com os nomes exatos do guia.

## Consequências
- Quem comparar o meu código com o módulo vai confundir os nomes: `ListarEventos` é `ListEvents`, `EventosEmMemoria` é `InMemoryEvents`, `Roteador` é `Router`, `Resposta` é `Response`. Isso me deixa meio preocupado.
- O código fica misturado por enquanto: `decidir.php`, `DecidirTest`, as variaveis do `index.php` e os nomes dos testes do roteador ainda estão em pt e eu quero mudar.
- O namespace mistura as duas línguas, como em `Ingressos\Catalogo\Aplicacao\ListEvents`.
