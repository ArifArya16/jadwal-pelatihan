<?php
    include_once "config/nav_function.php";
    $title  = "Daftar User Pelatihan";
    $active = 2;
    $result = $conn->query("SELECT * FROM users");

    if ($_SESSION['role_id'] == 1) {
        $result          = $conn->query("SELECT * FROM users WHERE role_id != 1");
        $akademi_options = [
            '2' => 'Admin',
            '3' => 'User',
        ];
    } else {
        $result          = $conn->query("SELECT * FROM users WHERE role_id = 3");
        $akademi_options = [
            '3' => 'User',
        ];
    }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Digital Talent - Jadwal Pelatihan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css" />
    <link rel="stylesheet" href="css/nav-header.css">
    <link rel="stylesheet" href="css/style.css">

    <script type="text/javascript" src="js/app.js" defer></script>
    <script type="text/javascript" src="js/user_admin.js"></script>
</head>

<style>
body {
    overflow: hidden;
}

.container {
    display: flex;
}

.scroll-container {
    overflow-x: hidden;
}
</style>

<body>
    <nav id="sidebar">
        <ul>
            <li>
                <button onclick="toggleSidebar()" id="toggle-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#e8eaed">
                        <path
                            d="m313-480 155 156q11 11 11.5 27.5T468-268q-11 11-28 11t-28-11L228-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T468-692q11 11 11 28t-11 28L313-480Zm264 0 155 156q11 11 11.5 27.5T732-268q-11 11-28 11t-28-11L492-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T732-692q11 11 11 28t-11 28L577-480Z" />
                    </svg>
                </button>
            </li>
            <li class="logo">
                <img src="images/logo digitalent.png" alt="Logo Digitalent">
            </li>
            <li>
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#e8eaed">
                        <path
                            d="M240-200h120v-200q0-17 11.5-28.5T400-440h160q17 0 28.5 11.5T600-400v200h120v-360L480-740 240-560v360Zm-80 0v-360q0-19 8.5-36t23.5-28l240-180q21-16 48-16t48 16l240 180q15 11 23.5 28t8.5 36v360q0 33-23.5 56.5T720-120H560q-17 0-28.5-11.5T520-160v-200h-80v200q0 17-11.5 28.5T400-120H240q-33 0-56.5-23.5T160-200Zm320-270Z" />
                    </svg>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="active">
                <a href="user_admin.php">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#e8eaed">
                        <path
                            d="M520-640v-160q0-17 11.5-28.5T560-840h240q17 0 28.5 11.5T840-800v160q0 17-11.5 28.5T800-600H560q-17 0-28.5-11.5T520-640ZM120-480v-320q0-17 11.5-28.5T160-840h240q17 0 28.5 11.5T440-800v320q0 17-11.5 28.5T400-440H160q-17 0-28.5-11.5T120-480Zm400 320v-320q0-17 11.5-28.5T560-520h240q17 0 28.5 11.5T840-480v320q0 17-11.5 28.5T800-120H560q-17 0-28.5-11.5T520-160Zm-400 0v-160q0-17 11.5-28.5T160-360h240q17 0 28.5 11.5T440-320v160q0 17-11.5 28.5T400-120H160q-17 0-28.5-11.5T120-160Zm80-360h160v-240H200v240Zm400 320h160v-240H600v240Zm0-480h160v-80H600v80ZM200-200h160v-80H200v80Zm160-320Zm240-160Zm0 240ZM360-280Z" />
                    </svg>
                    <span>User & Admin Management</span>
                </a>
            </li>
            <li>
                <a href="user_management.php">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#e8eaed">
                        <path
                            d="M200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-40q0-17 11.5-28.5T280-880q17 0 28.5 11.5T320-840v40h320v-40q0-17 11.5-28.5T680-880q17 0 28.5 11.5T720-840v40h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Zm0 0v-80 80Zm280 240q-17 0-28.5-11.5T440-440q0-17 11.5-28.5T480-480q17 0 28.5 11.5T520-440q0 17-11.5 28.5T480-400Zm-160 0q-17 0-28.5-11.5T280-440q0-17 11.5-28.5T320-480q17 0 28.5 11.5T360-440q0 17-11.5 28.5T320-400Zm320 0q-17 0-28.5-11.5T600-440q0-17 11.5-28.5T640-480q17 0 28.5 11.5T680-440q0 17-11.5 28.5T640-400ZM480-240q-17 0-28.5-11.5T440-280q0-17 11.5-28.5T480-320q17 0 28.5 11.5T520-280q0 17-11.5 28.5T480-240Zm-160 0q-17 0-28.5-11.5T280-280q0-17 11.5-28.5T320-320q17 0 28.5 11.5T360-280q0 17-11.5 28.5T320-240Zm320 0q-17 0-28.5-11.5T600-280q0-17 11.5-28.5T640-320q17 0 28.5 11.5T680-280q0 17-11.5 28.5T640-240Z" />
                    </svg>
                    <span>Manage Schedule</span>
                </a>
            </li>
        </ul>
    </nav>
    <main>
        <div class="nav-header">
            <div class="left-header">
                <h2><?php echo $title ?></h2>
            </div>
            <div class="right-header">
                <i class="notification-icon"><img src="images/notif.png"></i>
                <i class="user-icon"><img src="images/profile.png"></i>
            </div>
        </div>
        <div class="container">
            <form method="POST" class="input-form">
                <h3 style="text-align: center;">Masukkan User</h3>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?php echo $data['nama'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo $data['email'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <input type="text" name="role" value="Admin" class="form-control" readonly>
                    <input type="hidden" name="role_id" value="2">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="text" name="password" value="<?php echo $data['password'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="text" name="password_confirm" value="<?php echo $data['password'] ?? '' ?>" required>
                </div>
                <div class="btn-container">
                    <button type="submit" name="user_input_data" class="<?php if (isset($data['button'])) {
                                                                                echo "btn btn-edit";
                                                                            } else {
                                                                            echo "btn btn-primary";
                                                                        }?>"
                        value="<?php echo $data['button'] ?? "Buat" ?>"><?php echo $data['button'] ?? " Buat" ?></button>
                    <?php
                        if (isset($data['button'])) {
                        ?>
                    <button type="submit" name="user_cancel" class="btn btn-secondary">Batal</button>
                    <?php
                    }?>
                </div>
            </form>

            <!-- Schedule List -->
            <div class="scroll-container">
                <div class="schedule-list">
                    <div class="schedule-info-container">

                        <div class="input-search">
                            <input type="text" placeholder="Cari Pelatihan...">
                        </div>

                        <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <?php
?>
                        <div class="schedule-card">
                            <div class="flex-schedule">
                                <div class="left">
                                    <div class="schedule-title">
                                        <br>
                                        <?php echo htmlspecialchars($row['nama']); ?>
                                        <?php
    $role = '';
    foreach ($akademi_options as $value => $label) {
        if ($value == $row['role_id']) {
            $role = $label;
        }
    }
?>
                                        <span class="badge badge-online"><?php echo htmlspecialchars($role); ?></span>
                                    </div>
                                    <div class="schedule-info">
                                        <?php echo htmlspecialchars($row['email']); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="action-buttons">
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?php echo $row['user_id'] ?>">
                                    <button class="action-btn btn-reschedule" name="user_edit">Edit</button>
                                    <button class="action-btn btn-cancel" name="user_delete">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <div class="schedule-card">
                            <div class="schedule-info">
                                Belum Ada User.
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php $conn->close(); ?>
                </div>
            </div>
        </div>
    </main>
</body>

</html>