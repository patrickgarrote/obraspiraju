<?php

require_once("verifica_login.php");

$host = "localhost";
$user = "root";
$password = "";
$banco = "chamados_piraju";

$con = mysqli_connect($host, $user, $password, $banco);

if (!$con) {
    die("Erro na conexão.");
}


// ===============================
// PERMITIR SOMENTE USUÁRIO
// ===============================

if (!isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
}

$idUsuario = $_SESSION['id'];


// ===============================
// DADOS DO USUÁRIO
// ===============================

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


// ===============================
// TOTAL DE AVALIAÇÕES
// ===============================

$sql = "SELECT COUNT(*) AS total 
        FROM avaliacoes
        WHERE recid IS NULL
        AND sugid IS NULL";

$resultado = mysqli_query($con, $sql);

$totalAvaliacoes = mysqli_fetch_assoc($resultado)['total'];


// ===============================
// MÉDIA DAS AVALIAÇÕES
// ===============================

$sql = "SELECT AVG(avalnota) AS media
        FROM avaliacoes
        WHERE recid IS NULL
        AND sugid IS NULL";

$resultado = mysqli_query($con, $sql);

$dadosMedia = mysqli_fetch_assoc($resultado);

$media = $dadosMedia['media'];

if ($media === null) {
    $media = 0;
}


// ===============================
// BUSCAR TODAS AS AVALIAÇÕES
// ===============================

$sqlAvaliacoes = "SELECT 
                    a.avalnota,
                    a.avalcomentario,
                    a.avaldata,
                    u.usunome
                  FROM avaliacoes a
                  INNER JOIN usuarios u 
                    ON a.usuid = u.usuid
                  WHERE a.recid IS NULL
                  AND a.sugid IS NULL
                  ORDER BY a.avaldata DESC";

$resultAvaliacoes = mysqli_query($con, $sqlAvaliacoes);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="avaliacoes.css?v=3">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <title>Avaliações</title>

</head>


<body>


<!-- ===============================
     CABEÇALHO
================================ -->

    <header>

       <a href="inicio.php"><img class="logo-branca" src="fotos/logotipo.png"> <img class="logo-azul" src="fotos/logotipo azul.png" alt=""></a>

        <div class="navegar-menu">
            <a class="ativo" href="inicio.php"> Início</a>
            <a href="reclamacoes.php" >Reclamações</a>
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


<!-- ===============================
     CONTEÚDO
================================ -->

<main class="pagina-avaliacoes">


    <h1 class="titulo-principal">
        AVALIAÇÕES
    </h1>


    <p class="subtitulo">
        Confira as avaliações dos cidadãos sobre o nosso sistema.
    </p>



    <!-- ===============================
         RESUMO
    ================================ -->

    <div class="resumo-avaliacoes">


        <div class="resumo-card">

            <i class="bi bi-star-fill"></i>

            <div>

                <strong>
                    <?php echo number_format($media, 1, ',', '.'); ?>
                </strong>

                <span>
                    Média geral
                </span>

            </div>

        </div>



        <div class="resumo-card">

            <i class="bi bi-chat-square-text-fill"></i>

            <div>

                <strong>
                    <?php echo $totalAvaliacoes; ?>
                </strong>

                <span>
                    Avaliações
                </span>

            </div>

        </div>



        <div class="resumo-card">

            <i class="bi bi-people-fill"></i>

            <div>

                <strong>
                    Cidadãos
                </strong>

                <span>
                    Participando
                </span>

            </div>

        </div>


    </div>



    <!-- ===============================
         TODAS AS AVALIAÇÕES
    ================================ -->

    <section class="lista-avaliacoes">


        <h2>
            TODAS AS AVALIAÇÕES
        </h2>



        <?php if ($resultAvaliacoes && mysqli_num_rows($resultAvaliacoes) > 0): ?>


            <div class="avaliacoes-grid">


                <?php while ($avaliacao = mysqli_fetch_assoc($resultAvaliacoes)): ?>


                    <article class="avaliacao-card">


                        <div class="avaliacao-cabecalho">


                            <div class="usuario-avaliacao">

                                <i class="bi bi-person-circle"></i>

                                <div>

                                    <strong>
                                        <?php 
                                        echo htmlspecialchars(
                                            $avaliacao['usunome']
                                        ); 
                                        ?>
                                    </strong>

                                    <small>

                                        <?php

                                        echo date(
                                            'd/m/Y',
                                            strtotime(
                                                $avaliacao['avaldata']
                                            )
                                        );

                                        ?>

                                    </small>

                                </div>

                            </div>



                            <div class="estrelas-avaliacao">

                                <?php

                                for ($i = 1; $i <= 5; $i++) {

                                    if ($i <= $avaliacao['avalnota']) {

                                        echo '<i class="bi bi-star-fill"></i>';

                                    } else {

                                        echo '<i class="bi bi-star"></i>';

                                    }

                                }

                                ?>

                            </div>


                        </div>



                        <?php if (!empty($avaliacao['avalcomentario'])): ?>

                            <p class="comentario-avaliacao">

                                "<?php

                                echo htmlspecialchars(
                                    $avaliacao['avalcomentario']
                                );

                                ?>"

                            </p>

                        <?php else: ?>

                            <p class="sem-comentario">

                                O usuário não deixou um comentário.

                            </p>

                        <?php endif; ?>


                    </article>


                <?php endwhile; ?>


            </div>


        <?php else: ?>


            <div class="nenhuma-avaliacao">

                <i class="bi bi-chat-square-text"></i>

                <h3>
                    Ainda não existem avaliações.
                </h3>

                <p>
                    Seja o primeiro cidadão a avaliar o sistema!
                </p>

            </div>


        <?php endif; ?>


    </section>



    <!-- ===============================
         VOLTAR
    ================================ -->

    <div class="voltar">

        <a href="inicio.php">

            <i class="bi bi-arrow-left"></i>

            Voltar para o início

        </a>

    </div>


</main>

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