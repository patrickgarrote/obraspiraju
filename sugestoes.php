
<?php

require_once("verifica_login.php");

// ==========================================
// CONEXÃO COM O BANCO
// ==========================================

$host = "localhost";
$user = "root";
$password = "";
$banco = "chamados_piraju";

$con = mysqli_connect($host, $user, $password, $banco);

if (!$con) {
    die("Erro na conexão.");
}

mysqli_set_charset($con, "utf8mb4");

// ==========================================
// SOMENTE USUÁRIO NORMAL
// ==========================================

if (!isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
}

// ==========================================
// DADOS DO USUÁRIO
// ==========================================

$idUsuario = (int) $_SESSION['id'];

$sql = "SELECT * FROM usuarios WHERE usuid = ?";

$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param($stmt, "i", $idUsuario);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

$nomeUsuario = $usuario['usunome'] ?? "";

// ==========================================
// RECUPERAR ERROS E DADOS
// ==========================================

$errosSugestao = $_SESSION['erros_sugestao'] ?? [];
$dadosSugestao = $_SESSION['dados_sugestao'] ?? [];

unset($_SESSION['erros_sugestao']);
unset($_SESSION['dados_sugestao']);

function valorSugestao($campo, $dados) {
    return htmlspecialchars($dados[$campo] ?? '', ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css?v=39">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <title>Sugestões</title>

</head>

<body>

<!-- ==========================================
     MODAL DE SUCESSO
========================================== -->

<div id="modal-sucesso" class="modal-sucesso">

    <div class="card-sucesso">

        <div class="icone-sucesso">
            ✓
        </div>

        <h1>Sugestão registrada com sucesso</h1>

        <p>
            Sua solicitação foi encaminhada para a equipe responsável.
        </p>

        <span>Sugestão nº</span>

        <h2 id="numeroSugestao">00</h2>

        <button class="btn-sucesso" onclick="fecharModal()">
            Fechar
        </button>

    </div>

</div>

<script>

function mostrarModal(id) {

    document.getElementById("numeroSugestao").innerText = id;

    document.getElementById("modal-sucesso").style.display = "flex";
}

function fecharModal() {

    document.getElementById("modal-sucesso").style.display = "none";

    location.href = "inicio.php";
}

</script>

<!-- ==========================================
     CABEÇALHO
========================================== -->

<header>

    <a href="inicio.php">
        <img class="logo-branca" src="fotos/logotipo.png">
        <img class="logo-azul" src="fotos/logotipo azul.png" alt="">
    </a>

    <div class="navegar-menu">

        <a href="inicio.php">Início</a>
        <a href="reclamacoes.php">Reclamações</a>
        <a class="ativo" href="sugestoes.php">Sugestões</a>
        <a href="historico.php">Histórico</a>
        <a href="meuperfil.php">Meu Perfil</a>

    </div>

    <div class="header-actions">

        <a href="meuperfil.php" class="btn-login">
            <i class="bi bi-person"></i>
            <span><?php echo htmlspecialchars($nomeUsuario); ?></span>
        </a>

        <button
            type="button"
            class="btn-menu"
            onclick="document.querySelector('.menu-dropdown').classList.toggle('aberto')"
        >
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
     FORMULÁRIO DE SUGESTÕES
========================================== -->

<main class="tela-rec-sug">

    <section class="topo-reclamacoes">

        <h1>Sugestões</h1>

    </section>

    <p class="subtitulo-rec-sug">
        Preencha o formulário abaixo para enviar sua sugestão.
    </p>

    <form action="conexao.php" method="post">

        <?php if (isset($errosSugestao['geral'])): ?>

            <p class="erro-campo">
                <?= htmlspecialchars($errosSugestao['geral']); ?>
            </p>

        <?php endif; ?>

        <fieldset class="bloco-formulario">

            <label>Tipo de Sugestão</label>

            <select name="tipo_sugestao" required>

                <option value="">Selecione...</option>

                <?php

                $tipos = [
                    "Melhoria em Obras",
                    "Infraestrutura",
                    "Segurança",
                    "Limpeza Urbana",
                    "Mobilidade",
                    "Outro"
                ];

                foreach ($tipos as $tipo):

                ?>

                    <option
                        value="<?= htmlspecialchars($tipo); ?>"
                        <?= (($dadosSugestao['tipo_sugestao'] ?? '') === $tipo) ? 'selected' : ''; ?>
                    >
                        <?= htmlspecialchars($tipo); ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <?php if (isset($errosSugestao['tipo'])): ?>

                <small class="erro-campo">
                    <?= htmlspecialchars($errosSugestao['tipo']); ?>
                </small>

            <?php endif; ?>

            <label>Descreva sua Sugestão</label>

            <textarea
                name="descricao"
                placeholder="Descreva sua ideia com detalhes..."
                minlength="5"
                required
            ><?= valorSugestao('descricao', $dadosSugestao); ?></textarea>

            <?php if (isset($errosSugestao['descricao'])): ?>

                <small class="erro-campo">
                    <?= htmlspecialchars($errosSugestao['descricao']); ?>
                </small>

            <?php endif; ?>

        </fieldset>

        <fieldset class="bloco-formulario">

            <label>Local Relacionado à Sugestão</label>

            <div class="linha3">

                <div>

                    <input
                        type="text"
                        name="rua"
                        placeholder="Rua"
                        value="<?= valorSugestao('rua', $dadosSugestao); ?>"
                        required
                    >

                    <?php if (isset($errosSugestao['rua'])): ?>

                        <small class="erro-campo">
                            <?= htmlspecialchars($errosSugestao['rua']); ?>
                        </small>

                    <?php endif; ?>

                </div>

                <div>

                    <input
                        type="text"
                        name="numero"
                        placeholder="Número"
                        inputmode="numeric"
                        pattern="[0-9]+"
                        value="<?= valorSugestao('numero', $dadosSugestao); ?>"
                        required
                    >

                    <?php if (isset($errosSugestao['numero'])): ?>

                        <small class="erro-campo">
                            <?= htmlspecialchars($errosSugestao['numero']); ?>
                        </small>

                    <?php endif; ?>

                </div>

                <div>

                    <input
                        type="text"
                        name="bairro"
                        placeholder="Bairro"
                        value="<?= valorSugestao('bairro', $dadosSugestao); ?>"
                        required
                    >

                    <?php if (isset($errosSugestao['bairro'])): ?>

                        <small class="erro-campo">
                            <?= htmlspecialchars($errosSugestao['bairro']); ?>
                        </small>

                    <?php endif; ?>

                </div>

            </div>

            <label>Ponto de Referência (Opcional)</label>

            <input
                type="text"
                name="referencia"
                placeholder="Escreva aqui..."
                value="<?= valorSugestao('referencia', $dadosSugestao); ?>"
            >

        </fieldset>

        <div class="area-botao-enviar">

            <button type="submit" name="enviar_sugestao">
                Enviar Sugestão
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

<!-- ==========================================
     MODAL DE SUCESSO
========================================== -->

<?php if (isset($_GET['sucesso'], $_GET['id'])): ?>

    <script>
        mostrarModal(<?= json_encode((int) $_GET['id']); ?>);
    </script>

<?php endif; ?>

<!-- ==========================================
     JAVASCRIPT
========================================== -->

<script>

// Impedir números no campo bairro

const campoBairro = document.querySelector('input[name="bairro"]');

campoBairro.addEventListener('input', function () {
    this.value = this.value.replace(/[0-9]/g, '');
});

// Impedir letras no campo número

const campoNumero = document.querySelector('input[name="numero"]');

campoNumero.addEventListener('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '');
});

// Cabeçalho ao rolar a página

window.addEventListener('scroll', function() {

    const header = document.querySelector('header');

    if (window.scrollY > 50) {
        header.classList.add('rolagem');
    } else {
        header.classList.remove('rolagem');
    }

});

</script>

</body>
</html>