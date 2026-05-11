<?php
session_start();
require_once 'config/koneksi.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password']; // Storing as plain text for simplicity per context
    
    // Check if username exists
    $check_query = "SELECT * FROM users WHERE username = '$username'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = 'Register Eror.Coba ganti Username.';
    } else {
        // Insert new user
        $insert_query = "INSERT INTO users (username, password, profile_pic, banner_pic) VALUES ('$username', '$password', 'https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.x/svgs/solid/user-circle.svg', 'https://images.unsplash.com/photo-1579546929518-9e396f3cc809')";
        if (mysqli_query($conn, $insert_query)) {
            $success = "Pendaftaran Berhasil Silahkan Login..";
        } else {
            $error = "Terjadi ralat: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - KILLBELabs</title>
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
            width: 55%; padding: 30px 50px;
            display: flex; flex-direction: column; justify-content: center;
            color: white; box-sizing: border-box;
        }
        .auth-form h2 {
            margin: 0 0 20px 0; font-size: 32px; text-align: center;
        }
        .input-group { margin-bottom: 15px; }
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

    <!-- Register Card -->
    <div class="auth-card">
        <div class="auth-image"></div>
        <div class="auth-form">
            <h2>Register</h2>
            <?php if($error) echo "<p style='color:#FFDFDF;text-align:center;font-size:13px;margin-top:-15px;'>$error</p>"; ?>
            <?php if($success) echo "<p style='color:#25CD52;text-align:center;font-size:13px;margin-top:-15px;'>$success</p>"; ?>
            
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
                <button type="submit" class="btn-auth">Register</button>
            </form>
            
            <div class="links">
                Already have an account? <a href="login.php">Login</a>
            </div>
        </div>
    </div>
</body>
</html>