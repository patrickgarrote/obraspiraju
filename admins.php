<?php

require_once("verifica_login.php");

// ==========================================================
// SOMENTE SUPER ADMIN PODE ACESSAR
// ==========================================================

if (!isset($_SESSION['adminid'])) {
    header("Location: inicio.php");
    exit;
}

// ==========================================================
// CONEXÃO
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
// VERIFICAR SE É SUPER ADMIN
// ==========================================================

$idAdminLogado = $_SESSION['adminid'];

$sqlPermissao = "SELECT admintipo FROM admins WHERE adminid = ? LIMIT 1";

$stmtPermissao = mysqli_prepare($con, $sqlPermissao);

if (!$stmtPermissao) {
    die("Erro ao verificar permissão: " . mysqli_error($con));
}

mysqli_stmt_bind_param($stmtPermissao, "i", $idAdminLogado);
mysqli_stmt_execute($stmtPermissao);

$resultadoPermissao = mysqli_stmt_get_result($stmtPermissao);

if (!$resultadoPermissao || mysqli_num_rows($resultadoPermissao) == 0) {
    header("Location: inicio.php");
    exit;
}

$adminLogado = mysqli_fetch_assoc($resultadoPermissao);

mysqli_stmt_close($stmtPermissao);

// Se não for Super Admin
if (trim($adminLogado['admintipo']) !== 'Super Admin') {

    $semPermissao = true;

} else {

    $semPermissao = false;

}

// ==========================================================
// VALIDAR CPF
// ==========================================================

function validarCPF($cpf) {

    $cpf = preg_replace('/\D/', '', $cpf);

    if (strlen($cpf) != 11) {
        return false;
    }

    // Impedir CPFs com todos os números iguais
    if (preg_match('/^(\d)\1{10}$/', $cpf)) {
        return false;
    }

    // Primeiro dígito verificador
    for ($i = 0, $soma = 0; $i < 9; $i++) {
        $soma += intval($cpf[$i]) * (10 - $i);
    }

    $resto = ($soma * 10) % 11;

    if ($resto == 10) {
        $resto = 0;
    }

    if ($resto != intval($cpf[9])) {
        return false;
    }

    // Segundo dígito verificador
    for ($i = 0, $soma = 0; $i < 10; $i++) {
        $soma += intval($cpf[$i]) * (11 - $i);
    }

    $resto = ($soma * 10) % 11;

    if ($resto == 10) {
        $resto = 0;
    }

    if ($resto != intval($cpf[10])) {
        return false;
    }

    return true;
}

// ==========================================================
// CADASTRAR NOVO ADMINISTRADOR
// ==========================================================

$erroNome = "";
$erroCpf = "";
$erroCadastro = "";

$nome = "";
$email = "";
$cpf = "";

