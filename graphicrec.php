<?php
// Exemplo usando PDO
$pdo = new PDO('mysql:host=localhost;dbname=chamados_piraju', 'root', '');

// 1. Reclamações (ordenando pelo alias 'mes' ou usando o ano/mês)
$stmtRec = $pdo->query("SELECT DATE_FORMAT(recdatacriacao, '%m/%Y') as mes, COUNT(*) as total FROM reclamacoes GROUP BY recdatacriacao ORDER BY recdatacriacao ASC");
$reclamacoes = $stmtRec->fetchAll(PDO::FETCH_ASSOC);

$mesesRec = [];
$totaisRec = [];
foreach ($reclamacoes as $row) {
    $mesesRec[] = $row['mes'];
    $totaisRec[] = $row['total'];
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
        <h3>Gráfico de Reclamações</h3>
        <canvas id="graficoReclamacoes"></canvas>
    </div>

    <script>
        // Dados vindos do PHP convertidos para JSON
        const mesesRec = <?php echo json_encode($mesesRec); ?>;
        const totaisRec = <?php echo json_encode($totaisRec); ?>;

        // Gráfico de Reclamações
        const ctxRec = document.getElementById('graficoReclamacoes').getContext('2d');
        new Chart(ctxRec, {
            type: 'bar',
            data: {
                labels: mesesRec,
                datasets: [{
                    label: 'Reclamações por Mês',
                    data: totaisRec,
                    backgroundColor: 'rgba(255, 99, 132, 0.6)',
                    borderColor: 'rgba(255, 99, 132, 1)',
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