document.addEventListener("DOMContentLoaded", () => {
  const categories = document.querySelectorAll(".category");
  const menuItems = document.querySelectorAll(".menu-selector .menu-item");
  const sectionTitle = document.querySelector(".section-title");

  // ── Category switching ──
  menuItems.forEach((item, idx) => {
    item.addEventListener("click", () => {
      // Update menu-item active states
      menuItems.forEach(mi => {
        mi.classList.remove("active");
        mi.querySelector("span").classList.remove("active");
      });
      item.classList.add("active");
      item.querySelector("span").classList.add("active");

      // Update section title
      if (sectionTitle) {
        sectionTitle.textContent = item.querySelector("span").textContent;
      }

      // Switch category: hide all, show target
      categories.forEach(cat => cat.classList.remove("active"));
      if (categories[idx]) {
        categories[idx].classList.add("active");

        // Reset pages inside this category to show the first one
        const pages = categories[idx].querySelectorAll(".page");
        pages.forEach(p => {
          p.classList.remove("active");
          gsap.set(p, { x: "0%", opacity: 1 });
        });
        if (pages[0]) pages[0].classList.add("active");

        // Animate items in
        const itemsToAnimate = categories[idx].querySelectorAll(".page.active .col-12");
        if (itemsToAnimate.length > 0) {
          gsap.from(itemsToAnimate, {
            opacity: 0,
            y: 30,
            stagger: 0.06,
            duration: 0.5,
            ease: "power2.out",
          });
        }
      }

      // Scroll viewport to the products grid
      scrollToProductsGrid();
    });
  });

  // ── Page navigation (arrows) — scoped per category ──
  document.querySelectorAll('.page-changer').forEach((changer) => {
    const nextBtn = changer.querySelector('.fa-arrow-right');
    const prevBtn = changer.querySelector('.fa-arrow-left');

    if (nextBtn) {
      nextBtn.addEventListener('click', (e) => {
        e.preventDefault();
        const activeCat = document.querySelector(".category.active");
        if (!activeCat) return;
        const pages = activeCat.querySelectorAll(".page");
        const currentPage = activeCat.querySelector(".page.active");
        const currentIdx = Array.from(pages).indexOf(currentPage);
        if (currentIdx < pages.length - 1) {
          goToPage(pages, currentIdx, currentIdx + 1, 1);
          scrollToProductsGrid();
        }
      });
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', (e) => {
        e.preventDefault();
        const activeCat = document.querySelector(".category.active");
        if (!activeCat) return;
        const pages = activeCat.querySelectorAll(".page");
        const currentPage = activeCat.querySelector(".page.active");
        const currentIdx = Array.from(pages).indexOf(currentPage);
        if (currentIdx > 0) {
          goToPage(pages, currentIdx, currentIdx - 1, -1);
          scrollToProductsGrid();
        }
      });
    }
  });

  /**
   * Scrolls the viewport to the top of the products grid.
   * Respects the user's prefers-reduced-motion setting.
   */
  function scrollToProductsGrid() {
    const productsGrid = document.getElementById("products-grid");
    if (productsGrid) {
      const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      productsGrid.scrollIntoView({
        behavior: prefersReducedMotion ? "instant" : "smooth",
        block: "start"
      });
    }
  }

  function goToPage(pages, currentIdx, newIdx, direction) {
    const current = pages[currentIdx];
    const next = pages[newIdx];

    const tl = gsap.timeline();

    // salida
    tl.to(current, {
      x: -100 * direction + "%",
      opacity: 0,
      duration: 0.35,
      ease: "power2.in"
    });

    // preparar siguiente
    gsap.set(next, {
      x: 100 * direction + "%",
      opacity: 0
    });

    // entrada
    tl.to(next, {
      x: "0%",
      opacity: 1,
      duration: 0.4,
      ease: "power2.out"
    });

    // stagger interno
    tl.from(next.querySelectorAll('.col-6'), {
      opacity: 0,
      y: 20,
      stagger: 0.05,
      duration: 0.3,
      ease: "power2.out"
    }, "-=0.2");

    current.classList.remove("active");
    next.classList.add("active");
  }

  // ── Hover effects on product cards ──
  gsap.utils.toArray('.col-6').forEach(card => {
    card.addEventListener("mouseenter", () => {
      gsap.to(card, { scale: 1.03, duration: 0.2, ease: "power2.out" });
    });
    card.addEventListener("mouseleave", () => {
      gsap.to(card, { scale: 1, duration: 0.2 });
    });
  });

  // ── Initial animation ──
  const initialItems = document.querySelectorAll('.page.active .col-12');
  if (initialItems.length > 0) {
    gsap.from(initialItems, {
      opacity: 0,
      y: 30,
      stagger: 0.06,
      duration: 0.5,
      ease: "power2.out"
    });
  }
});