if (isset($_POST['cadastrar_admin'])) {

    $nome = trim($_POST['adminnome'] ?? '');
    $email = trim($_POST['adminemail'] ?? '');
    $cpf = preg_replace('/\D/', '', $_POST['admincpf'] ?? '');

    $senhaTexto = $_POST['adminsenha'] ?? '';
    $tipo = $_POST['admintipo'] ?? '';
    $status = $_POST['adminstatus'] ?? '';

    // ======================================================
    // VALIDAR CAMPOS OBRIGATÓRIOS
    // ======================================================

    if (
        $nome == '' ||
        $email == '' ||
        $cpf == '' ||
        $senhaTexto == '' ||
        $tipo == '' ||
        $status == ''
    ) {
        $erroCadastro = "Preencha todos os campos.";
    }

    // ======================================================
    // VALIDAR NOME
    // ======================================================

    if ($nome != '') {

        if (!preg_match("/^[\p{L}\s'-]+$/u", $nome)) {

            $erroNome = "O nome não pode conter números ou caracteres inválidos.";

        }
    }

    // ======================================================
    // VALIDAR CPF
    // ======================================================

    if ($cpf != '' && !validarCPF($cpf)) {

        $erroCpf = "X CPF inválido.";

    }

    // ======================================================
    // VALIDAR EMAIL
    // ======================================================

    if ($email != '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $erroCadastro = "E-mail inválido.";

    }

    // ======================================================
    // VERIFICAR SE CPF JÁ EXISTE
    // ======================================================

    if ($erroNome == '' && $erroCpf == '' && $erroCadastro == '') {

        $sqlVerifica = "SELECT adminid FROM admins WHERE admincpf = ? LIMIT 1";

        $stmtVerifica = mysqli_prepare($con, $sqlVerifica);

        if (!$stmtVerifica) {

            $erroCadastro = "Não foi possível verificar o CPF.";

        } else {

            mysqli_stmt_bind_param($stmtVerifica, "s", $cpf);

            if (!mysqli_stmt_execute($stmtVerifica)) {

                $erroCadastro = "Erro ao verificar o CPF.";

            } else {

                $resultadoVerifica = mysqli_stmt_get_result($stmtVerifica);

                if (mysqli_num_rows($resultadoVerifica) > 0) {

                    $erroCpf = "Este CPF já está cadastrado.";

                }
            }

            mysqli_stmt_close($stmtVerifica);
        }
    }

    // ======================================================
    // CADASTRAR ADMINISTRADOR
    // SOMENTE SE NÃO EXISTIR NENHUM ERRO
    // ======================================================

    if (
        $erroNome == '' &&
        $erroCpf == '' &&
        $erroCadastro == ''
    ) {

        $senha = password_hash($senhaTexto, PASSWORD_DEFAULT);

        $sqlCadastrar = "INSERT INTO admins
        (
            adminnome,
            adminemail,
            admincpf,
            admintipo,
            adminstatus,
            adminsenha
        )
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmtCadastrar = mysqli_prepare($con, $sqlCadastrar);

        if (!$stmtCadastrar) {

            $erroCadastro = "Não foi possível preparar o cadastro.";

        } else {

            mysqli_stmt_bind_param(
                $stmtCadastrar,
                "ssssss",
                $nome,
                $email,
                $cpf,
                $tipo,
                $status,
                $senha
            );

            if (mysqli_stmt_execute($stmtCadastrar)) {

                mysqli_stmt_close($stmtCadastrar);

                header("Location: admins.php");
                exit;

            } else {

                $erroCadastro = "Não foi possível cadastrar o administrador.";

                mysqli_stmt_close($stmtCadastrar);
            }
        }
    }
}

// ==========================================================
// ADMINISTRADOR LOGADO
// ==========================================================

$id = $_SESSION['adminid'];

$sql = "SELECT *
        FROM admins
        WHERE adminid = ?
        LIMIT 1";

$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Erro ao buscar administrador: " . mysqli_error($con));
}

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$resultadoAdmin = mysqli_stmt_get_result($stmt);

if (!$resultadoAdmin || mysqli_num_rows($resultadoAdmin) == 0) {

    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}

$usuario = mysqli_fetch_assoc($resultadoAdmin);

mysqli_stmt_close($stmt);

// ==========================================================
// TOTAL DE ADMINS
// ==========================================================

$sql = "SELECT COUNT(*) AS total
        FROM admins
        WHERE admintipo IN ('Administrador', 'Super Admin')";

$resultado = mysqli_query($con, $sql);

if (!$resultado) {
    die("Erro ao contar admins: " . mysqli_error($con));
}

$totaladmins = mysqli_fetch_assoc($resultado)['total'];

// ==========================================================
// ADMINS ATIVOS
// ==========================================================

$sql = "SELECT COUNT(*) AS total
        FROM admins
        WHERE LOWER(adminstatus) = 'ativo'";

$resultado = mysqli_query($con, $sql);

if (!$resultado) {
    die("Erro ao contar admins ativos: " . mysqli_error($con));
}

