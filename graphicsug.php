<?php
// Exemplo usando PDO
$pdo = new PDO('mysql:host=localhost;dbname=chamados_piraju', 'root', '');

// 2. Sugestões
$stmtSug = $pdo->query("SELECT DATE_FORMAT(sugdatacriacao, '%m/%Y') as mes, COUNT(*) as total FROM sugestoes GROUP BY sugdatacriacao ORDER BY sugdatacriacao ASC");
$sugestoes = $stmtSug->fetchAll(PDO::FETCH_ASSOC);

$mesesSug = [];
$totaisSug = [];
foreach ($sugestoes as $row) {
    $mesesSug[] = $row['mes'];
    $totaisSug[] = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Gráficos do TCC</title>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <div style="width: 45%; display: inline-block;">
        <h3>Gráfico de Sugestões</h3>
        <canvas id="graficoSugestoes"></canvas>
    </div>

    <script>
        // Dados vindos do PHP convertidos para JSON
        const mesesSug = <?php echo json_encode($mesesSug); ?>;
        const totaisSug = <?php echo json_encode($totaisSug); ?>;

        // Gráfico de Sugestões
        const ctxSug = document.getElementById('graficoSugestoes').getContext('2d');
        new Chart(ctxSug, {
            type: 'bar',
            data: {
                labels: mesesSug,
                datasets: [{
                    label: 'Sugestões por Mês',
                    data: totaisSug,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgb(87, 235, 54)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</body>

</html>