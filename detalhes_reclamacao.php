<?php
require_once "verifica_login.php";

if (!isset($_SESSION['adminid'])) {
    header("Location: meuperfil.php");
    exit;
}

$host = "localhost";
$user = "root";
$password = "";
$banco = "chamados_piraju";

$con = mysqli_connect($host, $user, $password, $banco);

if (!$con) {
    die("Erro na conexão: " . mysqli_connect_error());
}



// ==========================================
// CONFIGURAÇÃO DO PHPMailer
// ==========================================
// Antes de usar, instale o PHPMailer e deixe a pasta
// "PHPMailer" na mesma pasta deste arquivo.
require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ==========================================
// DADOS DO E-MAIL DO SISTEMA
// ==========================================
// Troque pelos dados da sua conta.
// Para Gmail, use uma SENHA DE APP, não a senha normal.
$emailRemetente = 'chamadosobraspiraju@gmail.com';
$senhaApp = 'aycn ihsl zdsm aiyl';
$nomeRemetente = 'Prefeitura de Piraju';

function enviarEmailAtualizacao($destinatario, $nomeUsuario, $tipo, $idSolicitacao, $novoStatus, $emailRemetente, $senhaApp, $nomeRemetente)
{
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

        $mail->setFrom($emailRemetente, $nomeRemetente);
        $mail->addAddress($destinatario, $nomeUsuario);

        $mail->isHTML(true);
        $mail->Subject = "Atualização da sua $tipo #$idSolicitacao";

        $nomeSeguro = htmlspecialchars($nomeUsuario, ENT_QUOTES, 'UTF-8');
        $tipoSeguro = htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8');
        $statusSeguro = htmlspecialchars($novoStatus, ENT_QUOTES, 'UTF-8');

        $mail->Body = "
            <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
                <h2 style='color: #014fc4;'>Atualização da sua solicitação</h2>
                <p>Olá, <strong>$nomeSeguro</strong>!</p>
                <p>Sua <strong>$tipoSeguro #$idSolicitacao</strong> teve uma atualização.</p>
                <p>
                    <strong>Novo status:</strong>
                    <span style='color: #014fc4;'>$statusSeguro</span>
                </p>
                <p>Acesse o site da Prefeitura para consultar mais detalhes sobre sua solicitação.</p>
                <p>Atenciosamente,<br><strong>$nomeRemetente</strong></p>
            </div>
        ";

        $mail->AltBody = "Olá, $nomeUsuario! Sua $tipo #$idSolicitacao teve uma atualização. Novo status: $novoStatus. Acesse o site para consultar mais detalhes.";

        $mail->send();
        return true;

    } catch (Exception $e) {
        // O status já foi salvo no banco.
        // O erro de e-mail não impede a atualização da solicitação.
        error_log('Erro ao enviar e-mail: ' . $mail->ErrorInfo);
        return false;
    }
}

// ==========================================
// IDENTIFICAR USUÁRIO OU ADMIN
// ==========================================

$usuario = null;
$ehAdmin = false;

// ==========================================
// ADMINISTRADOR
// ==========================================

$ehAdmin = true;

$id = $_SESSION['adminid'];

$sql = "SELECT * FROM admins WHERE adminid = ?";

$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Erro na consulta do administrador: " . mysqli_error($con));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

if (!$resultado || mysqli_num_rows($resultado) == 0) {
    die("Administrador não encontrado.");
}

$usuario = mysqli_fetch_assoc($resultado);

// ==========================================
// PEGAR ID DA RECLAMAÇÃO
// ==========================================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Reclamação não encontrada.");
}

$idreclamacao = intval($_GET['id']);


// ==========================================
// ATUALIZAR STATUS
// ==========================================

