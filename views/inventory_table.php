<div class="inventory-table-page">
    <div class="page-title">
        <h2>Table</h2>
        <p class="subtitle">Last Update At, <?php echo date('d F Y'); ?></p>
    </div>

    <div class="card-container">
        <h3>Aktivitas Terbaru</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>kode assets</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Pastikan variabel $conn tersedia dari index.php
                $query = "SELECT * FROM inventaris ORDER BY id_barang DESC";
                $result = mysqli_query($conn, $query);
                
                if ($result && mysqli_num_rows($result) > 0) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        // Tentukan class warna badge bergantung kepada kondisi
                        $badgeClass = '';
                        if ($row['kondisi'] == 'Baik') {
                            $badgeClass = 'badge-baik';
                        } elseif ($row['kondisi'] == 'Rusak') {
                            $badgeClass = 'badge-rusak';
                        } else {
                            $badgeClass = 'badge-perbaikan';
                        }
                        
                        // Format tarikh agar nampak ringkas (contoh: 12/10/13)
                        $tgl = date('n/j/y', strtotime($row['tgl_update']));

                        echo "<tr>";
                        echo "<td>{$no}.</td>";
                        echo "<td>{$row['nama_barang']}</td>";
                        echo "<td>{$row['kode_aset']}</td>";
                        echo "<td>{$tgl}</td>";
                        echo "<td><span class='badge {$badgeClass}'>{$row['kondisi']}</span></td>";
                        echo "<td class='action-cell'>
                                <a href='index.php?page=form&id={$row['id_barang']}' class='btn-icon text-warning' title='Edit'><img src='assets/Export/edit.svg' alt='Edit' width='16' onerror=\"this.onerror=null; this.src='https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.x/svgs/solid/pen-to-square.svg';\"></a>
                                <a href='index.php?action=delete&id={$row['id_barang']}' class='btn-icon text-danger' title='Hapus' onclick=\"return confirm('HAPUS SALAH SATU KENDARAAN & LOKASI PARKIR ketika masih aktive / digunakan?');\"><img src='assets/Export/delete.svg' alt='Hapus' width='16' onerror=\"this.onerror=null; this.src='https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.x/svgs/solid/trash.svg';\"></a>
                              </td>";
                        echo "</tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>Tiada data untuk dipaparkan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>