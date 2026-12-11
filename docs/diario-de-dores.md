# Diário de dores

## Módulo 01: arquivos criados como root pelo container

- **O que doeu:** o arquivo que foi gerado no container, o phpunit.xml, ficou com o dono errado. O arquivo não salvava, e o teste continuava dando erro. Só quando vi a notificação pedindo sudo para salvar é que entendi.
- **Quanto custou:** alguns minutos achando que tinha algum problema, rodando os testes, vendo o mesmo aviso de novo e achando que precisava buildar o container novamente.
- **O que eu queria ter pronto:** o container já rodando com o meu usuário, sem precisar ficar usando sudo para salvar toda hora.

## Módulo 02: fazer a vendor/ existir num clone limpo

- **O que doeu:** Como a vendor não vai pro git, então num clone limpo o index.php não acha o autoload. Primeiro tentei colocar o composer install no Dockerfile, mas não funciona porque o volume esconde a pasta da imagem. Coloquei um command no docker-compose para rodar o composer install antes do php-fpm. Pesquisei bastante na internet. A maioria usava o Dockerfile, então resolvi fazer desse outro jeito porque achei mais fácil. Só que quero tirar essa dúvida depois..
- **Quanto custou:** alguns bons minutos, entre entender o que o comitê pedia, testar e esperar o download.
- **O que eu queria ter pronto:** a imagem já vir com a vendor/ instalada, sem depender de baixar tudo toda vez que o container sobe.

## Módulo 02: escrever o roteador à mão

- **O que doeu:** Peguei de base o roteador de um projeto antigo meu em PHP puro, mas ele não servia do jeito que estava: aceitava letras no {id}, dava 405 sem dizer quais métodos eram aceitos e lia a URL direto da global. Tive que ajustar para só dígitos, guardar os métodos aceitos e receber método e caminho por parâmetro. No meio fiquei em dúvida entre devolver uma classe de resultado ou um array, e a primeira versão ficou complexa demais para mim, então simplifiquei para entender só {id}.
- **Quanto custou:** cerca de 1 hora e meia, entre a Resposta, os testes e o roteador.
- **O que eu queria ter pronto:** um roteador que já resolvesse 404, 405 com Allow e parâmetros, para eu só registrar as rotas.

## Módulo 02: container sem saber por onde começar

- **O que doeu:** Não sabia como era um container por dentro nem como testar um. Pesquisei na web e achei um artigo do TreinaWeb sobre container de injeção de dependência, com um exemplo simples: um array de funções com set e get. Fiz o meu no mesmo formato, acrescentando os tipos que o PHPStan pede.
- **Quanto custou:** uns 25 minutos, a maior parte procurando e lendo o exemplo.
- **O que eu queria ter pronto:** um container pronto, em que eu só registrasse cada serviço, sem ter que entender primeiro como ele funciona por dentro.