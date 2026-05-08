<?php
if (!isset($_SESSION['user_id'])) {
    echo "Sila login semula.";
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $profile_url = mysqli_real_escape_string($conn, trim($_POST['profile_pic']));
    $banner_url = mysqli_real_escape_string($conn, trim($_POST['banner_pic']));
    
    // Guna URL luar (contoh Pinterest/Unsplash dsb)
    $query = "UPDATE users SET profile_pic='$profile_url', banner_pic='$banner_url' WHERE id=$user_id";
    if (mysqli_query($conn, $query)) {
        $_SESSION['profile_pic'] = $profile_url;
        $_SESSION['banner_pic'] = $banner_url;
        echo "<script>alert('Profile berjaya dikemaskini!'); window.location.href='index.php?page=dashboard';</script>";
        exit;
    } else {
        $error = "Gagal mengemaskini: " . mysqli_error($conn);
    }
}
?>
<div class="form-barang">
    <div class="page-title">
        <h2>Update Profile</h2>
        <p class="subtitle">Tetapkan Banner dan Avatar anda</p>
    </div>

    <div class="form-container">
        <?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form action="" method="POST">
            <div class="form-group">
                <label>URL Gambar Profile (Avatar)</label>
                <input type="text" name="profile_pic" value="<?php echo htmlspecialchars($_SESSION['profile_pic']); ?>" required>
                <small style="color:#888;">Contoh: https://i.pinimg.com/736x/.../image.jpg</small>
            </div>
            
            <div class="form-group">
                <label>URL Gambar Banner</label>
                <input type="text" name="banner_pic" value="<?php echo htmlspecialchars($_SESSION['banner_pic']); ?>" required>
            </div>
            
            <button type="submit" class="btn-submit">Simpan Profile</button>
        </form>
    </div>
</div>