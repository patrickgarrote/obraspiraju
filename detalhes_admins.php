<?php

require_once("verifica_login.php");

// ==========================================================
// SOMENTE ADMINISTRADOR PODE ACESSAR
// ==========================================================

if (!isset($_SESSION['adminid'])) {
    header("Location: inicio.php");
    exit;
}

// ==========================================================
// CONEXÃO COM O BANCO
// ==========================================================

$host = "localhost";
$user = "root";
$password = "";
$banco = "chamados_piraju";

$con = mysqli_connect($host, $user, $password, $banco);

if (!$con) {
    die("Erro na conexão: " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8mb4");

// ==========================================================
// PEGAR ID DO ADMINISTRADOR PELA URL
// ==========================================================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    mysqli_close($con);
    header("Location: admins.php");
    exit;
}

$idadmin = (int) $_GET['id'];

// ==========================================================
// ID DO ADMINISTRADOR LOGADO
// ==========================================================

$idAdminLogado = (int) $_SESSION['adminid'];

// ==========================================================
// VERIFICAR PERMISSÃO DO ADMINISTRADOR LOGADO
// ==========================================================

$sqlPermissao = "
    SELECT admintipo
    FROM admins
    WHERE adminid = ?
    LIMIT 1
";

$stmtPermissao = mysqli_prepare($con, $sqlPermissao);

if (!$stmtPermissao) {
    die("Erro ao verificar permissão: " . mysqli_error($con));
}

mysqli_stmt_bind_param(
    $stmtPermissao,
    "i",
    $idAdminLogado
);

mysqli_stmt_execute($stmtPermissao);

$resultadoPermissao = mysqli_stmt_get_result($stmtPermissao);

if (!$resultadoPermissao || mysqli_num_rows($resultadoPermissao) == 0) {

    mysqli_stmt_close($stmtPermissao);
    mysqli_close($con);

    header("Location: inicio.php");
    exit;
}

$adminLogado = mysqli_fetch_assoc($resultadoPermissao);

mysqli_stmt_close($stmtPermissao);

// ==========================================================
// VERIFICAR SE É SUPER ADMIN
// ==========================================================

if (trim($adminLogado['admintipo']) !== 'Super Admin') {

    $semPermissao = true;

} else {

    $semPermissao = false;
}

// ==========================================================
// BUSCAR ADMINISTRADOR QUE SERÁ EXIBIDO
// ==========================================================

$sqlAdmin = "
    SELECT *
    FROM admins
    WHERE adminid = ?
    LIMIT 1
";

$stmtAdmin = mysqli_prepare($con, $sqlAdmin);

if (!$stmtAdmin) {
    die("Erro ao buscar administrador: " . mysqli_error($con));
}

mysqli_stmt_bind_param(
    $stmtAdmin,
    "i",
    $idadmin
);

mysqli_stmt_execute($stmtAdmin);

$resultadoAdmin = mysqli_stmt_get_result($stmtAdmin);

if (!$resultadoAdmin || mysqli_num_rows($resultadoAdmin) == 0) {

    mysqli_stmt_close($stmtAdmin);
    mysqli_close($con);

    header("Location: admins.php");
    exit;
}

$administrador = mysqli_fetch_assoc($resultadoAdmin);

mysqli_stmt_close($stmtAdmin);

// ==========================================================
// ATUALIZAR ADMINISTRADOR
// ==========================================================

if (!$semPermissao && isset($_POST['atualizar_adm'])) {

    $novo_tipo = $_POST['novo_tipo_adm'] ?? '';
    $novo_status = $_POST['novo_status_adm'] ?? '';

    if ($novo_tipo === '' || $novo_status === '') {
        die("Selecione o tipo e o status do administrador.");
    }

    // Não permite deixar o próprio Super Admin sem privilégio
    if (
        $idadmin === $idAdminLogado &&
        $novo_tipo !== 'Super Admin'
    ) {
        die("Você não pode remover o próprio privilégio de Super Admin.");
    }

    $sqlUpdate = "
        UPDATE admins
        SET admintipo = ?,
            adminstatus = ?
        WHERE adminid = ?
    ";

    $stmtUpdate = mysqli_prepare($con, $sqlUpdate);

    if (!$stmtUpdate) {
        die("Erro ao preparar atualização: " . mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $stmtUpdate,
        "ssi",
        $novo_tipo,
        $novo_status,
        $idadmin
    );

    if (mysqli_stmt_execute($stmtUpdate)) {

        mysqli_stmt_close($stmtUpdate);
        mysqli_close($con);

        header("Location: admins.php");
        exit;

    } else {

        die(
            "Erro ao atualizar administrador: " .
            mysqli_stmt_error($stmtUpdate)
        );
    }
}

// ==========================================================
// EXCLUIR ADMINISTRADOR
// ==========================================================

if (!$semPermissao && isset($_POST['excluir_adm'])) {

    // Impede excluir a própria conta
    if ($idadmin === $idAdminLogado) {
        die("Você não pode excluir o próprio administrador.");
    }

    $sqlExcluir = "
        DELETE FROM admins
        WHERE adminid = ?
    ";

    $stmtExcluir = mysqli_prepare($con, $sqlExcluir);

    if (!$stmtExcluir) {
        die("Erro ao preparar exclusão: " . mysqli_error($con));
    }

    mysqli_stmt_bind_param(
        $stmtExcluir,
        "i",
        $idadmin
    );

    if (mysqli_stmt_execute($stmtExcluir)) {

        mysqli_stmt_close($stmtExcluir);
        mysqli_close($con);

        header("Location: admins.php");
        exit;

    } else {

        die(
            "Erro ao excluir administrador: " .
            mysqli_stmt_error($stmtExcluir)
        );
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="detalhes.css?v=12">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"rel="stylesheet">
    <title>Detalhes Administradores</title>
</head>

<body>

<?php if ($semPermissao): ?>

    <div class="modal-permissao" id="modalPermissao">

        <div class="modal-permissao-conteudo">

            <div class="modal-icone">
                <i class="bi bi-shield-lock-fill"></i>
            </div>

            <h2>Acesso restrito</h2>

            <p>
                Você precisa ser
                <strong>Super Admin</strong>
                para acessar esta página.
            </p>

            <button onclick="voltarInicio()">

                <i class="bi bi-arrow-left"></i>

                Voltar

            </button>

        </div>

    </div>

    <script>

        function voltarInicio() {

            window.location.href = "inicio.php";

        }

    </script>

<?php else: ?>

    <div class="container-geral">


        <div class="menu-lateral">

            <aside class="sidebar">

                <div class="logo">

                    <i class="bi bi-shield-check"></i>

                    <span>Sugestões</span>

                </div>


                <!-- MENU -->

                <nav class="menu">

                    <a href="inicio.php">

                        <i class="bi bi-house-door-fill"></i>

                        <span>Início</span>

                    </a>


                    <a href="dashboard.php">

                        <i class="bi bi-grid"></i>

                        <span>Dashboard</span>

                    </a>


                    <a href="recadm.php">

                        <i class="bi bi-wrench"></i>

                        <span>Reclamações</span>

                    </a>


                    <a href="sugadm.php">

                        <i class="bi bi-lightbulb"></i>

                        <span>Sugestões</span>

                    </a>


                    <a href="admins.php" class="ativo">

                        <i class="bi bi-person-badge"></i>

                        <span>Admins</span>

                    </a>

                </nav>


                <!-- ADMIN LOGADO -->

                <div class="admin">

                    <div class="admin-foto">

                        <i class="bi bi-person"></i>

                    </div>


                    <div class="admin-info">

                        <strong>

                            <?php
                            echo htmlspecialchars(
                                $_SESSION['adminnome'] ?? ''
                            );
                            ?>

                        </strong>


                        <small>

                            <?php
                            echo htmlspecialchars(
                                $_SESSION['admintipo'] ?? ''
                            );
                            ?>

                        </small>

                    </div>


                    <!-- BOTÃO DROPDOWN -->

                    <button
                        class="btn-dropdown"
                        onclick="abrirMenuAdmin()"
                        type="button"
                    >

                        <i class="bi bi-chevron-down"></i>

                    </button>


                    <!-- DROPDOWN -->

                    <div
                        class="dropdown-admin"
                        id="dropdownAdmin"
                    >

                        <a href="logout.php">

                            <i class="bi bi-box-arrow-right"></i>

                            Sair

                        </a>

                    </div>

                </div>

            </aside>

        </div>


        <!-- =================================================
             DETALHES DO ADMINISTRADOR
        ================================================== -->

        <div class="detalhes-adm">

            <h1 style="margin-left: 6px;">

                Detalhes Do Administrador
                #<?php echo $idadmin; ?>

            </h1>


            <!-- BREADCRUMB -->

            <div class="voltar-paginas">

                <a href="dashboard.php">
                    DashBoard
                </a>

                <i class="bi bi-arrow-right-short"></i>


                <a href="admins.php">
                    Admins
                </a>

                <i class="bi bi-arrow-right-short"></i>


                <a href="detalhes_admins.php?id=<?php echo $idadmin; ?>">

                    Detalhes do Administrador
                    #<?php echo $idadmin; ?>

                </a>

            </div>


            <!-- =================================================
                 INFORMAÇÕES DO ADMINISTRADOR
            ================================================== -->

            <div class="info-adm">

                <img
                    src="fotos/foto_do_usuario.webp"
                    alt="Foto do administrador"
                >


                <div class="info">

                    <h1>

                        <?php
                        echo htmlspecialchars(
                            $administrador['adminnome']
                        );
                        ?>

                    </h1>


                    <h5
                        style="color: #014fc4;"
                        class="txts-perfil2"
                    >

                        <i class="bi bi-envelope-fill"></i>

                        Email:

                        <?php
                        echo htmlspecialchars(
                            $administrador['adminemail']
                        );
                        ?>

                    </h5>


                    <h5 class="txts-perfil2">

                        <i
                            style="color: #014fc4;"
                            class="bi bi-telephone-fill"
                        ></i>

                        <?php
                        echo htmlspecialchars(
                            $administrador['admincpf']
                        );
                        ?>

                    </h5>

                </div>


                <!-- TIPO -->

                <div class="status">

                    <div class="card-adm">

                        <label>

                            <i class="bi bi-person-fill"></i>

                        </label>


                        <strong>

                            <label>

                                <?php
                                echo htmlspecialchars(
                                    $administrador['admintipo']
                                );
                                ?>

                            </label>

                        </strong>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 ATUALIZAR ADMINISTRADOR
            ================================================== -->

            <div class="atualizar-rec">

                <h2 style="color: #014fc4;">

                    <i class="bi bi-pen-fill"></i>

                    Atualizar Administrador

                </h2>


                <div class="separar">


                    <!-- FORMULÁRIO ATUALIZAR -->

                    <form method="POST">

                        <!-- TIPO -->

                        <div class="atualizar-status-container">

                            <div class="atualizar-status">

                                <label>
                                    Tipo do administrador
                                </label>


                                <select
                                    name="novo_tipo_adm"
                                    required
                                >

                                    <option
                                        value="Administrador"

                                        <?php

                                        if (
                                            $administrador['admintipo']
                                            === 'Administrador'
                                        ) {
                                            echo 'selected';
                                        }

                                        ?>
                                    >

                                        Administrador

                                    </option>


                                    <option
                                        value="Super Admin"

                                        <?php

                                        if (
                                            $administrador['admintipo']
                                            === 'Super Admin'
                                        ) {
                                            echo 'selected';
                                        }

                                        ?>
                                    >

                                        Super Admin

                                    </option>

                                </select>

                            </div>

                            <!-- STATUS -->

                            <div class="atualizar-status">

                                <label>
                                    Status do administrador
                                </label>


                                <select
                                    name="novo_status_adm"
                                    required
                                >

                                    <option
                                        value="Ativo"

                                        <?php

                                        if (
                                            $administrador['adminstatus']
                                            === 'Ativo'
                                        ) {
                                            echo 'selected';
                                        }

                                        ?>
                                    >

                                        Ativo

                                    </option>


                                    <option
                                        value="Inativo"

                                        <?php

                                        if (
                                            $administrador['adminstatus']
                                            === 'Inativo'
                                        ) {
                                            echo 'selected';
                                        }

                                        ?>
                                    >

                                        Inativo

                                    </option>
                                </select>
                            </div>
                        </div>


                        <!-- BOTÃO ATUALIZAR -->

                        <div class="btn-atualizar-adm">

                            <button name="atualizar_adm" type="submit">
                                <i class="bi bi-check-lg"></i>
                                Atualizar Administrador
                            </button>

                            </form>

                            <form method="POST" id="formExcluir">

                                <input type="hidden" name="excluir_adm" value="1">

                                <button
                                    type="button"
                                    class="btn-excluir"
                                    onclick="abrirModal()"
                                >

                                    <i class="bi bi-trash-fill"></i>
                                    Excluir Administrador

                                </button>

                            </form>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>




    <div id="modalExcluir" class="modal-excluir">

        <div class="modal-conteudo">

            <div class="modal-icone">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>

            <h2> Excluir administrador? </h2>

            <p>

                Tem certeza que deseja excluir
                este administrador?

                <br>

                Essa ação não poderá ser desfeita.

            </p>


            <div class="modal-botoes">

                <button
                    type="button"
                    class="btn-cancelar"
                    onclick="fecharModal()"
                >

                    Cancelar

                </button>


                <button
                    type="button"
                    class="btn-confirmar"
                    onclick="confirmarExclusao()"
                >

                    <i class="bi bi-trash-fill"></i>

                    Excluir

                </button>

            </div>

        </div>

    </div>


    <!-- =====================================================
         JAVASCRIPT
    ====================================================== -->

    <script>

        function abrirModal() {

            document.getElementById(
                "modalExcluir"
            ).style.display = "flex";

        }


        function fecharModal() {

            document.getElementById(
                "modalExcluir"
            ).style.display = "none";

        }


        function confirmarExclusao() {

            document.getElementById(
                "formExcluir"
            ).submit();

        }


        function abrirMenuAdmin() {

            const menu =
                document.getElementById(
                    "dropdownAdmin"
                );

            menu.classList.toggle("ativo");

        }

    </script>

<?php endif; ?>

</body>

</html>