if (isset($_POST['atualizar_status'])) {

    $novoStatus = $_POST['novo_status'] ?? '';

    if ($novoStatus == '') {
        die("Status inválido.");
    }

    $sqlUpdate = "UPDATE reclamacoes
                  SET recstatusreclamacao = ?,
                      recdataatualizacao = NOW()
                  WHERE recid = ?";

    $stmtUpdate = mysqli_prepare($con, $sqlUpdate);

    if (!$stmtUpdate) {
        die("Erro ao preparar atualização: " . mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $stmtUpdate,
        "si",
        $novoStatus,
        $idreclamacao
    );

    if (mysqli_stmt_execute($stmtUpdate)) {

        // Busca o usuário dono da reclamação para enviar a notificação
        $sqlEmail = "SELECT u.usunome, u.usemail
                     FROM reclamacoes r
                     INNER JOIN usuarios u ON r.usuid = u.usuid
                     WHERE r.recid = ?";

        $stmtEmail = mysqli_prepare($con, $sqlEmail);

        if ($stmtEmail) {
            mysqli_stmt_bind_param($stmtEmail, "i", $idreclamacao);
            mysqli_stmt_execute($stmtEmail);
            $resultadoEmail = mysqli_stmt_get_result($stmtEmail);

            if ($resultadoEmail && mysqli_num_rows($resultadoEmail) > 0) {
                $dadosEmail = mysqli_fetch_assoc($resultadoEmail);

                if (!empty($dadosEmail['usemail'])) {
                    enviarEmailAtualizacao(
                        $dadosEmail['usemail'],
                        $dadosEmail['usunome'],
                        'reclamação',
                        $idreclamacao,
                        $novoStatus,
                        $emailRemetente,
                        $senhaApp,
                        $nomeRemetente
                    );
                }
            }

            mysqli_stmt_close($stmtEmail);
        }

        mysqli_stmt_close($stmtUpdate);
        mysqli_close($con);

        // Volta para a tabela sem mostrar alert
        header("Location: recadm.php");
        exit;

    } else {

        die(
            "Erro ao atualizar o status: " .
            mysqli_stmt_error($stmtUpdate)
        );
    }
}


// ==========================================
// BUSCAR RECLAMAÇÃO + USUÁRIO
// ==========================================

$sql = "SELECT
            r.*,
            u.usunome,
            u.usemail,
            u.usucpf
        FROM reclamacoes r
        INNER JOIN usuarios u
            ON r.usuid = u.usuid
        WHERE r.recid = ?";

$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Erro ao preparar consulta: " . mysqli_error($con));
}

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $idreclamacao
);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

if (!$resultado) {
    die("Erro na consulta: " . mysqli_error($con));
}

if (mysqli_num_rows($resultado) == 0) {
    die("Reclamação não encontrada.");
}

