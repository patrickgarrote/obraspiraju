<?php

require_once("verifica_login.php");

// ==========================================
// CONEXÃO COM O BANCO DE DADOS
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
// SOMENTE USUÁRIO COMUM
// ==========================================

if (!isset($_SESSION['id'])) {
    header("Location: inicio.php");
    exit;
}

$id = $_SESSION['id'];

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

$sql = "SELECT * FROM usuarios WHERE usuid = ?";

$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Erro na consulta: " . mysqli_error($con));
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

$errosReclamacao = $_SESSION['erros_reclamacao'] ?? [];

unset($_SESSION['erros_reclamacao']);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <!-- Configurações básicas da página -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css?v=39">

    <!-- Biblioteca de ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <title>Reclamações</title>

</head>

<body>

<header>

       <a href="inicio.php"><img class="logo-branca" src="fotos/logotipo.png"> <img class="logo-azul" src="fotos/logotipo azul.png" alt=""></a>

        <div class="navegar-menu">
            <a  href="inicio.php"> Início</a>
            <a class="ativo" href="reclamacoes.php" >Reclamações</a>
            <a href="sugestoes.php">Sugestões</a>
            <a href="historico.php">Histórico</a>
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
    <!-- ==========================================
         MODAL DE SUCESSO
         ========================================== -->

    <div id="modal-sucesso" class="modal-sucesso">

        <div class="card-sucesso">

            <div class="icone-sucesso">
                ✓
            </div>

            <h1>Reclamação registrada com sucesso</h1>

            <p>
                Sua solicitação foi encaminhada para a equipe responsável.
            </p>

            <span>Reclamação nº</span>

            <h2 id="numeroReclamacao">00</h2>

            <button type="button" class="btn-sucesso" onclick="fecharModal()">
                Fechar
            </button>

        </div>

    </div>


    <!-- ==========================================
         JAVASCRIPT DO MODAL
         ========================================== -->

    <script>

    function mostrarModal(id) {

        document.getElementById("numeroReclamacao").innerText = id;

        document.getElementById("modal-sucesso").style.display = "flex";

    }


    function fecharModal() {

        document.getElementById("modal-sucesso").style.display = "none";

        location.href = "inicio.php";

    }

    </script>


    <?php

    if (isset($_GET['sucesso']) && isset($_GET['id'])) {

    ?>

        <script>

            mostrarModal('<?php echo htmlspecialchars($_GET['id']); ?>');

        </script>

    <?php

    }

    ?>


    <!-- ==========================================
         CAIXA PRINCIPAL DA TELA
         ========================================== -->

    <main class="tela-rec-sug">


        <!-- Cabeçalho da aba -->

        <section class="topo-reclamacoes">

            <h1>Reclamação</h1>
        </section>


        <!-- Texto de orientação -->

        <p class="subtitulo-rec-sug">

            Preencha o formulário abaixo para relatar seu problema.

        </p>


        <!-- ==========================================
             FORMULÁRIO PRINCIPAL
             ========================================== -->

        <form
            action="conexao.php"
            method="post"
            enctype="multipart/form-data"
            class="form-reclamacao"
        >
        <?php if (isset($errosReclamacao['geral'])): ?>
            <p class="erro-campo">
                <?= htmlspecialchars($errosReclamacao['geral']) ?>
            </p>
        <?php endif; ?>


            <!-- ==========================================
                 TIPO DO PROBLEMA
                 ========================================== -->

            <fieldset class="bloco-formulario">

                <div class="linha-campo campo-grande">

                    <label for="tipo-problema">
                        Tipo de problema
                    </label>

                    <select
                        name="tipo_problema"
                        id="tipo-problema"
                        required
                    >

                        <option value="">
                            Tipo de Problema...
                        </option>

                        <option value="buraco">
                            Buraco na rua
                        </option>

                        <option value="obra_parada">
                            Obra parada
                        </option>

                        <option value="iluminacao">
                            Iluminação pública
                        </option>

                        <option value="sinalizacao">
                            Sinalização
                        </option>

                        <option value="calcada">
                            Calçada danificada
                        </option>

                        <option value="outro">
                            Outro
                        </option>

                    </select>
                    <?php if (isset($errosReclamacao['tipo'])): ?>
                        <small class="erro-campo">
                            <?= htmlspecialchars($errosReclamacao['tipo']) ?>
                        </small>
                    <?php endif; ?>
                </div>


                <div class="linha-campo campo-grande">

                    <label for="descricao">
                        Descrever o problema
                    </label>

                    <textarea
                        name="descricao"
                        id="descricao"
                        placeholder="Descreva o problema com detalhes..."
                        required
                    ></textarea>
                    <?php if (isset($errosReclamacao['descricao'])): ?>
                        <small class="erro-campo">
                            <?= htmlspecialchars($errosReclamacao['descricao']) ?>
                        </small>
                    <?php endif; ?>
                </div>

            </fieldset>


            <!-- ==========================================
                 ENDEREÇO DA OCORRÊNCIA
                 ========================================== -->

            <fieldset class="bloco-formulario">

                <label class="titulo-bloco">
                    Endereço da Ocorrência
                </label>


                <div class="linha3">

                    <input
                        type="text"
                        name="rua"
                        placeholder="Rua"
                        required
                    >
                    <?php if (isset($errosReclamacao['rua'])): ?>
                        <small class="erro-campo">
                            <?= htmlspecialchars($errosReclamacao['rua']) ?>
                        </small>
                    <?php endif; ?>

                    <input
                        type="text"
                        name="numero"
                        placeholder="Número"
                        inputmode="numeric"
                        pattern="[0-9]+"
                        required
                    >
                    <?php if (isset($errosReclamacao['numero'])): ?>
                        <small class="erro-campo">
                            <?= htmlspecialchars($errosReclamacao['numero']) ?>
                        </small>
                    <?php endif; ?>

                    <input
                        type="text"
                        name="bairro"
                        placeholder="Bairro"
                        required
                    >
                    <?php if (isset($errosReclamacao['bairro'])): ?>
                        <small class="erro-campo">
                            <?= htmlspecialchars($errosReclamacao['bairro']) ?>
                        </small>
                    <?php endif; ?>
                </div>


                <div class="linha-campo campo-grande">

                    <label for="referencia">
                        Ponto de referência (Opcional)
                    </label>

                    <input
                        type="text"
                        name="referencia"
                        id="referencia"
                        placeholder="Escreva aqui..."
                    >

                </div>

            </fieldset>


            <!-- ==========================================
                 IMAGENS DO PROBLEMA
                 ========================================== -->

            <fieldset class="bloco-formulario">

                <label class="titulo-bloco">
                    Imagens do Problema:
                </label>


                <label for="imagens" class="botao-imagem">

                    <i class="bi bi-camera-fill"></i>

                    Enviar Imagens

                </label>

                <input
                    type="file"
                    name="imagem"
                    id="imagens"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                    hidden
                >
                <?php if (isset($errosReclamacao['imagem'])): ?>
                    <small class="erro-campo">
                        <?= htmlspecialchars($errosReclamacao['imagem']) ?>
                    </small>
                <?php endif; ?>
            </fieldset>


            <!-- ==========================================
                 BOTÃO FINAL
                 ========================================== -->

            <div class="area-botao-enviar">

                <button
                    
                    type="submit"
                    name="enviar_reclamacao"
                >
                    Enviar Reclamação
                </button>

            </div>


        </form>

    </main>

    <footer>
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