<div id="notificationFloating" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-2xl shadow-lg w-96 p-6">
        <div class="flex justify-between items-center border-b pb-2">
            <h2 class="text-lg font-semibold">Notifikasi</h2>
            <button onclick="closeNotification()" class="text-gray-500 hover:text-gray-700">&times;</button>
        </div>
        <div class="mt-4 max-h-80 overflow-y-auto" id="notificationList">
            <!-- Notifikasi akan dimasukkan di sini -->
        </div>
    </div>
</div>

<script>
function openNotification() {
    document.getElementById("notificationFloating").classList.remove("hidden");
    loadNotifications();
}

function closeNotification() {
    document.getElementById("notificationFloating").classList.add("hidden");
}
</script>

<button onclick="openNotification()" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Lihat
    Notifikasi</button>

<!-- Contoh Struktur HTML untuk PHP -->
<div class="w-full max-w-md mx-auto mt-5 p-4 bg-white shadow-lg rounded-lg">
    <?php 
    $notifications = [
        "07 Feb 2025" => [
            ["email" => "user1@example.com", "message" => "Pesan pertama"],
            ["email" => "user2@example.com", "message" => "Pesan kedua"]
        ],
        "06 Feb 2025" => [
            ["email" => "user3@example.com", "message" => "Pesan ketiga"]
        ]
    ];
    foreach ($notifications as $date => $messages) {
        echo "<h4 class='text-gray-600 text-sm font-semibold mt-4'>$date</h4>";
        foreach ($messages as $notification) {
            echo "<div class='p-3 border rounded-lg my-2 bg-gray-100'>";
            echo "<p class='text-black font-medium'>" . $notification['message'] . "</p>";
            echo "<p class='text-xs text-gray-500 mt-1'>Dari: " . $notification['email'] . "</p>";
            echo "</div>";
        }
    }
    ?>
</div>