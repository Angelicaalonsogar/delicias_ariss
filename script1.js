document.addEventListener("DOMContentLoaded", function() {
    var heder = document.getElementById("Heder");

    window.addEventListener("scroll", () => {
        var scroll = window.scrollY;
        if (scroll > 10) {
            heder.style.backgroundColor = "#3a3a3a";
        } else {
            heder.style.backgroundColor = "transparent";
        }
    });
});


var swiper1 = new Swiper(".mySwiper-1", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    autoplay: {
        delay: 9999,
        disableOnInteraction: false, 
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev"
    }
});

var swiper2 = new Swiper(".mySwiper-2", {
    slidesPerView: 3,
    spaceBetween: 20,
    loop: true,
    loopFillGroupWithBlank: true,
    autoplay: {
        delay: 5000, 
        disableOnInteraction: false, 
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev"
    },
    breakpoints: {
        0: {
            slidesPerView: 1,
        },
        520: {
            slidesPerView: 2,
        },
        950: {
            slidesPerView: 2,
        }
    }
});

let tabInputs = document.querySelectorAll(".tabInput");

tabInputs.forEach(function(input) {
    input.addEventListener("change", function() {
        let id = input.value;
        let thisSwiper = document.getElementById("swiper" + id);
        thisSwiper.swiper.update();
    });
});


document.addEventListener("DOMContentLoaded", function() {
    var heder = document.getElementById("Heder");
    var submenu = document.querySelector(".submenu"); 

    window.addEventListener("scroll", () => {
        var scroll = window.scrollY;
        if (scroll > 10) {
            heder.style.backgroundColor = "#D99A42";
            submenu.style.backgroundColor = "#3a3a3a"; 
        } else {
            heder.style.backgroundColor = "transparent";
            submenu.style.backgroundColor = "transparent"; 
        }
    });
});


