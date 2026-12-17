/* Menu Mobile, Dropdowns, Filtros de Notícias/Equipe e Scroll UX */
const headerEl = document.getElementById("header-div");
const mobileMenuBtn = document.querySelector(".mobile-menu-btn");
const menuHeader = document.querySelector("#menuHeader");
const backToTopBtn = document.querySelector(".devolta");

/* --- 1. Menu Mobile e Dropdowns --- */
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

/* --- 2. Filtro de Notícias por Ano + Busca em tempo real --- */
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

/* --- 3. Busca em tempo real na Página de Equipe --- */
const memberSearchInput = document.getElementById("member-search");
if (memberSearchInput) {
  const memberCards = document.querySelectorAll(".members-section .editorial-member-card");
  memberSearchInput.addEventListener("input", () => {
    const q = memberSearchInput.value.trim().toLowerCase();
    memberCards.forEach((card) => {
      const hay = (card.getAttribute("data-search") || "") + " " + card.textContent.toLowerCase();
      card.style.display = !q || hay.includes(q) ? "" : "none";
    });
  });
}

/* --- 3b. Filtro de Publicações (Laboratório + Ano + Busca + ?lab=slug) --- */
const pubLabButtons = document.querySelectorAll(".pub-lab-btn[data-pub-lab]");
const pubYearButtons = document.querySelectorAll(".pub-year-btn[data-pub-year]");
const pubSearchInput = document.getElementById("pub-search");

if (pubLabButtons.length > 0 || pubYearButtons.length > 0 || pubSearchInput) {
  let activePubLab = "all";
  let activePubYear = "all";

  const pubItems = document.querySelectorAll(".pub-archive-item");
  const pubGroups = document.querySelectorAll(".pub-year-group");
  const pubHeaders = document.querySelectorAll(".pub-year-section");
  const pubCountEl = document.getElementById("pub-count");
  const pubEmptyEl = document.getElementById("pub-empty-state");

  const updatePublicationsVisibility = () => {
    const query = pubSearchInput ? pubSearchInput.value.trim().toLowerCase() : "";
    let visibleCount = 0;

    pubItems.forEach((item) => {
      const itemLabs = (item.getAttribute("data-labs") || "").split(/\s+/).filter(Boolean);
      const itemYear = item.getAttribute("data-year") || "";
      const itemSearch = item.getAttribute("data-search") || item.textContent.toLowerCase();

      const labMatch = activePubLab === "all" || itemLabs.includes(activePubLab);
      const yearMatch = activePubYear === "all" || itemYear === activePubYear;
      const searchMatch = !query || itemSearch.includes(query);
      const show = labMatch && yearMatch && searchMatch;

      item.setAttribute("data-hidden", show ? "false" : "true");
      if (show) {
        visibleCount += 1;
      }
    });

    pubGroups.forEach((group) => {
      const year = group.getAttribute("data-year");
      const visibleInGroup = group.querySelectorAll('.pub-archive-item:not([data-hidden="true"])').length > 0;
      group.setAttribute("data-hidden", visibleInGroup ? "false" : "true");
      pubHeaders.forEach((heading) => {
        if (heading.getAttribute("data-year") === year) {
          heading.setAttribute("data-hidden", visibleInGroup ? "false" : "true");
        }
      });
    });

    if (pubCountEl) {
      pubCountEl.textContent = `Exibindo ${visibleCount} ${visibleCount === 1 ? "publicação" : "publicações"}`;
    }
    if (pubEmptyEl) {
      pubEmptyEl.hidden = visibleCount > 0;
    }
  };

  const params = new URLSearchParams(window.location.search);
  const initialLab = (params.get("lab") || "").trim().toLowerCase();
  if (initialLab) {
    const matchingLabBtn = Array.from(pubLabButtons).find(
      (btn) => btn.getAttribute("data-pub-lab") === initialLab
    );
    if (matchingLabBtn) {
      pubLabButtons.forEach((btn) => btn.classList.remove("active"));
      matchingLabBtn.classList.add("active");
      activePubLab = initialLab;
    }
  }

  pubLabButtons.forEach((button) => {
    button.addEventListener("click", (e) => {
      e.preventDefault();
      pubLabButtons.forEach((btn) => btn.classList.remove("active"));
      button.classList.add("active");
      activePubLab = button.getAttribute("data-pub-lab") || "all";
      updatePublicationsVisibility();
    });
  });

  pubYearButtons.forEach((button) => {
    button.addEventListener("click", (e) => {
      e.preventDefault();
      pubYearButtons.forEach((btn) => btn.classList.remove("active"));
      button.classList.add("active");
      activePubYear = button.getAttribute("data-pub-year") || "all";
      updatePublicationsVisibility();
    });
  });

  if (pubSearchInput) {
    pubSearchInput.addEventListener("input", updatePublicationsVisibility);
  }

  updatePublicationsVisibility();
}

/* --- 4. Estado de Scroll (Header & Botão Voltar ao Topo) --- */
function handleScrollState() {
  const y = window.scrollY || window.pageYOffset;
  if (headerEl) {
    headerEl.classList.toggle("is-scrolled", y > 20);
  }
  if (backToTopBtn) {
    backToTopBtn.classList.toggle("is-visible", y > 360);
  }
}

window.addEventListener("scroll", handleScrollState, { passive: true });
handleScrollState();

/* --- 5. Compensação da altura do Header fixo --- */
function updateHeaderHeight() {
  if (!headerEl) return;
  const h = headerEl.offsetHeight;
  document.documentElement.style.setProperty("--header-height", h + "px");
  document.body.style.paddingTop = h + "px";
}

window.addEventListener("load", updateHeaderHeight);
window.addEventListener("resize", updateHeaderHeight);
updateHeaderHeight();
