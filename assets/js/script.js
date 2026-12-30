
// ===================================
// FINDIT - MAIN JAVASCRIPT
// ===================================

// 1. Mobile Navigation Menu
const menuToggle = document.querySelector(".menu-toggle");
const navLinks = document.querySelector(".nav-links");

if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", function () {
        navLinks.classList.toggle("active");
    });
}

// 2. Search Functionality
const searchForm = document.querySelector("#searchForm");
const searchInput = document.querySelector("#searchInput");

if (searchForm && searchInput) {
    searchForm.addEventListener("submit", function (event) {
        event.preventDefault();

        const searchText = searchInput.value.trim();

        if (searchText === "") {
            alert("Please enter an item to search for.");
            return;
        }

        // Send the search to the PHP search page
        window.location.href =
            "pages/search.php?q=" + encodeURIComponent(searchText);
    });
}

// 3. Welcome Message
console.log("FindIt website is ready!");
