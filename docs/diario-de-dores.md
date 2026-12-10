# Diário de dores

## Módulo 01: arquivos criados como root pelo container

- **O que doeu:** o arquivo que foi gerado no container, o phpunit.xml, ficou com o dono errado. O arquivo não salvava, e o teste continuava dando erro. Só quando vi a notificação pedindo sudo para salvar é que entendi.
- **Quanto custou:** alguns minutos achando que tinha algum problema, rodando os testes, vendo o mesmo aviso de novo e achando que precisava buildar o container novamente.
- **O que eu queria ter pronto:** o container já rodando com o meu usuário, sem precisar ficar usando sudo para salvar toda hora.