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

// ===============================
// SALVAR AVALIAÇÃO
// ===============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_avaliacao'])) {


    $nota = isset($_POST['nota']) ? (int) $_POST['nota'] : 0;
    $comentario = trim($_POST['comentario'] ?? '');

    if ($nota >= 1 && $nota <= 5) {

        $sql = "INSERT INTO avaliacoes 
                (avalnota, avalcomentario, recid, sugid, usuid)
                VALUES (?, ?, NULL, NULL, ?)";

        $stmt = mysqli_prepare($con, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "isi",
            $nota,
            $comentario,
            $idUsuario
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: inicio.php#avaliacoes");
        exit;
    }
}


// ===============================
// BUSCAR AVALIAÇÕES
// ===============================
$sqlAvaliacoes = "SELECT 
                    a.avalnota,
                    a.avalcomentario,
                    a.avaldata,
                    u.usunome
                  FROM avaliacoes a
                  INNER JOIN usuarios u ON a.usuid = u.usuid
                  WHERE a.recid IS NULL
                  AND a.sugid IS NULL
                  ORDER BY a.avaldata DESC
                  LIMIT 6";

$resultAvaliacoes = mysqli_query($con, $sqlAvaliacoes);


//total reclamações

$sql = "SELECT COUNT(*) AS total FROM reclamacoes";

$resultado = mysqli_query($con, $sql);

$totalReclamacoes = mysqli_fetch_assoc($resultado)['total'];


//total sugestões

$sql = "SELECT COUNT(*) AS total FROM sugestoes";

$resultado = mysqli_query($con, $sql);

$totalsugestoes = mysqli_fetch_assoc($resultado)['total'];


//total reclamações atendidas

$sql = "SELECT COUNT(*) AS total 
        FROM reclamacoes 
        WHERE recstatusreclamacao = 'concluido'
        OR recstatusreclamacao = 'concluído'";

$resultado = mysqli_query($con, $sql);

$totalReclamacoesatendidas = mysqli_fetch_assoc($resultado)['total'];


//total sugestões atendidas

$sql = "SELECT COUNT(*) AS total 
        FROM sugestoes 
        WHERE sugstatus = 'Aceita'";

$resultado = mysqli_query($con, $sql);

