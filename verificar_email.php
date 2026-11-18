<?php

session_start();

// ==========================================
// CONEXÃO COM O BANCO
// ==========================================

$host = "localhost";
$user = "root";
$password = "";
$banco = "chamados_piraju";

$con = mysqli_connect($host, $user, $password, $banco);

if (!$con) {
    die("Erro na conexão: " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8mb4");


// ==========================================
// VERIFICAR SE EXISTE CADASTRO PENDENTE
// ==========================================

if (!isset($_SESSION['verificacao_usuid'])) {

    header("Location: cadastro.php");
    exit;
}

$usuid = (int) $_SESSION['verificacao_usuid'];


// ==========================================
// BUSCAR USUÁRIO
// ==========================================

$sql = "
    SELECT
        usuid,
        usunome,
        usemail,
        usemailcodigo,
        usemailcodigoexpira,
        usemailverificado
    FROM usuarios
    WHERE usuid = ?
";

$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Erro na consulta.");
}

mysqli_stmt_bind_param($stmt, "i", $usuid);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

if (!$resultado || mysqli_num_rows($resultado) === 0) {

    unset($_SESSION['verificacao_usuid']);

    header("Location: cadastro.php");
    exit;
}

$usuario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);


// ==========================================
// SE JÁ ESTIVER VERIFICADO
// ==========================================

if ((int)$usuario['usemailverificado'] === 1) {

    // Não existe mais cadastro pendente
    unset($_SESSION['verificacao_usuid']);

    header("Location: login.php");
    exit;
}


// ==========================================
// PROCESSAR CÓDIGO
// ==========================================

$mensagem = "";
$tipoMensagem = "";

if (isset($_POST['verificar'])) {

    $codigoDigitado = trim($_POST['codigo'] ?? '');

    // ==========================================
    // VALIDAR FORMATO DO CÓDIGO
    // ==========================================

    if (!preg_match('/^\d{6}$/', $codigoDigitado)) {

        $mensagem = "Digite o código de 6 números.";
        $tipoMensagem = "erro";

    } else {

        // ==========================================
        // VERIFICAR SE O CÓDIGO EXISTE
        // ==========================================

        if (
            empty($usuario['usemailcodigo']) ||
            empty($usuario['usemailcodigoexpira'])
        ) {

            $mensagem = "Não existe um código de verificação válido.";
            $tipoMensagem = "erro";

        } else {

            // ==========================================
            // VERIFICAR EXPIRAÇÃO
            // ==========================================

            if (
                strtotime($usuario['usemailcodigoexpira']) < time()
            ) {

                $mensagem = "O código expirou. Solicite um novo código.";
                $tipoMensagem = "erro";

            } else {

                // ==========================================
                // COMPARAR CÓDIGOS
                // ==========================================

                if (
                    hash_equals(
                        (string)$usuario['usemailcodigo'],
                        (string)$codigoDigitado
                    )
                ) {

                    // ==========================================
                    // CONFIRMAR E-MAIL
                    // ==========================================

                    $sqlAtualizar = "
                        UPDATE usuarios
                        SET
                            usemailverificado = 1,
                            usemailcodigo = NULL,
                            usemailcodigoexpira = NULL
                        WHERE usuid = ?
                    ";

                    $stmtAtualizar = mysqli_prepare(
                        $con,
                        $sqlAtualizar
                    );

                    if (!$stmtAtualizar) {

                        $mensagem = "Erro ao confirmar o e-mail.";
                        $tipoMensagem = "erro";

                    } else {

                        mysqli_stmt_bind_param(
                            $stmtAtualizar,
                            "i",
                            $usuid
                        );

                        if (
                            mysqli_stmt_execute($stmtAtualizar)
                        ) {

                            mysqli_stmt_close($stmtAtualizar);

                            // ==========================================
                            // LIMPAR CADASTRO PENDENTE
                            // ==========================================

                            unset($_SESSION['verificacao_usuid']);

                            // ==========================================
                            // IR PARA LOGIN
                            // ==========================================

                            header(
                                "Location: login.php?emailverificado=1"
                            );

                            exit;

                        } else {

                            $mensagem =
                                "Erro ao confirmar o e-mail.";

                            $tipoMensagem = "erro";

                            mysqli_stmt_close(
                                $stmtAtualizar
                            );
                        }
                    }

                } else {

                    $mensagem =
                        "Código de verificação incorreto.";

                    $tipoMensagem = "erro";
                }
            }
        }
    }
}

mysqli_close($con);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Verificar e-mail</title>

    <link
        rel="stylesheet"
        href="style.css?v=14">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body class="body-email">

<div class="pagina">

    <section class="verificar-email">

        <div class="cadastro-box">

            <div class="cabecalho">

                <div class="icone-cabecalho">

                    <i class="bi bi-envelope-check-fill"></i>

                </div>

                <div>

                    <h2>Verificar e-mail</h2>

                    <p>
                        Enviamos um código de verificação
                        para seu e-mail.
                    </p>

                </div>

            </div>


            <div
                style="
                    text-align:center;
                    padding:20px;
                "
            >

                <i
                    class="bi bi-envelope"
                    style="
                        font-size:50px;
                        color:#087ff0;
                    "
                ></i>


                <p style="margin-top:20px;">

                    Código enviado para:

                    <br>

                    <strong>
                        <?= htmlspecialchars($usuario['usemail']) ?>
                    </strong>

                </p>


                <?php if (!empty($mensagem)): ?>

                    <div
                        style="
                            margin:20px 0;
                            padding:12px;
                            border-radius:8px;
                            background:#ffe5e5;
                            color:#b00020;
                        "
                    >

                        <?= htmlspecialchars($mensagem) ?>

                    </div>

                <?php endif; ?>


                <form method="post">

                    <div class="campo">

                        <label for="codigo">
                            Código de verificação
                        </label>

                        <div class="input-box">

                            <input
                                type="text"
                                name="codigo"
                                id="codigo"
                                maxlength="6"
                                inputmode="numeric"
                                autocomplete="one-time-code"
                                placeholder="Digite o código de 6 números"
                                required
                            >

                        </div>

                    </div>


                    <div class="container-botao">

                        <button
                            class="btn-cadastro"
                            type="submit"
                            name="verificar"
                        >
                            Verificar e-mail
                        </button>

                    </div>

                </form>

                <!-- BOTÃO REENVIAR CÓDIGO -->

                <form method="post" style="margin-top: 12px;">

                <button
                    type="submit"
                    name="reenviar"
                    style="
                        width: 100%;
                        padding: 12px;
                        border: 1px solid #087ff0;
                        border-radius: 8px;
                        background: #ffffff;
                        color: #087ff0;
                        font-size: 15px;
                        font-weight: 600;
                        cursor: pointer;
                    "
                >

                    <i class="bi bi-arrow-repeat"></i>

                    Reenviar código

                </button>

                </form>

                <p
                    style="
                        margin-top:20px;
                        color:#777;
                        font-size:14px;
                    "
                >
                    O código é válido por 10 minutos.
                </p>

            </div>

        </div>

    </section>

</div>

</body>

</html>