<?php

session_start();

// =====================================================
// CONEXÃO COM O BANCO DE DADOS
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
    die("Erro na conexão: " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8mb4");


// =====================================================
// PHPMailer
// =====================================================

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


// =====================================================
// CONFIGURAÇÃO DO GMAIL
// =====================================================

$emailRemetente = 'chamadosobraspiraju@gmail.com';

// COLOQUE AQUI A NOVA SENHA DE APP DO GMAIL
// SEM ESPAÇOS
$senhaApp = 'aycnihslzdsmaiyl';

$nomeRemetente = 'Prefeitura de Piraju';


// =====================================================
// FUNÇÃO PARA ENVIAR CÓDIGO DE VERIFICAÇÃO
// =====================================================

function enviarCodigoVerificacao($emailDestino, $nome, $codigo)
{
    global $emailRemetente, $senhaApp, $nomeRemetente;

    $mail = new PHPMailer(true);

    try {

        // ---------------------------------------------
        // CONFIGURAÇÃO SMTP
        // ---------------------------------------------

        $mail->isSMTP();

        $mail->Host = 'smtp.gmail.com';

        $mail->SMTPAuth = true;

        $mail->Username = $emailRemetente;

        $mail->Password = $senhaApp;

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = 587;

        // ---------------------------------------------
        // CONFIGURAÇÃO DO E-MAIL
        // ---------------------------------------------

        $mail->CharSet = 'UTF-8';

        $mail->Encoding = 'base64';

        // ---------------------------------------------
        // REMETENTE
        // ---------------------------------------------

        $mail->setFrom(
            $emailRemetente,
            $nomeRemetente
        );

        // ---------------------------------------------
        // DESTINATÁRIO
        // ---------------------------------------------

        $mail->addAddress(
            $emailDestino,
            $nome
        );

        // ---------------------------------------------
        // E-MAIL HTML
        // ---------------------------------------------

        $mail->isHTML(true);

        $mail->Subject =
            'Código de verificação - Prefeitura de Piraju';

        $nomeSeguro = htmlspecialchars(
            $nome,
            ENT_QUOTES,
            'UTF-8'
        );

        $codigoSeguro = htmlspecialchars(
            $codigo,
            ENT_QUOTES,
            'UTF-8'
        );

        $mail->Body = '

        <!DOCTYPE html>

        <html lang="pt-BR">

        <head>

            <meta charset="UTF-8">

            <title>
                Verificação de e-mail
            </title>

        </head>

        <body style="
            margin:0;
            padding:20px;
            background:#f5f7fa;
            font-family:Arial,sans-serif;
        ">

            <div style="
                max-width:600px;
                margin:30px auto;
                background:#ffffff;
                padding:30px;
                border:1px solid #ddd;
                border-radius:12px;
            ">

                <h2 style="
                    color:#087ff0;
                    margin-top:0;
                ">
                    Verificação de e-mail
                </h2>

                <p>
                    Olá,
                    <strong>' . $nomeSeguro . '</strong>!
                </p>

                <p>
                    Recebemos uma solicitação de cadastro
                    no Sistema de Chamados de Obras da
                    Prefeitura de Piraju.
                </p>

                <p>
                    Para confirmar seu endereço de e-mail,
                    utilize o código abaixo:
                </p>

                <div style="
                    text-align:center;
                    margin:30px 0;
                ">

                    <span style="
                        display:inline-block;
                        background:#f1f5f9;
                        padding:18px 30px;
                        border-radius:10px;
                        font-size:32px;
                        font-weight:bold;
                        letter-spacing:8px;
                        color:#087ff0;
                    ">
                        ' . $codigoSeguro . '
                    </span>

                </div>

                <p>
                    Este código é válido por
                    <strong>10 minutos</strong>.
                </p>

                <p>
                    Se você não realizou este cadastro,
                    ignore este e-mail.
                </p>

                <hr>

                <p style="
                    font-size:13px;
                    color:#777;
                ">
                    Prefeitura de Piraju - SP
                </p>

            </div>

        </body>

        </html>

        ';


        // ---------------------------------------------
        // VERSÃO TEXTO
        // ---------------------------------------------

        $mail->AltBody =
            "Olá, $nome!\n\n" .
            "Seu código de verificação é: $codigo\n\n" .
            "Este código é válido por 10 minutos.\n\n" .
            "Prefeitura de Piraju - SP";


        // ---------------------------------------------
        // ENVIAR
        // ---------------------------------------------

        $mail->send();

        return true;


    } catch (Exception $e) {

        // ---------------------------------------------
        // SALVAR ERRO REAL DO PHPMailer
        // ---------------------------------------------

        $erro =
            date('Y-m-d H:i:s') .
            " | " .
            $mail->ErrorInfo .
            PHP_EOL;

        file_put_contents(
            __DIR__ . '/erro_email.log',
            $erro,
            FILE_APPEND
        );

        return false;
    }
}

// =====================================================
// ENVIAR E-MAIL DE RECUPERAÇÃO DE SENHA
// =====================================================

function enviarEmailRecuperacao($emailDestino, $nome, $link)
{
    global $emailRemetente, $senhaApp, $nomeRemetente;

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $emailRemetente;
        $mail->Password = $senhaApp;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        $mail->setFrom($emailRemetente, $nomeRemetente);
        $mail->addAddress($emailDestino, $nome);

        $nomeSeguro = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
        $linkSeguro = htmlspecialchars($link, ENT_QUOTES, 'UTF-8');

        $mail->isHTML(true);
        $mail->Subject = 'Recuperação de senha - Prefeitura de Piraju';

        $mail->Body = '
            <div style="max-width:600px;margin:30px auto;padding:30px;
                        font-family:Arial,sans-serif;background:#ffffff;
                        border:1px solid #ddd;border-radius:12px;">
                <h2 style="color:#1f3b79;">Recuperação de senha</h2>

                <p>Olá, <strong>' . $nomeSeguro . '</strong>!</p>

                <p>Recebemos uma solicitação para redefinir a senha
                da sua conta no Sistema de Chamados de Obras.</p>

                <p>Para cadastrar uma nova senha, clique no botão abaixo:</p>

                <p style="text-align:center;margin:30px 0;">
                    <a href="' . $linkSeguro . '"
                       style="background:#1f3b79;color:white;
                              padding:14px 25px;text-decoration:none;
                              border-radius:8px;display:inline-block;">
                        Redefinir minha senha
                    </a>
                </p>

                <p>Este link é válido por <strong>30 minutos</strong>
                e poderá ser utilizado apenas uma vez.</p>

                <p>Se você não solicitou a recuperação, ignore este e-mail.</p>

                <hr>
                <p style="font-size:13px;color:#777;">
                    Prefeitura de Piraju - SP
                </p>
            </div>
        ';

        $mail->AltBody =
            "Olá, $nome!\n\n" .
            "Acesse o link para redefinir sua senha:\n$link\n\n" .
            "Este link é válido por 30 minutos.";

        $mail->send();

        return true;

    } catch (Exception $e) {
        error_log(
            date('Y-m-d H:i:s') . ' | Recuperação de senha: ' .
            $mail->ErrorInfo . PHP_EOL,
            3,
            __DIR__ . '/erro_email.log'
        );

        return false;
    }
}

