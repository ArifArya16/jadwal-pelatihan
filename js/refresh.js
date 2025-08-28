setInterval(() => {
    fetch("config/nav_function.php?runFunction=true")
        .then(response => response.text())
        .then(data => console.log(data))
        .catch(error => console.error("Error:", error));
}, 6000); // 60000 ms = 1 menit