$totalsugestoesatendidas = mysqli_fetch_assoc($resultado)['total'];

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=43">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>Obras</title>
</head>
<body>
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

    <div class="container-bemvindo">
        <div class="bemvindo-esquerdo">
            <label>BEM-VINDO AO SISTEMA DE</label>
            <H1>Gestão de Obras Públicas <br> de Piraju</H1>
            <label>Acompanhe obras,  registre problemas e consulte o andamento <br> das solicitações do múnicipio.</label>
            <div class="bemvindo-botoes">
                <button onclick="document.getElementById('acesso-rapido').scrollIntoView({behavior: 'smooth'})" class="btn1"> <i class="bi bi-pencil-fill"></i> Registrar solicitação</button>
                <a href="historico.php"><button class="btn2"> <i class="bi bi-search"></i> Consultar solicitações</button></a>
            </div>
        </div>
        <div class="bemvindo-direito">
           <div class="card-teste">
                <div class="container-icone-teste">
                    <i class="bi bi-tools"></i>
                </div>
                <h3><?php echo $totalReclamacoes; ?><h3>
                <h2>RECLAMAÇÕES <br>FEITAS</h2>
            </div>
            <div class="card-teste">
                <div class="container-icone-teste">
                    <i class="bi bi-clipboard2-fill"></i>
                </div>
                <h3><?php echo $totalsugestoes; ?></h3>
                <h2>SUGESTÕES <br>FEITAS</h2>
            </div>
            <div class="card-teste">
                <div class="container-icone-teste">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h3><?php echo $totalReclamacoesatendidas; ?></h3>
                <h2>RECLAMAÇÕES <br>CONCLUÍDAS</h2>
            </div>
            <div class="card-teste">
                <div class="container-icone-teste">
                    <i class="bi bi-clipboard2-check-fill"></i>
                </div>
                <H3><?php echo $totalsugestoesatendidas; ?></H3>
                <h2>SUGESTÕES <br>CONCLUÍDAS</h2>
            </div>
        </div>
    </div>
    <section id="acesso-rapido">
        <h1 class="text-acesso">ACESSO RAPIDO</h1>
        
        <div class="container">
            <div class="card-reclamacoes">
                <h1>RECLAMAÇÕES</h1>
                    <h3>Aqui você pode registrar reclamações sobre as obras de Piraju de forma simples, preenchendo os campos obrigatórios e descrevendo o problema; após o envio, o chamado será encaminhado para a equipe responsável e poderá ser acompanhado pelo sistema.</h3>
                <a href="reclamacoes.php"><button class="botao">Clique Aqui</button> </a>
            </div>
            <div class="card-sugestoes">
                <h1>SUGESTÕES</h1>
                        <h3 class="text-sugestoes">
                        Aqui você pode enviar sugestões relacionadas às obras de Piraju de forma simples, preenchendo os campos necessários e descrevendo sua ideia. Após o envio, a sugestão será encaminhada para a equipe responsável para análise.</h3>
                    
                    <a href="sugestoes.php"><button class="botao">Clique Aqui</button></a>
            </div>
        </div>
    </section>
      <img class="img-meio" src="fotos/meio.png" alt="">

      <section class="avaliacoes-section" id="avaliacoes">

            <h1 class="text-avaliacoes">AVALIAÇÕES</h1>

            <p class="avaliacoes-subtitulo">
                Conte para nós como foi sua experiência com o sistema.
            </p>

            <!-- FORMULÁRIO -->
            <div class="avaliacao-form">

                <h2>Como você avalia nosso sistema?</h2>

                <form method="POST" action="inicio.php#avaliacoes">

                    <div class="estrelas">

                        <input type="radio" id="estrela5" name="nota" value="5" required>
                        <label for="estrela5">★</label>

                        <input type="radio" id="estrela4" name="nota" value="4">
                        <label for="estrela4">★</label>

                        <input type="radio" id="estrela3" name="nota" value="3">
                        <label for="estrela3">★</label>

                        <input type="radio" id="estrela2" name="nota" value="2">
                        <label for="estrela2">★</label>

                        <input type="radio" id="estrela1" name="nota" value="1">
                        <label for="estrela1">★</label>

                    </div>

                    <textarea 
                        name="comentario"
                        placeholder="Escreva sua avaliação aqui..."
                        maxlength="500"></textarea>

                    <button type="submit" name="enviar_avaliacao" class="btn-avaliar">
                        <i class="bi bi-star-fill"></i>
                        Enviar avaliação
                    </button>

                </form>

            </div>


            <!-- AVALIAÇÕES EXISTENTES -->
            <div class="avaliacoes-lista">

                <h2>O que os cidadãos estão dizendo</h2>

                <div class="avaliacoes-cards">

                    <?php if ($resultAvaliacoes && mysqli_num_rows($resultAvaliacoes) > 0): ?>

                        <?php while ($avaliacao = mysqli_fetch_assoc($resultAvaliacoes)): ?>

                            <div class="card-avaliacao">

                                <div class="avaliacao-topo">

                                    <div class="avaliacao-usuario">
                                        <i class="bi bi-person-circle"></i>

                                        <strong>
                                            <?php echo htmlspecialchars($avaliacao['usunome']); ?>
                                        </strong>
                                    </div>

                                    <div class="nota-estrelas">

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

                                    <p>
                                        "<?php echo htmlspecialchars($avaliacao['avalcomentario']); ?>"
                                    </p>

                                <?php endif; ?>

                                <small>
                                    <?php
                                    echo date(
                                        'd/m/Y',
                                        strtotime($avaliacao['avaldata'])
                                    );
                                    ?>
                                </small>

                            </div>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <div class="sem-avaliacoes">
                            <i class="bi bi-chat-square-text"></i>
                            <p>Ainda não existem avaliações.</p>
                            <span>Seja o primeiro a avaliar o sistema!</span>
                        </div>

                    <?php endif; ?>

                </div>
                <div class="ver-todas-avaliacoes">
                    <a href="avaliacoes.php">
                        <button type="button" class="btn-ver-avaliacoes">
                            Ver todas as avaliações
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </a>
                </div>

            </div>

        </section>
      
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