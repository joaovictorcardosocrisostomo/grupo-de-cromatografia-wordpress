/* Menu Mobile, Dropdowns acessíveis, Scroll UX, Filtro de Notícias e Timeline */
const headerEl = document.getElementById("header-div");
const mobileMenuBtn = document.querySelector(".mobile-menu-btn");
const menuHeader = document.querySelector("#menuHeader");
const backToTopBtn = document.querySelector(".devolta");

function closeMobileMenu() {
  if (!menuHeader) return;
  menuHeader.classList.remove("mobile-menu-active");
  if (mobileMenuBtn) {
    mobileMenuBtn.classList.remove("is-open");
    mobileMenuBtn.setAttribute("aria-expanded", "false");
  }
  menuHeader.querySelectorAll(".dropdown-pai.dropdown-open").forEach((item) => {
    item.classList.remove("dropdown-open");
  });
}

if (mobileMenuBtn && menuHeader) {
  mobileMenuBtn.addEventListener("click", () => {
    const isOpen = menuHeader.classList.toggle("mobile-menu-active");
    mobileMenuBtn.classList.toggle("is-open", isOpen);
    mobileMenuBtn.setAttribute("aria-expanded", String(isOpen));
  });

  menuHeader.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", (e) => {
      const parentDropdown = link.parentElement;
      const isDropdownTrigger =
        parentDropdown &&
        parentDropdown.classList.contains("dropdown-pai") &&
        parentDropdown.querySelector(".dropdown-gaveta");

      if (isDropdownTrigger && window.innerWidth <= 1024) {
        e.preventDefault();
        const willOpen = !parentDropdown.classList.contains("dropdown-open");
        menuHeader
          .querySelectorAll(".dropdown-pai.dropdown-open")
          .forEach((other) => other.classList.remove("dropdown-open"));
        if (willOpen) {
          parentDropdown.classList.add("dropdown-open");
        }
        return;
      }

      closeMobileMenu();
    });
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      closeMobileMenu();
    }
  });

  document.addEventListener("click", (e) => {
    if (
      menuHeader.classList.contains("mobile-menu-active") &&
      !menuHeader.contains(e.target) &&
      !mobileMenuBtn.contains(e.target)
    ) {
      closeMobileMenu();
    }
  });
}

/* Sombra no header e visibilidade do botão voltar ao topo */
function handleScrollState() {
  const y = window.scrollY || window.pageYOffset;
  if (headerEl) {
    headerEl.classList.toggle("header-scrolled", y > 12);
  }
  if (backToTopBtn) {
    backToTopBtn.classList.toggle("is-visible", y > 360);
  }
}

window.addEventListener("scroll", handleScrollState, { passive: true });
handleScrollState();

/* Filtro de Notícias por Ano (pills) */
const filterButtons = document.querySelectorAll(".filter-btn");
if (filterButtons.length > 0) {
  const noticiasCards = document.querySelectorAll(".noticia-card");
  const noticiasContainers = document.querySelectorAll(".noticias-content");
  const noticiasYearSections = document.querySelectorAll(".noticia-year-section");

  filterButtons.forEach((button) => {
    button.addEventListener("click", (e) => {
      e.preventDefault();

      filterButtons.forEach((btn) => btn.classList.remove("active"));
      button.classList.add("active");

      const selectedYear = button.getAttribute("data-filter");

      const applyFilter = (elements) => {
        elements.forEach((el) => {
          const itemYear = el.getAttribute("data-year");
          const visible = selectedYear === "all" || itemYear === selectedYear;
          el.setAttribute("data-hidden", visible ? "false" : "true");
        });
      };

      applyFilter(noticiasCards);
      applyFilter(noticiasContainers);
      applyFilter(noticiasYearSections);
    });
  });
}

/* Controles de rolagem horizontal da Timeline de Publicações */
document.querySelectorAll(".timeline-wrapper").forEach((wrapper) => {
  const scroller = wrapper.querySelector(".timeline-track-scroll");
  const prevBtn = wrapper.querySelector(".timeline-prev");
  const nextBtn = wrapper.querySelector(".timeline-next");

  if (!scroller) return;

  const scrollAmount = () => Math.min(scroller.clientWidth * 0.8, 420);

  if (prevBtn) {
    prevBtn.addEventListener("click", () => {
      scroller.scrollBy({ left: -scrollAmount(), behavior: "smooth" });
    });
  }
  if (nextBtn) {
    nextBtn.addEventListener("click", () => {
      scroller.scrollBy({ left: scrollAmount(), behavior: "smooth" });
    });
  }
});

/* Scroll Reveal suave (respeita prefers-reduced-motion) */
const revealElements = document.querySelectorAll(".reveal");
if (revealElements.length > 0) {
  const prefersReduced =
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  if (prefersReduced || typeof IntersectionObserver === "undefined") {
    revealElements.forEach((el) => el.classList.add("is-revealed"));
  } else {
    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-revealed");
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: "0px 0px -40px 0px" }
    );

    revealElements.forEach((el) => observer.observe(el));
  }
}

/* Altura dinâmica do header fixo */
function updateHeaderHeight() {
  if (!headerEl) return;
  const h = headerEl.offsetHeight;
  document.documentElement.style.setProperty("--header-height", h + "px");
  document.body.style.paddingTop = h + "px";
}

window.addEventListener("load", updateHeaderHeight);
window.addEventListener("resize", updateHeaderHeight);
updateHeaderHeight();
