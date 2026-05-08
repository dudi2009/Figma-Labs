<?php
require_once 'config/koneksi.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'add' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kode_aset   = mysqli_real_escape_string($conn, $_POST['kode_aset']);
    $kondisi     = mysqli_real_escape_string($conn, $_POST['kondisi']);
    $stok        = (int)$_POST['stok'];
    $tgl_update  = date('Y-m-d');

    $query = "INSERT INTO inventaris (nama_barang, kode_aset, kondisi, stok, tgl_update) 
              VALUES ('$nama_barang', '$kode_aset', '$kondisi', $stok, '$tgl_update')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?page=table");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_barang   = (int)$_POST['id_barang'];
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kode_aset   = mysqli_real_escape_string($conn, $_POST['kode_aset']);
    $kondisi     = mysqli_real_escape_string($conn, $_POST['kondisi']);
    $stok        = (int)$_POST['stok'];
    $tgl_update  = date('Y-m-d');

    $query = "UPDATE inventaris SET 
              nama_barang='$nama_barang', 
              kode_aset='$kode_aset', 
              kondisi='$kondisi', 
              stok=$stok, 
              tgl_update='$tgl_update' 
              WHERE id_barang=$id_barang";
              
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?page=table");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if ($action == 'delete' && isset($_GET['id'])) {
    $id_barang = (int)$_GET['id'];
    
    // Cek apakah data ini sedang aktif
    // Asumsi: jika stok > 0 atau kondisi = 'Baik', maka dianggap "masih aktif/digunakan"
    $check_query = "SELECT * FROM inventaris WHERE id_barang=$id_barang";
    $result_check = mysqli_query($conn, $check_query);
    if ($result_check && mysqli_num_rows($result_check) > 0) {
        $data_check = mysqli_fetch_assoc($result_check);
        if ($data_check['kondisi'] == 'Baik' || $data_check['stok'] > 0) {
            echo "<script>
                alert('GAGAL MENGHAPUS! Tidak dapat menghapus karena Kendaraan/Area Parkir ini sedang status Aktif atau Masih Digunakan.');
                window.location.href='index.php?page=table';
            </script>";
            exit();
        }
    }

    $query = "DELETE FROM inventaris WHERE id_barang=$id_barang";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?page=table");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>