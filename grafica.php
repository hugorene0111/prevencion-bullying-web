<?php
require_once 'db.php';

// Función para obtener las frecuencias de respuesta de cualquier pregunta
function obtenerEstadisticas($pdo, $columna) {
    $stmt = $pdo->prepare("SELECT $columna AS opcion, COUNT(*) AS total FROM respuestas_cuestionario GROUP BY $columna");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Consultas principales para mostrar en las gráficas
$p3_data  = obtenerEstadisticas($pdo, 'p3');  // ¿Es un problema el bullying?
$p5_data  = obtenerEstadisticas($pdo, 'p5');  // Frecuencia observada
$p6_data  = obtenerEstadisticas($pdo, 'p6');  // Apodos ofensivos
$p11_data = obtenerEstadisticas($pdo, 'p11'); // A quién acudiría
$p12_data = obtenerEstadisticas($pdo, 'p12'); // Maestro actúan adecuadamente
$p16_data = obtenerEstadisticas($pdo, 'p16'); // Orientación psicológica

// Conteo total de encuestados
$totalRespuestas = $pdo->query("SELECT COUNT(*) FROM respuestas_cuestionario")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Estadísticas del Cuestionario | Comunidad Segura</title>
<link rel="stylesheet" href="estilos.css">
<!-- Librería Chart.js para renderizar los gráficos -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
  .dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 24px;
    margin-top: 24px;
  }
  .card-grafica {
    background: #fff;
    padding: 24px;
    border-radius: 22px;
    box-shadow: 0 8px 24px rgba(31, 41, 55, 0.05);
  }
  .stats-banner {
    background: #ffffff;
    color: #3730a3;
    border: 2px solid #e0e7ff;
    padding: 18px 24px;
    border-radius: 18px;
    margin-bottom: 24px;
    font-size: 1.05rem;
    text-align: center;
    box-shadow: 0 4px 14px rgba(55, 48, 163, 0.06);
  }S

</style>
</head>
<body>
<header>
  <h1>Estadísticas y Resultados del Bullying</h1>
  <p>Resultados acumulados de encuestas en tiempo real</p>
</header>

<main style="max-width: 1100px;">
  <div class="stats-banner">
    <strong>Total de Cuestionarios Registrados:</strong> <?php echo $totalRespuestas; ?> respuestas (incluye datos base + nuevos registros)
  </div>

  <div class="dashboard-grid">
    <!-- Gráfica 1 -->
    <div class="card-grafica">
      <h3>¿Es el bullying un problema en la escuela?</h3>
      <canvas id="chartP3"></canvas>
    </div>

    <!-- Gráfica 2 -->
    <div class="card-grafica">
      <h3>Frecuencia de situaciones observadas</h3>
      <canvas id="chartP5"></canvas>
    </div>

    <!-- Gráfica 3 -->
    <div class="card-grafica">
      <h3>¿A quién acudirían en caso de bullying?</h3>
      <canvas id="chartP11"></canvas>
    </div>

    <!-- Gráfica 4 -->
    <div class="card-grafica">
      <h3>¿Los profesores actúan adecuadamente?</h3>
      <canvas id="chartP12"></canvas>
    </div>
  </div>

  <div style="text-align: center; margin-top: 30px;">
    <a href="index.php" class="btn-contacto">← Volver al Cuestionario</a>
  </div>
</main>

<footer>
  <p>Proyecto escolar de prevención y convivencia.</p>
</footer>

<script>

const colores = ['#3730a3', '#e11d48', '#6366f1', '#fb7185', '#a5b4fc', '#fecdd3'];
  
  function prepararDatos(dataPHP) {
    const labels = dataPHP.map(item => item.opcion || 'Sin responder');
    const data = dataPHP.map(item => item.total);
    return { labels, data };
  }

  // 1. ¿Es un problema?
  const d3 = prepararDatos(<?php echo json_encode($p3_data); ?>);
  new Chart(document.getElementById('chartP3'), {
    type: 'pie',
    data: {
      labels: d3.labels,
      datasets: [{ data: d3.data, backgroundColor: colores }]
    }
  });

  // 2. Frecuencia observada
  const d5 = prepararDatos(<?php echo json_encode($p5_data); ?>);
  new Chart(document.getElementById('chartP5'), {
    type: 'bar',
    data: {
      labels: d5.labels,
      datasets: [{ label: 'Respuestas', data: d5.data, backgroundColor: '#8e246f' }]
    },
    options: { plugins: { legend: { display: false } } }
  });

  // 3. A quién acudirían
  const d11 = prepararDatos(<?php echo json_encode($p11_data); ?>);
  new Chart(document.getElementById('chartP11'), {
    type: 'doughnut',
    data: {
      labels: d11.labels,
      datasets: [{ data: d11.data, backgroundColor: colores }]
    }
  });

  // 4. Actuación de los maestros
  const d12 = prepararDatos(<?php echo json_encode($p12_data); ?>);
  new Chart(document.getElementById('chartP12'), {
    type: 'bar',
    data: {
      labels: d12.labels,
      datasets: [{ label: 'Alumnos', data: d12.data, backgroundColor: '#7a1d61' }]
    },
    options: { plugins: { legend: { display: false } } }
  });
</script>
</body>
</html>