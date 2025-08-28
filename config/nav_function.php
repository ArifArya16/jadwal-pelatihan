<?php
session_start();
if (! isset($_SESSION['role_id']) && ! isset($_SESSION['user_id'])) {
    header("Location: index.php");
}
$data = [];
$tanggal_notif = [];
include_once "database.php";

if (isset($_POST['name']) && isset($_POST['email'])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $id = $_SESSION['user_id'];

    // Query update ke database
    $sql = "UPDATE users SET nama='$name', email='$email' WHERE user_id=$id"; // Ganti ID sesuai user

    if ($conn->query($sql) === TRUE) {
        echo "Profil berhasil diperbarui!";
    } else {
        echo "Error: " . $conn->error;
    }
}

if (isset($_POST['change_password'])) {
    $pass = $_POST["change_password"];
    $id = $_SESSION['user_id'];

    // Query update ke database
    $sql = "UPDATE users SET password='$pass' WHERE user_id=$id"; // Ganti ID sesuai user

    if ($conn->query($sql) === TRUE) {
        
        echo "Password berhasil diperbarui!";
    } else {
        echo "Error: " . $conn->error;
    }
}


function get_user($conn)
{
    $ids     = $_SESSION['user_id'];
    $results = $conn->query("SELECT * FROM users WHERE user_id = $ids");
    $hasil   = "";
    if ($results->num_rows > 0) {
        while ($row = $results->fetch_assoc()) {
            $hasil = $row;
        }
    }
    return $hasil;
}

