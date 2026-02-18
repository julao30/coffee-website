document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', function (event) {
        event.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

const form = document.querySelector('form');
const nameInput = document.querySelector('#nameInput');
const emailInput = document.querySelector('#emailInput');
const messageInput = document.querySelector('#messageInput');

form.addEventListener('submit', function (event) {
    event.preventDefault();

    const nameValue = nameInput.value.trim();
    const emailValue = emailInput.value.trim();
    const messageValue = messageInput.value.trim();

    if (!nameValue || !emailValue || !messageValue) {
        alert("Proszę wypełnić wszystkie pola.");
        return;
    }

    if (!emailValue.includes("@")) {
        alert("Adres email musi zawierać znak @.");
        return;
    }

    alert("Dziękujemy za wiadomość!");
    form.reset();
});

const sections = document.querySelectorAll("section, header");
const navLinks = document.querySelectorAll(".nav-link");

window.addEventListener("scroll", () => {
    let current = "";

    sections.forEach(section => {
        const sectionTop = section.offsetTop - 150;
        if (window.scrollY >= sectionTop) {
            current = section.getAttribute("id");
        }
    });

    navLinks.forEach(link => {
        link.classList.remove("active");
        if (link.getAttribute("href") === `#${current}`) {
            link.classList.add("active");
        }
    });
});

function checkSections() {
    $("section, header")
        .not("#o-nas") // <<< KLUCZOWE — sekcja O nas NIE jest animowana
        .each(function () {

            const top = $(this).offset().top;
            const scroll = $(window).scrollTop();
            const windowHeight = $(window).height();

            if (top < scroll + windowHeight - 100) {
                $(this).addClass("section-visible");
            }
        });
}

$(window).on("scroll", checkSections);
$(document).ready(checkSections);


$(".faq-question").on("click", function () {
    $(this).toggleClass("active");
    $(this).next(".faq-answer").slideToggle(300);
});

$("#messageInput").on("keyup", function () {
    const length = $(this).val().length;
    $("#charCount").text(length + "/500");

    if (length > 500) {
        $("#charCount").css("color", "red");
    } else {
        $("#charCount").css("color", "white");
    }
});




