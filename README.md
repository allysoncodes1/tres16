# Tres16

Loja virtual feita em PHP com banco MySQL.

Recursos: cadastro com verificação de e-mail (PHPMailer/SMTP) e envio de comprovante de pagamento (upload com `move_uploaded_file()`).

Para rodar:

1. Copiar a pasta pro htdocs do XAMPP e ligar o Apache e o MySQL.
2. Banco novo: importar o `banco.sql` pelo phpMyAdmin. Banco que já existia: importar só o `atualizar_banco.sql`.
3. Conferir o usuario e a senha do MySQL no arquivo `app/cons.php`.
4. Rodar `composer install` na pasta do projeto.
5. Copiar `config-exemplo/smtp.php` para a pasta `config` do XAMPP (fora do htdocs) e preencher.
6. Abrir http://localhost/tres16/

O passo a passo detalhado está em [PASSO_A_PASSO.md](PASSO_A_PASSO.md).