// =====================================================
// REENVIAR CÓDIGO DE VERIFICAÇÃO
// =====================================================

if (isset($_POST['reenviar_codigo'])) {

    // =============================================
    // VERIFICAR SE EXISTE USUÁRIO EM VERIFICAÇÃO
    // =============================================

    if (!isset($_SESSION['verificacao_usuid'])) {

        header("Location: login.php");
        exit;
    }

    $usuid = (int) $_SESSION['verificacao_usuid'];


    // =============================================
    // BUSCAR USUÁRIO
    // =============================================

    $sql = "
        SELECT
            usunome,
            usemail,
            usemailverificado,
            usemailcodigoexpira
        FROM usuarios
        WHERE usuid = ?
    ";

    $stmt = mysqli_prepare(
        $con,
        $sql
    );

    if (!$stmt) {

        header(
            "Location: verificar_email.php?erro=envio"
        );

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


    // =============================================
    // USUÁRIO NÃO ENCONTRADO
    // =============================================

    if (!$usuario) {

        unset($_SESSION['verificacao_usuid']);

        header("Location: login.php");

        exit;
    }


    // =============================================
    // JÁ VERIFICADO
    // =============================================

    if ((int)$usuario['usemailverificado'] === 1) {

        unset($_SESSION['verificacao_usuid']);

        header(
            "Location: login.php?emailverificado=1"
        );

        exit;
    }


    // =============================================
    // VERIFICAR SE OS 10 MINUTOS JÁ PASSARAM
    // =============================================

    $agora = new DateTime();

    $expira = new DateTime(
        $usuario['usemailcodigoexpira']
    );


    // Se ainda estiver dentro dos 10 minutos
    if ($agora < $expira) {

        header(
            "Location: verificar_email.php?erro=aguarde"
        );

        exit;
    }


    // =============================================
    // GERAR NOVO CÓDIGO
    // =============================================

    $novoCodigo = str_pad(
        random_int(0, 999999),
        6,
        '0',
        STR_PAD_LEFT
    );


    // Novo código válido por mais 10 minutos
    $novaExpiracao = date(
        'Y-m-d H:i:s',
        strtotime('+10 minutes')
    );


    // =============================================
    // ATUALIZAR CÓDIGO NO BANCO
    // =============================================

    $sqlUpdate = "
        UPDATE usuarios
        SET
            usemailcodigo = ?,
            usemailcodigoexpira = ?
        WHERE usuid = ?
    ";

    $stmtUpdate = mysqli_prepare(
        $con,
        $sqlUpdate
    );

    if (!$stmtUpdate) {

        header(
            "Location: verificar_email.php?erro=envio"
        );

        exit;
    }

    mysqli_stmt_bind_param(
        $stmtUpdate,
        "ssi",
        $novoCodigo,
        $novaExpiracao,
        $usuid
    );


    if (!mysqli_stmt_execute($stmtUpdate)) {

        mysqli_stmt_close($stmtUpdate);

        header(
            "Location: verificar_email.php?erro=envio"
        );

        exit;
    }

    mysqli_stmt_close($stmtUpdate);


    // =============================================
    // ENVIAR NOVO CÓDIGO POR E-MAIL
    // =============================================

    $emailEnviado = enviarCodigoVerificacao(
        $usuario['usemail'],
        $usuario['usunome'],
        $novoCodigo
    );


    // =============================================
    // SE O E-MAIL NÃO FOR ENVIADO
    // =============================================

    if (!$emailEnviado) {

        header(
            "Location: verificar_email.php?erro=envio"
        );

        exit;
    }


    // =============================================
    // SUCESSO
    // =============================================

    header(
        "Location: verificar_email.php?reenviado=1"
    );

    exit;
}


// =====================================================
// CADASTRO DE USUÁRIO
// =====================================================

if (isset($_POST['cadastrar'])) {

    // ---------------------------------------------
    // PEGAR DADOS DO FORMULÁRIO
    // ---------------------------------------------

    $nome = trim($_POST['nome']);

    $cpf = preg_replace(
        '/\D/',
        '',
        $_POST['cpf']
    );

    

    $nascimento = $_POST['nascimento'] ?? '';


    // =============================================
    // VALIDAR DATA DE NASCIMENTO
    // =============================================

    $erroNascimento = "";

    if (empty($nascimento)) {

        $erroNascimento = "A data de nascimento é obrigatória.";

    } else {

        $dataNascimento = DateTime::createFromFormat(
            'Y-m-d',
            $nascimento
        );

        // Verificar se a data é válida
        if (
            !$dataNascimento ||
            $dataNascimento->format('Y-m-d') !== $nascimento
        ) {

            $erroNascimento = "Digite uma data de nascimento válida.";

        } else {

            $hoje = new DateTime();

            // Verificar se a data é futura
            if ($dataNascimento > $hoje) {

                $erroNascimento =
                    "Digite uma data de nascimento válida.";

            } else {

                // Calcular idade
                $idade = $hoje->diff($dataNascimento)->y;

                // Idade mínima de 6 anos
                if ($idade < 6) {

                    $erroNascimento =
                        "Você precisa ter no mínimo 6 anos para se cadastrar.";
                }
            }
        }
    }

    // Se houver erro, voltar para o formulário
    if (!empty($erroNascimento)) {

        $_SESSION['erro_nascimento'] = $erroNascimento;

        // Guarda os dados preenchidos para não perder o formulário
        $_SESSION['dados_cadastro'] = $_POST;

        header("Location: cadastrar.php");
        exit;
    }

    $cep = trim($_POST['cep']);

    $cidade = trim($_POST['cidade']);

    $rua = trim($_POST['rua']);

    $numero = trim($_POST['numero-casa']);

    $bairro = trim($_POST['bairro']);

    $email = trim($_POST['email']);

    $senha = $_POST['senha'];

    $confirmasenha = $_POST['confirma-senha'];

    if (!preg_match('/[A-Z]/', $senha)) {

    $_SESSION['erro_senha'] = "A senha deve conter pelo menos uma letra maiúscula e um caracter especial.";

    $_SESSION['dados_cadastro'] = $_POST;

    header("Location: cadastrar.php");
    exit;

    }

    if (!preg_match('/[^a-zA-Z0-9\s]/', $senha)) {

        $_SESSION['erro_senha'] = "A senha deve conter pelo menos um caractere especial.";

        $_SESSION['dados_cadastro'] = $_POST;

        header("Location: cadastrar.php");
        exit;

    }
    // =============================================
    // VALIDAR SENHAS
    // =============================================

    if ($senha !== $confirmasenha) {

        $_SESSION['erro_senha'] = "As senhas não correspondem.";
        $_SESSION['dados_cadastro'] = $_POST;

        header("Location: cadastrar.php");
        exit;
    }


    // =============================================
    // VALIDAR E-MAIL
    // =============================================

    if (empty($email)) {

        $_SESSION['erro_email'] = "O e-mail é obrigatório.";
        $_SESSION['dados_cadastro'] = $_POST;

        header("Location: cadastrar.php");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $_SESSION['erro_email'] = "Digite um e-mail válido.";
        $_SESSION['dados_cadastro'] = $_POST;

        header("Location: cadastrar.php");
        exit;
    }


    // =============================================
    // VALIDAR CPF
    // =============================================

    if (empty($cpf)) {

        $_SESSION['erro_cpf'] = "O CPF é obrigatório.";
        $_SESSION['dados_cadastro'] = $_POST;

        header("Location: cadastrar.php");
        exit;
    }


    // =============================================
    // VERIFICAR SE CPF JÁ EXISTE
    // =============================================

    $sqlCpf = "SELECT usuid FROM usuarios WHERE usucpf = ?";

    $stmtCpf = mysqli_prepare($con, $sqlCpf);

    if (!$stmtCpf) {

        die(
            "Erro ao verificar CPF: " .
            mysqli_error($con)
        );
    }

    mysqli_stmt_bind_param(
        $stmtCpf,
        "s",
        $cpf
    );

    mysqli_stmt_execute($stmtCpf);

    $resultadoCpf = mysqli_stmt_get_result($stmtCpf);

    if (
        $resultadoCpf &&
        mysqli_num_rows($resultadoCpf) > 0
    ) {

        mysqli_stmt_close($stmtCpf);

        $_SESSION['erro_cpf'] = "Este CPF já está cadastrado.";
        $_SESSION['dados_cadastro'] = $_POST;

        header("Location: cadastrar.php");
        exit;
    }

    mysqli_stmt_close($stmtCpf);


    // =============================================
    // VERIFICAR SE E-MAIL JÁ EXISTE
    // =============================================

    $sqlEmail = "SELECT usuid FROM usuarios WHERE usemail = ?";

    $stmtEmail = mysqli_prepare($con, $sqlEmail);

    if (!$stmtEmail) {

        die(
            "Erro ao verificar e-mail: " .
            mysqli_error($con)
        );
    }

    mysqli_stmt_bind_param(
        $stmtEmail,
        "s",
        $email
    );

    mysqli_stmt_execute($stmtEmail);

    $resultadoEmail = mysqli_stmt_get_result($stmtEmail);

    if (
        $resultadoEmail &&
        mysqli_num_rows($resultadoEmail) > 0
    ) {

        mysqli_stmt_close($stmtEmail);

        $_SESSION['erro_email'] = "Este e-mail já está cadastrado.";
        $_SESSION['dados_cadastro'] = $_POST;

        header("Location: cadastrar.php");
        exit;
    }

    mysqli_stmt_close($stmtEmail);

    // ---------------------------------------------
    // VERIFICAR SENHAS
    // ---------------------------------------------

    if ($senha !== $confirmasenha) {

        die("As senhas não correspondem.");
    }


    // ---------------------------------------------
    // VERIFICAR FORMATO DO E-MAIL
    // ---------------------------------------------

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        die("Digite um e-mail válido.");
    }


    // ---------------------------------------------
    // VERIFICAR SE CPF JÁ EXISTE
    // ---------------------------------------------

    $sqlCpf =
        "SELECT usuid FROM usuarios WHERE usucpf = ?";

    $stmtCpf = mysqli_prepare(
        $con,
        $sqlCpf
    );

    if (!$stmtCpf) {

        die(
            "Erro ao verificar CPF: " .
            mysqli_error($con)
        );
    }

    mysqli_stmt_bind_param(
        $stmtCpf,
        "s",
        $cpf
    );

    mysqli_stmt_execute($stmtCpf);

    $resultadoCpf =
        mysqli_stmt_get_result($stmtCpf);

    if (
        $resultadoCpf &&
        mysqli_num_rows($resultadoCpf) > 0
    ) {

        mysqli_stmt_close($stmtCpf);

        die("Este CPF já está cadastrado.");
    }

    mysqli_stmt_close($stmtCpf);


    // ---------------------------------------------
    // VERIFICAR SE E-MAIL JÁ EXISTE
    // ---------------------------------------------

    $sqlEmail =
        "SELECT usuid FROM usuarios WHERE usemail = ?";

    $stmtEmail = mysqli_prepare(
        $con,
        $sqlEmail
    );

    if (!$stmtEmail) {

        die(
            "Erro ao verificar e-mail: " .
            mysqli_error($con)
        );
    }

    mysqli_stmt_bind_param(
        $stmtEmail,
        "s",
        $email
    );

    mysqli_stmt_execute($stmtEmail);

    $resultadoEmail =
        mysqli_stmt_get_result($stmtEmail);

    if (
        $resultadoEmail &&
        mysqli_num_rows($resultadoEmail) > 0
    ) {

        mysqli_stmt_close($stmtEmail);

        die("Este e-mail já está cadastrado.");
    }

    mysqli_stmt_close($stmtEmail);


    // ---------------------------------------------
    // CRIAR HASH DA SENHA
    // ---------------------------------------------

    $senhaHash = password_hash(
        $senha,
        PASSWORD_DEFAULT
    );


    // ---------------------------------------------
    // GERAR CÓDIGO DE VERIFICAÇÃO
    // ---------------------------------------------

    $codigo = str_pad(
        random_int(0, 999999),
        6,
        '0',
        STR_PAD_LEFT
    );


    // Código válido por 10 minutos
    $expira = date(
        'Y-m-d H:i:s',
        strtotime('+10 minutes')
    );


    // ---------------------------------------------
    // TIPO DO USUÁRIO
    // ---------------------------------------------

    $tipoUsuario = "Usuário";


    // ---------------------------------------------
    // CADASTRAR USUÁRIO
    // ---------------------------------------------

    $sql = "
        INSERT INTO usuarios
        (
            usunome,
            usucpf,
            usudatanasc,
            usucep,
            usucidade,
            usurua,
            usunumero,
            usubairro,
            usemail,
            ususenha,
            usutipo,
            usudatacadastro,
            usemailverificado,
            usemailcodigo,
            usemailcodigoexpira
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            NOW(),
            0,
            ?,
            ?
        )
    ";

    $stmt = mysqli_prepare(
        $con,
        $sql
    );

    if (!$stmt) {

        die(
            "Erro ao preparar cadastro: " .
            mysqli_error($con)
        );
    }


    // ---------------------------------------------
    // CORREÇÃO:
    // 13 VARIÁVEIS = 13 "s"
    // ---------------------------------------------

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssssssss",
        $nome,
        $cpf,
        $nascimento,
        $cep,
        $cidade,
        $rua,
        $numero,
        $bairro,
        $email,
        $senhaHash,
        $tipoUsuario,
        $codigo,
        $expira
    );


    // ---------------------------------------------
    // EXECUTAR CADASTRO
    // ---------------------------------------------

    if (!mysqli_stmt_execute($stmt)) {

        die(
            "Erro ao cadastrar: " .
            mysqli_stmt_error($stmt)
        );
    }


    // ID DO USUÁRIO CRIADO
    $usuid = mysqli_insert_id($con);

    mysqli_stmt_close($stmt);


    // ---------------------------------------------
    // ENVIAR CÓDIGO PARA O E-MAIL
    // ---------------------------------------------

    if (
        !enviarCodigoVerificacao(
            $email,
            $nome,
            $codigo
        )
    ) {

        // -----------------------------------------
        // EXCLUIR USUÁRIO SE O E-MAIL FALHAR
        // -----------------------------------------

        $sqlExcluir =
            "DELETE FROM usuarios WHERE usuid = ?";

        $stmtExcluir =
            mysqli_prepare(
                $con,
                $sqlExcluir
            );

        if ($stmtExcluir) {

            mysqli_stmt_bind_param(
                $stmtExcluir,
                "i",
                $usuid
            );

            mysqli_stmt_execute(
                $stmtExcluir
            );

            mysqli_stmt_close(
                $stmtExcluir
            );
        }


        // -----------------------------------------
        // MENSAGEM PARA O USUÁRIO
        // -----------------------------------------

        die(
            "Não foi possível enviar o código de verificação. " .
            "Verifique o e-mail informado e tente novamente."
        );
    }


    // ---------------------------------------------
    // GUARDAR ID PARA VERIFICAÇÃO
    // ---------------------------------------------

    $_SESSION['verificacao_usuid'] = $usuid;


    // ---------------------------------------------
    // IR PARA A PÁGINA DE VERIFICAÇÃO
    // ---------------------------------------------

    header(
        "Location: verificar_email.php"
    );

    exit;
}


