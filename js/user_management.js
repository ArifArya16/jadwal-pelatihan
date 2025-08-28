document.addEventListener('DOMContentLoaded', function () {
    const tanggalPelatihan = document.getElementById('tanggalPelatihan');
    const tanggalPublish = document.getElementById('tanggalPublish');

    // Fungsi untuk memformat datetime ke string ISO dengan waktu yang tepat
    function formatDateTime(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate() + 1).padStart(2, '0');
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');

        return `${year}-${month}-${day}T${hours}:${minutes}`;
    }

    // Fungsi untuk mengecek nilai awal
    function checkInitialValues() {
        if (tanggalPelatihan.value) {
            tanggalPublish.disabled = false;

            // Jika tanggal publish belum ada nilai
            if (!tanggalPublish.value) {
                const trainingDate = new Date(tanggalPelatihan.value);
                const publishDate = new Date(trainingDate.getTime());

                // Set ke H-4 dengan mempertahankan jam dan menit dari tanggal pelatihan
                publishDate.setDate(trainingDate.getDate() - 4);
                tanggalPublish.value = formatDateTime(publishDate);
            }

            // Validasi nilai awal tanggal publish
            validatePublishDate();
        } else {
            tanggalPublish.disabled = true;
        }
    }

    // Fungsi untuk memvalidasi tanggal dan waktu publish
    function validatePublishDate() {
        if (!tanggalPelatihan.value || !tanggalPublish.value) return;

        const publishDate = new Date(tanggalPublish.value);
        const trainingDate = new Date(tanggalPelatihan.value);

        if (publishDate >= trainingDate) {
            alert(
                'Tanggal dan waktu publish tidak boleh sama atau lebih dari tanggal dan waktu pelatihan!'
            );

            // Reset ke H-4 dengan mempertahankan jam dan menit original
            const newPublishDate = new Date(trainingDate.getTime());
            newPublishDate.setDate(trainingDate.getDate() - 4);
            // Mempertahankan jam dan menit dari input sebelumnya jika ada
            if (publishDate) {
                newPublishDate.setHours(publishDate.getHours());
                newPublishDate.setMinutes(publishDate.getMinutes());
            }
            tanggalPublish.value = formatDateTime(newPublishDate);
        }
    }

    // Cek nilai awal saat halaman dimuat
    checkInitialValues();

    // Event listener untuk perubahan tanggal pelatihan
    tanggalPelatihan.addEventListener('change', function () {
        if (this.value) {
            tanggalPublish.disabled = false;

            const trainingDate = new Date(this.value);
            const publishDate = new Date(trainingDate.getTime());

            // Jika sudah ada nilai publish sebelumnya, pertahankan jamnya
            const existingPublish = tanggalPublish.value ? new Date(tanggalPublish.value) : null;

            publishDate.setDate(trainingDate.getDate() - 4);

            if (existingPublish) {
                publishDate.setHours(existingPublish.getHours());
                publishDate.setMinutes(existingPublish.getMinutes());
            }

            tanggalPublish.value = formatDateTime(publishDate);
        } else {
            tanggalPublish.value = '';
            tanggalPublish.disabled = true;
        }
    });

    // Event listener untuk perubahan tanggal publish
    tanggalPublish.addEventListener('change', validatePublishDate);
});

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.querySelector('.input-search input');
    const scheduleContainer = document.querySelector('.schedule-info-container');

    // Prevent form submission on enter key
    searchInput.closest('form')?.addEventListener('submit', (e) => {
        e.preventDefault();
    });

    // Prevent default on enter key
    searchInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
        }
    });

    // Debounce function to limit API calls
    function debounce(func, wait) {
        let timeout;
        return function (...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    // Function to perform the search
    const performSearch = debounce(async function (searchTerm) {
        try {
            const response = await fetch("config/nav_function.php", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `search=${encodeURIComponent(searchTerm)}`
            });

            if (!response.ok) {
                throw new Error('Network response was not ok');
            }

            const data = await response.json();

            // Store the search input element
            const searchBox = scheduleContainer.querySelector('.input-search');

            // Clear existing schedule cards except the search input
            scheduleContainer.innerHTML = '';
            scheduleContainer.appendChild(searchBox);

            // Maintain focus on search input
            searchInput.focus();

            // If no results found
            if (data.length === 0) {
                const noResults = document.createElement('div');
                noResults.className = 'schedule-card';
                noResults.innerHTML =
                    '<div class="schedule-info">Tidak ada hasil yang ditemukan.</div>';
                scheduleContainer.appendChild(noResults);
                return;
            }

            // Create and append new schedule cards
            data.forEach(item => {
                const tanggalPublish = new Date(item.tanggal_publish).toLocaleString(
                    'id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });

                const tanggalPelatihan = new Date(item.tanggal_jadwal).toLocaleDateString(
                    'id-ID', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric'
                });

                const cardHTML = `
              <div class="schedule-card">
              <div class="schedule-header">
                  Terjadwal untuk dipublish pada ${tanggalPublish} WIB
              </div>
              <div class="flex-schedule">
                  <div class="schedule-title">
                      ${item.akademi} |
                      ${item.tema}
                      <span
                          class="badge badge-online">${item.lokasi}</span>
                  </div>
                  <div class="schedule-info">
                      ${item.nama_pelatih} |
                      ${item.kuota_peserta} orang<br>
                      ${tanggalPelatihan}
                  </div>
              </div>
              <div class="action-buttons">
                  <form method="POST">
                      <input type="hidden" name="id" value="${item.pelatihan_id}">
                      <button class="action-btn btn-publish"
                    >Publish</button>
                      <button class="action-btn btn-reschedule" name="edit">Jadwal
                          Ulang</button>
                      <button class="action-btn btn-cancel" name="delete">Batal
                          Publish</button>
                  </form>
              </div>
          </div>
              `;
                scheduleContainer.insertAdjacentHTML('beforeend', cardHTML);
            });

        } catch (error) {
            console.error('Error:', error);
        }
    }, 300); // 300ms debounce delay

    // Add event listener to search input
    searchInput.addEventListener('input', function (e) {
        const searchTerm = e.target.value.trim();
        if (searchTerm.length >= 1) {
            performSearch(searchTerm);
        } else {
            // If search is empty, perform search with empty string to show all results
            performSearch('');
        }
    });
});