<?php
include "koneksi.php";

if (!isset($koneksi) || !$koneksi) {
    die("Koneksi ke database gagal. Pastikan file koneksi.php benar dan database db_noise sudah dibuat.");
}

$data = mysqli_query($koneksi, "SELECT * FROM tb_noise ORDER BY id DESC LIMIT 20");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Monitoring Kebisingan Ruangan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <meta http-equiv="refresh" content="10"> <!-- Auto refresh setiap 10 detik -->
  <style>
    body {
      background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
      font-family: 'Poppins', sans-serif;
      color: #333;
      min-height: 100vh;
    }
    h1 {
      font-weight: 700;
      margin-top: 30px;
      color: #fff;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    .card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      backdrop-filter: blur(10px);
    }
    .alert {
      border-radius: 15px;
    }
    .high { color: #ff4b5c; font-weight: bold; }
    .normal { color: #28a745; font-weight: bold; }
    footer {
      text-align: center;
      color: #fff;
      margin-top: 30px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1 class="text-center">📈 Monitoring Kebisingan Ruangan</h1>

    <!-- Card Data Terbaru -->
    <div class="card mt-4 p-4 text-center">
      <h4 class="mb-3">📊 Data Terbaru</h4>
      <?php
        $terbaru = mysqli_query($koneksi, "SELECT * FROM tb_noise ORDER BY id DESC LIMIT 1");
        if ($row = mysqli_fetch_assoc($terbaru)) {
          $level = $row['noise_level'];
          $status = ($level > 60)
            ? "<span class='high'>BISING ⚠️</span>"
            : "<span class='normal'>Normal ✅</span>";
          $warna = ($level > 60) ? "danger" : "success";
          echo "<div class='alert alert-$warna'>
                  <h2 style='font-weight:700;'>$level dB</h2>
                  <p>Status: $status</p>
                  <p><small>Waktu: {$row['waktu']}</small></p>
                </div>";
        } else {
          echo "<p>Belum ada data kebisingan.</p>";
        }
      ?>
    </div>

    <!-- Grafik Tren Kebisingan -->
    <div class="card p-4">
      <h4 class="text-center mb-3">📉 Grafik Tren Kebisingan</h4>
      <canvas id="noiseChart" height="100"></canvas>
    </div>

    <!-- Tabel Riwayat -->
    <div class="card p-4">
      <h4 class="text-center mb-3">🗂️ Riwayat Data Kebisingan</h4>
      <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
          <thead class="table-dark text-center">
            <tr>
              <th>No</th>
              <th>Tingkat Kebisingan (dB)</th>
              <th>Waktu</th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            $no = 1;
            $labels = [];
            $values = [];
            if (mysqli_num_rows($data) > 0) {
              while($r = mysqli_fetch_assoc($data)){
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$r['noise_level']}</td>
                        <td>{$r['waktu']}</td>
                      </tr>";
                $labels[] = $r['waktu'];
                $values[] = $r['noise_level'];
                $no++;
              }
            } else {
              echo "<tr><td colspan='3'>Belum ada data</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>

    <footer>
      <p>© 2025 Sistem Monitoring Kebisingan IoT | ESP8266 + Sensor Suara</p>
    </footer>
  </div>

  <!-- Chart.js Script -->
  <script>
    const ctx = document.getElementById('noiseChart').getContext('2d');
    const noiseChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: <?php echo json_encode(array_reverse($labels)); ?>,
        datasets: [{
          label: 'Tingkat Kebisingan (dB)',
          data: <?php echo json_encode(array_reverse($values)); ?>,
          borderColor: '#ff4b5c',
          backgroundColor: 'rgba(255,75,92,0.2)',
          tension: 0.3,
          fill: true,
          borderWidth: 2,
          pointRadius: 3,
          pointBackgroundColor: '#ff4b5c'
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: { 
            beginAtZero: true,
            title: { display: true, text: 'dB (Desibel)' },
            grid: { color: 'rgba(255,255,255,0.2)' }
          },
          x: { 
            title: { display: true, text: 'Waktu' },
            ticks: { color: '#333', maxRotation: 90, minRotation: 45 }
          }
        },
        plugins: {
          legend: { display: false },
          tooltip: { mode: 'index', intersect: false }
        }
      }
    });
  </script>
</body>
</html>