// =====================================================
// LOGIN
// =====================================================

if (isset($_POST['entrar'])) {

    // ---------------------------------------------
    // PEGAR DADOS
    // ---------------------------------------------

    $documento = preg_replace(
        '/\D/',
        '',
        $_POST['cpf']
    );

    $senha = $_POST['senha'];



    // =================================================
    // 1. PROCURAR ADMINISTRADOR PELO CPF
    // =================================================

    $sqlAdmin =
        "SELECT * FROM admins WHERE admincpf = ?";

    $stmtAdmin = mysqli_prepare(
        $con,
        $sqlAdmin
    );

    if (!$stmtAdmin) {

        die(
            "Erro na consulta do administrador: " .
            mysqli_error($con)
        );
    }

    mysqli_stmt_bind_param(
        $stmtAdmin,
        "s",
        $documento
    );

    mysqli_stmt_execute($stmtAdmin);

    $resultadoAdmin =
        mysqli_stmt_get_result($stmtAdmin);

    $admin = null;

    $adminSenhaCorreta = false;


    if (
        $resultadoAdmin &&
        mysqli_num_rows($resultadoAdmin) > 0
    ) {

        $adminEncontrado =
            mysqli_fetch_assoc(
                $resultadoAdmin
            );

        if (
            $adminEncontrado['adminstatus']
            === 'Ativo'
        ) {

            if (
                password_verify(
                    $senha,
                    $adminEncontrado['adminsenha']
                )
            ) {

                $admin = $adminEncontrado;

                $adminSenhaCorreta = true;
            }
        }
    }


    // =================================================
    // 2. PROCURAR USUÁRIO PELO CPF
    // =================================================

    $sqlUsuario =
        "SELECT * FROM usuarios WHERE usucpf = ?";

    $stmtUsuario = mysqli_prepare(
        $con,
        $sqlUsuario
    );

    if (!$stmtUsuario) {

        die(
            "Erro na consulta do usuário: " .
            mysqli_error($con)
        );
    }

    mysqli_stmt_bind_param(
        $stmtUsuario,
        "s",
        $documento
    );

    mysqli_stmt_execute($stmtUsuario);

    $resultadoUsuario =
        mysqli_stmt_get_result($stmtUsuario);

    $usuario = null;

    $usuarioSenhaCorreta = false;


    if (
        $resultadoUsuario &&
        mysqli_num_rows($resultadoUsuario) > 0
    ) {

        $usuarioEncontrado =
            mysqli_fetch_assoc(
                $resultadoUsuario
            );

        if (
            password_verify(
                $senha,
                $usuarioEncontrado['ususenha']
            )
        ) {

            $usuario = $usuarioEncontrado;

            $usuarioSenhaCorreta = true;
        }
    }


        // =================================================
        // 3. ADMIN E USUÁRIO POSSUEM O MESMO CPF
        // =================================================

        if (
            $admin !== null &&
            $usuario !== null
        ) {

        $_SESSION['perfil_admin'] = [

            'adminid' =>
                $admin['adminid'],

            'adminnome' =>
                $admin['adminnome'],

            'adminemail' =>
                $admin['adminemail'],

            'admintipo' =>
                $admin['admintipo']
        ];


        $_SESSION['perfil_usuario'] = [

            'usuid' =>
                $usuario['usuid'],

            'usunome' =>
                $usuario['usunome'],

            'usucpf' =>
                $usuario['usucpf'],

            'usutipo' =>
                $usuario['usutipo']
        ];


        header(
            "Location: escolher_perfil.php"
        );

        exit;
    }


    // =================================================
    // 4. LOGIN DO ADMINISTRADOR
    // =================================================

    if ($adminSenhaCorreta) {

        unset($_SESSION['id']);

        unset($_SESSION['nome']);

        unset($_SESSION['cpf']);


        $_SESSION['adminid'] =
            $admin['adminid'];

        $_SESSION['adminnome'] =
            $admin['adminnome'];

        $_SESSION['adminemail'] =
            $admin['adminemail'];

        $_SESSION['admintipo'] =
            $admin['admintipo'];

        $_SESSION['tipo'] =
            $admin['admintipo'];


        header(
            "Location: dashboard.php"
        );

        exit;
    }


    // =================================================
    // 5. LOGIN DO USUÁRIO
    // =================================================

    if ($usuarioSenhaCorreta) {

        // ---------------------------------------------
        // VERIFICAR E-MAIL
        // ---------------------------------------------

        if (
            (int)$usuario['usemailverificado']
            !== 1
        ) {

            $_SESSION['verificacao_usuid'] =
                $usuario['usuid'];


            header(
                "Location: verificar_email.php"
            );

            exit;
        }


        // ---------------------------------------------
        // LIMPAR SESSÃO DE ADMIN
        // ---------------------------------------------

        unset($_SESSION['adminid']);

        unset($_SESSION['adminnome']);

        unset($_SESSION['adminemail']);

        unset($_SESSION['admintipo']);


        // ---------------------------------------------
        // CRIAR SESSÃO DO USUÁRIO
        // ---------------------------------------------

        $_SESSION['id'] =
            $usuario['usuid'];

        $_SESSION['nome'] =
            $usuario['usunome'];

        $_SESSION['cpf'] =
            $usuario['usucpf'];

        $_SESSION['tipo'] =
            $usuario['usutipo'];


        header(
            "Location: inicio.php"
        );

        exit;
    }


    // =================================================
    // 6. VERIFICAR SE CPF EXISTE
    // =================================================

    $cpfExiste = false;


    if (
        $resultadoAdmin &&
        mysqli_num_rows($resultadoAdmin) > 0
    ) {

        $cpfExiste = true;
    }


    if (
        $resultadoUsuario &&
        mysqli_num_rows($resultadoUsuario) > 0
    ) {

        $cpfExiste = true;
    }


    // =================================================
    // 7. MENSAGEM DE ERRO
    // =================================================

        if ($cpfExiste) {

            header("Location: login.php?erro_senha=" . urlencode("Senha incorreta!"));
            exit;

        } else {

            header("Location: login.php?erro_cpf=" . urlencode("CPF não encontrado!"));
            exit;
        }
    }



