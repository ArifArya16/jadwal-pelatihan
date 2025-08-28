function openModal() {
  document.getElementById("profileModal").classList.remove("hidden");
}

function closeModal() {
  document.getElementById("profileModal").classList.add("hidden");
}

function toggleEdit() {
  document.getElementById("nameText").classList.toggle("hidden");
  document.getElementById("emailText").classList.toggle("hidden");
  document.getElementById("nameInput").classList.toggle("hidden");
  document.getElementById("emailInput").classList.toggle("hidden");
  document.getElementById("editBtn").classList.toggle("hidden");
  document.getElementById("saveBtn").classList.toggle("hidden");

  document.getElementById("nameInput").value =
    document.getElementById("nameText").innerText;
  document.getElementById("emailInput").value =
    document.getElementById("emailText").innerText;
}

function saveProfile() {
  let name = document.getElementById("nameInput").value;
  let email = document.getElementById("emailInput").value;

  let formData = new FormData();
  formData.append("name", name);
  formData.append("email", email);

  fetch("config/nav_function.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.text())
    .then((data) => {
      alert(data);
      document.getElementById("nameText").innerText = name;
      document.getElementById("emailText").innerText = email;
      toggleEdit();
    });
}

function openNotification() {
  document.getElementById("notifModal").classList.remove("hidden");
}

function closeNotification() {
  document.getElementById("notifModal").classList.add("hidden");
}

function openVerifyModal() {
  document.getElementById("verifyModal").classList.remove("hidden");
}

function closeVerifyModal() {
  document.getElementById("verifyModal").classList.add("hidden");
  document.getElementById("oldPassword").value = "";
}

function verifyPassword() {
  let oldPassword = document.getElementById("oldPassword").value;
  let oldPasswords = document.getElementById("oldPasswords").value;

  // Simulasi pengecekan password (seharusnya cek dari database PHP)
  if (oldPassword === oldPasswords) {
    closeVerifyModal();
    openChangeModal();
  } else {
    alert("Password lama salah!");
  }
}

function openChangeModal() {
  document.getElementById("changeModal").classList.remove("hidden");
}

function closeChangeModal() {
  document.getElementById("changeModal").classList.add("hidden");
  document.getElementById("newPassword").value = "";
  document.getElementById("confirmNewPassword").value = "";
}

async function changePassword() {
  let newPassword = document.getElementById("newPassword").value;
  let confirmNewPassword = document.getElementById("confirmNewPassword").value;

  if (newPassword === "" || confirmNewPassword === "") {
    alert("Password tidak boleh kosong!");
    return;
  }

  if (newPassword !== confirmNewPassword) {
    alert("Password baru tidak cocok!");
    return;
  }

  let formData = new FormData();
  formData.append("change_password", newPassword);

  fetch("config/nav_function.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.text())
    .then((data) => {
      alert(data);
      window.location.href = "dashboard.php";
    });
}
