const tile = document.querySelector(".tile-lg");
const hero = document.querySelector(".hero");

if (tile && hero && window.innerWidth > 960) {

    hero.addEventListener("mousemove", function (event) {
        const box = hero.getBoundingClientRect();

        const x = (event.clientX - box.left) / box.width - 0.5;
        const y = (event.clientY - box.top) / box.height - 0.5;

        tile.style.setProperty("--rx", (y * -14) + "deg");
        tile.style.setProperty("--ry", (x * 18) + "deg");
    });

    hero.addEventListener("mouseleave", function () {
        tile.style.setProperty("--rx", "0deg");
        tile.style.setProperty("--ry", "0deg");
    });

}

const slider = document.getElementById("slider");
const prevButton = document.getElementById("slide-prev");
const nextButton = document.getElementById("slide-next");
const slideNow = document.getElementById("slide-now");
const dots = document.querySelectorAll(".dot");

if (slider && prevButton && nextButton) {

    const slides = slider.querySelectorAll(".slide");
    let current = 0;

    function goToSlide(number) {
        if (number < 0) {
            number = slides.length - 1;
        }

        if (number >= slides.length) {
            number = 0;
        }

        slider.scrollTo({
            left: number * slider.clientWidth,
            behavior: "smooth"
        });
    }

    function updateSlide() {
        current = Math.round(slider.scrollLeft / slider.clientWidth);

        if (current + 1 < 10) {
            slideNow.textContent = "0" + (current + 1);
        } else {
            slideNow.textContent = current + 1;
        }

        dots.forEach(function (dot, number) {
            dot.classList.toggle("dot-active", number === current);
        });
    }

    prevButton.addEventListener("click", function () {
        goToSlide(current - 1);
    });

    nextButton.addEventListener("click", function () {
        goToSlide(current + 1);
    });

    dots.forEach(function (dot) {
        dot.addEventListener("click", function () {
            goToSlide(Number(dot.dataset.slide));
        });
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "ArrowRight") {
            goToSlide(current + 1);
        }

        if (event.key === "ArrowLeft") {
            goToSlide(current - 1);
        }
    });

    slider.addEventListener("scroll", updateSlide);

}
