<style>
  .dashboard-wrapper {
    padding: 15px;
  }

  .grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 25px;
  }

  .card {
    background: linear-gradient(145deg, #ffffff, #f7f7f7);
    border-radius: 14px;
    padding: 18px 22px;
    box-shadow: 0px 8px 16px rgba(0,0,0,0.12);
    transition: .3s;
    text-align: center;
  }

  .card:hover {
    transform: translateY(-6px);
    box-shadow: 0px 14px 30px rgba(0,0,0,0.2);
  }

  .card h3 {
    margin-bottom: 14px;
    font-size: 18px;
    font-weight: bold;
    color: #a11224;
  }

  canvas {
    max-width: 100%;
    height: 280px !important;
  }
</style>
<div class="dashboard-wrapper">
<h2 style="color:#a11224; margin-bottom:20px; display:flex; align-items:center;">
  <i class="fa-solid fa-chart-line" style="margin-right:10px; font-size:24px;"></i>
  Grafik Laporan Kerja Sama
</h2>
  <div class="grid">
    <div class="card">
      <h3>Status Kerja Sama (Persentase)</h3>
      <canvas id="chartStatus"></canvas>
    </div>
    <div class="card">
      <h3>Kerja Sama per Bulan</h3>
      <canvas id="chartBulan"></canvas>
    </div>
    <div class="card">
      <h3>Kerja Sama per Tahun</h3>
      <canvas id="chartTahun"></canvas>
    </div>
    <div class="card">
      <h3>Total Mitra</h3>
      <canvas id="chartMitra"></canvas>
      <p style="margin-top:10px; font-size:20px; font-weight:bold;"><?= $mitra ?> Mitra</p>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function grad(ctx, c1, c2) {
  const g = ctx.createLinearGradient(0,0,0,280);
  g.addColorStop(0, c1);
  g.addColorStop(1, c2);
  return g;
}
const statusCtx = document.getElementById("chartStatus").getContext("2d");
new Chart(statusCtx, {
  type: "doughnut",
  data: {
    labels: ["Aktif", "Proses", "Nonaktif"],
    datasets: [{
      data: [<?= $aktif ?>, <?= $proses ?>, <?= $nonaktif ?>],
      backgroundColor: [grad(statusCtx,"#2ecc71","#27ae60"), grad(statusCtx,"#f1c40f","#f39c12"), grad(statusCtx,"#e74c3c","#c0392b")],
      borderWidth: 2,
    }]
  },
  options: {
    plugins: {
      legend: { position: "bottom" }
    }
  }
});
const bulanCtx = document.getElementById("chartBulan").getContext("2d");
new Chart(bulanCtx, {
  type: "bar",
  data: {
    labels: <?= $bulan ?>,
    datasets: [{
      label: "Kerjasama per Bulan",
      data: <?= $jumlah_bulan ?>,
      backgroundColor: grad(bulanCtx, "#3498db", "#2980b9"),
      borderRadius: 12
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true } }
  }
});
const tahunCtx = document.getElementById("chartTahun").getContext("2d");
new Chart(tahunCtx, {
  type: "line",
  data: {
    labels: <?= $tahun ?>,
    datasets: [{
      label: "Kerjasama per Tahun",
      data: <?= $jumlah_per_tahun ?>,
      fill: true,
      backgroundColor: grad(tahunCtx, "rgba(231,76,60,.3)", "rgba(192,57,43,.1)"),
      borderColor: "#e74c3c",
      tension: 0.3,
      borderWidth: 3,
      pointBackgroundColor: "#e74c3c",
      pointRadius: 6
    }]
  }
});
const mitraCtx = document.getElementById("chartMitra").getContext("2d");
new Chart(mitraCtx, {
  type: "pie",
  data: {
    labels: ["Mitra Terdaftar"],
    datasets: [{
      data: [<?= $mitra ?>],
      backgroundColor: grad(mitraCtx, "#8e44ad", "#9b59b6")
    }]
  },
  options: { plugins: { legend: { display: false } } }
});
</script>