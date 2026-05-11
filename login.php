<?php
session_start();
require_once 'config/koneksi.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];
    
    // Check credentials
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Simple password check (For a real system, use password_verify())
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['profile_pic'] = $user['profile_pic'];
            $_SESSION['banner_pic'] = $user['banner_pic'];
            header("Location: index.php");
            exit;
        } else {
            $error = 'Kata laluan salah.';
        }
    } else {
        $error = 'Sila daftar akaun terlebih dahulu (Pengguna tidak wujud).';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KILLBELabs</title>
    <style>
        body { 
            margin: 0; padding: 0; overflow: hidden; background-color: #F3F4F6; 
            background: url('assets/Export/background.png') no-repeat center center fixed; /* SILA GANTI NAMA FAIL GAMBAR JIKA BERBEZA */
            background-size: cover;
            font-family: Arial, sans-serif; display: flex; justify-content: center; 
            align-items: center; height: 100vh; position: relative;
        }

        /* Card Setup */
        .auth-card {
            display: flex;
            width: 136vh; height: 80vh;
            background: #2545A1;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            z-index: 10;
        }
        .auth-image {
            width: 60%;
            background: url('assets/Export/log-secured-access-verify-identity-password-concept.jpg') center/cover;
            border-radius: 0px 40px 100px 0px; /* Lengkungan serong */
        }
        .auth-form {
            width: 55%; padding: 40px 50px;
            display: flex; flex-direction: column; justify-content: center;
            color: white; box-sizing: border-box;
        }
        .auth-form h2 {
            margin: 0 0 30px 0; font-size: 32px; text-align: center;
        }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 5px; font-size: 11px; color: #E8E8E8; }
        
        .input-field {
            display: flex; align-items: center;
            background: #E8EDF2; border-radius: 10px;
            padding: 10px 15px;
        }
        .input-field img.icon { width: 16px; height: 16px; filter: grayscale(1) opacity(0.6); margin-right: 12px; }
        .input-field input {
            border: none; outline: none; background: transparent;
            width: 100%; font-size: 14px; font-family: Arial, sans-serif; color: #333;
        }
        
        button.btn-auth {
            width: 100%; padding: 12px; margin-top: 10px;
            background: #EAA536; color: white;
            border: none; border-radius: 10px;
            font-size: 18px; font-weight: bold; cursor: pointer;
            box-shadow: 0 4px 10px rgba(234, 165, 54, 0.4);
            transition: 0.3s;
        }
        button.btn-auth:hover { background: #d99630; }
        
        .links { margin-top: 15px; text-align: center; font-size: 12px; }
        .links a { color: #EA3636; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <!-- Login Card -->
    <div class="auth-card">
        <div class="auth-image"></div>
        <div class="auth-form">
            <h2>Login</h2>
            <?php if($error) echo "<p style='color:#FFDFDF;text-align:center;font-size:13px;margin-top:-15px;'>$error</p>"; ?>
            
            <form method="POST" action="">
                <div class="input-group">
                    <label>Username</label>
                    <div class="input-field">
                        <img src="https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.x/svgs/solid/user.svg" class="icon">
                        <input type="text" name="username" required>
                    </div>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <div class="input-field">
                        <img src="https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.x/svgs/solid/lock.svg" class="icon">
                        <input type="password" name="password" required>
                        <img src="https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.x/svgs/solid/eye.svg" class="icon" style="margin-right:0; margin-left:10px; cursor:pointer;" onclick="let p=this.previousElementSibling; p.type=p.type==='password'?'text':'password';">
                    </div>
                </div>
                <button type="submit" class="btn-auth">Login</button>
            </form>
            
            <div class="links">
                Don't have account? <a href="register.php">Register</a>
            </div>
        </div>
    </div>
</body>
</html>