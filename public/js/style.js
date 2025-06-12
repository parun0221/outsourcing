window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".custom-navbar");
    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});

const btnShowPanel = document.getElementById('btnShowPanel');
const btnClosePanel = document.getElementById('btnClosePanel');
const loginOverlay = document.getElementById('loginOverlay');

btnShowPanel.addEventListener('click', function (e) {
    e.preventDefault();
    loginOverlay.classList.add('active');
});

btnClosePanel.addEventListener('click', function () {
    loginOverlay.classList.remove('active');
});

function togglePassword() {
    let input = document.getElementById("password");
    let icon = document.getElementById("icon");

    if (input.type === "password") {
        input.type = "text";
        icon.src = "/images/show.png"; // Ubah ikon ke mata terbuka
    } else {
        input.type = "password";
        icon.src = "/images/hide.png"; // Ubah ikon ke mata tertutup
    }
}