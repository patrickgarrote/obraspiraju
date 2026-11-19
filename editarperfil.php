<?php

require_once("verifica_login.php");

// ==========================================
// CONEXÃO
// ==========================================

$host = "localhost";
$user = "root";
$password = "";
$banco = "chamados_piraju";

$con = mysqli_connect($host, $user, $password, $banco);

if (!$con) {
    die("Erro na conexão: " . mysqli_connect_error());
}


// ==========================================
// ADMINISTRADOR
// ==========================================

if (isset($_SESSION['adminid'])) {

    $id = $_SESSION['adminid'];

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nome == '' || $email == '') {
        die("Nome e e-mail são obrigatórios.");
    }

    // Verifica se o e-mail é válido
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("E-mail inválido.");
    }

    $sql = "UPDATE admins
            SET adminnome = ?,
                adminemail = ?
            WHERE adminid = ?";

    $stmt = mysqli_prepare($con, $sql);

    if (!$stmt) {
        die("Erro ao preparar atualização: " . mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssi",
        $nome,
        $email,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {

        // Atualiza os dados da sessão
        $_SESSION['adminnome'] = $nome;
        $_SESSION['adminemail'] = $email;

        mysqli_stmt_close($stmt);
        mysqli_close($con);

        header("Location: meuperfil.php");
        exit;

    } else {

        die("Erro ao atualizar administrador: " . mysqli_stmt_error($stmt));
    }
}


// ==========================================
// USUÁRIO NORMAL
// ==========================================

elseif (isset($_SESSION['id'])) {

    $id = $_SESSION['id'];

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $cep = trim($_POST['cep'] ?? '');
    $rua = trim($_POST['rua'] ?? '');
    $numero = trim($_POST['numero'] ?? '');
    $bairro = trim($_POST['bairro'] ?? '');

    if ($nome == '' || $email == '') {
        die("Nome e e-mail são obrigatórios.");
    }

    if (mb_strlen($nome, 'UTF-8') > 60) {
    die("O nome deve ter no máximo 60 caracteres.");
    }

    if (mb_strlen($nome, 'UTF-8') > 60) {
    die("O nome deve ter no máximo 60 caracteres.");
    }

    // Verifica se o e-mail é válido
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("E-mail inválido.");
    }

    $sql = "UPDATE usuarios SET
                usunome = ?,
                usemail = ?,
                usucep = ?,
                usurua = ?,
                usunumero = ?,
                usubairro = ?
            WHERE usuid = ?";

    $stmt = mysqli_prepare($con, $sql);

    if (!$stmt) {
        die("Erro ao preparar atualização: " . mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssi",
        $nome,
        $email,
        $cep,
        $rua,
        $numero,
        $bairro,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {

        // Atualiza os dados da sessão
        $_SESSION['nome'] = $nome;

        mysqli_stmt_close($stmt);
        mysqli_close($con);

        header("Location: meuperfil.php");
        exit;

    } else {

        die("Erro ao atualizar usuário: " . mysqli_stmt_error($stmt));
    }
}


// ==========================================
// NENHUMA SESSÃO
// ==========================================

else {

    header("Location: login.php");
    exit;
}
?>