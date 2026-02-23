document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.querySelector(".sidebar");
    const sidebarToggleBtn = document.querySelector(".sidebar-toggle-btn");

    if (sidebarToggleBtn) {
        sidebarToggleBtn.addEventListener("click", () => {
            sidebar.classList.toggle("collapsed");
        });
    }
    const userMenuBtn = document.querySelector(".user-menu-btn");
    const userMenuDropdown = document.querySelector(".user-menu-dropdown");

    if (userMenuBtn && userMenuDropdown) {
        userMenuBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            userMenuDropdown.classList.toggle("show");
        });
        document.addEventListener("click", () => {
            userMenuDropdown.classList.remove("show");
        });
    }
    const actionCards = document.querySelectorAll(".action-card");
    actionCards.forEach(card => {
        card.addEventListener("mouseenter", () => {
            card.classList.add("hovered");
        });
        card.addEventListener("mouseleave", () => {
            card.classList.remove("hovered");
        });
    });
    const searchBox = document.querySelector(".search-box input");
    if (searchBox) {
        searchBox.addEventListener("input", (e) => {
            console.log("Search query:", e.target.value);
        });
    }
    const logoutLinks = document.querySelectorAll(".logout");
    logoutLinks.forEach(link => {
        link.addEventListener("click", (e) => {
            if (!confirm("Are you sure you want to logout?")) {
                e.preventDefault();
            }
        });
    });
});
