document.addEventListener("DOMContentLoaded", function () {
  const searchInput = document.querySelector(".input-search input");
  const scheduleContainer = document.querySelector(".schedule-info-container");

  // Prevent form submission on enter key
  searchInput.closest("form")?.addEventListener("submit", (e) => {
    e.preventDefault();
  });

  // Prevent default on enter key
  searchInput.addEventListener("keypress", function (e) {
    if (e.key === "Enter") {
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
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `user_search=${encodeURIComponent(searchTerm)}`,
      });

      if (!response.ok) {
        throw new Error("Network response was not ok");
      }

      const data = await response.json();

      // Store the search input element
      const searchBox = scheduleContainer.querySelector(".input-search");

      let filterText = 'Admin & User';

// Cek apakah `filter_role` tersimpan di sessionStorage atau localStorage
let filterRole = "<?php echo $_SESSION['filter_role'] ?? 'sd'; ?>";



// Cek apakah `filter_role` tersimpan di sessionStorage atau localStorage

if (data.users.length === 0)
{
  scheduleContainer.innerHTML = ``;
}else{
  data.users.forEach((item) => {
    if(item.role == 1){
      let check = ["", "", ""];
      if(item.filter == "Admin"){
        check[0] = "checked";
      }else if(item.filter == "User"){
        check[1] = "checked";
      }else{
        check[2] = "checked";
      }
      scheduleContainer.innerHTML = `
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
                                ${item.filter}
                            </button>
                        </div>

                        <!-- Filter Modal -->
                        <div id="filterModal" class="modal">
                            <div class="modal-content">
                                <h3 style="margin-top: 0;">Filter Role</h3>
                                <form id="filterForm" method="POST">
                                    <div class="filter-options">
                                        <label class="filter-option">
                                            <input type="radio" name="role_filter" value="admin" ${check[0]}>

                                            Admin Only
                                        </label>
                                        <label class="filter-option">
                                            <input type="radio" name="role_filter" value="user"  ${check[1]}>

                                            User Only
                                        </label>
                                        <label class="filter-option">
                                            <input type="radio" name="role_filter" value="all"  ${check[2]}>
                                                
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
      `;
    }else{
      scheduleContainer.innerHTML = ``;
    }
  });
  
  }
      // Clear existing schedule cards except the search input
      
      scheduleContainer.appendChild(searchBox);

      // Maintain focus on search input
      searchInput.focus();

      // If no results found
      if (data.data.length === 0) {
        const noResults = document.createElement("div");
        noResults.className = "schedule-card";
        noResults.innerHTML =
          '<div class="schedule-info">Tidak ada hasil yang ditemukan.</div>';
        scheduleContainer.appendChild(noResults);
        return;
      }

      // Create and append new schedule cards
      data.data.forEach((item) => {
        let kondisi = [
          {
            nama: "1",
            warna: "Super Admin",
          },
          {
            nama: "2",
            warna: "Admin",
          },
          {
            nama: "3",
            warna: "User",
          },
        ];
        let role_name = "";
        kondisi.forEach((items) => {
          if (items.nama == item.role_id) {
            role_name = items.warna;
          }
        });

        const cardHTML = `
                <div class="schedule-card">
                <div class="flex-schedule">
                    <div class="left">
                        <div class="schedule-title">
                            <br>
                            ${item.nama}
                            <span class="badge badge-online">${role_name}</span>
                        </div>
                        <div class="schedule-info">
                            ${item.email}
                        </div>
                    </div>
                </div>
                <div class="action-buttons">
                    <form method="POST">
                        <input type="hidden" name="id" value="${item.user_id}">
                        <button class="action-btn btn-reschedule" name="user_edit">Edit</button>
                        <button class="action-btn btn-cancel" name="user_delete">Hapus</button>
                    </form>
                </div>
            </div>
                `;
        scheduleContainer.insertAdjacentHTML("beforeend", cardHTML);
      });
    } catch (error) {
      console.error("Error:", error);
    }
  }, 300); // 300ms debounce delay

  // Add event listener to search input
  searchInput.addEventListener("input", function (e) {
    const searchTerm = e.target.value.trim();
    if (searchTerm.length >= 1) {
      performSearch(searchTerm);
    } else {
      // If search is empty, perform search with empty string to show all results
      performSearch("");
    }
  });
});
