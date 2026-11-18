<?php
require_once("verifica_login.php");

// ==========================================
// SOMENTE ADMINISTRADOR
// ==========================================

if (!isset($_SESSION['adminid'])) {
    header("Location: inicio.php");
    exit;
}


// ===============================
// CONEXÃO COM O BANCO DE DADOS
// ===============================

$host = "localhost";
$user = "root";
$password = "";
$banco = "chamados_piraju";

$con = mysqli_connect($host, $user, $password, $banco);

if (!$con) {
    die("Erro na conexão: " . mysqli_connect_error());
}


// ===============================
// BUSCAR ADMINISTRADOR
// ===============================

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



/* ==========================================
   FILTROS
========================================== */

$filtroUsuario = isset($_GET['usuario']) ? trim($_GET['usuario']) : '';
$filtroTipo = isset($_GET['tipo']) ? trim($_GET['tipo']) : '';
$filtroStatus = isset($_GET['status']) ? trim($_GET['status']) : '';
$filtroData = isset($_GET['data']) ? trim($_GET['data']) : '';

/* ==========================================
   PAGINAÇÃO
========================================== */

$registrosPorPagina = 15;

$paginaAtual = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;

if ($paginaAtual < 1) {
    $paginaAtual = 1;
}


/* ==========================================
   CONDIÇÕES DOS FILTROS
========================================== */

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

    $where[] = "s.sugtiposugestao = ?";
    $parametros[] = $filtroTipo;
    $tipos .= "s";
}


// FILTRO POR STATUS
if ($filtroStatus !== '') {

    if ($filtroStatus === 'concluido') {

        $where[] = "LOWER(s.sugstatus) IN ('concluido', 'concluído')";

    } elseif ($filtroStatus === 'analise') {

        $where[] = "LOWER(s.sugstatus) IN ('em analise', 'em análise')";

    } else {

        $where[] = "LOWER(s.sugstatus) = ?";
        $parametros[] = strtolower($filtroStatus);
        $tipos .= "s";
    }
}


// FILTRO POR DATA
if ($filtroData !== '') {

    $where[] = "DATE(s.sugdatacriacao) = ?";
    $parametros[] = $filtroData;
    $tipos .= "s";
}


/* ==========================================
   MONTAR WHERE
========================================== */

$whereSQL = '';

if (count($where) > 0) {
    $whereSQL = " WHERE " . implode(" AND ", $where);
}


/* ==========================================
   TOTAL DE SUGESTÕES
========================================== */

$sql = "SELECT COUNT(*) AS total FROM sugestoes";

$resultado = mysqli_query($con, $sql);

$totalsugestoes = mysqli_fetch_assoc($resultado)['total'];


/* ==========================================
   TOTAL EM ANÁLISE
========================================== */

$sql = "
    SELECT COUNT(*) AS total
    FROM sugestoes
    WHERE LOWER(sugstatus) IN ('em analise', 'em análise')
";

$resultado = mysqli_query($con, $sql);

$totsug_em_analise = mysqli_fetch_assoc($resultado)['total'];


/* ==========================================
   TOTAL CONCLUÍDAS
========================================== */

$sql = "
    SELECT COUNT(*) AS total
    FROM sugestoes
    WHERE LOWER(sugstatus) IN ('concluido', 'concluído')
";

$resultado = mysqli_query($con, $sql);

$totsug_concluido = mysqli_fetch_assoc($resultado)['total'];


/* ==========================================
   TOTAL EM ANDAMENTO
========================================== */

$sql = "
    SELECT COUNT(*) AS total
    FROM sugestoes
    WHERE LOWER(sugstatus) = 'em andamento'
";

$resultado = mysqli_query($con, $sql);

$totsug_em_andamento = mysqli_fetch_assoc($resultado)['total'];


/* ==========================================
   CONTAR RESULTADOS DOS FILTROS
========================================== */

$sqlTotal = "
    SELECT COUNT(*) AS total
    FROM sugestoes s
    INNER JOIN usuarios u
        ON s.usuid = u.usuid
    $whereSQL
";

$stmtTotal = mysqli_prepare($con, $sqlTotal);

if (!$stmtTotal) {
    die("Erro ao contar sugestões: " . mysqli_error($con));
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


/* ==========================================
   CALCULAR PÁGINAS
========================================== */

$totalPaginas = max(
    1,
    ceil($totalRegistros / $registrosPorPagina)
);

if ($paginaAtual > $totalPaginas) {
    $paginaAtual = $totalPaginas;
}

$inicio = ($paginaAtual - 1) * $registrosPorPagina;


/* ==========================================
   BUSCAR SUGESTÕES
========================================== */

$sql = "
    SELECT
        s.sugid,
        s.sugtiposugestao,
        s.sugrua,
        s.sugnumero,
        s.sugbairro,
        s.sugstatus,
        s.sugdatacriacao,
        s.usuid,
        u.usunome

    FROM sugestoes s

    INNER JOIN usuarios u
        ON s.usuid = u.usuid

    $whereSQL

    ORDER BY s.sugid DESC

    LIMIT ?, ?
";

$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Erro na consulta das sugestões: " . mysqli_error($con));
}


