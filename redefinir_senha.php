
<?php

require_once 'conexao.php';

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Redefinir senha</title>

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
            border-radius: 7px;
        }

        .erro {
            background: #fdeaea;
            color: #b42318;
        }

        .sucesso {
            background: #e5f7e9;
            color: #18753a;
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

        <?php if (isset($_GET['alterada'])): ?>

            <h2>Senha alterada!</h2>

            <div class="mensagem sucesso">
                Sua senha foi redefinida com sucesso.
                Agora você pode entrar na sua conta.
            </div>

            <a href="login.php" class="voltar">
                Ir para o login
            </a>

        <?php elseif (!$recuperacaoValida): ?>

            <h2>Link inválido</h2>

            <div class="mensagem erro">
                Este link é inválido, já foi utilizado ou expirou.
                Solicite uma nova recuperação de senha.
            </div>

            <a href="esqueci_senha.php" class="voltar">
                Solicitar outro link
            </a>

        <?php else: ?>

            <h2>Redefinir senha</h2>

            <p>
                Cadastre uma nova senha para sua conta.
            </p>

            <?php if (isset($_GET['erro'])): ?>

                <div class="mensagem erro">

                    <?php if ($_GET['erro'] === 'senha'): ?>
                        A senha deve possuir pelo menos 8 caracteres.

                    <?php elseif ($_GET['erro'] === 'confirmacao'): ?>
                        As senhas não correspondem.

                    <?php endif; ?>

                </div>

            <?php endif; ?>

            <form action="conexao.php" method="POST">

                <input
                    type="hidden"
                    name="token"
                    value="<?= htmlspecialchars($_GET['token'], ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="senha">Nova senha</label>

                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Digite sua nova senha"
                    minlength="8"
                    required
                >

                <label for="confirmar_senha">Confirmar nova senha</label>

                <input
                    type="password"
                    id="confirmar_senha"
                    name="confirmar_senha"
                    placeholder="Confirme sua nova senha"
                    minlength="8"
                    required
                >

                <button type="submit" name="redefinir_senha">
                    Alterar senha
                </button>

            </form>

        <?php endif; ?>

    </div>

</body>
</html>