function get_isi_notifikasi($conn,$tanggal)
{
        $results = $conn->query("SELECT * FROM notifikasi 
        WHERE DATE(tanggal) = '$tanggal'");
    $hasil   = [];
    if ($results->num_rows > 0) {
        while ($row = $results->fetch_assoc()) {
            $hasil[] = $row;
        }
    }
    return $hasil;
}

function get_notifikasi($conn)
{
        $results = $conn->query("SELECT DATE(tanggal) AS tanggal_unik 
        FROM notifikasi 
        GROUP BY DATE(tanggal)
        ORDER BY tanggal_unik;");
    $hasil   = [];
    if ($results->num_rows > 0) {
        while ($row = $results->fetch_assoc()) {
            $hasil[] = $row;
        }
    }
    return $hasil;
}

function get_notifikasi_tanggal($data)
{
    $hasil   = "";
    if ($data != null) {
    }
    return $hasil;
}

if (isset($_POST['simpan_profile'])) {
    header("Location: user_management.php");
}

function myFunction($conn)
{
    $results = $conn->query("SELECT * FROM pelatihan");
    if ($results->num_rows > 0) {
        while ($row = $results->fetch_assoc()) {
            $now = new DateTime();
            $date = $now->format('Y-m-d H:i:s');
            $id  = $row['pelatihan_id'];
            if ($row['status_pelatihan'] == "On Going" || $row['status_pelatihan'] == "Publish") {
                $tanggal_waktu   = $row['tanggal_jadwal'];
                $tanggal_publish = $row['tanggal_publish'];
                $datetime_db     = new DateTime($tanggal_waktu);
                $datetime_dbs    = new DateTime($tanggal_publish);
                if ($datetime_db < $now && $row['status_pelatihan'] == "Publish") {
                    $sql = "UPDATE pelatihan
                    SET status_pelatihan = 'Done'
                    WHERE pelatihan_id = $id";
                    if ($conn->query($sql)){
                        $pesan = "Pelatihan ".$row['akademi']." dengan tema ".$row['tema']." telah berhasil dilakukan.";
                        $sql1 = "INSERT INTO notifikasi (pesan, pengirim, tanggal)
                        VALUES ('$pesan', 'Sistem', '$date')";
                        $conn->query($sql1);
                    }
                } elseif ($datetime_dbs < $now && $row['status_pelatihan'] == "On Going") {   
                    $sql = "UPDATE pelatihan
                    SET status_pelatihan = 'Publish'
                    WHERE pelatihan_id = $id";
                    if ($conn->query($sql)){
                        $pesan = "Pelatihan ".$row['akademi']." dengan tema ".$row['tema']." telah berhasil dipublish.";
                        $sql1 = "INSERT INTO notifikasi (pesan, pengirim, tanggal)
                        VALUES ('$pesan', 'Sistem','$date')";
                        $conn->query($sql1);
                    }
                }
            }
        }
    }
}

// Mengeksekusi function jika dipanggil dari JavaScript
if (isset($_GET['runFunction']) && $_GET['runFunction'] == "true") {
    echo myFunction($conn);
}

//user_admin.php
// PHP logic for handling filter
if (isset($_POST['apply_filter'])) {
    $filter_value            = $_POST['role_filter'];
    $_SESSION['filter_role'] = $filter_value;

    // Query based on filter selection
    if ($filter_value === 'admin') {
        $result          = $conn->query("SELECT * FROM users WHERE role_id = 2");
        $akademi_options = ['2' => 'Admin'];
    } elseif ($filter_value === 'user') {
        $result          = $conn->query("SELECT * FROM users WHERE role_id = 3");
        $akademi_options = ['3' => 'User'];
    } else {
        $result          = $conn->query("SELECT * FROM users WHERE role_id != 1");
        $akademi_options = [
            '2' => 'Admin',
            '3' => 'User',
        ];
    }

    // Redirect to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Update button text based on current filter
$filter_text = 'Admin & User';
if (isset($_SESSION['filter_role'])) {
    switch ($_SESSION['filter_role']) {
        case 'admin':
            $filter_text = 'Admin';
            break;
        case 'user':
            $filter_text = 'User';
            break;
    }
}

if (isset($_POST['user_cancel'])) {
    header("Location: user_admin.php");
}

if (isset($_POST['user_search'])) {
    $search         = '%' . $_POST['user_search'] . '%';
    $current_filter = $_SESSION['filter_role'] ?? "";

    if ($_SESSION['role_id'] == 1) {
        if ($current_filter != "") {
            if ($current_filter == "admin") {
                $sql = "SELECT * FROM users
                WHERE (nama LIKE ? OR email LIKE ?)
                AND role_id = 2
                ORDER BY created_at DESC";
            } else if ($current_filter == "user") {
                $sql = "SELECT * FROM users
                WHERE (nama LIKE ? OR email LIKE ?)
                AND role_id = 3
                ORDER BY created_at DESC";
            } else {
                $sql = "SELECT * FROM users
            WHERE (nama LIKE ? OR email LIKE ?)
            AND role_id != 1
            ORDER BY created_at DESC";
            }
        } else {
            $sql = "SELECT * FROM users
            WHERE (nama LIKE ? OR email LIKE ?)
            AND role_id != 1
            ORDER BY created_at DESC";
        }
    } else {
        $sql = "SELECT * FROM users
        WHERE (nama LIKE ? OR email LIKE ?)
        AND role_id = 3
        ORDER BY created_at DESC";
    }
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();

    $result = $stmt->get_result();
    $data   = [];
    $i      = 0;

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    $users = [["filter" => $filter_text, "role" => $_SESSION['role_id']]];
    header('Content-Type: application/json');
    echo json_encode(["data" => $data, "users" => $users]);

    $stmt->close();
}

if (isset($_POST['user_input_data'])) {
    if ($_POST['user_input_data'] == "Buat") {
        $name             = $_POST['nama'];
        $email            = $_POST['email'];
        $password         = $_POST['password'];
        $confirm_password = $_POST['password_confirm'];
        $role_id          = $_POST['role'];
        // Check if email already exists
        $sql    = "SELECT * FROM users WHERE email = '$email'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            echo "<script>
            alert('Email sudah terdaftar.');
            window.location.href = 'user_admin.php';
        </script>";
        } else {
            // Check if passwords match
            if ($password !== $confirm_password) {
                echo "<script>
            alert('Konfirmasi password tidak sesuai.');
            window.location.href = 'user_admin.php';
        </script>";
            } else {
                $created_at = (new DateTime())->format('Y-m-d H:i:s');
                $updated_at = (new DateTime())->format('Y-m-d H:i:s');

                // Save user data to database
                $sql = "INSERT INTO users (nama, email, password, role_id, created_at, updated_at)
                VALUES ('$name', '$email', '$password', '$role_id', '$created_at', '$updated_at')";
                if ($conn->query($sql) === true) {
                    echo "<script>
            alert('User berhasil disimpan.');
            window.location.href = 'user_admin.php';
        </script>";
                } else {
                    echo "<script>
            alert('Terjadi kesalahan saat menyimpan user.');
            window.location.href = 'user_admin.php';
        </script>";
                }
            }
        }
    } else {
        $user_id          = $_GET['user_id'];
        $name             = $_POST['nama'];
        $email            = $_POST['email'];
        $password         = $_POST['password'];
        $confirm_password = $_POST['password_confirm'];
        $role_id          = $_POST['role'];
        // Check if email already exists
        $sql    = "SELECT * FROM users WHERE email = '$email' AND user_id != $user_id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
            }
            echo "<script>
            alert('Email sudah terdaftar.');
            window.location.href = 'user_admin.php';
        </script>";
        } else {
            // Check if passwords match
            if ($password !== $confirm_password) {
                echo "<script>
            alert('Konfirmasi password tidak sesuai.');
            window.location.href = 'user_admin.php';
        </script>";
            } else {
                $updated_at = (new DateTime())->format('Y-m-d H:i:s');

                // Update user data in database
                $sql = "UPDATE users
                SET nama = '$name', email = '$email', password = '$password', role_id = '$role_id', updated_at = '$updated_at'
                WHERE user_id = $user_id";
                if ($conn->query($sql) === true) {
                    echo "<script>
            alert('User berhasil diperbarui.');
            window.location.href = 'user_admin.php';
        </script>";
                } else {
                    echo "<script>
            alert('Terjadi kesalahan saat memperbarui user.');
            window.location.href = 'user_admin.php';
        </script>";
                }
            }
        }
    }
}

