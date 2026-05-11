<?php
session_start();
require_once 'config/koneksi.php';
require_once 'modules/inventory_logic.php';

// Cek autentikasi
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Ambil maklumat dari session yang disimpan masa login
$user_name = isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin';
$profile_pic = isset($_SESSION['profile_pic']) && !empty($_SESSION['profile_pic']) ? $_SESSION['profile_pic'] : 'assets/Export/profile.jpg';
$banner_pic = isset($_SESSION['banner_pic']) && !empty($_SESSION['banner_pic']) ? $_SESSION['banner_pic'] : 'assets/Export/dropdown.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Inventaris Lab Komputer</title>
    <link rel="stylesheet" href="assets/style.css?v=<?= time(); ?>">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">
            <img src="assets/Export/logo.svg" alt="Logo" class="logo-img" onerror="this.style.display='none'">
            <h2>KillLabs</h2>
        </div>
        <ul>
            <li class="<?= ($page == 'dashboard' || $page == '') ? 'active' : '' ?>"><a href="index.php?page=dashboard"> <img class="sidebar-logo1" src="assets/Export/icons8-dashboard-25 (1).png">Dashboard</a></li>
            <li class="<?= ($page == 'table') ? 'active' : '' ?>"><a href="index.php?page=table"><img class="sidebar-logo1" src="assets/Export/icons8-table-25.png">Data Komputer</a></li>
            <li class="<?= ($page == 'form') ? 'active' : '' ?>"><a href="index.php?page=form"><img  class="sidebar-logo1"  src="assets/Export/icons8-form-25.png">Form Komputer</a></li>
        </ul>

        <!-- Shape Bunder -->
        <div class="bunder">
            <div class="ellipse-4"></div>
            <div class="ellipse-5"></div>
            <div class="ellipse-6"></div>
            <div class="ellipse-7"></div>
            <div class="ellipse-8"></div>
            <div class="ellipse-9"></div>
        </div>

        <div class="logout-item">
            <a href="logout.php"><img src="assets/Export/logout.svg" class="nav-icon" onerror="this.src='assets/Export/logout.png'"> Logout</a>
        </div>
    </div>
    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <img src="assets/Export/menu.svg" alt="Menu" class="menu-icon" width="24" id="menuToggle" style="cursor:pointer;" onerror="this.style.display='none'">
                <h3>Sistem Manajemen Inventaris Lab Komputer</h3>
            </div>
            <div class="user-info" style="position: relative; cursor: pointer;">
                <img src="<?php echo htmlspecialchars($profile_pic); ?>" alt="User" class="profile-img" onerror="this.onerror=null; this.src='https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.x/svgs/solid/user.svg';">
                <span><?php echo htmlspecialchars($user_name); ?></span>
                <svg class="dropdown-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px;margin-left:2px;"><polyline points="6 9 12 15 18 9"></polyline></svg>
                
                <!-- Dropdown Profile Card -->
                <div class="profile-dropdown">
                    <div class="profile-header">
                        <img src="<?php echo htmlspecialchars($profile_pic); ?>" alt="User" class="dp-img" onerror="this.onerror=null; this.src='https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.x/svgs/solid/user.svg';">
                        <div class="dp-info">
                            <h4 style="color:#EA3636;margin:0;font-size:16px;"><?php echo htmlspecialchars($user_name); ?></h4>
                            <a href="index.php?page=profile" style="margin:0;font-size:11px;color:#A7A7A7;text-decoration:none;">Update Profile</a>
                        </div>
                    </div>
                    <div class="profile-banner">
                        <img src="<?php echo htmlspecialchars($banner_pic); ?>" alt="Banner" style="width:100%;height:100%;object-fit:cover;">
                    </div>
                </div>
            </div>
        </div>
        <div class="content">
            <?php
            switch ($page) {
                case 'dashboard':
                    include 'views/dashboard.php';
                    break;
                case 'table':
                    include 'views/inventory_table.php';
                    break;
                case 'form':
                    include 'views/form_barang.php';
                    break;
                case 'profile':
                    include 'views/profile.php';
                    break;
                default:
                    include 'views/dashboard.php';
                    break;
            }
            ?>
        </div>
    </div>
    <script>
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
        });
    </script>
</body>
</html>