/* ==========================================
   PARÂMETROS + PAGINAÇÃO
========================================== */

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

$resultadoSugestoes = mysqli_stmt_get_result($stmt);

if (!$resultadoSugestoes) {
    die("Erro na consulta das sugestões: " . mysqli_error($con));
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
    <title>Sugestões</title>
</head>


<body>

    <div class="container-geral">
       <div class="menu-lateral">
            <aside class="sidebar">

                <div class="logo">
                    <i class="bi bi-shield-check"></i>
                    <span>Sugestões</span>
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

                    <a href="recadm.php" >
                        <i class="bi bi-wrench"></i>
                        <span>Reclamações</span>
                    </a>

                    <a href="sugadm.php" class="ativo">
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
            <h1 style="margin-left: 6px; color:#142957; font-size: 32px;" >Sugesões</h1>
            <div class="voltar-paginas">
                <a href="dashboard.php">Dashboard</a> <i class="bi bi-arrow-right-short"></i>
                <a href="sugadm.php">Sugestões</a>
            </div>

            <div class="dados">
                <div class="card-recadm">
                    <i  class="bi bi-tools icon-azul"></i>
                    <div class="separar-card">
                         <h4 style="color:blue;"> <?php echo $totalsugestoes;?> </h4>  <label> Total de</label>  <p>Sugestões</p> 
                    </div>
                </div>

                <div class="card-recadm">
                    <i  class="bi bi-clock-fill icon-vermelho"></i>
                    <div class="separar-card">
                         <h4 style="color: #b01111; "> <?php echo $totsug_em_analise; ?> </h4>  <label> Em </label>  <p>Análise</p>
                    </div>
                </div>

                <div class="card-recadm">
                    <i class="bi bi-dash-circle-dotted icon-amarelo"></i>
                    <div class="separar-card">
                         <h4 style="color: #ea9708;"> <?php echo $totsug_em_andamento ?> </h4> <label> Em</label>  <p>Andamento</p> 
                    </div>
                </div>

                <div class="card-recadm">
                    <i class="bi bi-check-lg icon-verde"></i>
                    <div class="separar-card">
                         <h4 style="color: green;"> <?php echo $totsug_concluido ?> </h4> <label> Concluídas </label> 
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

                        <option value="Praças"
                            <?= $filtroTipo === 'Praças' ? 'selected' : '' ?>>
                            Praças
                        </option>

                        <option value="Lazer"
                            <?= $filtroTipo === 'Lazer' ? 'selected' : '' ?>>
                            Lazer
                        </option>

                        <option value="Iluminação pública"
                            <?= $filtroTipo === 'Iluminação pública' ? 'selected' : '' ?>>
                            Iluminação pública
                        </option>

                        <option value="Outros"
                            <?= $filtroTipo === 'Outros' ? 'selected' : '' ?>>
                            Outros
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

                    <button type="button" onclick="filtrarSugestoes()">

                        <i class="bi bi-send-fill"></i>

                        <label>Filtrar</label>

                    </button>

                </div>

            </div>

            <div class="sugestoes">
                <H2 style="color: #014fc4;"> <i class="bi bi-lightbulb"></i> Lista de Sugestões </H2>
                <div class="tabela-scroll">

                    <table class="tabela-sugestoes">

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

                        if (mysqli_num_rows($resultadoSugestoes) > 0) {

                            while ($sugestao = mysqli_fetch_assoc($resultadoSugestoes)) {

                                $status = $sugestao['sugstatus'];

                                /*
                                ==========================================
                                COR DO STATUS
                                ==========================================
                                */

                                $statusClasse = '';

                                switch (mb_strtolower($status)) {

                                    case 'Concluído':
                                    case 'concluído':
                                    case 'concluido':
                                    case 'CONCLUÍDO':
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

                                $local = $sugestao['sugrua'];

                                if (!empty($sugestao['sugnumero'])) {
                                    $local .= ', ' . $sugestao['sugnumero'];
                                }

                                if (!empty($sugestao['sugbairro'])) {
                                    $local .= ' - ' . $sugestao['sugbairro'];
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
                                            <?= htmlspecialchars($sugestao['usunome']) ?>
                                        </span>

                                    </div>

                                </td>


                                <!-- TIPO -->

                                <td>
                                    <?= htmlspecialchars($sugestao['sugtiposugestao']) ?>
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
                                        href="detalhes_sugestao.php?id=<?= $sugestao['sugid'] ?>"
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

                                    Nenhuma sugestão encontrada.

                                </td>

                            </tr>

                        <?php

                        }

                        ?>

                        </tbody>

                    </table>
                    <?php if ($totalPaginas > 1): ?>

                        <div class="paginacao">

                            <?php if ($paginaAtual > 1): ?>

                                <a href="?<?= http_build_query(array_merge($_GET, [
                                    'pagina' => $paginaAtual - 1
                                ])) ?>">

                                    <i class="bi bi-chevron-left"></i>
                                    Anterior

                                </a>

                            <?php endif; ?>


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


function filtrarSugestoes() {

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

    // Sempre começa na primeira página ao filtrar
    parametros.set('pagina', '1');

    window.location.href =
        'sugadm.php?' + parametros.toString();

}

</script>

</body>
</html>
