/* Menu Mobile e Dropdowns acessíveis */
const mobileMenuBtn = document.querySelector(".mobile-menu-btn");
const menuHeader = document.querySelector("#menuHeader");

function closeMobileMenu() {
  if (!menuHeader) return;
  menuHeader.classList.remove("mobile-menu-active");
  if (mobileMenuBtn) {
    mobileMenuBtn.setAttribute("aria-expanded", "false");
  }
  menuHeader.querySelectorAll(".dropdown-pai.dropdown-open").forEach((item) => {
    item.classList.remove("dropdown-open");
  });
}

if (mobileMenuBtn && menuHeader) {
  mobileMenuBtn.addEventListener("click", () => {
    const isOpen = menuHeader.classList.toggle("mobile-menu-active");
    mobileMenuBtn.setAttribute("aria-expanded", String(isOpen));
  });

  // Gerencia cliques nos links do menu (permite abrir dropdowns no mobile)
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

  // Fecha menu mobile com Escape ou clique fora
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

/* Filtro de Notícias por Ano */
const filterButtons = document.querySelectorAll(".filter-btn");
const filterDropdownToggle = document.querySelector(".filtro-data-toggle");
const filterDropdownParent = filterDropdownToggle
  ? filterDropdownToggle.closest(".dropdown-pai")
  : null;

if (filterDropdownToggle && filterDropdownParent) {
  filterDropdownToggle.addEventListener("click", () => {
    const isOpen = filterDropdownParent.classList.toggle("dropdown-open");
    filterDropdownToggle.setAttribute("aria-expanded", String(isOpen));
  });

  document.addEventListener("click", (e) => {
    if (!filterDropdownParent.contains(e.target)) {
      filterDropdownParent.classList.remove("dropdown-open");
      filterDropdownToggle.setAttribute("aria-expanded", "false");
    }
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      filterDropdownParent.classList.remove("dropdown-open");
      filterDropdownToggle.setAttribute("aria-expanded", "false");
    }
  });
}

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

      if (filterDropdownToggle && filterDropdownParent) {
        filterDropdownToggle.textContent =
          selectedYear === "all"
            ? "Filtrar por Ano ▾"
            : `Ano: ${selectedYear} ▾`;
        filterDropdownParent.classList.remove("dropdown-open");
        filterDropdownToggle.setAttribute("aria-expanded", "false");
      }
    });
  });

  const defaultFilter = document.querySelector(".filter-btn[data-filter='all']");
  if (defaultFilter) {
    defaultFilter.classList.add("active");
  }
}

/* Interação na timeline de publicações */
document.querySelectorAll(".timeline li .data").forEach((item) => {
  item.addEventListener("click", () => item.classList.toggle("show"));
});

/* Altura dinâmica do header fixo para compensar padding-top do body */
function updateHeaderHeight() {
  const header = document.getElementById("header-div");
  if (!header) return;
  const h = header.offsetHeight;
  document.documentElement.style.setProperty("--header-height", h + "px");
  document.body.style.paddingTop = h + "px";
}

window.addEventListener("load", updateHeaderHeight);
window.addEventListener("resize", updateHeaderHeight);
updateHeaderHeight();
