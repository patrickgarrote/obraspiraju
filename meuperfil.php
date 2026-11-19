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
// SOMENTE USUÁRIO NORMAL
// ==========================================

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

// ==========================================
// BUSCAR USUÁRIO LOGADO
// ==========================================

$id = $_SESSION['id'];

$sql = "SELECT * FROM usuarios WHERE usuid = ?";
$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Erro na consulta: " . mysqli_error($con));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

if (!$resultado || mysqli_num_rows($resultado) == 0) {
    die("Usuário não encontrado.");
}

$usuario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

// ==========================================
// TOTAL DE RECLAMAÇÕES
// ==========================================

$sql = "SELECT COUNT(*) AS total
        FROM reclamacoes
        WHERE usuid = ?";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$totalReclamacoes = mysqli_fetch_assoc($resultado)['total'];

mysqli_stmt_close($stmt);

// ==========================================
// TOTAL DE SUGESTÕES
// ==========================================

$sql = "SELECT COUNT(*) AS total
        FROM sugestoes
        WHERE usuid = ?";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$totalSugestoes = mysqli_fetch_assoc($resultado)['total'];

mysqli_stmt_close($stmt);

// ==========================================
// RECLAMAÇÕES RESOLVIDAS
// ==========================================

$sql = "SELECT COUNT(*) AS total
        FROM reclamacoes
        WHERE usuid = ?
        AND (
            recstatusreclamacao = 'Resolvida'
            OR recstatusreclamacao = 'resolvida'
            OR recstatusreclamacao = 'Concluído'
            OR recstatusreclamacao = 'concluido'
            OR recstatusreclamacao = 'concluído'
        )";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$totalResolvidas = mysqli_fetch_assoc($resultado)['total'];

mysqli_stmt_close($stmt);

// ==========================================
// SUGESTÕES ACEITAS
// ==========================================

$sql = "SELECT COUNT(*) AS total
        FROM sugestoes
        WHERE usuid = ?
        AND (
            sugstatus = 'Aceita'
            OR sugstatus = 'aceita'
        )";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$totalAceitas = mysqli_fetch_assoc($resultado)['total'];

mysqli_stmt_close($stmt);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=48">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>Meu Perfil</title>
</head>

<body class="body-meuperfil">
    <header>

       <a href="inicio.php"><img class="logo-branca" src="fotos/logotipo.png"> <img class="logo-azul" src="fotos/logotipo azul.png" alt=""></a>

        <div class="navegar-menu">
            <a  href="inicio.php"> Início</a>
            <a href="reclamacoes.php" >Reclamações</a>
            <a href="sugestoes.php">Sugestões</a>
            <a href="historico.php">Histórico</a>
            <a class="ativo" href="meuperfil.php">Meu Perfil</a>
        </div>

        <div class="header-actions">
            <a href="meuperfil.php" class="btn-login">
                <i class="bi bi-person"></i>
                <span class="nome-navbar">
                    <?php echo htmlspecialchars($nomeUsuario); ?>
                </span>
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
<div class="container-meu-perfil">
    <div class="perfis">

        <div class="container-perfil">

            <div class="perfil-topo">

                <img src="fotos/foto_do_usuario.webp">

                <div class="txts-perfil"> 
                    <h1 class="nome-perfil">
                        <?php echo htmlspecialchars($usuario['usunome']); ?>
                    </h1> 
                    <h5 class="txts-perfil2"> Email: <?php echo htmlspecialchars($usuario['usemail']); ?> </h5> 
                    <h5 class="txts-perfil2"> RG: <?php echo htmlspecialchars($usuario['usucpf']); ?> </h5> 
                </div>

            </div>

            <div class="perfil-bottom">
                
                <button type="button" class="btn-entrar" onclick="abrirModalPerfil()"> 
                    Alterar Dados
                </button>
            </div>

        </div>

    </div>

    <div class="perfil-atividade">

        <i class="bi bi-reception-4"></i>
        <label>Suas Atividades</label>

        <br><br>

        <div class="cards-atividade">

            <div class="card1">
                <h3>Reclamações<br>Enviadas</h3>
                <h1><?php echo $totalReclamacoes; ?></h1>
            </div>

            <div class="card1">
                <h3>Sugestões<br>Enviadas</h3>
                <h1><?php echo $totalSugestoes; ?></h1>
            </div>

            <div class="card1">
                <h3>Reclamações<br>Resolvidas</h3>
                <h1><?php echo $totalResolvidas; ?></h1>
            </div>

            <div class="card1">
                <h3>Sugestões<br>Aceitas</h3>
                <h1><?php echo $totalAceitas; ?></h1>
            </div>

        </div>

    </div>

    <div class="container-botoes">
        
        <div class="botoes">
            <a href="historico.php">
                <button class="btn-historico">
                    <i class="bi bi-clock-history"></i>
                    Ver Histórico
                </button>
            </a>

            <a href="reclamacoes.php">
                <button class="btn-historico">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Nova Reclamação
                </button>
            </a>

            <a href="sugestoes.php">
                <button class="btn-historico">
                    <i class="bi bi-lightbulb-fill"></i>
                    Nova Sugestão
                </button>
            </a>
        </div>

        <div class="perfil-botao-sair">
            <a href="logout.php">
                <button class="btn-historico-sair">
                    <i class="bi bi-box-arrow-left"></i>
                    Sair
                </button>
            </a>
        </div> 
    </div>

