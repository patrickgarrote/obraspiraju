<?php

require_once("verifica_login.php");

// ==========================================
// SOMENTE ADMINISTRADORES
// ==========================================

if (!isset($_SESSION['adminid'])) {
    header("Location: inicio.php");
    exit;
}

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

// ==========================================
// BUSCAR ADMINISTRADOR LOGADO
// ==========================================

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
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}

$usuario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);


// ==========================================
// TOTAL RECLAMAÇÕES
// ==========================================

$sql = "SELECT COUNT(*) AS total FROM reclamacoes";

$resultado = mysqli_query($con, $sql);

$totalReclamacoes = mysqli_fetch_assoc($resultado)['total'];


// ==========================================
// RECLAMAÇÕES EM ANÁLISE
// ==========================================

$sql = "SELECT COUNT(*) AS total
        FROM reclamacoes
        WHERE LOWER(recstatusreclamacao) IN ('em analise', 'em análise')";

$resultado = mysqli_query($con, $sql);

$totRec_em_analise = mysqli_fetch_assoc($resultado)['total'];


// ==========================================
// RECLAMAÇÕES CONCLUÍDAS
// ==========================================

$sql = "SELECT COUNT(*) AS total
        FROM reclamacoes
        WHERE LOWER(recstatusreclamacao) IN ('concluido', 'concluído')";

$resultado = mysqli_query($con, $sql);

$totRec_concluido = mysqli_fetch_assoc($resultado)['total'];


// ==========================================
// RECLAMAÇÕES EM ANDAMENTO
// ==========================================

$sql = "SELECT COUNT(*) AS total
        FROM reclamacoes
        WHERE LOWER(recstatusreclamacao) = 'em andamento'";

$resultado = mysqli_query($con, $sql);

$totRec_em_andamento = mysqli_fetch_assoc($resultado)['total'];


// ==========================================
// FILTROS
// ==========================================

$filtroUsuario = isset($_GET['usuario']) ? trim($_GET['usuario']) : '';
$filtroTipo = isset($_GET['tipo']) ? trim($_GET['tipo']) : '';
$filtroStatus = isset($_GET['status']) ? trim($_GET['status']) : '';
$filtroData = isset($_GET['data']) ? trim($_GET['data']) : '';


// ==========================================
// PAGINAÇÃO
// ==========================================

$registrosPorPagina = 15;

$paginaAtual = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;

if ($paginaAtual < 1) {
    $paginaAtual = 1;
}


// ==========================================
// CONDIÇÕES DOS FILTROS
// ==========================================

$where = [];
$parametros = [];
$tipos = '';


// FILTRO POR USUÁRIO
if ($filtroUsuario !== '') {

    $where[] = "u.usunome LIKE ?";
    $parametros[] = "%" . $filtroUsuario . "%";
    $tipos .= "s";
}


// FILTRO POR TIPO
if ($filtroTipo !== '') {

    $where[] = "s.rectipoproblema = ?";
    $parametros[] = $filtroTipo;
    $tipos .= "s";
}


// FILTRO POR STATUS
if ($filtroStatus !== '') {

    if ($filtroStatus === 'concluido') {

        $where[] = "LOWER(s.recstatusreclamacao) IN ('concluido', 'concluído')";

    } elseif ($filtroStatus === 'analise') {

        $where[] = "LOWER(s.recstatusreclamacao) IN ('em analise', 'em análise')";

    } else {

        $where[] = "LOWER(s.recstatusreclamacao) = ?";
        $parametros[] = strtolower($filtroStatus);
        $tipos .= "s";
    }
}


// FILTRO POR DATA
if ($filtroData !== '') {

    $where[] = "DATE(s.recdatacriacao) = ?";
    $parametros[] = $filtroData;
    $tipos .= "s";
}


// ==========================================
// MONTAR WHERE
// ==========================================

$whereSQL = '';

if (count($where) > 0) {
    $whereSQL = " WHERE " . implode(" AND ", $where);
}


// ==========================================
// CONTAR TOTAL DE REGISTROS
// ==========================================

