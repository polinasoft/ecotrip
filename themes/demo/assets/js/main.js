document.addEventListener("DOMContentLoaded", () => {
  const header = document.querySelector(".site-header");
  const mobileMenuButton = document.getElementById("mobileMenuButton");
  const mobileMenu = document.getElementById("mobileMenu");
  const contactForm = document.querySelector(".contact-form");
  const languageSwitchers = document.querySelectorAll("[data-language-switcher]");
  const modal = document.getElementById("certModal");
  const openBtn = document.getElementById("openCertBtn");
  const closeBtn = document.getElementById("closeCertBtn");
  const overlay = document.getElementById("certModalOverlay");

  function updateHeaderState() {
    if (!header) return;
    header.classList.toggle("is-scrolled", window.scrollY > 16);
  }

  function closeMobileMenu() {
    if (!header || !mobileMenu || !mobileMenuButton) return;
    header.classList.remove("is-menu-open");
    mobileMenu.classList.remove("is-open");
    mobileMenuButton.setAttribute("aria-expanded", "false");
  }

  function openModal() {
    if (!modal) return;
    modal.classList.remove("hidden");
    modal.classList.add("flex");
    document.body.style.overflow = "hidden";
  }

  function closeModal() {
    if (!modal) return;
    modal.classList.add("hidden");
    modal.classList.remove("flex");
    document.body.style.overflow = "";
  }

  updateHeaderState();
  window.addEventListener("scroll", updateHeaderState, { passive: true });

  if (mobileMenuButton && mobileMenu && header) {
    mobileMenuButton.addEventListener("click", () => {
      const isOpen = mobileMenu.classList.toggle("is-open");
      header.classList.toggle("is-menu-open", isOpen);
      mobileMenuButton.setAttribute("aria-expanded", String(isOpen));
    });

    mobileMenu.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", closeMobileMenu);
    });
  }

  languageSwitchers.forEach((switcher) => {
    const toggle = switcher.querySelector("[data-language-toggle]");
    const menu = switcher.querySelector("[data-language-menu]");
    const currentLabel = switcher.querySelector("[data-language-current]");
    const currentFlag = switcher.querySelector("[data-language-flag]");
    const options = switcher.querySelectorAll("[data-lang]");

    if (toggle && menu) {
      toggle.addEventListener("click", (event) => {
        event.stopPropagation();
        const isOpen = switcher.classList.toggle("is-open");
        toggle.setAttribute("aria-expanded", String(isOpen));
      });
    }

    options.forEach((option) => {
      option.addEventListener("click", () => {
        const selectedLanguage = option.dataset.lang || "VI";
        const selectedFlag = option.dataset.flag || "🇻🇳";

        document.querySelectorAll("[data-lang]").forEach((item) => {
          item.classList.toggle("is-active", item.dataset.lang === selectedLanguage);
        });

        document.querySelectorAll("[data-language-current]").forEach((label) => {
          label.textContent = selectedLanguage;
        });

        document.querySelectorAll("[data-language-flag]").forEach((flag) => {
          flag.textContent = selectedFlag;
        });

        if (currentLabel) currentLabel.textContent = selectedLanguage;
        if (currentFlag) currentFlag.textContent = selectedFlag;
        switcher.classList.remove("is-open");
        if (toggle) toggle.setAttribute("aria-expanded", "false");
      });
    });
  });

  document.addEventListener("click", () => {
    languageSwitchers.forEach((switcher) => {
      const toggle = switcher.querySelector("[data-language-toggle]");
      switcher.classList.remove("is-open");
      if (toggle) toggle.setAttribute("aria-expanded", "false");
    });
  });

  if (openBtn) openBtn.addEventListener("click", openModal);
  if (closeBtn) closeBtn.addEventListener("click", closeModal);
  if (overlay) overlay.addEventListener("click", closeModal);
  if (contactForm) {
    contactForm.addEventListener("submit", (event) => {
      event.preventDefault();
    });
  }

  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const revealTargets = document.querySelectorAll(
    [
      ".service-heading",
      "#services .grid > div",
      "#tours .max-w-max-width > .flex",
      "#tours .grid > div",
      "#about .grid > div",
      ".trust-heading",
      ".trust-card",
      ".why-choose-media",
      ".why-choose-content",
      ".why-choose-item",
      "#reviews .text-center",
      "#reviews .grid > div",
      "#blog .text-center",
      "#blog .grid > div",
      ".contact-copy",
      ".contact-form",
      "footer .grid > div",
    ].join(","),
  );

  const sectionDelayMap = new Map();
  revealTargets.forEach((target) => {
    target.classList.add("reveal-on-scroll");

    const section = target.closest("section, footer, header") || document.body;
    const sectionIndex = sectionDelayMap.get(section) || 0;
    target.style.setProperty("--reveal-delay", `${Math.min(sectionIndex, 4) * 70}ms`);
    sectionDelayMap.set(section, sectionIndex + 1);
  });

  if (prefersReducedMotion || !("IntersectionObserver" in window)) {
    revealTargets.forEach((target) => target.classList.add("is-visible"));
    document.querySelectorAll(".section").forEach((section) => section.classList.add("is-section-visible"));
    document.querySelectorAll(".count-up").forEach((counter) => {
      counter.textContent = counter.dataset.count;
    });
    return;
  }

  const revealObserver = new IntersectionObserver(
    (entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;

        entry.target.classList.add("is-visible");
        observer.unobserve(entry.target);
      });
    },
    {
      threshold: 0.08,
      rootMargin: "0px 0px -4% 0px",
    },
  );

  revealTargets.forEach((target) => revealObserver.observe(target));

  const sectionObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("is-section-visible");
      });
    },
    {
      threshold: 0.12,
      rootMargin: "0px 0px -12% 0px",
    },
  );

  document.querySelectorAll(".section").forEach((section) => sectionObserver.observe(section));

  const counters = document.querySelectorAll(".count-up");
  const countObserver = new IntersectionObserver(
    (entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;

        const counter = entry.target;
        const target = Number(counter.dataset.count || 0);
        const isDecimal = !Number.isInteger(target);
        const duration = 900;
        const startTime = performance.now();

        function updateCounter(now) {
          const progress = Math.min((now - startTime) / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 3);
          const value = target * eased;

          counter.textContent = isDecimal ? value.toFixed(1) : Math.round(value).toString();

          if (progress < 1) {
            requestAnimationFrame(updateCounter);
          } else {
            counter.textContent = counter.dataset.count;
          }
        }

        requestAnimationFrame(updateCounter);
        observer.unobserve(counter);
      });
    },
    {
      threshold: 0.45,
    },
  );

  counters.forEach((counter) => countObserver.observe(counter));
});