</div>

<div id="modalPerfil" class="modal-sucesso">

    <div class="card-sucesso">

        <h1>Editar Perfil</h1>

        <form action="editarperfil.php" method="POST">
                <!-- ==============================
                       CAMPOS DO USUÁRIO
                =============================== -->

                <input
                    type="text"
                    name="nome"
                    value="<?php echo htmlspecialchars($usuario['usunome']); ?>"
                    placeholder="Nome"
                    maxlength="60"
                    required
                >

                <br><br>

                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($usuario['usemail']); ?>"
                    placeholder="E-mail"
                    required
                >

                <br><br>

                <input
                    type="text"
                    value="<?php echo htmlspecialchars($usuario['usucpf']); ?>"
                    placeholder="RG"
                    readonly
                >

                <br><br>

                <input
                    type="text"
                    name="cep"
                    value="<?php echo htmlspecialchars($usuario['usucep']); ?>"
                    placeholder="CEP"
                >

                <br><br>

                <input
                    type="text"
                    name="rua"
                    value="<?php echo htmlspecialchars($usuario['usurua']); ?>"
                    placeholder="Rua"
                >

                <br><br>

                <input
                    type="text"
                    name="numero"
                    value="<?php echo htmlspecialchars($usuario['usunumero']); ?>"
                    placeholder="Número"
                >

                <br><br>

                <input
                    type="text"
                    name="bairro"
                    value="<?php echo htmlspecialchars($usuario['usubairro']); ?>"
                    placeholder="Bairro"
                >

                <br><br>

                <button type="submit" class="btn-sucesso">
                    Salvar Alterações
                </button>

                <button
                    type="button"
                    class="btn-sucesso"
                    onclick="fecharModalPerfil()">
                    Cancelar
                </button>

        </form>

    </div>

</div>

    <footer class="footer-perfil">
        <div class="logo-footer">
            <h1>Piraju</h1>
            <label for="">Prefeitura Municipal</label>
        </div>

        <div class="item-footer">
            <i class="bi bi-geo-alt-fill"></i>
            <label for="">Av. Vereador Eduardo Cassanho <br>580 - Jardim do Sol</label>
        </div>
        <div class="item-footer">
            <i class="bi bi-envelope-fill"></i> 
            <label for=""> Chamadosobraspiraju@gmail.com</label>
        </div>

        <div class="item-footer">
            <i class="bi bi-telephone-fill"></i>
            <label for="">  (14) 3305-9034</label>
        </div>

        <div class="item-footer">
            <label for="">2026 - Sistema de Gestão de Obras</label>
        </div>
    </footer>

<script>
function abrirModalPerfil(){
    document.getElementById("modalPerfil").style.display = "flex";
}

function fecharModalPerfil(){
    document.getElementById("modalPerfil").style.display = "none";
}
</script>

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