$total_Admins_Ativos = mysqli_fetch_assoc($resultado)['total'];

// ==========================================================
// ADMINS INATIVOS
// ==========================================================

$sql = "SELECT COUNT(*) AS total
        FROM admins
        WHERE LOWER(adminstatus) = 'inativo'";

$resultado = mysqli_query($con, $sql);

if (!$resultado) {
    die("Erro ao contar admins inativos: " . mysqli_error($con));
}

$total_Admins_Inativos = mysqli_fetch_assoc($resultado)['total'];

// ==========================================================
// SUPER ADMINS
// ==========================================================

$sql = "SELECT COUNT(*) AS total
        FROM admins
        WHERE admintipo = 'Super Admin'";

$resultado = mysqli_query($con, $sql);

if (!$resultado) {
    die("Erro ao contar Super Admins: " . mysqli_error($con));
}

$total_Super_Admin = mysqli_fetch_assoc($resultado)['total'];

// ==========================================================
// BUSCAR ADMINISTRADORES
// ==========================================================

$sql = "SELECT *
        FROM admins
        ORDER BY adminid DESC";

$resultadoAdmins = mysqli_query($con, $sql);

if (!$resultadoAdmins) {
    die("Erro ao buscar administradores: " . mysqli_error($con));
}

?>


<!DOCTYPE html>

<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="adm.css?v=2">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>Administradores</title>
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
            Você precisa ser um <strong>Super Admin</strong>
            para acessar esta página.
        </p>

        <button onclick="voltardashboard()">
            <i class="bi bi-arrow-left"></i>
            Voltar
        </button>

    </div>
</div>


<script>
function voltardashboard() {
    window.location.href = "dashboard.php";
}
</script>

<?php else: ?>

