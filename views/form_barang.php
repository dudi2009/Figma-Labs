<?php
$id_barang = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$nama_barang = '';
$kode_aset = '';
$kondisi = 'Baik';
$stok = 0;
$action_url = 'index.php?action=add';

if ($id_barang > 0) {
    $query = "SELECT * FROM inventaris WHERE id_barang=$id_barang";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $nama_barang = $row['nama_barang'];
        $kode_aset = $row['kode_aset'];
        $kondisi = $row['kondisi'];
        $stok = $row['stok'];
        $action_url = 'index.php?action=update';
    }
}
?>
<div class="form-barang">
    <h2>Form</h2>
    <p>Last Update At, <?php echo date('d F Y'); ?></p>

    <div class="form-container">
        <form action="<?php echo $action_url; ?>" method="POST">
            <?php if ($id_barang > 0): ?>
                <input type="hidden" name="id_barang" value="<?php echo $id_barang; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="nama_barang">Nama laptop</label>
                <input type="text" id="nama_barang" name="nama_barang" value="<?php echo $nama_barang; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="kode_aset">Kode</label>
                <input type="text" id="kode_aset" name="kode_aset" value="<?php echo $kode_aset; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="kondisi">Kondisi</label>
                <select id="kondisi" name="kondisi">
                    <option value="Baik" <?php if ($kondisi == 'Baik') echo 'selected'; ?>>Baik</option>
                    <option value="Rusak" <?php if ($kondisi == 'Rusak') echo 'selected'; ?>>Rusak</option>
                    <option value="Perbaikan" <?php if ($kondisi == 'Perbaikan') echo 'selected'; ?>>Perbaikan</option>
                </select>
            </div>
            
            <button type="submit" class="btn-submit">Submit</button>
        </form>
    </div>
</div>