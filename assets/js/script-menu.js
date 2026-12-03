/* Menu Mobile, Toggle Dark/Light, Busca em tempo real, Grid/Lista e Filtro de Notícias */
const headerEl = document.getElementById("header-div");
const mobileMenuBtn = document.querySelector(".mobile-menu-btn");
const menuHeader = document.querySelector("#menuHeader");
const themeToggleBtn = document.getElementById("theme-toggle");
const backToTopBtn = document.querySelector(".devolta");

/* --- 1. Alternância Dark / Light (padrão: dark, fiel à referência ArtCraft) --- */
if (themeToggleBtn) {
  themeToggleBtn.addEventListener("click", () => {
    const root = document.documentElement;
    const isLight = root.getAttribute("data-mode") === "light";
    if (isLight) {
      root.removeAttribute("data-mode");
      try {
        localStorage.setItem("cromatografia-mode", "dark");
      } catch (e) {}
    } else {
      root.setAttribute("data-mode", "light");
      try {
        localStorage.setItem("cromatografia-mode", "light");
      } catch (e) {}
    }
  });
}

/* --- 2. Menu Mobile e Dropdowns --- */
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

      if (isDropdownTrigger && window.innerWidth <= 960) {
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
    if (e.key === "Escape") closeMobileMenu();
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

/* --- 3. Busca & Alternância Grade/Lista na Suíte de Laboratórios --- */
const labSearchInput = document.getElementById("lab-search");
const labsGrid = document.getElementById("labs-suite-grid");

if (labSearchInput && labsGrid) {
  const labCards = labsGrid.querySelectorAll(".suite-cell");
  labSearchInput.addEventListener("input", () => {
    const q = labSearchInput.value.trim().toLowerCase();
    labCards.forEach((card) => {
      const hay = (card.getAttribute("data-search") || "") + " " + card.textContent.toLowerCase();
      card.style.display = !q || hay.includes(q) ? "" : "none";
    });
  });
}

const viewButtons = document.querySelectorAll(".view-btn");
if (viewButtons.length > 0 && labsGrid) {
  viewButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      viewButtons.forEach((b) => b.classList.remove("is-active"));
      btn.classList.add("is-active");
      const mode = btn.getAttribute("data-view");
      labsGrid.classList.toggle("is-list-view", mode === "list");
    });
  });
}

/* --- 4. Filtro de Notícias por Ano + Busca --- */
const filterButtons = document.querySelectorAll(".filter-btn[data-filter]");
const newsSearchInput = document.getElementById("news-search");
let currentYearFilter = "all";

function updateNewsVisibility() {
  const query = newsSearchInput ? newsSearchInput.value.trim().toLowerCase() : "";
  const cards = document.querySelectorAll(".noticia-card");
  const yearGroups = document.querySelectorAll(".noticias-content");
  const yearHeaders = document.querySelectorAll(".noticia-year-section");

  cards.forEach((card) => {
    const yearMatch = currentYearFilter === "all" || card.getAttribute("data-year") === currentYearFilter;
    const text = card.getAttribute("data-search") || card.textContent.toLowerCase();
    const searchMatch = !query || text.includes(query);
    card.setAttribute("data-hidden", yearMatch && searchMatch ? "false" : "true");
  });

  yearGroups.forEach((group) => {
    const year = group.getAttribute("data-year");
    const visibleCards = group.querySelectorAll('.noticia-card:not([data-hidden="true"])');
    const show = visibleCards.length > 0;
    group.setAttribute("data-hidden", show ? "false" : "true");
    yearHeaders.forEach((h) => {
      if (h.getAttribute("data-year") === year) {
        h.setAttribute("data-hidden", show ? "false" : "true");
      }
    });
  });
}

if (filterButtons.length > 0) {
  filterButtons.forEach((button) => {
    button.addEventListener("click", (e) => {
      e.preventDefault();
      filterButtons.forEach((btn) => btn.classList.remove("active"));
      button.classList.add("active");
      currentYearFilter = button.getAttribute("data-filter") || "all";
      updateNewsVisibility();
    });
  });
}

if (newsSearchInput) {
  newsSearchInput.addEventListener("input", updateNewsVisibility);
}

/* --- 5. Busca em tempo real na Página de Equipe --- */
const memberSearchInput = document.getElementById("member-search");
if (memberSearchInput) {
  const memberCells = document.querySelectorAll(".members-section .suite-cell");
  memberSearchInput.addEventListener("input", () => {
    const q = memberSearchInput.value.trim().toLowerCase();
    memberCells.forEach((cell) => {
      const hay = (cell.getAttribute("data-search") || "") + " " + cell.textContent.toLowerCase();
      cell.style.display = !q || hay.includes(q) ? "" : "none";
    });
  });
}

/* --- 6. Botão Voltar ao Topo e Altura do Header --- */
function handleScrollState() {
  const y = window.scrollY || window.pageYOffset;
  if (backToTopBtn) {
    backToTopBtn.classList.toggle("is-visible", y > 360);
  }
}

window.addEventListener("scroll", handleScrollState, { passive: true });
handleScrollState();

function updateHeaderHeight() {
  if (!headerEl) return;
  const h = headerEl.offsetHeight;
  document.documentElement.style.setProperty("--header-height", h + "px");
  document.body.style.paddingTop = h + "px";
}

window.addEventListener("load", updateHeaderHeight);
window.addEventListener("resize", updateHeaderHeight);
updateHeaderHeight();
