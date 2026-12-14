const header = document.getElementById("header");
const menuBtn = document.getElementById("menuBtn");
const navMenu = document.getElementById("navMenu");
const animationElements = document.querySelectorAll(".animate");

/* Navbar background change */
window.addEventListener("scroll", function () {
    if (window.scrollY > 50) {
        header.classList.add("scrolled");
    } else {
        header.classList.remove("scrolled");
    }
});

/* Mobile menu */
menuBtn.addEventListener("click", function () {
    navMenu.classList.toggle("show-menu");
});

/* Scroll animations */
function showElementsOnScroll() {
    animationElements.forEach(function (element) {
        const elementPosition = element.getBoundingClientRect().top;
        const screenPosition = window.innerHeight - 80;

        if (elementPosition < screenPosition) {
            element.classList.add("show");
        }
    });
}

window.addEventListener("scroll", showElementsOnScroll);

window.addEventListener("load", function () {
    showElementsOnScroll();
});