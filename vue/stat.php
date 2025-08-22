
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques & Rapports</title>
    <link rel="stylesheet" href="../css/stat.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="dashboard-container">
    <h2>Rapports & Statistiques</h2>
    <form id="report-filters" method="post">
        <label>Période :
            <input type="month" name="mois_debut"> à
            <input type="month" name="mois_fin">
        </label>
        <button type="button" id="btn-pdf">Exporter PDF</button>
        <button type="button" id="btn-excel">Exporter Excel</button>
    </form>

    <div class="charts-row">
        <div class="chart-block">
            <h3>Ventes par mois</h3>
            <canvas id="chartVentes"></canvas>
        </div>
        <div class="chart-block">
            <h3>Stock critique</h3>
            <canvas id="chartStock"></canvas>
        </div>
        <div class="chart-block">
            <h3>Tendances d'approvisionnement</h3>
            <canvas id="chartAppro"></canvas>
        </div>
    </div>
</div>

<script>
let chartVentes, chartStock, chartAppro;

// Ventes par mois
fetch('../controller/stats.php?type=ventes_mois')
  .then(res => res.json())
  .then(data => {
    chartVentes = new Chart(document.getElementById('chartVentes'), {
      type: 'bar',
      data: {
        labels: data.labels,
        datasets: [{ label: 'Ventes', data: data.values, backgroundColor: '#16a34a' }]
      }
    });
  });

// Stock critique
fetch('../controller/stats.php?type=stock_critique')
  .then(res => res.json())
  .then(data => {
    chartStock = new Chart(document.getElementById('chartStock'), {
      type: 'bar',
      data: {
        labels: data.labels,
        datasets: [{ label: 'Stock', data: data.values, backgroundColor: '#eab308' }]
      }
    });
  });

// Approvisionnement
fetch('../controller/stats.php?type=approvisionnement')
  .then(res => res.json())
  .then(data => {
    chartAppro = new Chart(document.getElementById('chartAppro'), {
      type: 'line',
      data: {
        labels: data.labels,
        datasets: [{ label: 'Approvisionnement', data: data.values, borderColor: '#2563eb', fill: false }]
      }
    });
  });

// Export PDF (exporte le graphique Ventes en image)
document.getElementById('btn-pdf').onclick = function() {
    let link = document.createElement('a');
    link.href = document.getElementById('chartVentes').toDataURL('image/png');
    link.download = 'ventes_par_mois.png';
    link.click();
    alert("L'image du graphique a été téléchargée. Pour un vrai PDF, il faut un script côté serveur.");
};

// Export Excel (redirige vers un contrôleur d'export Excel)
document.getElementById('btn-excel').onclick = function() {
    window.location.href = '../controller/export_excel.php';
};
</script>
</body>
</html>