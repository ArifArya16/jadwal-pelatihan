<?php
    include_once "config/nav_function.php";
    $title  = "Welcome Back, " . $_SESSION['nama'];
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
    $active = 1;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Digital Talent - Jadwal Pelatihan</title>
    <link rel="stylesheet" href="css/main.css" />
    <link rel="stylesheet" href="css/nav-header.css">

    <script type="text/javascript" src="js/app.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>

</head>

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

.stats-container {
    width: calc(100% - 250px);
    display: flex;
    justify-content: flex-start;
    gap: 20px;
    margin: 20px 5px;
}

.stat-card {
    background: white;
    padding: 20px 20px;
    border-radius: 8px;
    text-align: center;
    width: 200px;
    /* Fixed width for consistency */
}

.stat-title {
    color: #666;
    font-size: 14px;
    margin-bottom: 5px;
}

.stat-value {
    font-size: 24px;
    font-weight: bold;
    color: #333;
}

.table-container {
    width: 100%;
    background: white;
    border-radius: 8px;
    padding: 20px;
    margin: 0 5px;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    background: #f8f9fa;
    padding: 12px;
    text-align: left;
    font-size: 12px;
    color: #666;
}

.data-table td {
    padding: 12px 10px;
    border-bottom: 1px solid #eee;
    font-size: 12px;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
}

.status-done {
    background: #d4edda;
    color: red;
}

.status-ongoing {
    background: #cce5ff;
    color: #004085;
}

.status-published {
    background: #cce5ff;
    color: #004085;
}

.status-decline {
    background: red;
    color: white;
}
</style>


<script>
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
    if (!event.target.matches('.user-icon img')) {
        document.querySelectorAll('.dropdown-content').forEach(dropdown => {
            dropdown.classList.remove('show');
        });
    }
});
</script>


<body>
    <script type="text/javascript" src="js/dashboard.js"></script>
    <script src="js/refresh.js"></script>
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
            <li class="active">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                        fill="#e8eaed">
                        <path
                            d="M240-200h120v-200q0-17 11.5-28.5T400-440h160q17 0 28.5 11.5T600-400v200h120v-360L480-740 240-560v360Zm-80 0v-360q0-19 8.5-36t23.5-28l240-180q21-16 48-16t48 16l240 180q15 11 23.5 28t8.5 36v360q0 33-23.5 56.5T720-120H560q-17 0-28.5-11.5T520-160v-200h-80v200q0 17-11.5 28.5T400-120H240q-33 0-56.5-23.5T160-200Zm320-270Z" />
                    </svg>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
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

        <div class="container">
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-title">Total Pelatihan</div>
                    <div class="stat-value"><?php echo countPelatihan($conn); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Total Akademi</div>
                    <div class="stat-value"><?php echo countAkademi($conn); ?></div>
                </div>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Akademi</th>
                            <th>Tema</th>
                            <th>Pelatih</th>
                            <th>Lokasi</th>
                            <th>Kuota</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $pelatihan = getPelatihanData($conn);
                            foreach ($pelatihan as $row) {

                                if ($row['status_pelatihan'] == 'Done') {
                                    $statusClass = 'status-done';
                                } else if ($row['status_pelatihan'] == 'Publish') {
                                    $statusClass = 'status-published';
                                } else if ($row['status_pelatihan'] == 'Declined') {
                                    $statusClass = 'status-decline';
                                } else {
                                    $statusClass = 'status-ongoing';
                                }
                            ?>
                        <tr>
                            <td><?php echo date('d M Y', strtotime($row['tanggal_jadwal'])); ?></td>
                            <td><?php echo $row['akademi']; ?></td>
                            <td><?php echo $row['tema']; ?></td>
                            <td><?php echo $row['nama_pelatih']; ?></td>
                            <td><?php echo $row['lokasi']; ?></td>
                            <td><?php echo $row['kuota_peserta']; ?></td>
                            <td><span
                                    class="status-badge                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               <?php echo $statusClass; ?>"><?php echo $row['status_pelatihan']; ?></span>
                            </td>
                        </tr>
                        <?php
                        }?>
                    </tbody>
                </table>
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