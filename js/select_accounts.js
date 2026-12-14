document.querySelectorAll(".accs").forEach(item => {
    item.addEventListener("click", () => {
        document.getElementById("mail").value = item.dataset.email;
        document.getElementById("pass").focus();

        document.querySelectorAll(".accs").forEach(i => i.classList.remove("selected"));
        item.classList.add("selected");
    });
});