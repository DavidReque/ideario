<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <title>Estadísticas</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />

  <script src="https://code.highcharts.com/highcharts.js"></script>
  <script src="https://code.highcharts.com/modules/variable-pie.js"></script>
  <script src="https://code.highcharts.com/modules/exporting.js"></script>
  <script src="https://code.highcharts.com/modules/export-data.js"></script>
  <script src="https://code.highcharts.com/modules/accessibility.js"></script>

</head>

<body class="bg-base-200 min-h-screen">
  <?php 
  $currentPage = 'stats';
  
  // obtener datos para las graficas
  use App\Core\Database;
  $pdo = Database::getInstance();
  $userId = (int)($user['id'] ?? 0);

  // evolucion de vistas ultimos 30 dias 
  $sql1 = "SELECT 
              smd.metric_date,
              SUM(smd.views_count) as total_views
           FROM story_metrics_daily smd
           INNER JOIN stories s ON s.id = smd.story_id
           WHERE s.author_id = :user_id 
             AND smd.metric_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
           GROUP BY smd.metric_date
           ORDER BY smd.metric_date ASC";
  
  $stmt1 = $pdo->prepare($sql1);
  $stmt1->execute(['user_id' => $userId]);
  $datosVistas = $stmt1->fetchAll(PDO::FETCH_ASSOC);

  $fechas = [];
  $vistas = [];
  foreach ($datosVistas as $dato) {
      $fechas[] = $dato['metric_date'];
      $vistas[] = (int)$dato['total_views'];
  }

  // estado de historias 
  $sql2 = "SELECT 
              status,
              COUNT(*) as cantidad
           FROM stories
           WHERE author_id = :user_id 
             AND deleted_at IS NULL
           GROUP BY status";
  
  $stmt2 = $pdo->prepare($sql2);
  $stmt2->execute(['user_id' => $userId]);
  $datosEstado = $stmt2->fetchAll(PDO::FETCH_ASSOC);

  $estados = [];
  $estadosTraduccion = [
      'draft' => 'Borrador',
      'published' => 'Publicada',
      'archived' => 'Archivada'
  ];
  
  foreach ($datosEstado as $dato) {
      $estados[] = [
          'name' => $estadosTraduccion[$dato['status']] ?? $dato['status'],
          'y' => (int)$dato['cantidad']
      ];
  }

  // top 5 historias mas vistas 
  $sql3 = "SELECT 
              s.title,
              SUM(smd.views_count) as total_views
           FROM stories s
           LEFT JOIN story_metrics_daily smd ON s.id = smd.story_id
           WHERE s.author_id = :user_id 
             AND s.deleted_at IS NULL
           GROUP BY s.id, s.title
           ORDER BY total_views DESC
           LIMIT 5";
  
  $stmt3 = $pdo->prepare($sql3);
  $stmt3->execute(['user_id' => $userId]);
  $datosTop = $stmt3->fetchAll(PDO::FETCH_ASSOC);

  $topTitulos = [];
  $topVistas = [];
  foreach ($datosTop as $dato) {
      $topTitulos[] = $dato['title'];
      $topVistas[] = (int)$dato['total_views'];
  }

  $fechasJson = json_encode($fechas, JSON_UNESCAPED_UNICODE);
  $vistasJson = json_encode($vistas, JSON_UNESCAPED_UNICODE);
  $estadosJson = json_encode($estados, JSON_UNESCAPED_UNICODE);
  $topTitulosJson = json_encode($topTitulos, JSON_UNESCAPED_UNICODE);
  $topVistasJson = json_encode($topVistas, JSON_UNESCAPED_UNICODE);
  ?>
  
  <div class="drawer lg:drawer-open">
    <input id="my-drawer" type="checkbox" class="drawer-toggle" />

    <div class="drawer-content flex flex-col">
      <?php require_once __DIR__ . '/components/navbar.php'; ?>

      <div class="border-t border-base-300"></div>

      <div class="p-6">
        <h2 class="text-2xl font-bold mb-6">📊 Estadísticas de <?= htmlspecialchars($user['name']) ?></h2>
        <p class="text-gray-600 mb-8">Analiza el rendimiento de tus historias publicadas.</p>

        <div class="grid grid-cols-1 gap-6">
          
            <!-- evolucion de vistas -->
          <div class="card bg-base-100 shadow-xl">
            <div class="card-body">
              <h3 class="card-title text-lg">📈 Evolución de Vistas (Últimos 30 días)</h3>
              <div id="grafica-vistas" style="height: 400px;"></div>
            </div>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- estado de historias -->
            <div class="card bg-base-100 shadow-xl">
              <div class="card-body">
                <h3 class="card-title text-lg">📝 Estado de tus Historias</h3>
                <div id="grafica-estado" style="height: 400px;"></div>
              </div>
            </div>

            <!-- top 5 historias mas vistas -->
            <div class="card bg-base-100 shadow-xl">
              <div class="card-body">
                <h3 class="card-title text-lg">🏆 Top 5 Historias Más Vistas</h3>
                <div id="grafica-top" style="height: 400px;"></div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

    <?php require_once __DIR__ . '/components/sidebar.php'; ?>
  </div>

  <script>
    // evolución de vistas 
    const fechas = <?php echo $fechasJson; ?>;
    const vistas = <?php echo $vistasJson; ?>;

    Highcharts.chart('grafica-vistas', {
      chart: {
        type: 'line'
      },
      title: {
        text: null
      },
      xAxis: {
        categories: fechas,
        title: {
          text: 'Fecha'
        }
      },
      yAxis: {
        title: {
          text: 'Número de Vistas'
        },
        min: 0
      },
      tooltip: {
        headerFormat: '<b>{point.x}</b><br/>',
        pointFormat: 'Vistas: {point.y}'
      },
      plotOptions: {
        line: {
          dataLabels: {
            enabled: false
          },
          enableMouseTracking: true
        }
      },
      series: [{
        name: 'Vistas',
        data: vistas,
        color: '#4caefe'
      }],
      credits: {
        enabled: false
      }
    });

    // estado de historias 
    const estados = <?php echo $estadosJson; ?>;

    Highcharts.chart('grafica-estado', {
      chart: {
        type: 'pie'
      },
      title: {
        text: null
      },
      tooltip: {
        pointFormat: '<b>{point.y}</b> historias<br/>Porcentaje: <b>{point.percentage:.1f}%</b>'
      },
      accessibility: {
        point: {
          valueSuffix: '%'
        }
      },
      plotOptions: {
        pie: {
          allowPointSelect: true,
          cursor: 'pointer',
          dataLabels: {
            enabled: true,
            format: '<b>{point.name}</b>: {point.percentage:.1f} %'
          },
          innerSize: '50%'
        }
      },
      series: [{
        name: 'Historias',
        colorByPoint: true,
        data: estados
      }],
      credits: {
        enabled: false
      }
    });

    // top 5 historias mas vistas 
    const topTitulos = <?php echo $topTitulosJson; ?>;
    const topVistas = <?php echo $topVistasJson; ?>;

    Highcharts.chart('grafica-top', {
      chart: {
        type: 'bar'
      },
      title: {
        text: null
      },
      xAxis: {
        categories: topTitulos,
        title: {
          text: null
        }
      },
      yAxis: {
        min: 0,
        title: {
          text: 'Vistas Totales',
          align: 'high'
        },
        labels: {
          overflow: 'justify'
        }
      },
      tooltip: {
        valueSuffix: ' vistas'
      },
      plotOptions: {
        bar: {
          dataLabels: {
            enabled: true
          }
        }
      },
      legend: {
        enabled: false
      },
      series: [{
        name: 'Vistas',
        data: topVistas,
        color: '#2dd9db'
      }],
      credits: {
        enabled: false
      }
    });
  </script>
</body>

</html>