$sqlTotal = "
    SELECT COUNT(*) AS total
    FROM reclamacoes s
    INNER JOIN usuarios u
        ON s.usuid = u.usuid
    $whereSQL
";

$stmtTotal = mysqli_prepare($con, $sqlTotal);

if (!$stmtTotal) {
    die("Erro ao contar reclamações: " . mysqli_error($con));
}

if (!empty($parametros)) {
    mysqli_stmt_bind_param(
        $stmtTotal,
        $tipos,
        ...$parametros
    );
}

mysqli_stmt_execute($stmtTotal);

$resultadoTotal = mysqli_stmt_get_result($stmtTotal);

$totalRegistros = mysqli_fetch_assoc($resultadoTotal)['total'];

mysqli_stmt_close($stmtTotal);


// ==========================================
// CALCULAR PAGINAÇÃO
// ==========================================

$totalPaginas = max(
    1,
    ceil($totalRegistros / $registrosPorPagina)
);

if ($paginaAtual > $totalPaginas) {
    $paginaAtual = $totalPaginas;
}

$inicio = ($paginaAtual - 1) * $registrosPorPagina;


// ==========================================
// BUSCAR RECLAMAÇÕES
// ==========================================

$sql = "
    SELECT
        s.recid,
        s.rectipoproblema,
        s.recrua,
        s.recnumero,
        s.recbairro,
        s.recstatusreclamacao,
        s.recdatacriacao,
        s.usuid,
        u.usunome

    FROM reclamacoes s

    INNER JOIN usuarios u
        ON s.usuid = u.usuid

    $whereSQL

    ORDER BY s.recid DESC

    LIMIT ?, ?
";

$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Erro na consulta das reclamações: " . mysqli_error($con));
}


// ==========================================
// PARÂMETROS + PAGINAÇÃO
// ==========================================

$parametrosConsulta = $parametros;
$tiposConsulta = $tipos . "ii";

$parametrosConsulta[] = $inicio;
$parametrosConsulta[] = $registrosPorPagina;

mysqli_stmt_bind_param(
    $stmt,
    $tiposConsulta,
    ...$parametrosConsulta
);

mysqli_stmt_execute($stmt);

$resultadoreclamacoes = mysqli_stmt_get_result($stmt);

if (!$resultadoreclamacoes) {
    die("Erro na consulta das reclamações: " . mysqli_error($con));
}

mysqli_stmt_close($stmt);

?>


<!DOCTYPE html>

<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="adm.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>Detalhe Reclamação</title>
</head>


