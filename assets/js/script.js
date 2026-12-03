/* Carrosséis Swiper da página inicial */
if (typeof Swiper !== "undefined") {
  if (document.querySelector(".galeria-livros")) {
    new Swiper(".galeria-livros", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      direction: "horizontal",
      slidesPerView: "auto",
      initialSlide: 2,
      navigation: {
        nextEl: ".livros-next",
        prevEl: ".livros-prev",
      },
      coverflowEffect: {
        rotate: 8,
        stretch: 0,
        depth: 180,
        modifier: 1,
        slideShadows: false,
      },
      autoplay: {
        delay: 3200,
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
      speed: 650,
      slidesPerView: 1,
      navigation: {
        nextEl: ".pesquisa-next",
        prevEl: ".pesquisa-prev",
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      autoplay: {
        delay: 4800,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      },
      keyboard: {
        enabled: true,
      },
    });
  }
}
