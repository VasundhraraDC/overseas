document.addEventListener("DOMContentLoaded", function () {
    let roleSelect = document.getElementById("role");
    let registerLink = document.getElementById("registerLink");

    // Define URLs
    let registerUrl = {
        user: window.routes?.userRegister || "/register",
        recruiter: window.routes?.recruiterRegister || "/recruiters/register",
        // admin: "#", // later
        admin: window.routes?.adminRegister || "/admin/register", // ✅
    };

    function updateRegisterLink(role) {
        if (registerLink) {
            registerLink.setAttribute("href", registerUrl[role] || "#");
        }
    }

    // ✅ Always load saved role first
    let savedRole = localStorage.getItem("selected_role") || "user";

    // If dropdown exists (header)
    if (roleSelect) {
        // ✅ Force dropdown to saved role
        roleSelect.value = savedRole;

        updateRegisterLink(savedRole);

        roleSelect.addEventListener("change", function () {
            let role = this.value;
            localStorage.setItem("selected_role", role);
            updateRegisterLink(role);
        });
    }
    // If no dropdown (login/register page)
    else {
        updateRegisterLink(savedRole);
    }
});
