<?php
include_once "config/nav_function.php";
$title          = "Daftar User Pelatihan";
$active         = 2;
$result         = $conn->query("SELECT * FROM users");
$current_filter = $_SESSION['filter_role'] ?? "";


$hasil  = get_user($conn);
    $notif = get_notifikasi($conn); 
    $role = "";
    if ($_SESSION['role_id'] == 1)
    {
        $role = "SUPER ADMIN";
    }else if ($_SESSION['role_id'] == 2)
    {
        $role = "ADMIN";
    }else if ($_SESSION['role_id'] == 3)
    {
        $role = "USER";
    }


if ($_SESSION['role_id'] == 1) {
    // Query based on filter selection
    if ($current_filter === 'admin') {
        $result          = $conn->query("SELECT * FROM users WHERE role_id = 2");
        $akademi_options = [
            '2' => 'Admin',
        ];
    } elseif ($current_filter === 'user') {
        $result          = $conn->query("SELECT * FROM users WHERE role_id = 3");
        $akademi_options = [
            '3' => 'User',
        ];
    } else { // 'all'
        $result          = $conn->query("SELECT * FROM users WHERE role_id != 1");
        $akademi_options = [
            '2' => 'Admin',
            '3' => 'User',
        ];
    }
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
    <link rel="stylesheet" href="css/main.css" />
    <link rel="stylesheet" href="css/nav-header.css">
    <link rel="stylesheet" href="css/style.css">

    <script type="text/javascript" src="js/app.js" defer></script>
    <script type="text/javascript" src="js/user_admin.js"></script>
    <script type="text/javascript" src="js/dashboard.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<script>
function openModaluser() {
    document.getElementById('filterModal').style.display = 'block';
}

function closeModaluser() {
    document.getElementById('filterModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    var modal = document.getElementById('filterModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>

<style>
.profile-dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
    z-index: 1;
    border-radius: 4px;
    overflow: hidden;
}

.dropdown-content a {
    color: #333;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    font-size: 14px;
}

.dropdown-content a:hover {
    background-color: #f1f1f1;
}

.show {
    display: block;
}

body {
    overflow: hidden;
}

.container {
    display: flex;
}

.scroll-container {
    overflow-x: hidden;
}

.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-content {
    background-color: #fff;
    margin: 15% auto;
    padding: 20px;
    border-radius: 12px;
    width: 300px;
    position: relative;
}

/* Filter button styling */
.filter-button {
    display: flex;
    align-items: center;
    gap: 8px;
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    padding: 8px 16px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 14px;
    color: #333;
}

.filter-button:hover {
    background-color: #e9ecef;
}

/* Radio options styling */
.filter-options {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin: 20px 0;
}

.filter-option {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px;
    border-radius: 8px;
    cursor: pointer;
}

.filter-option:hover {
    background-color: #f8f9fa;
}

.modal-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 20px;
}

.modal-btn {
    padding: 8px 16px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
}

.btn-cancels {
    background-color: #e9ecef;
    color: #333;
}

.btn-ok {
    background-color: #007bff;
    color: white;
}

.btn-ok:hover {
    background-color: #0056b3;
}

.btn-cancels:hover {
    background-color: #dde2e6;
}

.filter-buttons {
    margin: 20px 0;
    display: flex;
    gap: 10px;
}

.filter-btn {
    padding: 8px 16px;
    border: 2px solid #007bff;
    background: white;
    color: #007bff;
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s;
}

.filter-btn:hover {
    background: #e7f1ff;
}

.filter-btn.active {
    background: #007bff;
    color: white;
}

.role-input-readonly {
    background-color: #e9ecef;
    cursor: not-allowed;
}
</style>


<body>
    <nav id="sidebar" class="close">
        <ul>
            <li>
                <!-- <span class="logo">DIGITALENT</span> -->
                <button onclick="toggleSidebar()" id="toggle-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#e8eaed">
                        <path
                            d="m313-480 155 156q11 11 11.5 27.5T468-268q-11 11-28 11t-28-11L228-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T468-692q11 11 11 28t-11 28L313-480Zm264 0 155 156q11 11 11.5 27.5T732-268q-11 11-28 11t-28-11L492-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T732-692q11 11 11 28t-11 28L577-480Z" />
                    </svg>
                </button>
            </li>
            <li class="logo">
                <img src="images/logo-digitalent.png" alt="Logo Digitalent">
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
                <i class="notification-icon"><img src="images/notif.png" onclick="openNotification()"></i>
                <div class="profile-dropdown">
                    <i class="user-icon" onclick="toggleDropdown('profileDropdown')"><img src="images/profile.png"></i>
                    <div id="profileDropdown" class="dropdown-content">
                        <a onclick="openModal()">Profile</a>
                        <a onclick="openVerifyModal()">Ubah Password</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            </div>
        </div>

        <div id="notifModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden">
            <div class="bg-white p-6 rounded-lg w-full max-w-lg shadow-lg max-h-96 flex flex-col">
                <h2 class="text-xl font-bold mb-4">Notifikasi</h2>
                <div class="space-y-4 overflow-y-auto flex-grow pr-2">

                    <?php
                    $ind = count($notif);
                    $index =  $ind - 1;
                    for($i = $index;$i >= 0;$i--) {
                        $tanggal = $notif[$i]['tanggal_unik'];
                        $formatBaru = date("d M Y", strtotime($tanggal));
                        $isi = get_isi_notifikasi($conn,$tanggal);
                    ?>
                    <h4 class='text-gray-600 text-sm font-semibold mt-4'><?= $formatBaru?></h4>
                    <?php foreach($isi as $rows){?>
                    <div class='p-3 border rounded-lg bg-gray-100'>
                        <p class='text-black font-medium break-words'>
                            <?= $rows['pesan']?>
                        </p>
                        <p class='text-xs text-gray-500'><?= $rows['pengirim']?></p>
                    </div>
                    <?php }
                    }?>
                </div>
                <button type="button" id="closeNotif" onclick="closeNotification()"
                    class="mt-4 bg-red-500 text-white py-2 px-4 rounded-lg w-full">Tutup</button>
            </div>
        </div>



        <div id="profileModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden">
            <div class="bg-white p-6 rounded-lg w-1/3 shadow-lg">
                <h2 class="text-xl font-bold mb-4">Profile User</h2>

                <form id="profileForm" method="POST">
                    <div class="mb-2">
                        <label class="block font-semibold text-gray-700 mb-2">Nama :</label>
                        <span id="nameText"><?php echo $hasil['nama'] ?></span>
                        <input type="text" id="nameInput" class="hidden w-full border p-2 rounded">
                    </div>

                    <div class="mb-2">
                        <label class="block font-semibold text-gray-700 mb-2">Email :</label>
                        <span id="emailText"><?php echo $hasil['email'] ?></span>
                        <input type="email" id="emailInput" class="hidden w-full border p-2 rounded">
                    </div>

                    <div class="mb-2">
                        <label class="block text-gray-700">Role :</label>
                        <span id="roleText" class="font-bold"><?= $role?></span>
                        <!-- Role tidak bisa diubah -->
                    </div>

                    <button type="button" onclick="toggleEdit()" id="editBtn"
                        class="bg-yellow-500 text-white px-4 py-2 rounded mt-4">Edit</button>
                    <button type="button" onclick="saveProfile()" id="saveBtn"
                        class="hidden bg-green-500 text-white px-4 py-2 rounded mt-4">Simpan</button>
                    <button type="button" onclick="cancelEdit()" id="cancelBtn"
                        class="hidden bg-gray-500 text-white px-4 py-2 rounded mt-4">Cancel</button>
                    <button type="button" onclick="closeModal()"
                        class="bg-red-500 text-white px-4 py-2 rounded mt-4">Tutup</button>
                </form>
            </div>
        </div>

        <!-- Floating 1: Verifikasi Password Lama -->
        <div id="verifyModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden">
            <div class="bg-white p-6 rounded-lg w-1/3 shadow-lg">
                <h2 class="text-xl text-center font-bold mb-4">Verifikasi Password</h2>
                <form id="verifyForm">
                    <div class="mb-2">
                        <label class="block font-semibold text-gray-700 mb-2">Masukkan Password Lama :</label>
                        <input type="password" id="oldPassword" class="w-full border p-2 rounded">
                        <input type="hidden" id="oldPasswords" value="<?php echo $hasil['password'] ?? "" ?>">
                    </div>
                    <button type="button" onclick="verifyPassword()"
                        class="bg-green-500 text-white px-4 py-2 rounded mt-4">Verifikasi</button>
                    <button type="button" onclick="closeVerifyModal()"
                        class="bg-gray-500 text-white px-4 py-2 rounded mt-4">Batal</button>
                </form>
            </div>
        </div>

        <!-- Floating 2: Ubah Password Baru -->
        <div id="changeModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden">
            <div class="bg-white p-6 rounded-lg w-1/3 shadow-lg">
                <h2 class="text-xl text-center font-bold mb-4">Ubah Password</h2>
                <form id="changePasswordForm">
                    <div class="mb-2">
                        <label class="block font-bold text-gray-700">Password Baru :</label>
                        <input type="password" id="newPassword" class="w-full border p-2 rounded">
                    </div>
                    <div class="mb-2">
                        <label class="block font-bold text-gray-700">Konfirmasi Password :</label>
                        <input type="password" id="confirmNewPassword" class="w-full border p-2 rounded">
                    </div>
                    <button type="button" onclick="changePassword()"
                        class="bg-green-500 text-white px-4 py-2 rounded mt-4">Simpan</button>
                    <button type="button" onclick="closeChangeModal()"
                        class="bg-gray-500 text-white px-4 py-2 rounded mt-4">Batal</button>
                </form>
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
                    <?php if (count($akademi_options) == 1): ?>
                    <?php
                        foreach ($akademi_options as $value => $label) {
                        ?>
                    <input type="text" name="role_id" value="<?php echo $label; ?>"
                        class="form-control role-input-readonly                                                                <?php echo $input_class; ?>"
                        readonly>
                    <input type="hidden" name="role" value="<?php echo $value; ?>">
                    <?php } ?>
                    <?php else: ?>
                    <select name="role" required class="form-control">
                        <option value="" disabled selected>Pilih Role</option>
                        <?php
                            foreach ($akademi_options as $value => $label) {
                                $selected = (isset($data['role_id']) && $data['role_id'] == $value) ? 'selected' : '';
                                echo "<option value=\"$value\" $selected>$label</option>";
                            }
                            ?>
                    </select>
                    <?php endif; ?>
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
                                                                        } ?>"
                        value="<?php echo $data['button'] ?? "Buat" ?>"><?php echo $data['button'] ?? " Buat" ?></button>
                    <?php
                    if (isset($data['button'])) {
                    ?>
                    <button type="submit" name="user_cancel" class="btn btn-secondary">Batal</button>
                    <?php
                    } ?>
                </div>
            </form>


            <!-- Schedule List -->
            <div class="scroll-container">
                <div class="schedule-list">
                    <div class="schedule-info-container">
                        <?php if ($_SESSION['role_id'] == 1): ?>
                        <div style="margin-left: 30px; padding: 10px 0;">
                            <button class="filter-button" onclick="openModaluser()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <line x1="21" y1="10" x2="3" y2="10"></line>
                                    <line x1="21" y1="6" x2="3" y2="6"></line>
                                    <line x1="21" y1="14" x2="3" y2="14"></line>
                                    <line x1="21" y1="18" x2="3" y2="18"></line>
                                </svg>
                                <?php
                                    $filter_text = isset($_SESSION['filter_role']) ?
                                        ($_SESSION['filter_role'] === 'admin' ? 'Admin' : ($_SESSION['filter_role'] === 'user' ? 'User' : 'Admin & User'))
                                        : 'Admin & User';
                                    echo $filter_text;
                                    ?>
                            </button>
                        </div>

                        <!-- Filter Modal -->
                        <div id="filterModal" class="modal">
                            <div class="modal-content">
                                <h3 style="margin-top: 0;">Filter Role</h3>
                                <form id="filterForm" method="POST">
                                    <div class="filter-options">
                                        <label class="filter-option">
                                            <input type="radio" name="role_filter" value="admin"
                                                <?php echo isset($_SESSION['filter_role']) && $_SESSION['filter_role'] === 'admin' ? 'checked' : ''; ?>>
                                            Admin Only
                                        </label>
                                        <label class="filter-option">
                                            <input type="radio" name="role_filter" value="user"
                                                <?php echo isset($_SESSION['filter_role']) && $_SESSION['filter_role'] === 'user' ? 'checked' : ''; ?>>
                                            User Only
                                        </label>
                                        <label class="filter-option">
                                            <input type="radio" name="role_filter" value="all"
                                                <?php echo ! isset($_SESSION['filter_role']) || $_SESSION['filter_role'] === 'all' ? 'checked' : ''; ?>>
                                            Admin & User
                                        </label>
                                    </div>
                                    <div class="modal-buttons">
                                        <button type="button" class="modal-btn btn-cancels"
                                            onclick="closeModaluser()">Cancel</button>
                                        <button type="submit" name="apply_filter" class="modal-btn btn-ok">OK</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endif; ?>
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
        <script>
        // Sidebar toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.querySelector('.main-content');
            const toggleButton = document.querySelector('.toggle-sidebar');

            toggleButton.addEventListener('click', function() {
                sidebar.classList.toggle('hidden');
                mainContent.classList.toggle('sidebar-hidden');
            });

            function checkWidth() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.add('hidden');
                    mainContent.classList.add('sidebar-hidden');
                }
            }

            window.addEventListener('resize', checkWidth);
            checkWidth(); // Check on initial load
        });

        // Dropdown functionality
        function toggleDropdown(dropdownId) {
            // Close all dropdowns first
            document.querySelectorAll('.dropdown-content').forEach(dropdown => {
                if (dropdown.id !== dropdownId) {
                    dropdown.classList.remove('show');
                }
            });

            // Toggle the clicked dropdown
            document.getElementById(dropdownId).classList.toggle('show');
        }

        // Close dropdowns when clicking outside
        window.addEventListener('click', function(event) {
            if (!event.target.matches('.notif-box img') &&
                !event.target.matches('.user-icon img')) {
                document.querySelectorAll('.dropdown-content').forEach(dropdown => {
                    dropdown.classList.remove('show');
                });
            }
        });
        </script>
    </main>
</body>

</html>