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
// IDENTIFICAR USUÁRIO OU ADMIN
// ==========================================

$usuario = null;
$ehAdmin = false;

if (isset($_SESSION['adminid'])) {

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

} elseif (isset($_SESSION['id'])) {

    // ==========================================
    // USUÁRIO NORMAL
    // ==========================================

    $id = $_SESSION['id'];

    $sql = "SELECT * FROM usuarios WHERE usuid = ?";

    $stmt = mysqli_prepare($con, $sql);

    if (!$stmt) {
        die("Erro na consulta do usuário: " . mysqli_error($con));
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    if (!$resultado || mysqli_num_rows($resultado) == 0) {
        die("Usuário não encontrado.");
    }

    $usuario = mysqli_fetch_assoc($resultado);

} else {

    header("Location: login.php");
    exit;
}


// ==========================================
// CONSULTAS DO DASHBOARD
// ==========================================

// TOTAL DE SUGESTÕES

$sql = "SELECT COUNT(*) AS total FROM sugestoes";

$resultado = mysqli_query($con, $sql);

$totalsugestoes = mysqli_fetch_assoc($resultado)['total'];


// SUGESTÕES RESOLVIDAS

$sql = "SELECT COUNT(*) AS total
        FROM sugestoes
        WHERE sugstatus IN ('concluido', 'concluído', 'resolvido', 'Aceita', 'aceita')";

$resultado = mysqli_query($con, $sql);

$total_sug_resolvidas = mysqli_fetch_assoc($resultado)['total'];


// ==========================================
// RECLAMAÇÕES
// ==========================================

// TOTAL DE RECLAMAÇÕES

$sql = "SELECT COUNT(*) AS total FROM reclamacoes";

$resultado = mysqli_query($con, $sql);

$totalreclamacoes = mysqli_fetch_assoc($resultado)['total'];


// RECLAMAÇÕES RESOLVIDAS

$sql = "SELECT COUNT(*) AS total
        FROM reclamacoes
        WHERE recstatusreclamacao IN ('concluido', 'concluído', 'resolvido', 'Resolvida', 'resolvida')";

$resultado = mysqli_query($con, $sql);

$total_rec_resolvidas = mysqli_fetch_assoc($resultado)['total'];


// ==========================================
// RECLAMAÇÕES RECENTES
// ==========================================

$sqlRecRecentes = "SELECT
                    reclamacoes.recid,
                    reclamacoes.rectipoproblema,
                    reclamacoes.recdatacriacao,
                    reclamacoes.recstatusreclamacao,
                    usuarios.usunome
                   FROM reclamacoes
                   INNER JOIN usuarios
                   ON reclamacoes.usuid = usuarios.usuid
                   ORDER BY reclamacoes.recdatacriacao DESC
                   LIMIT 5";

$resultRecRecentes = mysqli_query($con, $sqlRecRecentes);


// ==========================================
// SUGESTÕES RECENTES
// ==========================================

$sqlSugRecentes = "SELECT
                    sugestoes.sugid,
                    sugestoes.sugtiposugestao,
                    sugestoes.sugstatus,
                    usuarios.usunome
                   FROM sugestoes
                   INNER JOIN usuarios
                   ON sugestoes.usuid = usuarios.usuid
                   ORDER BY sugestoes.sugid DESC
                   LIMIT 5";

$resultSugRecentes = mysqli_query($con, $sqlSugRecentes);


// ==========================================
// MÉDIA DE RECLAMAÇÕES
// ==========================================

$sql = "
SELECT COALESCE(AVG(total_reclamacoes), 0) AS media_reclamacoes
FROM (
    SELECT MONTH(recdatacriacao) AS mes,
           COUNT(*) AS total_reclamacoes
    FROM reclamacoes
    WHERE MONTH(recdatacriacao) = MONTH(CURDATE())
     AND YEAR(recdatacriacao) = YEAR(CURDATE())
    GROUP BY MONTH(recdatacriacao)
) AS t
";

$result = mysqli_query($con, $sql);

$row = mysqli_fetch_assoc($result);

$media = $row['media_reclamacoes'] ?? 0;


// ==========================================
// MÉDIA DE SUGESTÕES
// ==========================================

$sql = "
SELECT COALESCE(AVG(total_sugestoes), 0) AS media_sugestoes
FROM (
    SELECT MONTH(sugdatacriacao) AS mes,
           COUNT(*) AS total_sugestoes
    FROM sugestoes
    WHERE MONTH(sugdatacriacao) = MONTH(CURDATE())
    AND YEAR(sugdatacriacao) = YEAR(CURDATE())
    GROUP BY MONTH(sugdatacriacao)
) AS t
";

$result = mysqli_query($con, $sql);

$row = mysqli_fetch_assoc($result);

$mediaSugestoes = $row['media_sugestoes'] ?? 0;


// ==========================================
// MÉDIA DE AVALIAÇÕES
// ==========================================

$sql = "
SELECT COALESCE(AVG(total_avaliacoes), 0) AS media_avaliacoes
FROM (
    SELECT MONTH(avaldata) AS mes,
           COUNT(*) AS total_avaliacoes
    FROM avaliacoes
    WHERE MONTH(avaldata) = MONTH(CURDATE())
    AND YEAR(avaldata) = YEAR(CURDATE())
    GROUP BY MONTH(avaldata)
) AS t
";

$result = mysqli_query($con, $sql);

$row = mysqli_fetch_assoc($result);

$mediaAvaliacoes = $row['media_avaliacoes'] ?? 0;


// ==========================================
// MÉDIA DE CADASTROS
// ==========================================

$sql = "
SELECT COALESCE(AVG(total_cadastros), 0) AS media_cadastros
FROM (
    SELECT MONTH(usudatacadastro) AS mes,
           COUNT(*) AS total_cadastros
    FROM usuarios
    WHERE MONTH(usudatacadastro) = MONTH(CURDATE())
    AND YEAR(usudatacadastro) = YEAR(CURDATE())
    GROUP BY MONTH(usudatacadastro)
) AS t
";

$result = mysqli_query($con, $sql);

$row = mysqli_fetch_assoc($result);

$mediaCadastros = $row['media_cadastros'] ?? 0;


// ==========================================
// FUNÇÃO DAS CORES DOS STATUS
// ==========================================

function classeStatus($status) {

    $status = strtolower(trim($status));

    switch ($status) {

        case 'concluido':
        case 'concluído':
        case 'resolvido':
        case 'resolvida':
        case 'aceita':
            return 'status-concluido';

        case 'em andamento':
            return 'status-andamento';

        case 'em analise':
        case 'em análise':
            return 'status-analise';

        case 'pendente':
            return 'status-pendente';

        default:
            return '';
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="adm.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>DashBoard</title>
</head>
<body>
    <div class="container-geral">
        <div class="menu-lateral">
            <aside class="sidebar">

                <div class="logo">
                    <i class="bi bi-shield-check"></i>
                    <span>DashBoard</span>
                </div>

                <nav class="menu">
                    <a href="inicio.php">
                        <i class="bi bi-house-door-fill"></i>
                        <span>Início</span>
                    </a>
                    
                    <a href="dashboard.php" class="ativo">
                        <i class="bi bi-grid"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="recadm.php" >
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
                            <small>
                                <?php echo htmlspecialchars($usuario['admintipo']); ?>
                            </small>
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

        <div class="container-dash">
            <h1 style="margin-left: 6px; color:#142957; font-size: 32px;" >DashBoard</h1>
            <div class="dados">
                <div class="card">
                    <i  class="bi bi-tools icone-vermelho"></i>
                    <div class="separar-card">
                         <h4 style="color:red;"> <?php echo $totalreclamacoes;?> </h4>  <label> Reclamações</label>  <p>Enviadas</p> 
                    </div>
                </div>

                <div class="card">
                    <i class="bi bi-lightbulb-fill icone-verde"></i>
                    <div class="separar-card">
                         <h4 style="color:green;"> <?php echo $totalsugestoes;?> </h4>  <label> Sugestões </label>  <p>Enviadas</p>
                    </div>
                </div>

                <div class="card">
                    <i class="bi bi-tools icone-vermelho"></i>
                    <div class="separar-card">
                         <h4 style="color:red;"> <?php echo $total_rec_resolvidas;?> </h4> <label> Reclamações</label>  <p>Resolvidas</p> 
                    </div>
                </div>

                <div class="card">
                    <i class="bi bi-lightbulb-fill icone-verde"></i>
                    <div class="separar-card">
                         <h4 style="color:green;"> <?php echo $total_sug_resolvidas;?> </h4> <label> Sugestões </label> <p>Aceitas</p> 
                    </div>
                </div>
            </div>

            <div class="dash-cima">    
                <div class="dados-recentes">
                    <div class="rec-recentes">
                        <h2>Reclamações Recentes</h2>
                        <table>

                            <thead>
                                <tr>
                                    <th>Usuário</th>
                                    <th>Tipo</th>
                                    <th>Data</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php while($rec = mysqli_fetch_assoc($resultRecRecentes)){ ?>

                                <tr>

                                    <td><?php echo $rec['usunome']; ?></td>

                                    <td><?php echo $rec['rectipoproblema']; ?></td>

                                    <td><?php echo date("d/m/Y", strtotime($rec['recdatacriacao'])); ?></td>

                                    <td>
                                        <span class="status <?php echo classeStatus($rec['recstatusreclamacao']); ?>">
                                            <?php echo $rec['recstatusreclamacao']; ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php } ?>

                            </tbody>

                        </table>
                    </div>

                    <div class="sug-recentes">
                        <h2>Sugestões Recentes</h2>
                        <table>

                            <thead>
                                <tr>
                                    <th>Usuário</th>
                                    <th>Tipo</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php while($sug = mysqli_fetch_assoc($resultSugRecentes)){ ?>

                                <tr>

                                    <td><?php echo $sug['usunome']; ?></td>

                                    <td><?php echo $sug['sugtiposugestao']; ?></td>

                                    <td>
                                        <span class="status <?php echo classeStatus($sug['sugstatus']); ?>">
                                            <?php echo $sug['sugstatus']; ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php } ?>

                            </tbody>

                        </table>
                    </div>
                </div>
            </div>

            <div class="dash-baixo">
                                <h1>ESTATÍSTICAS</h1>
                <div class="estatisticas-card">

                    <div class="card-esta"> <label for=""><strong>Média</strong> de Reclamações <br> 
                        <strong>Por</strong> <strong>Mês</strong></label> 
                        <h3 style="color: red;"><?php echo round($media); ?></h3>
                    </div>

                    <div class="card-esta"><label for=""><strong>Média</strong> de Sugestões  <br> 
                        <strong>Por</strong> <strong>Mês</strong></label>  
                        <h3 style="color: green;"><?php echo round($mediaSugestoes)?></h3> 
                    </div>

                    <div class="card-esta"> <label for=""><strong>Média</strong> de Cadastros  <br> 
                        <strong>Por</strong> <strong>Mês</strong></label> 
                        <h3 style="color: #07233c;"> <?php echo round($mediaCadastros) ?></h3>
                    </div>

                    <div class="card-esta"> <label for=""><strong>Média</strong> de Avaliações  <br> 
                        <strong>Por</strong> <strong>Mês</strong></label>  
                        <h3 style="color: #07233c;"> <?php echo round($mediaAvaliacoes) ?></h3>
                    </div>

                </div>
                <div class="estatisticas-grafico">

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