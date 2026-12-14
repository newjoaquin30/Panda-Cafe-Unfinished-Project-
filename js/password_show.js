const showPassword = document.getElementById("show-password");
const checkbox = document.getElementById("pass");

showPassword.addEventListener("change", () => {
    checkbox.type = showPassword.checked ? "text" : "password";
})