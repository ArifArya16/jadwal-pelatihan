<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role_id != 3");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && $password === $user['password']) { // Gunakan password_verify() untuk production
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role_id'] = $user['role_id'];

        // Redirect berdasarkan role
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Email atau password salah!";
        header("Location: login.php");
        exit();
    }

    $stmt->close();
}

// Handle registration
if (isset($_POST['register'])) {
    $nama             = $_POST['nama'];
    $email            = $_POST['email'];
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $isAdmin          = isset($_POST['admin_code']);
    $adminCode        = $_POST['admin_code'] ?? '';

    // Validate password
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Password tidak cocok!";
        header("Location: register.php");
        exit();
    }

    // Check if email is already registered
    $check_email = "SELECT COUNT(*) as count FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_email);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row['count'] > 0) {
        $_SESSION['error'] = "Email sudah terdaftar!";
        header("Location: register.php");
        exit();
    }

    // Determine role_id
    $role_id = 3; // Default user
    if ($isAdmin) {
        if ($adminCode === 'SUP3R4DM1N') {
            $role_id = 1; // Super Admin
        } else {
            $_SESSION['error'] = "Kode Super Admin tidak valid!";
            header("Location: register.php");
            exit();
        }
    }

    // Insert new user
    $insert_query = "INSERT INTO users (nama, email, password, role_id, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())";
    $stmt = $conn->prepare($insert_query);

    if ($stmt) {
        $stmt->bind_param("sssi", $nama, $email, $password, $role_id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
            header("Location: register.php");
            exit();
        } else {
            $_SESSION['error'] = "Terjadi kesalahan saat mendaftar!";
            header("Location: register.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Terjadi kesalahan dalam mempersiapkan query!";
        header("Location: register.php");
        exit();
    }

    $stmt->close();
}