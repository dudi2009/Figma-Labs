<div class="dashboard inventory-table-page">
    <div class="page-title">
        <h2>Dashboard</h2>
        <p class="subtitle">Last Update At, <?php echo date('d F Y'); ?></p>
    </div>

    <div class="stats" style="display: flex; gap: 20px; margin-bottom: 20px;">
        <div class="stat-card" style="display: flex; align-items: center; gap: 15px; border: 2px solid #2545A1; border-radius: 12px; padding: 15px; width: 100%; box-shadow: 0 4px 6px rgba(0,0,0,0.05); background:white;">
            <div class="stat-icon" style="background-color: #AEC2EA; width: 60px; height: 60px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">
                <img src="assets/Export/dashboard.svg" style="width:30px;height:30px; filter: invert(0.2) sepia(1) saturate(5) hue-rotate(200deg);" onerror="this.src='https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.x/svgs/solid/laptop.svg'">
            </div>
            <div class="stat-info">
                <h3 style="margin: 0; font-size: 14px; color: #333;">Total Barang:</h3>
                <p style="margin: 0; font-size: 28px; font-weight: bold; color: #333;">200</p>
            </div>
        </div>
        <div class="stat-card success" style="display: flex; align-items: center; gap: 15px; border: 2px solid #25CD52; border-radius: 12px; padding: 15px; width: 100%; box-shadow: 0 4px 6px rgba(0,0,0,0.05); background:white;">
            <div class="stat-icon" style="background-color: #B3EDC2; width: 60px; height: 60px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">
                <img src="https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.x/svgs/solid/thumbs-up.svg" style="width:25px;height:25px; filter: invert(0.3) sepia(1) saturate(5) hue-rotate(90deg);" onerror="this.style.display='none'">
            </div>
            <div class="stat-info">
                <h3 style="margin: 0; font-size: 14px; color: #333;">Kondisi Bagus:</h3>
                <p style="margin: 0; font-size: 28px; font-weight: bold; color: #333;">180</p>
            </div>
        </div>
        <div class="stat-card danger" style="display: flex; align-items: center; gap: 15px; border: 2px solid #EA3636; border-radius: 12px; padding: 15px; width: 100%; box-shadow: 0 4px 6px rgba(0,0,0,0.05); background:white;">
            <div class="stat-icon" style="background-color: #FFDFDF; width: 60px; height: 60px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">
                <img src="https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.x/svgs/solid/thumbs-down.svg" style="width:25px;height:25px; filter: invert(0.2) sepia(1) saturate(5) hue-rotate(320deg);" onerror="this.style.display='none'">
            </div>
            <div class="stat-info">
                <h3 style="margin: 0; font-size: 14px; color: #333;">Kondisi Buruk:</h3>
                <p style="margin: 0; font-size: 28px; font-weight: bold; color: #333;">20</p>
            </div>
        </div>
    </div>

    <div class="dashboard-details" style="display: flex; gap: 20px;">
        <div class="chart card-container" style="flex: 1; border-radius: 12px; padding: 24px; background:white;">
            <!-- 🔹 CHART -->
            <div class="glass-card mb-4" style="width: 100%;">
                <div class="d-flex justify-content-between align-items-center mb-3" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h5 style="margin: 0; font-size: 18px;">
                        📊 Grafik Kondisi Barang
                    </h5>
                    <span class="badge bg-success" style="background-color: #25CD52; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                        Realtime
                    </span>
                </div>
                <div class="chart-container" style="position: relative; width: 100%; height: 250px; display: flex; justify-content: center;">
                    <canvas id="myChart"></canvas>
                </div>
            </div>
        </div>
        <div class="recent-activities card-container" style="flex: 1.2; background:white; padding: 24px; border-radius: 12px;">
            <h3 style="margin-top:0; margin-bottom:20px; font-size:18px;">Aktivitas Terbaru</h3>
            <table class="data-table" style="width: 100%; border-collapse: separate; border-spacing: 0; background: transparent;">
                <thead>
                    <tr style="background-color: #F8F9FA;">
                        <th style="padding:12px; text-align:left; border-top-left-radius:8px; border-bottom-left-radius:8px; color:#555;">No</th>
                        <th style="padding:12px; text-align:left; color:#555;">Nama</th>
                        <th style="padding:12px; text-align:left; color:#555;">Date</th>
                        <th style="padding:12px; text-align:left; border-top-right-radius:8px; border-bottom-right-radius:8px; color:#555;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM inventaris ORDER BY tgl_update DESC LIMIT 5";
                    $result = mysqli_query($conn, $query);
                    if ($result) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $badgeClass = "badge-baik";
                            if(strtolower($row['kondisi']) == "rusak") $badgeClass = "badge-rusak";
                            if(strtolower($row['kondisi']) == "perbaikan") $badgeClass = "badge-perbaikan";

                            echo "<tr>";
                            echo "<td style='padding:12px; border-bottom:1px solid #eee;'>{$no}.</td>";
                            echo "<td style='padding:12px; border-bottom:1px solid #eee; color:#555;'>{$row['nama_barang']}</td>";
                            echo "<td style='padding:12px; border-bottom:1px solid #eee; color:#555;'>{$row['tgl_update']}</td>";
                            echo "<td style='padding:12px; border-bottom:1px solid #eee;'><span class=\"badge {$badgeClass}\">{$row['kondisi']}</span> <svg style=\"width:16px;height:16px;float:right;color:#A7A7A7;margin-top:2px;\" viewBox=\"0 0 24 24\" fill=\"currentColor\"><circle cx=\"12\" cy=\"12\" r=\"2\"/><circle cx=\"12\" cy=\"5\" r=\"2\"/><circle cx=\"12\" cy=\"19\" r=\"2\"/></svg></td>";
                            echo "</tr>";
                            $no++;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tambahkan script Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('myChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Bagus', 'Rusak', 'Perbaikan'],
                datasets: [{
                    label: 'Kondisi Barang',
                    data: [180, 20, 0], // Data dummy (bisa diganti sesuai database)
                    backgroundColor: [
                        '#25CD52', // Bagus (Hijau)
                        '#EA3636', // Rusak (Merah)
                        '#ECA635'  // Perbaikan (Kuning/Orange)
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    }
</script>