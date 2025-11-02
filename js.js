document.getElementById("loginBtn").addEventListener("click", async () => {
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();

    if (!username || !password) {
        document.getElementById("message").textContent = "All fields required!";
        return;
    }

    const formData = new FormData();
    formData.append("username", username);
    formData.append("password", password);

    const response = await fetch("login.php", {
        method: "POST",
        body: formData
    });

    const result = await response.text();
    document.getElementById("message").textContent = result;
});