<body>

    <div class="container-geral">
       <div class="menu-lateral">
            <aside class="sidebar">

                <div class="logo">
                    <i class="bi bi-shield-check"></i>
                    <span>Reclamações</span>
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

                    <a href="recadm.php" class="ativo">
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
        <div class="adm-rec">
            <h1 style="margin-left: 6px; color:#142957; font-size: 32px;" >Reclamações</h1>
            <div class="voltar-paginas">
                <a href="dashboard.php">Dashboard</a> <i class="bi bi-arrow-right-short"></i>
                <a href="recadm.php">Reclamações</a>
            </div>

            <div class="dados">
                <div class="card-recadm">
                    <i  class="bi bi-tools icon-azul"></i>
                    <div class="separar-card">
                         <h4 style="color:blue;"> <?php echo $totalReclamacoes;?> </h4>  <label> Total de</label>  <p>Reclamações</p> 
                    </div>
                </div>

                <div class="card-recadm">
                    <i  class="bi bi-clock-fill icon-vermelho"></i>
                    <div class="separar-card">
                         <h4 style="color: #b01111; "> <?php echo $totRec_em_analise; ?> </h4>  <label> Em </label>  <p>Análise</p>
                    </div>
                </div>

                <div class="card-recadm">
                    <i class="bi bi-dash-circle-dotted icon-amarelo"></i>
                    <div class="separar-card">
                         <h4 style="color: #ea9708;"> <?php echo $totRec_em_andamento ?> </h4> <label> Em</label>  <p>Andamento</p> 
                    </div>
                </div>

                <div class="card-recadm">
                    <i class="bi bi-check-lg icon-verde"></i>
                    <div class="separar-card">
                         <h4 style="color: green;"> <?php echo $totRec_concluido ?> </h4> <label> Concluídas </label> 
                    </div>
                </div>
            </div>
            
            <div class="container-filtrar">

                <!-- USUÁRIO -->
                <div class="container-input">
                    <label for="usuario">Usuário</label>

                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        placeholder="Digite o usuário"
                        value="<?= htmlspecialchars($filtroUsuario) ?>"
                    >
                </div>


                <!-- TIPO -->
                <div class="container-input">
                    <label for="tipo">Tipo</label>

                    <select name="tipo" id="tipo">

                        <option value="">Todos</option>

                        <option value="Buraco"
                            <?= $filtroTipo === 'Buraco' ? 'selected' : '' ?>>
                            Buraco
                        </option>

                        <option value="Mato alto"
                            <?= $filtroTipo === 'Mato alto' ? 'selected' : '' ?>>
                            Mato alto
                        </option>

                        <option value="Iluminação pública"
                            <?= $filtroTipo === 'Iluminação pública' ? 'selected' : '' ?>>
                            Iluminação pública
                        </option>

                        <option value="Entulho"
                            <?= $filtroTipo === 'Entulho' ? 'selected' : '' ?>>
                            Entulho
                        </option>

                    </select>
                </div>


                <!-- STATUS -->
                <div class="container-input">

                    <label for="status">Status</label>

                    <select name="status" id="status">

                        <option value="">Todos</option>

                        <option value="em andamento"
                            <?= $filtroStatus === 'em andamento' ? 'selected' : '' ?>>
                            Em Andamento
                        </option>

                        <option value="concluido"
                            <?= $filtroStatus === 'concluido' ? 'selected' : '' ?>>
                            Concluído
                        </option>

                        <option value="analise"
                            <?= $filtroStatus === 'analise' ? 'selected' : '' ?>>
                            Em análise
                        </option>

                    </select>

                </div>


                <!-- DATA -->
                <div class="container-input">

                    <label for="data">Data</label>

                    <input
                        type="date"
                        id="data"
                        name="data"
                        value="<?= htmlspecialchars($filtroData) ?>"
                    >

                </div>


                <!-- BOTÃO -->
                <div class="btn-filtrar">

                    <button type="button" onclick="filtrarReclamacoes()">

                        <i class="bi bi-send-fill"></i>

                        <label>Filtrar</label>

                    </button>

                </div>

            </div>

            <div class="reclamacoes">
                <H2 style="color: #014fc4;"> <i class="bi bi-lightbulb"></i> Lista de Reclamações </H2>
                <div class="tabela-scroll">
                    <table class="tabela-reclamacoes">
                        <thead>

                            <tr>


                                <th>Usuário</th>

                                <th>Tipo</th>

                                <th>Local</th>

                                <th>Status</th>

                                <th>Ações</th>

                            </tr>

                        </thead>


                        <tbody>

                        <?php

                        if (mysqli_num_rows($resultadoreclamacoes) > 0) {

                            while ($reclamacao = mysqli_fetch_assoc($resultadoreclamacoes)) {

                                $status = $reclamacao['recstatusreclamacao'];

                                /*
                                ==========================================
                                COR DO STATUS
                                ==========================================
                                */

                                $statusClasse = '';

                                switch (mb_strtolower(trim($status))) {

                                    case 'concluído':
                                    case 'concluido':
                                        $statusClasse = 'status-concluido';
                                        break;

                                    case 'em andamento':
                                        $statusClasse = 'status-andamento';
                                        break;

                                    case 'em análise':
                                    case 'em analise':
                                        $statusClasse = 'status-analise';
                                        break;

                                    case 'negado':
                                    case 'negada':
                                    case 'recusado':
                                    case 'recusada':
                                        $statusClasse = 'status-negado';
                                        break;

                                    default:
                                        $statusClasse = 'status-pendente';
                                        break;
                                }


                                /*
                                ==========================================
                                MONTAR ENDEREÇO
                                ==========================================
                                */

                                $local = $reclamacao['recrua'];

                                if (!empty($reclamacao['recnumero'])) {
                                    $local .= ', ' . $reclamacao['recnumero'];
                                }

                                if (!empty($reclamacao['recbairro'])) {
                                    $local .= ' - ' . $reclamacao['recbairro'];
                                }

                        ?>

                            <tr>

                                <!-- USUÁRIO -->

                                <td>

                                    <div class="usuario">

                                        <div class="avatar">

                                            <i class="bi bi-person-fill"></i>

                                        </div>

                                        <span>
                                            <?= htmlspecialchars($reclamacao['usunome']) ?>
                                        </span>

                                    </div>

                                </td>


                                <!-- TIPO -->

                                <td>
                                    <?= htmlspecialchars($reclamacao['rectipoproblema']) ?>
                                </td>


                                <!-- LOCAL -->

                                <td class="local">

                                    <?= htmlspecialchars($local) ?>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <span class="status <?= $statusClasse ?>">

                                        <i class="bi bi-circle-fill"></i>

                                        <?= htmlspecialchars($status) ?>

                                    </span>

                                </td>


                                <!-- AÇÕES -->

                                <td>

                                    <a
                                        href="detalhes_reclamacao.php?id=<?= $reclamacao['recid'] ?>"
                                        class="btn-visualizar"
                                        title="Ver detalhes"
                                    >

                                        <i class="bi bi-eye"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php

                            }

                        } else {

                        ?>

                            <tr>

                                <td colspan="6" class="sem-resultados">

                                    <i class="bi bi-inbox"></i>

                                    Nenhuma Reclamação encontrada.

                                </td>

                            </tr>

                        <?php

                        }

                        ?>

                        </tbody>

                    </table>
                    <?php if ($totalPaginas > 1): ?>

                        <div class="paginacao">

                            <!-- ANTERIOR -->
                            <?php if ($paginaAtual > 1): ?>

                                <a href="?<?= http_build_query(array_merge($_GET, [
                                    'pagina' => $paginaAtual - 1
                                ])) ?>">
                                    <i class="bi bi-chevron-left"></i>
                                    Anterior
                                </a>

                            <?php endif; ?>


                            <!-- NÚMEROS DAS PÁGINAS -->
                            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>

                                <a
                                    href="?<?= http_build_query(array_merge($_GET, [
                                        'pagina' => $i
                                    ])) ?>"
                                    class="<?= $i == $paginaAtual ? 'pagina-ativa' : '' ?>"
                                >
                                    <?= $i ?>
                                </a>

                            <?php endfor; ?>


                            <!-- PRÓXIMO -->
                            <?php if ($paginaAtual < $totalPaginas): ?>

                                <a href="?<?= http_build_query(array_merge($_GET, [
                                    'pagina' => $paginaAtual + 1
                                ])) ?>">
                                    Próximo
                                    <i class="bi bi-chevron-right"></i>
                                </a>

                            <?php endif; ?>

                        </div>

                    <?php endif; ?>                            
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

<script>

function abrirMenuAdmin() {

    const menu = document.getElementById("dropdownAdmin");

    menu.classList.toggle("ativo");

}


function filtrarReclamacoes() {

    const usuario = document.getElementById("usuario").value;
    const tipo = document.getElementById("tipo").value;
    const status = document.getElementById("status").value;
    const data = document.getElementById("data").value;

    const parametros = new URLSearchParams();

    if (usuario !== '') {
        parametros.set('usuario', usuario);
    }

    if (tipo !== '') {
        parametros.set('tipo', tipo);
    }

    if (status !== '') {
        parametros.set('status', status);
    }

    if (data !== '') {
        parametros.set('data', data);
    }

    parametros.set('pagina', '1');

    window.location.href = 'recadm.php?' + parametros.toString();

}

</script>

</body>
</html>
