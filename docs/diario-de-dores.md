# Diário de dores

## Módulo 01: arquivos criados como root pelo container

- **O que doeu:** o arquivo que foi gerado no container, o phpunit.xml, ficou com o dono errado. O arquivo não salvava, e o teste continuava dando erro. Só quando vi a notificação pedindo sudo para salvar é que entendi.
- **Quanto custou:** alguns minutos achando que tinha algum problema, rodando os testes, vendo o mesmo aviso de novo e achando que precisava buildar o container novamente.
- **O que eu queria ter pronto:** o container já rodando com o meu usuário, sem precisar ficar usando sudo para salvar toda hora.

## Módulo 02: fazer a vendor/ existir num clone limpo

- **O que doeu:** Como a vendor não vai pro git, então num clone limpo o index.php não acha o autoload. Primeiro tentei colocar o composer install no Dockerfile, mas não funciona porque o volume esconde a pasta da imagem. Coloquei um command no docker-compose para rodar o composer install antes do php-fpm. Pesquisei bastante na internet. A maioria usava o Dockerfile, então resolvi fazer desse outro jeito porque achei mais fácil. Só que quero tirar essa dúvida depois..
- **Quanto custou:** alguns bons minutos, entre entender o que o comitê pedia, testar e esperar o download.
- **O que eu queria ter pronto:** a imagem já vir com a vendor/ instalada, sem depender de baixar tudo toda vez que o container sobe.