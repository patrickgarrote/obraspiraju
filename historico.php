<?php

require_once("verifica_login.php");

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
// USUÁRIO LOGADO
// ==========================================

if (!isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_SESSION['id'];


// ==========================================
// DADOS DO USUÁRIO
// ==========================================

$sqlUsuario = "SELECT *
               FROM usuarios
               WHERE usuid = ?
               LIMIT 1";

$stmtUsuario = mysqli_prepare($con, $sqlUsuario);

if (!$stmtUsuario) {
    die("Erro ao preparar consulta do usuário: " . mysqli_error($con));
}

mysqli_stmt_bind_param($stmtUsuario, "i", $id);
mysqli_stmt_execute($stmtUsuario);

$resultadoUsuario = mysqli_stmt_get_result($stmtUsuario);
$usuario = mysqli_fetch_assoc($resultadoUsuario);

mysqli_stmt_close($stmtUsuario);

if (!$usuario) {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}


// ==========================================
// FILTROS
// ==========================================

$tipo = $_GET['tipo'] ?? "";
$data = $_GET['data'] ?? "";
$status = $_GET['status'] ?? "";


// ==========================================
// RECLAMAÇÕES
// ==========================================

$sqlReclamacoes = "SELECT *
                   FROM reclamacoes
                   WHERE usuid = ?";

$parametrosRec = [$id];
$tiposRec = "i";

if ($data != "") {

    $sqlReclamacoes .= " AND DATE(recdatacriacao) = ?";

    $parametrosRec[] = $data;
    $tiposRec .= "s";
}

if ($status != "" && $tipo != "Sugestão") {

    if ($status == "Resolvida") {

        $sqlReclamacoes .= "
            AND recstatusreclamacao IN (
                'Concluído',
                'Concluido',
                'concluído',
                'concluido',
                'Resolvida',
                'Resolvida'
            )
        ";

    } else {

        $sqlReclamacoes .= " AND recstatusreclamacao = ?";

        $parametrosRec[] = $status;
        $tiposRec .= "s";
    }
}

$sqlReclamacoes .= " ORDER BY recdatacriacao DESC";

$stmtRec = mysqli_prepare($con, $sqlReclamacoes);

if (!$stmtRec) {
    die("Erro ao preparar reclamações: " . mysqli_error($con));
}

mysqli_stmt_bind_param(
    $stmtRec,
    $tiposRec,
    ...$parametrosRec
);

mysqli_stmt_execute($stmtRec);

$resultReclamacoes = mysqli_stmt_get_result($stmtRec);


// ==========================================
// SUGESTÕES
// ==========================================

$sqlSugestoes = "SELECT *
                 FROM sugestoes
                 WHERE usuid = ?";

$parametrosSug = [$id];
$tiposSug = "i";

if ($data != "") {

    $sqlSugestoes .= " AND DATE(sugdatacriacao) = ?";

    $parametrosSug[] = $data;
    $tiposSug .= "s";
}

if ($status != "" && $tipo != "Reclamação") {

    if ($status == "Resolvida") {

        $sqlSugestoes .= " AND sugstatus = 'Aceita'";

    } else {

        $sqlSugestoes .= " AND sugstatus = ?";

        $parametrosSug[] = $status;
        $tiposSug .= "s";
    }
}

$sqlSugestoes .= " ORDER BY sugdatacriacao DESC";

$stmtSug = mysqli_prepare($con, $sqlSugestoes);

if (!$stmtSug) {
    die("Erro ao preparar sugestões: " . mysqli_error($con));
}

mysqli_stmt_bind_param(
    $stmtSug,
    $tiposSug,
    ...$parametrosSug
);

mysqli_stmt_execute($stmtSug);

$resultSugestoes = mysqli_stmt_get_result($stmtSug);

// ===============================
// PERMITIR SOMENTE USUÁRIO
// ===============================

if (!isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
}


// ===============================
// DADOS DO USUÁRIO
// ===============================

$idUsuario = $_SESSION['id'];

$sql = "SELECT usunome FROM usuarios WHERE usuid = ?";

$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param($stmt, "i", $idUsuario);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$nomeUsuario = "";

if ($resultado && mysqli_num_rows($resultado) > 0) {

    $usuario = mysqli_fetch_assoc($resultado);

    $nomeUsuario = $usuario['usunome'];
}

mysqli_stmt_close($stmt);

?>
<!DOCTYPE html>

<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Histórico</title>

<link rel="stylesheet" href="historico.css?v=10">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>
    <header>

       <a href="inicio.php"><img class="logo-branca" src="fotos/logotipo.png"> <img class="logo-azul" src="fotos/logotipo azul.png" alt=""></a>

        <div class="navegar-menu">
            <a href="inicio.php"> Início</a>
            <a href="reclamacoes.php" >Reclamações</a>
            <a href="sugestoes.php">Sugestões</a>
            <a  class="ativo" href="historico.php">Histórico</a>
            <a href="meuperfil.php">Meu Perfil</a>
        </div>

        <div class="header-actions">
            <a href="meuperfil.php" class="btn-login">
                <i class="bi bi-person"></i>
                <span><?php echo htmlspecialchars($nomeUsuario); ?></span>
            </a>

            <button type="button" class="btn-menu" onclick="document.querySelector('.menu-dropdown').classList.toggle('aberto')">
                <i class="bi bi-list"></i>
            </button>

            <div class="menu-dropdown">
                <a href="historico.php">Histórico de Solicitações</a>
                <a href="meuperfil.php">Meu perfil</a>
                <a href="duvidas.php">Dúvidas Frequentes</a>
                <a href="logout.php">Sair</a>
            </div>

        </div>

    </header>
<div class="container">
    <div class="container-historico">

        <div class="topo">

            <h1>
                <i class="bi bi-card-checklist"></i>
                MINHAS SOLICITAÇÕES
            </h1>

            <a href="inicio.php" class="btn-inicio">

                <i class="bi bi-house-fill"></i>

                Início

            </a>

        </div>


        <p class="descricao">

            Consulte o histórico de suas reclamações e sugestões e acompanhe o andamento de cada solicitação.

        </p>


        <!-- ==========================================
            FILTROS
        =========================================== -->

        <form method="GET" class="consulta-historico">

            <div class="opcoes-historico">

                <label>Tipo</label>

                <select name="tipo">

                    <option value="">Todos</option>

                    <option value="Reclamação"
                        <?php if ($tipo == "Reclamação") echo "selected"; ?>>
                        Reclamação
                    </option>

                    <option value="Sugestão"
                        <?php if ($tipo == "Sugestão") echo "selected"; ?>>
                        Sugestão
                    </option>

                </select>

            </div>


            <div class="opcoes-historico">

                <label>Data</label>

                <input
                    type="date"
                    name="data"
                    value="<?php echo htmlspecialchars($data); ?>"
                >

            </div>


            <div class="opcoes-historico">

                <label>Status</label>

                <select name="status">

                    <option value="">Todos</option>

                    <option value="Pendente"
                        <?php if ($status == "Pendente") echo "selected"; ?>>
                        Pendente
                    </option>

                    <option value="Resolvida"
                        <?php if ($status == "Resolvida") echo "selected"; ?>>
                        Resolvida
                    </option>

                    <option value="Em análise"
                        <?php if ($status == "Em análise") echo "selected"; ?>>
                        Em análise
                    </option>

                    <option value="Em andamento"
                        <?php if ($status == "Em andamento") echo "selected"; ?>>
                        Em andamento
                    </option>

                    <option value="Recusada"
                        <?php if ($status == "Recusada") echo "selected"; ?>>
                        Recusada
                    </option>

                </select>

            </div>

            <div class="btn-consulta">
                <button type="submit">
                    Filtrar
                </button>
            </div>
        </form>


        <!-- ==========================================
            CARDS
        =========================================== -->

        <div class="cards">


            <!-- ==========================================
                RECLAMAÇÕES
            =========================================== -->

            <?php if ($tipo != "Sugestão") { ?>

                <?php while ($rec = mysqli_fetch_assoc($resultReclamacoes)) { ?>

                    <?php

                    $statusRec = trim($rec['recstatusreclamacao']);

                    $classe = "cinza";

                    switch (mb_strtolower($statusRec, 'UTF-8')) {

                        case "pendente":

                            $classe = "amarelo";

                            break;

                        case "concluído":
                        case "concluido":

                            $classe = "verde";

                            break;

                        case "em análise":
                        case "em analise":

                            $classe = "vermelho";

                            break;

                        case "em andamento":

                            $classe = "amarelo";

                            break;

                        case "recusada":
                        case "recusado":
                        case "negada":
                        case "negado":

                            $classe = "cinza";

                            break;
                    }

                    ?>


                    <div class="card">

                        <h2>

                            <i class="bi bi-exclamation-triangle-fill"></i>

                            Reclamação #<?php echo $rec['recid']; ?>

                        </h2>


                        <h3>

                            <?php echo htmlspecialchars($rec['rectipoproblema']); ?>

                        </h3>


                        <p>

                            <?php echo htmlspecialchars($rec['recdescricaoproblema']); ?>

                        </p>


                        <br>


                        <p>

                            <i class="bi bi-geo-alt-fill"></i>

                            <?php

                            echo htmlspecialchars(
                                $rec['recrua'] . ", " .
                                $rec['recnumero'] . " - " .
                                $rec['recbairro']
                            );

                            ?>

                        </p>


                        <?php if (!empty($rec['recpontoreferencia'])) { ?>

                            <p>

                                <strong>Ponto de referência:</strong>

                                <?php echo htmlspecialchars($rec['recpontoreferencia']); ?>

                            </p>

                        <?php } ?>


                        <div class="rodape-card">

                            <span>

                                <?php

                                echo date(
                                    "d/m/Y",
                                    strtotime($rec['recdatacriacao'])
                                );

                                ?>

                            </span>


                            <div class="status <?php echo $classe; ?>">

                                <?php echo htmlspecialchars($statusRec); ?>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } ?>


            <!-- ==========================================
                SUGESTÕES
            =========================================== -->

            <?php if ($tipo != "Reclamação") { ?>

                <?php while ($sug = mysqli_fetch_assoc($resultSugestoes)) { ?>

                    <?php

                    $statusSug = trim($sug['sugstatus']);

                    $classe = "cinza";

                    switch (mb_strtolower($statusSug, 'UTF-8')) {

                        case "pendente":

                            $classe = "amarelo";

                            break;

                        case "concluído":
                        case "concluido":
                        case "aceita":

                            $classe = "verde";

                            break;

                        case "em análise":
                        case "em analise":

                            $classe = "vermelho";

                            break;

                        case "em andamento":

                            $classe = "amarelo";

                            break;

                        case "recusada":
                        case "recusado":
                        case "negada":
                        case "negado":

                            $classe = "cinza";

                            break;
                    }

                    ?>


                    <div class="card">

                        <h2>

                            <i class="bi bi-lightbulb-fill"></i>

                            Sugestão #<?php echo $sug['sugid']; ?>

                        </h2>


                        <h3>

                            <?php echo htmlspecialchars($sug['sugtiposugestao']); ?>

                        </h3>


                        <p>

                            <?php echo htmlspecialchars($sug['sugdescricao']); ?>

                        </p>


                        <br>


                        <p>

                            <i class="bi bi-geo-alt-fill"></i>

                            <?php

                            echo htmlspecialchars(
                                $sug['sugrua'] . ", " .
                                $sug['sugnumero'] . " - " .
                                $sug['sugbairro']
                            );

                            ?>

                        </p>


                        <?php if (!empty($sug['sugpontoreferencia'])) { ?>

                            <p>

                                <strong>Ponto de referência:</strong>

                                <?php echo htmlspecialchars($sug['sugpontoreferencia']); ?>

                            </p>

                        <?php } ?>


                        <div class="rodape-card">

                            <span>

                                <?php

                                if (!empty($sug['sugdatacriacao'])) {

                                    echo date(
                                        "d/m/Y",
                                        strtotime($sug['sugdatacriacao'])
                                    );

                                } else {

                                    echo "Data não informada";

                                }

                                ?>

                            </span>


                            <div class="status <?php echo $classe; ?>">

                                <?php echo htmlspecialchars($statusSug); ?>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } ?>


        </div>
    </div>
</div>

<script>
    window.addEventListener('scroll', function() {
        const header  = document.querySelector('header');
        if (window.scrollY > 50) {
            header.classList.add('rolagem');
        }else {
            header.classList.remove('rolagem');
        }
    });
</script>  
</body>
</html>