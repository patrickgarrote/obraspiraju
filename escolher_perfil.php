<?php
session_start();

// Verifica se realmente existe uma escolha de perfil pendente
if (
    !isset($_SESSION['perfil_admin']) ||
    !isset($_SESSION['perfil_usuario'])
) {
    header("Location: login.php");
    exit;
}


// ==========================================
// ESCOLHER PERFIL
// ==========================================
if (isset($_POST['perfil'])) {

    $perfil = $_POST['perfil'];

    // ==========================================
    // ENTRAR COMO ADMINISTRADOR
    // ==========================================
    if ($perfil === 'admin') {

        $admin = $_SESSION['perfil_admin'];

        // Cria sessão do administrador
        $_SESSION['adminid'] = $admin['adminid'];
        $_SESSION['adminnome'] = $admin['adminnome'];
        $_SESSION['adminemail'] = $admin['adminemail'];
        $_SESSION['admintipo'] = $admin['admintipo'];
        $_SESSION['tipo'] = $admin['admintipo'];

        // Remove os dados temporários
        unset($_SESSION['perfil_admin']);
        unset($_SESSION['perfil_usuario']);

        header("Location: dashboard.php");
        exit;
    }


    // ==========================================
    // ENTRAR COMO USUÁRIO
    // ==========================================
    if ($perfil === 'usuario') {

        $usuario = $_SESSION['perfil_usuario'];

        // Cria sessão do usuário
        $_SESSION['id'] = $usuario['usuid'];
        $_SESSION['nome'] = $usuario['usunome'];
        $_SESSION['cpf'] = $usuario['usucpf'];
        $_SESSION['tipo'] = $usuario['usutipo'];

        // Remove os dados temporários
        unset($_SESSION['perfil_admin']);
        unset($_SESSION['perfil_usuario']);

        header("Location: inicio.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>Escolher Perfil</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(1, 57, 130, 0.9), rgba(0, 35, 82, 0.94));
            margin: 0px;
            padding: 0px;
        }


        body::before {

            content: "";

            position: fixed;

            inset: 0;

            background-image: url('fotos/fundooooo.jpg'), linear-gradient(rgba(1, 57, 130, 0.9), rgba(0, 35, 82, 0.94));

            background-repeat: repeat, no-repeat;

            background-position: center;

            background-size: cover;

            background-repeat: no-repeat;

            opacity: 0.1;

            z-index: -1;

        }

        
                .container {
            width: 90%;
            max-width: 700px;
            background: rgba(255, 255, 255);
            padding: 45px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            text-align: center;
        }

        .logo {
            width: 100px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 10px;
            font-family: 'Poppins', Arial, sans-serif;
            color: #123d75;
            font-weight: 700;
        }

        .descricao {
            display: block;
            color: #71839b;
            margin-bottom: 35px;
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 0;
            font-family: 'Poppins', Arial, Helvetica, sans-serif;
        }

        .perfis {
            display: flex;
            justify-content: center;
            gap: 25px;
        }

        .perfil {
            width: 250px;
            min-height: 220px;
            border: 2px solid #e1e7f0;
            border-radius: 18px;
            background: white;
            cursor: pointer;
            transition: 0.3s;
            padding: 30px 20px;
        }

        .perfil:hover {
            transform: translateY(-5px);
            border-color: #1373cc;
            box-shadow: 0 8px 20px rgba(19, 115, 204, 0.15);
        }

        .icone {
            font-size: 55px;
            margin-bottom: 15px;
            color: #003b9b;
        }

        .perfil h2 {
            color: #003b9b;
            margin-bottom: 10px;
            font-size: 21px;
        }

        .perfil p {
            color: #777;
            font-size: 14px;
            line-height: 1.5;
        }

        button {
            border: none;
            background: none;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        @media (max-width: 600px) {

            .container {
                padding: 30px 20px;
            }

            .perfis {
                flex-direction: column;
                align-items: center;
            }

            .perfil {
                width: 100%;
                max-width: 300px;
            }
        }

    </style>

</head>

<body>

    <div class="container">

        <h1>Como você deseja entrar?</h1>

        <p class="descricao">
            Este CPF está cadastrado em mais de um perfil.
            Escolha uma opção para continuar.
        </p>


        <div class="perfis">

            <!-- USUÁRIO -->
            <form method="POST">

                <input type="hidden" name="perfil" value="usuario">

                <button type="submit">

                    <div class="perfil">

                        <div class="icone"><i class="bi bi-person-fill"></i></div>

                        <h2>Usuário</h2>

                        <p>
                            Acesse seus chamados, reclamações,
                            sugestões e seu perfil.
                        </p>

                    </div>

                </button>

            </form>


            <!-- ADMINISTRADOR -->
            <form method="POST">

                <input type="hidden" name="perfil" value="admin">

                <button type="submit">

                    <div class="perfil">

                        <div class="icone"><i class="bi bi-shield-shaded"></i></div>

                        <h2>Administrador</h2>

                        <p>
                            Acesse o painel administrativo,
                            chamados, usuários e configurações.
                        </p>

                    </div>

                </button>

            </form>

        </div>

    </div>

</body>

</html>
