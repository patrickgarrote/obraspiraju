<?php

session_start();


// =====================================================
// VERIFICAR SE ESTÁ LOGADO
// =====================================================

// Administrador
if (isset($_SESSION['adminid'])) {

    // Administrador já está autenticado
    return;
}


// Usuário comum
if (!isset($_SESSION['id'])) {

    header("Location: login.php");
    exit;
}


// =====================================================
// CONEXÃO COM O BANCO
// =====================================================

$host = "localhost";
$user = "root";
$password = "";
$banco = "chamados_piraju";

$con = mysqli_connect(
    $host,
    $user,
    $password,
    $banco
);

if (!$con) {

    die("Erro na conexão com o banco de dados.");
}

mysqli_set_charset($con, "utf8mb4");


// =====================================================
// PEGAR ID DO USUÁRIO
// =====================================================

$usuid = (int) $_SESSION['id'];


// =====================================================
// BUSCAR USUÁRIO
// =====================================================

$sql = "
    SELECT
        usuid,
        usunome,
        usemail,
        usemailverificado
    FROM usuarios
    WHERE usuid = ?
";

$stmt = mysqli_prepare(
    $con,
    $sql
);

if (!$stmt) {

    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $usuid
);


mysqli_stmt_execute($stmt);


$resultado = mysqli_stmt_get_result($stmt);


$usuario = mysqli_fetch_assoc($resultado);


mysqli_stmt_close($stmt);


// =====================================================
// USUÁRIO NÃO EXISTE
// =====================================================

if (!$usuario) {

    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}


// =====================================================
// VERIFICAR E-MAIL
// =====================================================

if ((int)$usuario['usemailverificado'] !== 1) {

    // Remover sessão de usuário logado
    unset($_SESSION['id']);
    unset($_SESSION['nome']);
    unset($_SESSION['cpf']);
    unset($_SESSION['tipo']);


    // Guardar o usuário que precisa verificar o e-mail
    $_SESSION['verificacao_usuid'] =
        $usuario['usuid'];


    header(
        "Location: verificar_email.php"
    );

    exit;
}


// =====================================================
// ATUALIZAR DADOS DA SESSÃO
// =====================================================

$_SESSION['id'] =
    $usuario['usuid'];

$_SESSION['nome'] =
    $usuario['usunome'];

$_SESSION['cpf'] =
    $_SESSION['cpf'] ?? '';


// =====================================================
// FIM
// =====================================================

?>