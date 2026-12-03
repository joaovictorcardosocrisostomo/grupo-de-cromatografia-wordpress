/* Carrosséis Swiper da página inicial */
if (typeof Swiper !== "undefined") {
  if (document.querySelector(".galeria-livros")) {
    new Swiper(".galeria-livros", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      direction: "horizontal",
      slidesPerView: "auto",
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      coverflowEffect: {
        rotate: 0,
        depth: 250,
        modifier: 1,
        slideShadows: false,
      },
      autoplay: {
        delay: 1500,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      },
      keyboard: {
        enabled: true,
      },
    });
  }

  if (document.querySelector(".swiper-pesquisa")) {
    new Swiper(".swiper-pesquisa", {
      effect: "slide",
      grabCursor: true,
      centeredSlides: true,
      direction: "horizontal",
      loop: true,
      slidesPerView: "auto",
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      autoplay: {
        delay: 2000,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      },
      keyboard: {
        enabled: true,
      },
    });
  }
}
