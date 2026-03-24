<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION["user_id"])) {
    $role = $_SESSION["role"];
    header("Location: $role/dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Codex Library System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&display=swap');

        body {
            margin: 0;
            padding: 0;
            font-family: 'Merriweather', serif;
            background: #ebe3fdff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .container {
            background: #fff;
            max-width: 600px;
            width: 100%;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .container img {
            max-height: 100px;
            margin-bottom: 20px;
        }

        h1 {
            color: #382e1f;
            font-size: 32px;
            margin-bottom: 10px;
        }

        p {
            color: #5e4c36;
            font-size: 18px;
            margin-bottom: 30px;
        }

        a.btn {
            display: inline-block;
            margin: 10px;
            padding: 12px 28px;
            background: #382e1f;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        a.btn:hover {
            background: #241b11;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 30px 20px;
            }
            h1 {
                font-size: 26px;
            }
            p {
                font-size: 16px;
            }
            a.btn {
                width: 100%;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <img src="assets/images/Codex.png" alt="Codex Logo">
    <h1>Welcome to Codex</h1>
    <p>Your digital bookshelf awaits !</p>

    <a class="btn" href="auth/login.php">Login</a>
    <a class="btn" href="auth/register.php">Register</a>
</div>

</body>
</html>
