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

$id = $_SESSION['id'];

$sql = "SELECT * FROM usuarios WHERE usuid = '$id'";
$resultado = mysqli_query($con, $sql);
$usuario = mysqli_fetch_assoc($resultado);

// Perguntas e respostas (conteúdo estático, conforme protótipo)
$duvidas = [
    [
        "pergunta" => "Como funciona uma reclamação?",
        "resposta" => "Você pode registrar uma reclamação informando o problema, local e detalhes. Após o envio, ela será analisada pela equipe responsável."
    ],
    [
        "pergunta" => "Quanto tempo demora para resolver minha solicitação?",
        "resposta" => "O prazo pode variar conforme o tipo de solicitação, mas geralmente a análise inicial ocorre em até 5 dias úteis."
    ],
    [
        "pergunta" => "Como acompanho minha reclamação ou sugestão?",
        "resposta" => "Acesse a aba \"Histórico\" para visualizar todas as suas solicitações e acompanhar o status de cada uma."
    ],
    [
        "pergunta" => "Posso editar uma reclamação após enviar?",
        "resposta" => "Não é possível editar uma solicitação após o envio. Caso necessário, você pode registrar uma nova com as informações corretas."
    ],
    [
        "pergunta" => "Como altero meus dados pessoais?",
        "resposta" => "Acesse a aba \"Perfil\" e clique em \"Alterar dados\" para atualizar suas informações."
    ],
    [
        "pergunta" => "O que significam os status das solicitações?",
        "resposta" => "Em análise: Em avaliação pela equipe.<br>Em andamento: Em processo de resolução.<br>Concluído: Problema solucionado."
    ],
    [
        "pergunta" => "Preciso informar o endereço?",
        "resposta" => "Sim, informar corretamente o local ajuda a equipe a identificar e resolver o problema com mais rapidez."
    ],
    [
        "pergunta" => "Como altero minha senha?",
        "resposta" => "No seu perfil, selecione a opção \"Alterar senha\" e siga as instruções."
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=20">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>Dúvidas Frequentes</title>
</head>

<body>

    <div class="container-duvidas">

        <div class="topo-duvidas">
            <i class="bi bi-lightbulb"></i>
            <h1>Dúvidas Frequentes</h1>
        </div>

        <div class="card-duvidas">

            <div class="subtitulo-duvidas">
                <p>Consulte aqui as respostas para as dúvidas mais frequentes sobre o sistema de reclamações e sugestões.</p>
                <a href="inicio.php" class="btn-inicio"><i class="bi bi-house-fill"></i> Início</a>
            </div>

            <div class="lista-duvidas">

                <?php foreach ($duvidas as $index => $duvida): ?>
                    <div class="item-duvida">
                        <button type="button" class="pergunta-duvida" onclick="toggleDuvida(this)">
                            <span><span class="numero-duvida"><?php echo ($index + 1); ?>.</span> <?php echo htmlspecialchars($duvida['pergunta']); ?></span>
                            <i class="bi bi-chevron-down seta-duvida"></i>
                        </button>
                        <div class="resposta-duvida">
                            <p><?php echo $duvida['resposta']; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>

        </div>

    </div>

    <script>
        function toggleDuvida(botao) {
            const item = botao.parentElement;
            const resposta = item.querySelector('.resposta-duvida');
            const seta = botao.querySelector('.seta-duvida');
            const aberto = item.classList.contains('aberto');

            // Fecha os outros itens abertos (comportamento sanfona)
            document.querySelectorAll('.item-duvida.aberto').forEach(function (outro) {
                if (outro !== item) {
                    outro.classList.remove('aberto');
                    outro.querySelector('.resposta-duvida').style.maxHeight = null;
                }
            });

            if (aberto) {
                item.classList.remove('aberto');
                resposta.style.maxHeight = null;
            } else {
                item.classList.add('aberto');
                resposta.style.maxHeight = resposta.scrollHeight + "px";
            }
        }
    </script>

</body>

</html>
