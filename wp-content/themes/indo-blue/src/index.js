// Import Tailwind CSS
import "./assets/styles.css";

// Import Alpine.js for interactive components
import Alpine from "alpinejs";

// Start Alpine.js
window.Alpine = Alpine;
Alpine.start();

// WordPress theme JavaScript functionality
document.addEventListener("DOMContentLoaded", function () {
  // Mobile menu toggle
  const menuToggle = document.querySelector(".menu-toggle");
  const primaryMenu = document.querySelector("#primary-menu");

  if (menuToggle && primaryMenu) {
    menuToggle.addEventListener("click", function () {
      const expanded = this.getAttribute("aria-expanded") === "true";
      this.setAttribute("aria-expanded", !expanded);
      primaryMenu.classList.toggle("is-open");
    });
  }

  // Smooth scrolling for anchor links
  const anchorLinks = document.querySelectorAll('a[href^="#"]');
  anchorLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      const targetId = this.getAttribute("href");
      if (targetId === "#") return;

      const targetElement = document.querySelector(targetId);
      if (targetElement) {
        e.preventDefault();
        targetElement.scrollIntoView({
          behavior: "smooth",
          block: "start",
        });
      }
    });
  });

  // Search form enhancement
  const searchForm = document.querySelector(".search-form");
  if (searchForm) {
    const searchInput = searchForm.querySelector('input[type="search"]');
    if (searchInput) {
      searchInput.addEventListener("focus", function () {
        this.parentElement.classList.add("is-focused");
      });

      searchInput.addEventListener("blur", function () {
        this.parentElement.classList.remove("is-focused");
      });
    }
  }

  // Lazy loading for images
  if ("IntersectionObserver" in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src;
          img.classList.remove("lazy");
          imageObserver.unobserve(img);
        }
      });
    });

    document.querySelectorAll("img[data-src]").forEach((img) => {
      imageObserver.observe(img);
    });
  }

  // Card hover effects enhancement
  const cards = document.querySelectorAll(".card, .post-card");
  cards.forEach((card) => {
    card.addEventListener("mouseenter", function () {
      this.style.transform = "translateY(-8px)";
    });

    card.addEventListener("mouseleave", function () {
      this.style.transform = "translateY(0)";
    });
  });

  // Contact form validation (if contact form exists)
  const contactForm = document.querySelector("#contact-form");
  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      let isValid = true;
      const requiredFields = this.querySelectorAll("[required]");

      requiredFields.forEach((field) => {
        if (!field.value.trim()) {
          isValid = false;
          field.classList.add("error");
        } else {
          field.classList.remove("error");
        }
      });

      // Email validation
      const emailField = this.querySelector('input[type="email"]');
      if (emailField && emailField.value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(emailField.value)) {
          isValid = false;
          emailField.classList.add("error");
        }
      }

      if (!isValid) {
        e.preventDefault();
        alert("Mohon lengkapi semua field yang diperlukan dengan benar.");
      }
    });
  }

  // Header scroll effect
  let lastScrollTop = 0;
  const header = document.querySelector(".site-header");

  if (header) {
    window.addEventListener("scroll", function () {
      const scrollTop =
        window.pageYOffset || document.documentElement.scrollTop;

      if (scrollTop > lastScrollTop && scrollTop > 100) {
        // Scrolling down
        header.classList.add("header-hidden");
      } else {
        // Scrolling up
        header.classList.remove("header-hidden");
      }

      // Add shadow when scrolled
      if (scrollTop > 0) {
        header.classList.add("header-scrolled");
      } else {
        header.classList.remove("header-scrolled");
      }

      lastScrollTop = scrollTop;
    });
  }

  // Initialize tooltips (if any)
  const tooltipElements = document.querySelectorAll("[data-tooltip]");
  tooltipElements.forEach((element) => {
    element.addEventListener("mouseenter", function () {
      const tooltip = document.createElement("div");
      tooltip.className = "tooltip";
      tooltip.textContent = this.dataset.tooltip;
      document.body.appendChild(tooltip);

      const rect = this.getBoundingClientRect();
      tooltip.style.left = rect.left + rect.width / 2 + "px";
      tooltip.style.top = rect.top - 10 + "px";
    });

    element.addEventListener("mouseleave", function () {
      const tooltip = document.querySelector(".tooltip");
      if (tooltip) {
        tooltip.remove();
      }
    });
  });

  // Performance: Defer non-critical animations
  setTimeout(() => {
    document.body.classList.add("animations-enabled");
  }, 100);
});

// Theme color mode toggle (future enhancement)
function toggleColorMode() {
  const currentMode = localStorage.getItem("color-mode") || "light";
  const newMode = currentMode === "light" ? "dark" : "light";

  document.documentElement.setAttribute("data-color-mode", newMode);
  localStorage.setItem("color-mode", newMode);
}

// Export functions for global use
window.IndoBlueTheme = {
  toggleColorMode,
};
