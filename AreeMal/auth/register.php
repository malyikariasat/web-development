<?php
include("../config/db.php");

$message = "";
$msg_type = ""; // To differentiate between error and success styles

if (isset($_POST['register'])) {

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Password encryption
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $message = "Email already registered!";
        $msg_type = "error";
    } else {
        $query = "INSERT INTO users (name, email, password)
                  VALUES ('$name', '$email', '$hashed_password')";

        if (mysqli_query($conn, $query)) {
            $message = "Registration successful! You can now login.";
            $msg_type = "success";
        } else {
            $message = "Something went wrong!";
            $msg_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | AreeMal Cafe & Bakery</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
	<script src="../assets/cursor.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Inter:wght@400;500;600&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --primary-gold: #D4AF37;
            --dark-bg: #1a1a1a;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 50%, #2d2d2d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        /* PARTICLES */
        .bg-particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }
        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: var(--primary-gold);
            border-radius: 50%;
            opacity: 0.2;
            animation: float 20s infinite ease-in-out;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            50% { transform: translateY(-100px) translateX(50px); }
        }
        .particle:nth-child(1) { top: 15%; left: 15%; animation-delay: 0s; }
        .particle:nth-child(2) { top: 35%; left: 85%; animation-delay: 3s; }
        .particle:nth-child(3) { top: 65%; left: 25%; animation-delay: 6s; }

        /* CONTAINER */
        .login-container {
            position: relative;
            z-index: 10;
            max-width: 450px;
            width: 90%;
            animation: slideUp 0.8s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* LOGO */
        .logo-section { text-align: center; margin-bottom: 25px; }
        .logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 2px solid var(--primary-gold);
            padding: 5px;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            margin-bottom: 10px;
            object-fit: contain;
        }
        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 900;
            background: linear-gradient(135deg, #FFD700, #D4AF37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* CARD */
        .login-card {
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(212,175,55,0.2);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
        }
        .card-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 10px;
            text-align: center;
        }
        .card-subtitle {
            text-align: center;
            color: rgba(255,255,255,0.6);
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* FORM ELEMENTS */
        .form-group { margin-bottom: 20px; }
        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            opacity: 0.6;
        }
        .form-input {
            width: 100%;
            padding: 16px 16px 16px 50px;
            background: rgba(255,255,255,0.05);
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            color: #fff;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
        }
        .form-input:focus {
            outline: none;
            background: rgba(255,255,255,0.08);
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 4px rgba(212,175,55,0.1);
        }

        .login-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s;
            margin-top: 10px;
            box-shadow: 0 10px 30px rgba(212,175,55,0.3);
        }
        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(212,175,55,0.5);
        }

        /* ALERTS */
        .alert-msg {
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            text-align: center;
            margin-bottom: 20px;
        }
        .alert-error {
            background: rgba(220, 38, 38, 0.2);
            border: 1px solid rgba(220, 38, 38, 0.5);
            color: #ffcccc;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.5);
            color: #d1fae5;
        }

        /* FOOTER */
        .card-footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 14px;
            color: rgba(255,255,255,0.6);
        }
        .link-gold {
            color: var(--primary-gold);
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .link-gold:hover { text-decoration: underline; }
        .back-link {
            display: block;
            margin-top: 15px;
            font-size: 13px;
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            transition: 0.3s;
        }
        .back-link:hover { color: #fff; }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>

    <div class="bg-particles">
        <div class="particle"></div><div class="particle"></div><div class="particle"></div>
    </div>

    <div class="login-container">
        
        <div class="logo-section">
            <img src="../assets/images/logo.jpeg" alt="Logo" class="logo">
            <h1 class="brand-title">Join AreeMal</h1>
        </div>

        <div class="login-card">
            <h2 class="card-title">Create Account</h2>
            <p class="card-subtitle">Begin your experience with us</p>

            <?php if(!empty($message)): ?>
                <div class="alert-msg <?php echo ($msg_type == 'success') ? 'alert-success' : 'alert-error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                
                <div class="form-group">
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input type="text" name="name" class="form-input" placeholder="Full Name" required>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <span class="input-icon">📧</span>
                        <input type="email" name="email" class="form-input" placeholder="Email Address" required>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <span class="input-icon">🔑</span>
                        <input type="password" name="password" class="form-input" placeholder="Password" required>
                    </div>
                </div>

                <button type="submit" name="register" class="login-btn">Register</button>
            </form>

            <div class="card-footer">
                <p>Already have an account? <a href="login.php" class="link-gold">Login Here</a></p>
                <a href="../index.php" class="back-link">← Back to Home</a>
            </div>
        </div>

    </div>
</body>
</html>