if (isset($_GET['user_id'])) {
    $id     = $_GET['user_id'];
    $result = $conn->query("SELECT * FROM users WHERE user_id=$id");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data = $row;
        }
        $data['button'] = "Edit";
    }
}

if (isset($_POST['user_edit'])) {
    $id = $_POST['id'];
    header("Location: user_admin.php?user_id=$id");
}

if (isset($_POST['user_delete'])) {
    $id = $_POST['id'];
    echo "<script>
            if (confirm('Email sudah terdaftar. Apakah Anda ingin melanjutkan?')) {
                // User clicked OK, proceed with saving
                " . hapus_user($id, $conn) . "
            } else {
                // User clicked Cancel, do nothing
            }
        </script>";
}

function hapus_user($id, $conn)
{
    $sql  = "DELETE FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header('Location: user_admin.php');
    } else {
        echo "<script>
            alert('Terjadi kesalahan saat Menghapus user.');
            window.location.href = 'user_admin.php';
        </script>";
    }

    $stmt->close();
}

if (isset($_POST['user_update'])) {
    $user_id          = $_POST['id'];
    $name             = $_POST['nama'];
    $email            = $_POST['email'];
    $password         = $_POST['password'];
    $confirm_password = $_POST['password_confirm'];
    $role_id          = $_POST['role'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Konfirmasi password tidak sesuai.');</script>";
    } else {
        $updated_at = current_timestamp();

        // Update user data in database
        $sql = "UPDATE users
                SET nama = '$name', email = '$email', password = '$password', role_id = '$role_id', updated_at = '$updated_at'
                WHERE user_id = $user_id";
        if ($conn->query($sql) === true) {
            echo "<script>alert('User berhasil diperbarui.');</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat memperbarui user.');</script>";
        }
    }
}

//user_management.php
if (isset($_POST['search'])) {
    $search = '%' . $_POST['search'] . '%';

    // Prepare the SQL query to search across multiple columns
    $sql = "SELECT * FROM pelatihan
            WHERE akademi LIKE ?
            OR tema LIKE ?
            OR lokasi LIKE ?
            OR nama_pelatih LIKE ?
            ORDER BY pelatihan_id ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $search, $search, $search, $search);
    $stmt->execute();

    $result = $stmt->get_result();
    $data   = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($data);

    $stmt->close();
}

if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    header("Location: user_management.php?id=$id");
}
if (isset($_POST['delete'])) {
    $id  = $_POST['id'];
    $now  = new DateTime();
    $date = $now->format('Y-m-d H:i:s');
    $sql = "UPDATE pelatihan
            SET status_pelatihan = 'Declined'
            WHERE pelatihan_id = $id";
    if($conn->query($sql)){
        $sql = "SELECT * FROM pelatihan
            WHERE pelatihan_id = ?";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();

            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $pesan = "Pelatihan ".$row['akademi']." dengan tema ".$row['tema']." telah berhasil dibatalkan.";
                $email = $_SESSION['email'];
                $sql1 = "INSERT INTO notifikasi (pesan, pengirim,tanggal)
                VALUES ('$pesan', '$email','$date')";
                $conn->query($sql1);
                header("Location: user_management.php");
            }
    }
    header("Location: user_management.php");
}