$reclamacao = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="detalhes.css?v=11">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>Detalhe Reclamação</title>
</head>
<body>
    <div class="container-geral">
        <div class="menu-lateral">
            <aside class="sidebar">

                <div class="logo">
                    <i class="bi bi-shield-check"></i>
                    <span>Reclamação</span>
                </div>

                <nav class="menu">
                    <a href="inicio.php">
                        <i class="bi bi-house-door-fill"></i>
                        <span>Início</span>
                    </a>

                    <a href="dashboard.php">
                        <i class="bi bi-grid"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="recadm.php"  class="ativo">
                        <i class="bi bi-wrench"></i>
                        <span>Reclamações</span>
                    </a>

                    <a href="sugadm.php">
                        <i class="bi bi-lightbulb"></i>
                        <span>Sugestões</span>
                    </a>

                    <a href="admins.php">
                        <i class="bi bi-person-badge"></i>
                        <span>Admins</span>
                    </a>

                </nav>

                <div class="admin">

                    <div class="admin-foto">
                        <i class="bi bi-person"></i>
                    </div>

                    <div class="admin-info">
                        <strong>
                            <?php echo htmlspecialchars($usuario['adminnome']); ?>
                        </strong>
                        <small><?php echo htmlspecialchars($usuario['admintipo']); ?></small>
                    </div>

                    <!-- Seta -->
                    <button class="btn-dropdown" onclick="abrirMenuAdmin()">
                        <i class="bi bi-chevron-down"></i>
                    </button>

                    <!-- Dropdown -->
                    <div class="dropdown-admin" id="dropdownAdmin">
                        <a href="logout.php">
                            <i class="bi bi-box-arrow-right"></i>
                            Sair
                        </a>
                    </div>

                </div>

            </aside>
        </div>

        <div class="detalhes-rec">
            <h1 style="margin-left: 6px;" >DETALHES DA RECLAMAÇÃO #<?php echo $idreclamacao; ?></h1>
            <div class="voltar-paginas">
                    <a href="dashboard.php">DashBoard</a> <i class="bi bi-arrow-right-short"></i>
                    <a href="recadm.php">Reclamações</a> <i class="bi bi-arrow-right-short"></i>
                    <a href="detalhes_reclamacao.php?id=<?= $reclamacao['recid'] ?>">Detalhes da Reclamação #<?php echo $idreclamacao; ?></a>
            </div>
            <div class="info-usuario">
                <img src="fotos/foto_do_usuario.webp">
                <div class="info">
                    <h1>
                        <?php echo htmlspecialchars($reclamacao['usunome']); ?>
                    </h1>

                    <h5 style="color: #014fc4;" class="txts-perfil2">
                        <i class="bi bi-envelope-fill"></i>
                        Email:
                       <?php echo htmlspecialchars($reclamacao['usemail']); ?>
                    </h5>

                    <h5 class="txts-perfil2">
                        <i style="color: #014fc4;" class="bi bi-telephone-fill"></i>
                        <?php echo htmlspecialchars($reclamacao['usucpf']); ?>
                    </h5>
                </div>

            <?php
                $statusAtual = $reclamacao['recstatusreclamacao'];

                if ($statusAtual == 'Em análise') {
                    $classeStatus = 'status-analise';
                    $iconeStatus = 'bi-search';
                }
                elseif ($statusAtual == 'Em Andamento') {
                    $classeStatus = 'status-andamento';
                    $iconeStatus = 'bi-clock-history';
                }
                elseif ($statusAtual == 'Concluído') {
                    $classeStatus = 'status-concluido';
                    $iconeStatus = 'bi-check-circle-fill';
                }
                elseif ($statusAtual == 'Pendente') {
                    $classeStatus = 'status-pendente';
                    $iconeStatus = 'bi-hourglass-split';
                }
                else {
                    $classeStatus = 'status-pendente';
                    $iconeStatus = 'bi-hourglass-split';
                }
            ?>

            <div class="status">
                <div class="card-status <?php echo $classeStatus; ?>">

                    <label>
                        <i class="bi <?php echo $iconeStatus; ?>"></i>
                        <?php echo htmlspecialchars($statusAtual); ?>
                    </label>

                    <label>
                        Status Atual
                    </label>

                </div>
            </div>

            </div>
            <div class="container-detalhes">
                <H2 style="color: #014fc4;"> <i class="bi bi-file-earmark-text-fill"></i> Informações da Reclamação </H2>
                <div class="separar">
                    <div class="junta-detalhes">

                        <!-- ENDEREÇO -->
                        <div class="linha-detalhe">
                            <div class="titulo-info">
                                <i class="bi bi-geo-alt-fill"></i>
                                <label>Endereço</label>
                            </div>

                            <div class="valor-detalhe">
                                <?php echo htmlspecialchars($reclamacao['recrua']); ?>,
                                <?php echo htmlspecialchars($reclamacao['recnumero']); ?>
                                -
                                <?php echo htmlspecialchars($reclamacao['recbairro']); ?>
                            </div>
                        </div>


                        <!-- TIPO -->
                        <div class="linha-detalhe">
                            <div class="titulo-info">
                                <i class="bi bi-buildings-fill"></i>
                                <label>Tipo</label>
                            </div>

                            <div class="valor-detalhe">
                                <span class="tipo">
                                    <?php echo htmlspecialchars($reclamacao['rectipoproblema']); ?>
                                </span>
                            </div>
                        </div>


                        <!-- DESCRIÇÃO -->
                        <div class="linha-detalhe">
                            <div class="titulo-info">
                                <i class="bi bi-file-earmark-fill"></i>
                                <label>Descrição</label>
                            </div>

                            <div class="valor-detalhe">
                                <?php echo nl2br(htmlspecialchars($reclamacao['recdescricaoproblema'])); ?>
                            </div>
                        </div>

                    </div>  
                    <div class="fotos-reclamacao">

                        <div class="titulo-info">
                            <i class="bi bi-camera-fill"></i>
                            <label>Imagem do problema</label>
                        </div>

                        <?php if (!empty($reclamacao['recfoto'])): ?>

                            <img
                                src="<?php echo htmlspecialchars($reclamacao['recfoto']); ?>"
                                alt="Imagem do problema"
                                class="foto-reclamacao"
                            >

                        <?php else: ?>

                            <p class="sem-foto">Nenhuma imagem foi enviada.</p>

                        <?php endif; ?>

                    </div>
                </div> 
            </div>
            <div class="atualizar-rec">
                <H2 style="color: #014fc4;"> <i class="bi bi-pen-fill"></i> Atualizar Reclamação </H2>
                <div class="separar">
                    <div class="responder">
                        <Label>Responder Reclamação</Label> 
                        <input placeholder="Escreva sua resposta aqui..." type="text">
                        <label style="color: #08306b; font-size: 13px;" for=""> Seja claro e objetivo em sua resposta.</label>
                    </div>

                    <form method="POST">
                        <div class="atualizar-status">

                            <label>Atualizar status</label>

                            <select name="novo_status" required>

                                <option value="Em análise"
                                    <?php if ($reclamacao['recstatusreclamacao'] == 'Em análise') echo 'selected'; ?>>
                                    Em análise
                                </option>

                                <option value="Em Andamento"
                                    <?php if ($reclamacao['recstatusreclamacao'] == 'Em Andamento') echo 'selected'; ?>>
                                    Em Andamento
                                </option>

                                <option value="Concluído"
                                    <?php if ($reclamacao['recstatusreclamacao'] == 'Concluído') echo 'selected'; ?>>
                                    Concluído
                                </option>

                                <option value="Recusada"
                                    <?php if ($reclamacao['recstatusreclamacao'] == 'Recusada') echo 'selected'; ?>>
                                    Recusada
                                </option>

                            </select>

                            <div class="btn-atualizar">
                            <button type="submit" name="atualizar_status" class="btn-status">
                                <i class="bi bi-check-lg"></i>
                                Atualizar Status
                            </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script>
function abrirMenuAdmin() {
    const menu = document.getElementById("dropdownAdmin");

    menu.classList.toggle("ativo");
}
</script>    
</body>
</html>