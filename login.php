<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css?v=40">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <title>Login</title>
</head>

<body style="padding: 0px 0px 100px 0px">

<form action="conexao.php" method="post">

    <header class="header-cadastro">

        <div class="logocadastro">
            <img class="logo-header"
                 src="fotos/logo brancaa.png"
                 alt="">
        </div>

    </header>

    <div class="container-login">

        <div class="login">

            <div class="icone-login">
                <div class="icone"><i class="bi bi-person-fill"></i></div>
            </div>

            <h1>LOGIN</h1>
            <h3>Acesse o sistema da prefeitura de Piraju</h3>
            <br>

            <label for="cpf">CPF</label>


            <input placeholder="CPF" id="cpf" name="cpf" type="text" maxlength="14" autocomplete="new-password">

            <?php if (isset($_GET['erro_cpf'])): ?>
                <div class="erro-login">
                    <?php echo htmlspecialchars($_GET['erro_cpf']); ?>
                </div>
            <?php endif; ?>

            <br>

            <label for="senha">Senha</label>

            <input placeholder="Senha" id="senha" name="senha" type="password">

            <?php if (isset($_GET['erro_senha'])): ?>
                <div class="erro-login">
                    <?php echo htmlspecialchars($_GET['erro_senha']); ?>
                </div>
            <?php endif; ?>

            <a href="esqueci_senha.php">
                <h5>Esqueci minha senha</h5>
            </a>

            <br>

            <div class="btn-entrar">

                <button type="submit" name="entrar">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Entrar
                </button>

            </div>

            <div class="cadastro">

                <a href="cadastrar.php">
                    Cadastre-se Agora
                </a>

            </div>

        </div>

    </div>

</form>

<script src="validacao-cpf.js"></script>

</body>
</html>