if (isset($_GET['id'])) {
    $id     = $_GET['id'];
    $result = $conn->query("SELECT * FROM pelatihan WHERE pelatihan_id=$id");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data = $row;
        }
        $data['button'] = "Edit";
    }
}

if (isset($_POST['cancel'])) {
    header("Location: user_management.php");
}

if (isset($_POST['publish'])) {
    $id   = $_POST['id'];
    $now  = new DateTime();
    $date = $now->format('Y-m-d H:i:s');
    $sql  = "UPDATE pelatihan
            SET status_pelatihan = 'Publish',
            tanggal_publish = '$date'
            WHERE pelatihan_id = $id";
    if($conn->query($sql)){
        $sql = "SELECT * FROM pelatihan
            WHERE pelatihan_id = ?";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();

            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $pesan = "Pelatihan ".$row['akademi']." dengan tema ".$row['tema']." telah berhasil dipublish.";
                $email = $_SESSION['email'];
                $sql1 = "INSERT INTO notifikasi (pesan, pengirim,tanggal)
                VALUES ('$pesan', '$email','$date')";
                $conn->query($sql1);
                header("Location: user_management.php");
            }
    }
}
if (isset($_POST['input_data'])) {
    if ($_POST['input_data'] == "Simpan") {
        $akademi = $_POST['akademi'];
        $tema    = $_POST['tema'];
        $tanggal = $_POST['tanggalPelatihan'];
        $ns      = $_POST['tanggalpublish'];
        $fd      = "On Going";
        $user    = $_SESSION['user_id'];

        $lokasi  = $_POST['lokasi'];
        $pelatih = $_POST['pelatih'];
        $kuota   = $_POST['kuota'];

        $sql = "INSERT INTO pelatihan (tanggal_jadwal, tanggal_publish,akademi, tema, lokasi, nama_pelatih, kuota_peserta,status_pelatihan,created_by)
            VALUES (?,?,?,?,?,?,?,?,?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            'ssssssisi', // Tipe data untuk setiap parameter
            $tanggal,
            $ns,
            $akademi,
            $tema,
            $lokasi,
            $pelatih,
            $kuota,
            $fd,
            $user
        );
        if ($stmt->execute()) {
            header("Location: user_management.php");
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $id       = $_GET['id'];
        $akademi  = $_POST['akademi'];
        $tema     = $_POST['tema'];
        $tanggal  = $_POST['tanggalPelatihan'];
        $tanggall = $_POST['tanggalpublish'];
        $lokasi   = $_POST['lokasi'];
        $pelatih  = $_POST['pelatih'];
        $kuota    = $_POST['kuota'];

        $sql = "UPDATE pelatihan SET
         akademi = ?,
         tema = ?,
         tanggal_jadwal = ?,
         tanggal_publish = ?,
         lokasi = ?,
         nama_pelatih = ?,
         kuota_peserta = ?
         WHERE pelatihan_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $akademi, $tema, $tanggal, $tanggall, $lokasi, $pelatih, $kuota, $id);

        if ($stmt->execute()) {
            header('Location: user_management.php');
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Update failed']);
        }
    }
}

// Function to count total pelatihan
function countPelatihan($conn)
{
    $sql    = "SELECT COUNT(*) as total FROM pelatihan";
    $result = $conn->query($sql);
    $row    = $result->fetch_assoc();
    return $row['total'];
}

// Function to count total unique akademi (excluding empty/null)
function countAkademi($conn)
{
    $sql = "SELECT COUNT(DISTINCT akademi) as total
            FROM pelatihan
            WHERE akademi IS NOT NULL
            AND akademi != ''";
    $result = $conn->query($sql);
    $row    = $result->fetch_assoc();
    return $row['total'];
}

// Function to get pelatihan data
function getPelatihanData($conn)
{
    $sql    = "SELECT * FROM pelatihan ORDER BY tanggal_jadwal DESC";
    $result = $conn->query($sql);
    $data   = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    return $data;
}

function logout()
{
    session_destroy();
    $_SESSION = [];
    header('Location: index.php');
}