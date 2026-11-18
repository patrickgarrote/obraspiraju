
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Esqueci minha senha</title>

    <link rel="stylesheet" href="style.css?v=40">

    <style>
        .recuperacao-container {
            max-width: 450px;
            margin: 100px auto;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.10);
        }

        .recuperacao-container h2 {
            color: #1f3b79;
            margin-bottom: 15px;
        }

        .recuperacao-container p {
            color: #555;
            margin-bottom: 20px;
        }

        .recuperacao-container input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            margin-bottom: 18px;
            box-sizing: border-box;
        }

        .recuperacao-container button {
            width: 100%;
            padding: 13px;
            background: #1f3b79;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        .mensagem {
            padding: 12px;
            margin-bottom: 18px;
            background: #e8f0fe;
            color: #1f3b79;
            border-radius: 7px;
        }

        .voltar {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #1f3b79;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="recuperacao-container">

        <h2>Esqueceu sua senha?</h2>

        <p>
            Informe o CPF cadastrado na sua conta.
            Enviaremos um link de recuperação para seu e-mail.
        </p>

        <?php if (isset($_GET['enviado'])): ?>

            <div class="mensagem">
                Se os dados corresponderem a uma conta válida,
                você receberá um e-mail com as instruções.
            </div>

        <?php endif; ?>

        <form action="conexao.php" method="POST">

            <label for="cpf">CPF</label>

            <input
                type="text"
                id="cpf"
                name="cpf"
                placeholder="Digite seu CPF"
                maxlength="14"
                required
            >

            <button type="submit" name="solicitar_recuperacao">
                Enviar link de recuperação
            </button>

        </form>

        <a href="login.php" class="voltar">
            Voltar para o login
        </a>

    </div>

    <script>
        const campoCPF = document.getElementById('cpf');

        campoCPF.addEventListener('input', function () {
            let cpf = this.value.replace(/\D/g, '');

            cpf = cpf.substring(0, 11);

            cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2');
            cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2');
            cpf = cpf.replace(/(\d{3})(\d{1,2})$/, '$1-$2');

            this.value = cpf;
        });
    </script>

</body>
</html>
