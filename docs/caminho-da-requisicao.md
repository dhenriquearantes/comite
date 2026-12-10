# O que acontece quando o comprador aperta Enter

## DNS

```text
;; ANSWER SECTION:
fast.com.		1562	IN	A	23.44.181.232

;; Query time: 5 msec
;; SERVER: 127.0.0.53#53(127.0.0.53) (UDP)
```

O dig é um jeito de ver qual IP está registrado para o nome do site. Ele também mostra a validade da resposta, o TTL, que aqui foi de 1562 segundos.

## Certificado e TLS

```text
Certificate chain
 0 s:C = US, ST = California, L = Los Gatos, O = Netflix, CN = fast.com
   i:C = US, O = DigiCert Inc, CN = DigiCert Global G2 TLS RSA SHA256 2020 CA1
   v:NotBefore: Sep 30 00:00:00 2026 GMT; NotAfter: Apr 16 23:59:59 2027 GMT
 1 s:C = US, O = DigiCert Inc, CN = DigiCert Global G2 TLS RSA SHA256 2020 CA1
   i:C = US, O = DigiCert Inc, OU = www.digicert.com, CN = DigiCert Global Root G2
---
Verification: OK
---
    Protocol  : TLSv1.2
```

O openssl serve para ver se o certificado do site está realmente lá e ver as informações dele. É a mesma coisa que abrir, no navegador, aquela parte de site confiável onde dá para ver o certificado.

O certificado do fast.com foi assinado pela DigiCert, por um certificado intermediário dela, o DigiCert Global G2 TLS RSA SHA256 2020 CA1. E esse intermediário foi assinado pela DigiCert Global Root G2.

Deu "Verification: OK" porque o meu computador já tem o certificado da raiz, a DigiCert Global Root G2. Quando a conexão chega, ele usa esse certificado para verificar se o certificado do site está ok.

A conexão usou TLS 1.2. O 1.3 é mais rápido que o 1.2 porque tem menos idas e voltas: o computador já manda as informações dele primeiro, em vez de mandar e depois esperar a resposta.

## HTTP

```text
* ALPN: curl offers h2,http/1.1
* ALPN: server accepted h2
> GET / HTTP/2
> Host: fast.com
< HTTP/2 200
< content-type: text/html
< cache-control: max-age=2958
< server: AmazonS3
```

O status 200 é quando a requisição é feita com sucesso. O curl executa e o que o site tem para entregar vem por ele.

A versão usada foi o HTTP/2. O curl ofereceu o HTTP/2 e o HTTP/1.1, e quem escolheu foi o servidor, porque achou a melhor opção.

Três cabeçalhos da resposta:
- `content-type: text/html`: mostra o tipo do que o servidor está entregando, uma página HTML nesse caso.
- `cache-control: max-age=2958`: sinaliza quanto tempo a resposta pode ser guardada, aqui 2958 segundos. Esse tempo pode ser diferente.
- `server: AmazonS3`: mostra quem deu a resposta. Se o site estivesse guardado numa VPS ou em outro lugar, mostraria algo diferente.

## Meu ambiente local

```text
* Connected to localhost (::1) port 8001
> GET /saude HTTP/1.1
> Host: localhost:8001
< HTTP/1.1 200 OK
< Server: nginx/1.29.8
< Content-Type: text/html; charset=UTF-8
< X-Powered-By: PHP/8.4.28
{"status":"ok","versao":"dev"}
```

Quando a gente acessa o /saude, o nginx, como é um proxy, recebe o pedido. Pelas configurações do default.conf, ele aponta para a aplicação, o PHP do docker compose. Chegando no PHP, ele vê qual rota foi pedida pelo endereçamento que a gente fez, mesmo que seja simples, e retorna o que tem nessa rota.

Primeiro passa pelo `location /`, que pega tudo que chega na base do projeto. O `try_files` procura um arquivo `saude` em `public/` e, como não acha, manda para o `index.php`. Aí entra o `location = /index.php`, que manda para o PHP pelo FastCGI. É no `index.php` que está o nosso roteamento, mesmo que seja rudimentar. O último bloco trava qualquer outro arquivo PHP que não seja o index: só o index pode ser lido, e os outros respondem 404, que quer dizer "não encontrado".

## Onde mora um timeout

O limite de espera do nginx pelo PHP é o `fastcgi_read_timeout`. Ele pode ser definido no default.conf com o valor que a gente quiser; como no meu não está definido, vale o padrão de 60 segundos. Quando ele estoura, a pessoa vê uma tela de erro do nginx, aquela tela bem clássica, com o 504 Gateway Timeout.