<div class="container-geral">


    <!-- =====================================================
         MENU LATERAL
    ====================================================== -->

    <div class="menu-lateral">

        <aside class="sidebar">


            <div class="logo">

                <i class="bi bi-shield-check"></i>

                <span>Admins</span>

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


            <!-- USUÁRIO LOGADO -->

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


    <!-- =====================================================
         CONTEÚDO
    ====================================================== -->

    <div class="adm-rec">


        <h1
            style="
                margin-left: 6px;
                color:#142957;
                font-size: 32px;
            "
        >
            Administradores
        </h1>


        <!-- CAMINHO -->

        <div class="voltar-paginas">
            <a href="dashboard.php"> Dashboard</a>
            <i class="bi bi-arrow-right-short"></i>
             <a href="admins.php"> Administradores</a>
        </div>


        <!-- =================================================
             CARDS
        ================================================== -->

        <div class="dados">


            <!-- TOTAL ADMINS -->

            <div class="card-recadm">

                <i class="bi bi-person-badge icon-vermelho"></i>

                <div class="separar-card">

                    <h4 style="color: #b01111;">

                        <?= $totaladmins ?>

                    </h4>

                    <label>
                        Total de
                    </label>

                    <p>
                        Admins
                    </p>

                </div>

            </div>


            <!-- ATIVOS -->

            <div class="card-recadm">

                <i class="bi bi-person-check icon-azul"></i>

                <div class="separar-card">

                    <h4 style="color: blue;">

                        <?= $total_Admins_Ativos ?>

                    </h4>

                    <label>
                        Ativos
                    </label>

                    <p>
                        Com Acesso
                    </p>

                </div>

            </div>


            <!-- INATIVOS -->

            <div class="card-recadm">

                <i class="bi bi-person-x icon-azul"></i>

                <div class="separar-card">

                    <h4 style="color: blue;">

                        <?= $total_Admins_Inativos ?>

                    </h4>

                    <label>
                        Inativos
                    </label>

                    <p>
                        Sem Acesso
                    </p>

                </div>

            </div>


            <!-- SUPER ADMINS -->

            <div class="card-recadm">

                <i class="bi bi-shield-check icon-verde"></i>

                <div class="separar-card">

                    <h4 style="color: green;">

                        <?= $total_Super_Admin ?>

                    </h4>

                    <label>
                        Super Admin
                    </label>

                    <p>
                        Administradores
                    </p>

                </div>

            </div>


        </div>


        <!-- =================================================
             TABELA
        ================================================== -->

        <div class="administradores">


            <h2 style="color: #014fc4;">

                <i class="bi bi-person-badge"></i>

                Lista de Administradores

            </h2>


            <div class="tabela-scroll">


                <table>


                    <thead>

                        <tr>

                            <th>Admin</th>

                            <th>CPF</th>

                            <th>Email</th>

                            <th>Perfil</th>

                            <th>Status</th>

                            <th>Data de Cadastro</th>

                            <th>Ações</th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    if (mysqli_num_rows($resultadoAdmins) > 0) {


                        while ($admin = mysqli_fetch_assoc($resultadoAdmins)) {


                            // =================================================
                            // NOME
                            // =================================================

                            if (!empty($admin['adminnome'])) {

                                $nomeAdmin = $admin['adminnome'];

                            } else {

                                $nomeAdmin = 'Usuário não encontrado';

                            }

                            // =================================================
                            // CPF
                            // =================================================

                            $cpfAdmin = $admin['admincpf'] ?? '';

                            if (!empty($cpfAdmin)) {
                                $cpfAdmin = preg_replace('/\D/', '', $cpfAdmin);

                                if (strlen($cpfAdmin) == 11) {
                                    $cpfAdmin = substr($cpfAdmin, 0, 3) . '.' .
                                                substr($cpfAdmin, 3, 3) . '.' .
                                                substr($cpfAdmin, 6, 3) . '-' .
                                                substr($cpfAdmin, 9, 2);
                                }
                            } else {
                                $cpfAdmin = 'CPF não informado';
                            }

                            // =================================================
                            // email
                            // =================================================

                            if (!empty($admin['adminemail'])) {

                                $emailAdmin = $admin['adminemail'];

                                } else {
                                    $emailAdmin = 'E-mail não informado';

                            }                           

                            // =================================================
                            // STATUS
                            // =================================================

                            $status = $admin['adminstatus'];

                            $statusClasse = 'status-pendente';


                            if (
                                strtolower(trim($status)) == 'ativo'
                            ) {

                                $statusClasse = 'status-concluido';

                            } elseif (
                                strtolower(trim($status)) == 'inativo'
                            ) {

                                $statusClasse = 'status-negado';

                            }


                            // =================================================
                            // DATA
                            // =================================================

                            if (
                                !empty($admin['admindatacriacao'])
                            ) {

                                $datacriacao = date(
                                    'd/m/Y H:i',
                                    strtotime(
                                        $admin['admindatacriacao']
                                    )
                                );

                            } else {

                                $datacriacao = '-';

                            }


                    ?>


                        <tr>


                            <!-- NOME -->
                            <td>
                                <div class="usuario">

                                    <div class="avatar">
                                        <i class="bi bi-person-fill"></i>
                                    </div>

                                    <span>
                                        <?= htmlspecialchars($nomeAdmin) ?>
                                    </span>

                                </div>
                            </td>


                            <!-- CPF -->
                            <td>
                                <?= htmlspecialchars($cpfAdmin) ?>
                            </td>


                            <!-- EMAIL -->
                            <td>
                                <?= htmlspecialchars($emailAdmin) ?>
                            </td>


                            <!-- PERFIL -->
                            <td>

                                <?php if (
                                    strtolower(
                                        trim($admin['admintipo'])
                                    ) == 'super admin'
                                ) { ?>

                                    <span
                                        class="status status-concluido"
                                    >
                                        <i class="bi bi-shield-check"></i>
                                        Super Admin
                                    </span>

                                <?php } else { ?>

                                    <span
                                        class="status status-andamento"
                                    >
                                        <i class="bi bi-person-badge"></i>
                                        Admin
                                    </span>

                                <?php } ?>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <span
                                    class="status <?= $statusClasse ?>"
                                >

                                    <i class="bi bi-circle-fill"></i>

                                    <?= htmlspecialchars($status) ?>

                                </span>

                            </td>


                            <!-- DATA -->

                            <td>

                                <?php echo date("d/m/Y", strtotime($datacriacao)); ?> 

                            </td>


                            <!-- AÇÕES -->

                            <td>

                                <a
                                    href="detalhes_admins.php?id=<?= $admin['adminid'] ?>"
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

                            <td
                                colspan="7"
                                class="sem-resultados"
                            >

                                <i class="bi bi-inbox"></i>

                                Nenhum administrador encontrado.

                            </td>

                        </tr>


                    <?php

                    }


                    ?>


                    </tbody>


                </table>


            </div>


        </div>
        <div class="novo-adm">

            <h2>
                <i class="bi bi-person-badge"></i>
                Adicionar Novo Administrador
            </h2>

            <form method="POST">
                <?php if ($erroCadastro != ''): ?>

                    <div style="color: red; font-size: 14px; margin-bottom: 12px;">
                        <?= htmlspecialchars($erroCadastro) ?>
                    </div>

                <?php endif; ?>

                <div class="dados-adm">

                        <div class="campo-adm">
                            <label>Nome completo</label>

                            <input
                                type="text"
                                name="adminnome"
                                id="adminnome"
                                placeholder="Digite o nome completo"
                                value="<?= htmlspecialchars($nome) ?>"
                                autocomplete="off"
                                required
                            >

                            <span style="color: red; font-size: 13px;">
                                <?= htmlspecialchars($erroNome) ?>
                            </span>
                        </div>

                        <div class="campo-adm">
                            <label>E-mail</label>
                            <input type="email" name="adminemail" placeholder="Digite o e-mail" required>
                        </div>

                        <div class="campo-adm">
                            <label>CPF</label>
                            <input
                                id="cpf"
                                type="text"
                                name="admincpf"
                                placeholder="Digite o CPF"
                                maxlength="14"
                                autocomplete="off"
                                value="<?= htmlspecialchars($cpf) ?>"
                                required
                            >
                            <span id="cpf-mensagem" class="cpf-invalido">
                                <?= htmlspecialchars($erroCpf) ?>
                            </span>
                        </div>

                        <div class="campo-adm">
                            <label>Senha</label>
                            <input type="password" name="adminsenha" placeholder="Digite a senha" required>
                        </div>

                        <div class="campo-adm">
                            <label>Tipo de administrador</label>
                            <select name="admintipo" required>
                                <option value="">Selecione</option>
                                <option value="Administrador">Administrador</option>
                                <option value="Super Admin">Super Admin</option>
                            </select>
                        </div>

                        <div class="campo-adm">
                            <label>Status</label>
                            <select name="adminstatus" required>
                                <option value="">Selecione</option>
                                <option value="Ativo">Ativo</option>
                                <option value="Inativo">Inativo</option>
                            </select>
                        </div>

                    </div>

                    <button type="submit" name="cadastrar_admin" class="btn-cadastrar-adm">
                        <i class="bi bi-person-plus-fill"></i>
                        Cadastrar Administrador
                    </button>
                </div>
            </form>
        </div>
</div>

<script>
function abrirMenuAdmin() {
    const menu = document.getElementById("dropdownAdmin");

    menu.classList.toggle("ativo");
}
</script>    

<script src="validacao-cpf.js"></script>

<?php endif; ?>

<script>
const campoNome = document.getElementById("adminnome");

campoNome.addEventListener("input", function () {

    this.value = this.value.replace(/[^a-zA-ZÀ-ÿ\s'-]/g, '');

});
</script>

</body>
</html>
