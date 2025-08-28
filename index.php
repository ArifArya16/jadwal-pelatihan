<?php
    session_start();
    if (isset($_SESSION['user_id'])) {
        header("Location: dashboard.php");
    }
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Talent Kominfo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #e6f2ff;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        .navbar {
            justify-content: flex-end;
            background-color: white;
            padding: 15px 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand img {
            height: 50px;
        }

        .navbar .btn {
            margin-left: 10px;
            border-radius: 20px;
            font-weight: bold;
        }

        .navbar .btn:hover {
            background: rgb(5, 100, 200);
        }

        .welcome-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-align: left;
            padding: 50px;
            background-color: #e6f2ff;
            height: calc(100vh - 70px);
        }

        .welcome-section .text-content {
            max-width: 600px;
        }

        .welcome-section h2 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .welcome-section p {
            width: 95%;
            font-size: 1rem;
            color: #666;
            margin-bottom: 30px;
        }

        .logo {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 70px;
        }

        .logo img {
            width: 300px;
            margin-right: -30px;
            margin-top: -25px;
        }

        .floating-logo {
            position: fixed;
            top: -10px;
            /* Jarak dari atas */
            left: 30px;
            /* Jarak dari kiri */
            width: 90px;
            /* Sesuaikan ukuran */
            z-index: 9999;
            /* Supaya di atas elemen lain */
        }
    </style>
</head>

<body>
<img src="images/logo-digitalent.png" alt="Digital Talent" class="floating-logo">

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="logo" href="index.php">
            <img src="images/logo-digitalent1.png" alt="">
        </a>
        <div>
            <a href="login.php" class="btn btn-outline-primary">Login</a>
            <!-- <a href="register.php" class="btn btn-outline-primary">Sign Up</a> -->
        </div>
    </div>
</nav>

    <div class="welcome-section">
        <div class="text-content">
            <h2>Jadwal Pelatihan Digital Talent Kominfo</h2>
            <p>Platform resmi penjadwalan pelatihan Digital Talent Kominfo -
                Tingkatkan kompetensi digital Anda bersama para ahli</p>
        </div>
        <div class="logo">
            <img src="images/logo-digitalent.png" alt="Digital Talent Logo">
        </div>
    </div>
</body>

</html>