// =====================================================
// CADASTRO DE RECLAMAÇÃO
// =====================================================

if (isset($_POST['enviar_reclamacao'])) {

    // ---------------------------------------------
    // VERIFICAR LOGIN
    // ---------------------------------------------

    if (!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit;
    }

    // ---------------------------------------------
    // FUNÇÃO PARA ARMAZENAR ERROS
    // ---------------------------------------------

    $erros = [];

    // ---------------------------------------------
    // RECEBER E TRATAR OS DADOS
    // ---------------------------------------------

    $tipo = trim($_POST['tipo_problema'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $rua = trim($_POST['rua'] ?? '');
    $numero = trim($_POST['numero'] ?? '');
    $bairro = trim($_POST['bairro'] ?? '');
    $referencia = trim($_POST['referencia'] ?? '');

    $usuid = (int) $_SESSION['id'];

    // ---------------------------------------------
    // VALIDAR TIPO DE PROBLEMA
    // ---------------------------------------------

    $tiposPermitidos = [
        'buraco',
        'obra_parada',
        'iluminacao',
        'sinalizacao',
        'calcada',
        'outro'
    ];

    if (empty($tipo)) {

        $erros['tipo'] = "Selecione o tipo de problema.";

    } elseif (!in_array($tipo, $tiposPermitidos, true)) {

        $erros['tipo'] = "Selecione um tipo de problema válido.";
    }

    // ---------------------------------------------
    // VALIDAR DESCRIÇÃO
    // ---------------------------------------------

    if ($descricao === '') {

        $erros['descricao'] = "A descrição do problema é obrigatória.";

    } elseif (mb_strlen($descricao, 'UTF-8') < 5) {

        $erros['descricao'] = "Descreva o problema com pelo menos 5 caracteres.";
    }

    // ---------------------------------------------
    // VALIDAR RUA
    // ---------------------------------------------

    if ($rua === '') {

        $erros['rua'] = "O nome da rua é obrigatório.";

    } elseif (!preg_match("/^[\p{L}\p{N}\s.,ºª°'\/-]+$/u", $rua)) {

        $erros['rua'] = "A rua contém caracteres inválidos.";
    }

    // ---------------------------------------------
    // VALIDAR NÚMERO
    // ---------------------------------------------

    if ($numero === '') {

        $erros['numero'] = "O número é obrigatório.";

    } elseif (!preg_match('/^[0-9]+$/', $numero)) {

        $erros['numero'] = "Digite somente números.";
    }

    // ---------------------------------------------
    // VALIDAR BAIRRO
    // ---------------------------------------------

    if ($bairro === '') {

        $erros['bairro'] = "O bairro é obrigatório.";

    } elseif (!preg_match("/^[\p{L}\s'-]+$/u", $bairro)) {

        $erros['bairro'] = "O bairro deve conter somente letras.";
    }

    // ---------------------------------------------
    // PONTO DE REFERÊNCIA (OPCIONAL)
    // ---------------------------------------------

    // Não exige preenchimento e não restringe os caracteres.

    // ---------------------------------------------
    // VALIDAR IMAGEM
    // ---------------------------------------------

    $foto = '';

    $imagemValida = false;
    $caminhoImagem = '';

    if (!isset($_FILES['imagem'])) {

        $erros['imagem'] = "A imagem é obrigatória.";

    } elseif ($_FILES['imagem']['error'] === UPLOAD_ERR_NO_FILE) {

        $erros['imagem'] = "Envie uma imagem do problema.";

    } elseif ($_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {

        $erros['imagem'] = "Não foi possível enviar a imagem.";

    } else {

        $arquivo = $_FILES['imagem'];

        // Limite de 5 MB
        $tamanhoMaximo = 5 * 1024 * 1024;

        if ($arquivo['size'] > $tamanhoMaximo) {

            $erros['imagem'] = "A imagem deve ter no máximo 5 MB.";

        } elseif (!is_uploaded_file($arquivo['tmp_name'])) {

            $erros['imagem'] = "Arquivo enviado inválido.";

        } else {

            // Verificar o tipo real do arquivo
            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($arquivo['tmp_name']);

            $formatosPermitidos = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($formatosPermitidos[$mime])) {

                $erros['imagem'] = "Envie uma imagem JPG, PNG ou WEBP.";

            } elseif (@getimagesize($arquivo['tmp_name']) === false) {

                $erros['imagem'] = "O arquivo enviado não é uma imagem válida.";

            } else {

                $imagemValida = true;
            }
        }
    }

    // ---------------------------------------------
    // SE EXISTIREM ERROS, RETORNAR AO FORMULÁRIO
    // ---------------------------------------------

    if (!empty($erros)) {

        $_SESSION['erros_reclamacao'] = $erros;

        header("Location: reclamacoes.php");
        exit;
    }

    // ---------------------------------------------
    // SALVAR IMAGEM
    // ---------------------------------------------

    if ($imagemValida) {

        $pasta = "uploads/reclamacoes/";

        if (!is_dir($pasta)) {

            if (!mkdir($pasta, 0755, true)) {

                $_SESSION['erros_reclamacao'] = [
                    'geral' => "Não foi possível preparar o armazenamento da imagem."
                ];

                header("Location: reclamacoes.php");
                exit;
            }
        }

        $extensao = $formatosPermitidos[$mime];

        $novoNome = bin2hex(random_bytes(16)) . '.' . $extensao;

        $caminhoImagem = $pasta . $novoNome;

        if (!move_uploaded_file($arquivo['tmp_name'], $caminhoImagem)) {

            $_SESSION['erros_reclamacao'] = [
                'imagem' => "Não foi possível salvar a imagem. Tente novamente."
            ];

            header("Location: reclamacoes.php");
            exit;
        }

        $foto = $caminhoImagem;
    }

    // ---------------------------------------------
    // DADOS AUTOMÁTICOS
    // ---------------------------------------------

    $status = "Pendente";

    $dataCriacao = date("Y-m-d");

    $dataAtualizacao = date("Y-m-d");

    // ---------------------------------------------
    // INSERIR RECLAMAÇÃO NO BANCO
    // ---------------------------------------------

    $sql = "
        INSERT INTO reclamacoes
        (
            rectipoproblema,
            recdescricaoproblema,
            recrua,
            recnumero,
            recbairro,
            recpontoreferencia,
            recstatusreclamacao,
            recdatacriacao,
            recdataatualizacao,
            recfoto,
            usuid
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ";

    $stmt = mysqli_prepare($con, $sql);

    if (!$stmt) {

        if ($foto !== '' && file_exists($foto)) {
            unlink($foto);
        }

        error_log("Erro ao preparar reclamação: " . mysqli_error($con));

        $_SESSION['erros_reclamacao'] = [
            'geral' => "Não foi possível registrar sua reclamação. Tente novamente."
        ];

        header("Location: reclamacoes.php");
        exit;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssssssi",
        $tipo,
        $descricao,
        $rua,
        $numero,
        $bairro,
        $referencia,
        $status,
        $dataCriacao,
        $dataAtualizacao,
        $foto,
        $usuid
    );

    // ---------------------------------------------
    // EXECUTAR INSERÇÃO
    // ---------------------------------------------

    if (mysqli_stmt_execute($stmt)) {

        $idReclamacao = mysqli_insert_id($con);

        mysqli_stmt_close($stmt);

        header(
            "Location: reclamacoes.php?sucesso=1&id=" . $idReclamacao
        );

        exit;

    } else {

        error_log("Erro ao inserir reclamação: " . mysqli_stmt_error($stmt));

        mysqli_stmt_close($stmt);

        // Excluir imagem caso o cadastro falhe
        if ($foto !== '' && file_exists($foto)) {
            unlink($foto);
        }

        $_SESSION['erros_reclamacao'] = [
            'geral' => "Não foi possível registrar sua reclamação. Tente novamente."
        ];

        header("Location: reclamacoes.php");
        exit;
    }
}



// =====================================================
// CADASTRO DE SUGESTÃO
// =====================================================

if (isset($_POST['enviar_sugestao'])) {

    if (!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit;
    }

    $erros = [];

    // ==========================================
    // RECEBER DADOS
    // ==========================================

    $tipo = trim($_POST['tipo_sugestao'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $rua = trim($_POST['rua'] ?? '');
    $numero = trim($_POST['numero'] ?? '');
    $bairro = trim($_POST['bairro'] ?? '');
    $referencia = trim($_POST['referencia'] ?? '');

    $usuid = (int) $_SESSION['id'];

    // ==========================================
    // VALIDAR TIPO
    // ==========================================

    $tiposPermitidos = [
        'Melhoria em Obras',
        'Infraestrutura',
        'Segurança',
        'Limpeza Urbana',
        'Mobilidade',
        'Outro'
    ];

    if ($tipo === '') {

        $erros['tipo'] = "Selecione o tipo de sugestão.";

    } elseif (!in_array($tipo, $tiposPermitidos, true)) {

        $erros['tipo'] = "Selecione um tipo de sugestão válido.";
    }

    // ==========================================
    // VALIDAR DESCRIÇÃO
    // ==========================================

    if ($descricao === '') {

        $erros['descricao'] = "A descrição é obrigatória.";

    } elseif (mb_strlen($descricao, 'UTF-8') < 5) {

        $erros['descricao'] = "Descreva sua sugestão com pelo menos 5 caracteres.";
    }

    // ==========================================
    // VALIDAR RUA
    // ==========================================

    if ($rua === '') {

        $erros['rua'] = "O nome da rua é obrigatório.";

    } elseif (!preg_match("/^[\p{L}\p{N}\s.,ºª°'\/-]+$/u", $rua)) {

        $erros['rua'] = "A rua contém caracteres inválidos.";
    }

    // ==========================================
    // VALIDAR NÚMERO
    // ==========================================

    if ($numero === '') {

        $erros['numero'] = "O número é obrigatório.";

    } elseif (!preg_match('/^[0-9]+$/', $numero)) {

        $erros['numero'] = "Digite somente números.";
    }

    // ==========================================
    // VALIDAR BAIRRO
    // ==========================================

    if ($bairro === '') {

        $erros['bairro'] = "O bairro é obrigatório.";

    } elseif (!preg_match("/^[\p{L}\s'-]+$/u", $bairro)) {

        $erros['bairro'] = "O bairro deve conter somente letras.";
    }

    // ==========================================
    // VERIFICAR ERROS
    // ==========================================

    if (!empty($erros)) {

        $_SESSION['erros_sugestao'] = $erros;
        $_SESSION['dados_sugestao'] = $_POST;

        header("Location: sugestoes.php");
        exit;
    }

    // ==========================================
    // CADASTRAR SUGESTÃO
    // ==========================================

    $status = "Pendente";

    $sql = "
        INSERT INTO sugestoes
        (
            sugtiposugestao,
            sugdescricao,
            sugrua,
            sugnumero,
            sugbairro,
            sugpontoreferencia,
            sugstatus,
            usuid
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ";

    $stmt = mysqli_prepare($con, $sql);

    if (!$stmt) {

        error_log("Erro ao preparar sugestão: " . mysqli_error($con));

        $_SESSION['erros_sugestao'] = [
            'geral' => "Não foi possível registrar sua sugestão. Tente novamente."
        ];

        $_SESSION['dados_sugestao'] = $_POST;

        header("Location: sugestoes.php");
        exit;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssi",
        $tipo,
        $descricao,
        $rua,
        $numero,
        $bairro,
        $referencia,
        $status,
        $usuid
    );

    if (mysqli_stmt_execute($stmt)) {

        $idSugestao = mysqli_insert_id($con);

        mysqli_stmt_close($stmt);

        header("Location: sugestoes.php?sucesso=1&id=" . $idSugestao);
        exit;

    } else {

        error_log("Erro ao inserir sugestão: " . mysqli_stmt_error($stmt));

        mysqli_stmt_close($stmt);

        $_SESSION['erros_sugestao'] = [
            'geral' => "Não foi possível registrar sua sugestão. Tente novamente."
        ];

        $_SESSION['dados_sugestao'] = $_POST;

        header("Location: sugestoes.php");
        exit;
    }
}

// =====================================================
// SOLICITAR RECUPERAÇÃO DE SENHA
// SOMENTE USUÁRIOS
// =====================================================

if (isset($_POST['solicitar_recuperacao'])) {

    $cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');

    // Mensagem genérica para não revelar se o CPF está cadastrado.
    $mensagem = 'Se os dados corresponderem a uma conta válida, '
              . 'você receberá um e-mail com as instruções.';

    if (strlen($cpf) === 11) {

        $sql = "
            SELECT usuid, usunome, usemail
            FROM usuarios
            WHERE usucpf = ?
            AND usemailverificado = 1
            LIMIT 1
        ";

        $stmt = mysqli_prepare($con, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $cpf);
            mysqli_stmt_execute($stmt);

            $resultado = mysqli_stmt_get_result($stmt);
            $usuario = mysqli_fetch_assoc($resultado);

            mysqli_stmt_close($stmt);

            if ($usuario) {

                $usuid = (int) $usuario['usuid'];

                // Invalidar solicitações anteriores.
                $stmtExcluir = mysqli_prepare(
                    $con,
                    "DELETE FROM recuperacao_senha WHERE usuid = ?"
                );

                if ($stmtExcluir) {
                    mysqli_stmt_bind_param($stmtExcluir, "i", $usuid);
                    mysqli_stmt_execute($stmtExcluir);
                    mysqli_stmt_close($stmtExcluir);
                }

                // Gerar token seguro.
                $token = bin2hex(random_bytes(32));
                $tokenHash = hash('sha256', $token);
                $expiracao = date('Y-m-d H:i:s', time() + 1800);

                $sqlToken = "
                    INSERT INTO recuperacao_senha
                    (usuid, token_hash, expira_em)
                    VALUES (?, ?, ?)
                ";

                $stmtToken = mysqli_prepare($con, $sqlToken);

                if ($stmtToken) {

                    mysqli_stmt_bind_param(
                        $stmtToken,
                        "iss",
                        $usuid,
                        $tokenHash,
                        $expiracao
                    );

                    $inseriu = mysqli_stmt_execute($stmtToken);
                    mysqli_stmt_close($stmtToken);

                    if ($inseriu) {

                        // Endereço local do projeto.
                        $link = "http://localhost/obraspiraju/"
                              . "redefinir_senha.php?token=" . $token;

                        $enviado = enviarEmailRecuperacao(
                            $usuario['usemail'],
                            $usuario['usunome'],
                            $link
                        );

                        // Se o envio falhar, invalidar o token.
                        if (!$enviado) {

                            $stmtExcluir = mysqli_prepare(
                                $con,
                                "DELETE FROM recuperacao_senha
                                 WHERE token_hash = ?"
                            );

                            if ($stmtExcluir) {
                                mysqli_stmt_bind_param(
                                    $stmtExcluir,
                                    "s",
                                    $tokenHash
                                );

                                mysqli_stmt_execute($stmtExcluir);
                                mysqli_stmt_close($stmtExcluir);
                            }
                        }
                    }
                }
            }
        }
    }

    header("Location: esqueci_senha.php?enviado=1");
    exit;
}


// =====================================================
// REDEFINIR SENHA
// SOMENTE USUÁRIOS
// =====================================================

if (isset($_POST['redefinir_senha'])) {

    $token = $_POST['token'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $confirmarSenha = $_POST['confirmar_senha'] ?? '';

    // Validar formato do token.
    if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
        header("Location: login.php?erro=token");
        exit;
    }

    if (strlen($senha) < 8) {
        header("Location: redefinir_senha.php?token="
            . urlencode($token) . "&erro=senha");
        exit;
    }

    if (!preg_match('/[A-Z]/', $senha)) {

    header("Location: redefinir_senha.php?token="
        . urlencode($token) . "&erro=maiuscula");
    exit;

    }

    if (!preg_match('/[^a-zA-Z0-9\s]/', $senha)) {

        header("Location: redefinir_senha.php?token="
            . urlencode($token) . "&erro=especial");
        exit;

    }

    if ($senha !== $confirmarSenha) {
        header("Location: redefinir_senha.php?token="
            . urlencode($token) . "&erro=confirmacao");
        exit;
    }

    $tokenHash = hash('sha256', $token);

    mysqli_begin_transaction($con);

    try {

        // Bloquear o token durante a operação.
        $sql = "
            SELECT id, usuid
            FROM recuperacao_senha
            WHERE token_hash = ?
            AND usado = 0
            AND expira_em > NOW()
            LIMIT 1
            FOR UPDATE
        ";

        $stmt = mysqli_prepare($con, $sql);

        if (!$stmt) {
            throw new Exception('Erro ao consultar token.');
        }

        mysqli_stmt_bind_param($stmt, "s", $tokenHash);
        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);
        $recuperacao = mysqli_fetch_assoc($resultado);

        mysqli_stmt_close($stmt);

        if (!$recuperacao) {
            throw new Exception('Token inválido ou expirado.');
        }

        $usuid = (int) $recuperacao['usuid'];
        $idRecuperacao = (int) $recuperacao['id'];

        // Gerar hash da nova senha.
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        // Atualizar somente a senha do usuário.
        $stmtSenha = mysqli_prepare(
            $con,
            "UPDATE usuarios SET ususenha = ? WHERE usuid = ?"
        );

        if (!$stmtSenha) {
            throw new Exception('Erro ao preparar atualização.');
        }

        mysqli_stmt_bind_param(
            $stmtSenha,
            "si",
            $senhaHash,
            $usuid
        );

        if (!mysqli_stmt_execute($stmtSenha)) {
            throw new Exception('Não foi possível atualizar a senha.');
        }

        mysqli_stmt_close($stmtSenha);

        // Marcar token como utilizado.
        $stmtToken = mysqli_prepare(
            $con,
            "UPDATE recuperacao_senha
             SET usado = 1
             WHERE id = ?"
        );

        if (!$stmtToken) {
            throw new Exception('Erro ao invalidar token.');
        }

        mysqli_stmt_bind_param($stmtToken, "i", $idRecuperacao);

        if (!mysqli_stmt_execute($stmtToken)) {
            throw new Exception('Não foi possível invalidar o token.');
        }

        mysqli_stmt_close($stmtToken);

        mysqli_commit($con);

        header("Location: redefinir_senha.php?alterada=1");
        exit;

    } catch (Exception $e) {

        mysqli_rollback($con);

        error_log(
            date('Y-m-d H:i:s') . ' | ' .
            $e->getMessage() . PHP_EOL,
            3,
            __DIR__ . '/erro_email.log'
        );

        header("Location: login.php?erro=token");
        exit;
    }
}


// =====================================================
// VALIDAR TOKEN AO ABRIR A PÁGINA DE REDEFINIÇÃO
// =====================================================

$recuperacaoValida = false;

if (
    basename($_SERVER['PHP_SELF']) === 'redefinir_senha.php'
    && isset($_GET['token'])
) {

    $token = $_GET['token'];

    if (preg_match('/^[a-f0-9]{64}$/', $token)) {

        $tokenHash = hash('sha256', $token);

        $sql = "
            SELECT id
            FROM recuperacao_senha
            WHERE token_hash = ?
            AND usado = 0
            AND expira_em > NOW()
            LIMIT 1
        ";

        $stmt = mysqli_prepare($con, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $tokenHash);
            mysqli_stmt_execute($stmt);

            $resultado = mysqli_stmt_get_result($stmt);

            $recuperacaoValida =
                mysqli_num_rows($resultado) > 0;

            mysqli_stmt_close($stmt);
        }
    }
}
// =====================================================
// FECHAR CONEXÃO
// =====================================================

mysqli_close($con);

?>