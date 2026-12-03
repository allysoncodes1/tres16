# Passo a passo: o que falta fazer e como apresentar

O código já está pronto. No seu Mac, o PHPMailer já foi instalado.

## 1. Ligar o XAMPP

Abra o **manager-osx** (pasta `/Applications/XAMPP`), aba *Manage Servers*, e inicie **MySQL Database** e **Apache Web Server**.

## 2. Atualizar o banco

1. Abra http://localhost/phpmyadmin
2. Se o banco `tres16` **já existe**: clique nele > *Importar* > escolha `atualizar_banco.sql`. Não apaga nada.
3. Se **não existe**: *Importar* > escolha `banco.sql`.

## 3. Criar a senha de app no Gmail (só você pode fazer)

1. Entre em https://myaccount.google.com/security e ative a **verificação em duas etapas**.
2. Abra https://myaccount.google.com/apppasswords
3. Crie uma senha com o nome `XAMPP - Testes PHP` e copie os 16 caracteres.

Conta da escola pode não mostrar essa opção; use um Gmail pessoal.

## 4. Guardar a senha fora do site

No Terminal:

```bash
mkdir -p /Applications/XAMPP/xamppfiles/config
```

```bash
cp -n /Applications/XAMPP/xamppfiles/htdocs/tres16/config-exemplo/smtp.php /Applications/XAMPP/xamppfiles/config/smtp.php
```

```bash
open -e /Applications/XAMPP/xamppfiles/config/smtp.php
```

Troque `seu-email@gmail.com` pelo seu Gmail e `COLE_SENHA_DE_APP_AQUI` pela senha de app (sem espaços). Salve.

**Nunca** coloque essa senha em arquivo dentro de `tres16` nem no GitHub.

## 5. Testar a verificação de e-mail

1. Abra http://localhost/tres16/ > *Login* > *Cadastrar novo usuário*.
2. Preencha os dados (use um CPF ainda não cadastrado), depois login, **e-mail** e senha.
3. Pegue o código de 6 dígitos no e-mail (olhe o spam) e confirme.
4. Faça login.

Para mostrar a segurança: tente entrar antes de confirmar (não deixa) e digite um código errado.

As contas antigas (`paranhos`, `paulino`, `joao`, senha `123`) continuam entrando sem e-mail.

## 6. Testar o upload

1. Logado, vá em *Minhas Compras* (faça uma compra se estiver vazio).
2. Envie um JPG e um PDF como comprovante e clique em *Ver comprovante*.
3. Os arquivos aparecem na pasta `uploads`, com nomes aleatórios, e o `uploads/registro.txt` guarda data, nome e tamanho.
4. Teste de erro: renomeie um `.txt` para `.jpg` e envie (é recusado). Envie um arquivo maior que 2 MB (é recusado).

## O que explicar para o professor

| Pedido do manual | Onde está no site |
|---|---|
| E-mail com PHPMailer, porta 587 e STARTTLS (Método B) | `app/email.php` |
| Credencial fora do htdocs | `xamppfiles/config/smtp.php` |
| Verificação de e-mail | `salvar_login.php`, `verificar_email.php`, `processa_login.php` |
| Formulário POST com `multipart/form-data` | `pedidos.php` |
| `$_FILES`, tamanho de 2 MB, tipo MIME, nome aleatório, `move_uploaded_file()` | `enviar_comprovante.php` |
| Atividade 2: mensagens de erro com `switch` | `enviar_comprovante.php` |
| Atividade 3: formato novo (WEBP) | `enviar_comprovante.php` |
| Atividade 4: `registro.txt` com `FILE_APPEND` e `LOCK_EX` | `enviar_comprovante.php` |
| Pasta de upload protegida (`.htaccess`) | `uploads/.htaccess`, `ver_comprovante.php` |

O código de verificação é guardado no banco só como *hash*, vale 10 minutos, aceita 5 tentativas e o reenvio espera 60 segundos.

## Se der erro

- **"o e-mail não pôde ser enviado"**: veja `/Applications/XAMPP/xamppfiles/logs/php_error_log`. Quase sempre é a senha de app ou o caminho do `smtp.php`.
- **"pasta uploads sem permissão de escrita"** (Mac):

```bash
chmod +a "daemon allow list,search,add_file,add_subdirectory,file_inherit,directory_inherit" /Applications/XAMPP/xamppfiles/htdocs/tres16/uploads
```

- **No Windows da escola**: copie a pasta para `C:\xampp\htdocs\tres16`, instale o Composer, rode `composer install` nela e crie `C:\xampp\config\smtp.php`.
