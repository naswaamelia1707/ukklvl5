<?php
require_once 'koneksi.php';
require_once 'helpers.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id, password, fullname FROM users WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['fullname'] ?? $username;
            header('Location: index.php');
            exit;
        }
    }
    $error = "Username atau password salah.";
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login - Inventaris</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fff5f7 0%, #ffeef3 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(249, 115, 165, 0.4);
            width: 100%;
            max-width: 450px;
            text-align: center;
            border: 3px solid #ffccd5;
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 102, 153, 0.1) 0%, rgba(255, 163, 177, 0.05) 100%);
            z-index: 0;
        }

        .container > * {
            position: relative;
            z-index: 1;
        }

        h2 {
            color: #ff4d8d;
            margin-bottom: 30px;
            font-size: 2.5em;
            font-weight: 700;
            text-shadow: 1px 1px 3px rgba(255, 102, 153, 0.2);
            letter-spacing: -0.5px;
        }

        .error {
            background: #fff0f3;
            color: #ff1a57;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 25px;
            border: 2px solid #ffb3c1;
            font-size: 1.05em;
            font-weight: 500;
            box-shadow: 0 3px 10px rgba(255, 77, 141, 0.15);
            animation: pulse 0.5s;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }

        label {
            display: block;
            text-align: left;
            margin-bottom: 10px;
            font-weight: 600;
            color: #ff6699;
            font-size: 1.1em;
            margin-top: 15px;
            letter-spacing: 0.5px;
        }

        input[type="text"], 
        input[type="password"] {
            width: 100%;
            padding: 16px 20px;
            margin-bottom: 25px;
            border: 3px solid #ffb3c1;
            border-radius: 18px;
            font-size: 1.1em;
            transition: all 0.4s ease;
            outline: none;
            background: #fff9fb;
            font-weight: 500;
        }

        input[type="text"]:focus, 
        input[type="password"]:focus {
            border-color: #ff4d8d;
            box-shadow: 0 0 0 4px rgba(255, 77, 141, 0.25);
            background: white;
            transform: scale(1.01);
        }

        button {
            background: linear-gradient(135deg, #ff6699 0%, #ff4d8d 100%);
            color: white;
            border: none;
            padding: 18px 0;
            font-size: 1.2em;
            font-weight: 700;
            border-radius: 20px;
            cursor: pointer;
            width: 100%;
            transition: all 0.4s ease;
            margin-top: 10px;
            letter-spacing: 1px;
            box-shadow: 0 6px 20px rgba(255, 102, 153, 0.5);
            position: relative;
            overflow: hidden;
        }

        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: all 0.6s;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 102, 153, 0.7);
            background: linear-gradient(135deg, #ff4d8d 0%, #ff3377 100%);
        }

        button:hover::before {
            left: 100%;
        }

        button:active {
            transform: translateY(1px);
        }

        .register-link {
            margin-top: 30px;
            color: #ff6699;
            font-size: 0.95em;
        }

        .register-link a {
            color: #ff4d8d;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .register-link a:hover {
            color: #ff3377;
            text-decoration: underline;
        }

        .logo {
            margin-bottom: 20px;
            color: #ff4d8d;
            font-size: 1.8em;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .logo span {
            color: #ff3377;
        }

        @media (max-width: 480px) {
            .container {
                padding: 30px 25px;
                margin: 10px;
                border-radius: 20px;
            }
            
            h2 {
                font-size: 2.1em;
                margin-bottom: 25px;
            }
            
            input[type="text"], 
            input[type="password"] {
                padding: 14px 15px;
                font-size: 1em;
            }
            
            button {
                padding: 16px 0;
                font-size: 1.1em;
            }
        }

        @media (max-width: 360px) {
            .container {
                padding: 25px 20px;
            }
            
            h2 {
                font-size: 1.9em;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">INVENTARIS<span>.</span></div>
        <h2>Login Sistem</h2>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required 
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            
            <button type="submit">MASUK</button>
        </form>
        <div class="register-link">
            Belum punya akun? <a href="register.php">Daftar disini</a>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                container.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>

</html>