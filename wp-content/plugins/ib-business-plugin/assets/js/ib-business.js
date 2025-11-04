/**
 * IB Business Plugin JavaScript
 * Modern interactive functionality for Indonesian business services
 */

(function ($) {
  "use strict";

  // Plugin namespace
  window.IBBusiness = {
    init: function () {
      this.bindEvents();
      this.initAnimations();
      this.setupContactForm();
      this.initServiceFilters();
    },

    bindEvents: function () {
      $(document).ready(this.onDocumentReady.bind(this));
      $(window).on("scroll", this.onScroll.bind(this));
      $(window).on("resize", this.onResize.bind(this));
    },

    onDocumentReady: function () {
      // Add animation classes to elements in viewport
      this.checkViewport();

      // Initialize tooltips if available
      if (typeof $.fn.tooltip === "function") {
        $('[data-toggle="tooltip"]').tooltip();
      }

      // Setup service card interactions
      this.setupServiceCards();
    },

    onScroll: function () {
      this.checkViewport();
    },

    onResize: function () {
      // Recalculate animations on resize
      this.checkViewport();
    },

    checkViewport: function () {
      $(".ib-service-card, .ib-contact-item").each(function () {
        var $element = $(this);
        if (
          !$element.hasClass("ib-animated") &&
          $element.offset().top <
            $(window).scrollTop() + $(window).height() - 100
        ) {
          $element.addClass("ib-fade-in ib-animated");
        }
      });
    },

    setupServiceCards: function () {
      $(".ib-service-card")
        .on("mouseenter", function () {
          $(this).addClass("hovered");
        })
        .on("mouseleave", function () {
          $(this).removeClass("hovered");
        });

      // Add click tracking for analytics
      $(".ib-service-link").on("click", function () {
        var serviceName = $(this)
          .closest(".ib-service-card")
          .find(".ib-service-title")
          .text();
        if (typeof gtag !== "undefined") {
          gtag("event", "service_click", {
            service_name: serviceName,
          });
        }
      });
    },

    initAnimations: function () {
      // Stagger animation for service grids
      $(".ib-services-grid .ib-service-card").each(function (index) {
        $(this).css("animation-delay", index * 0.1 + "s");
      });
    },

    setupContactForm: function () {
      // If there's a contact form, enhance it
      $(".ib-contact-form").on("submit", this.handleContactSubmit.bind(this));
    },

    handleContactSubmit: function (e) {
      e.preventDefault();

      var $form = $(e.target);
      var $submitBtn = $form.find('button[type="submit"]');
      var originalText = $submitBtn.text();

      // Show loading state
      $submitBtn.prop("disabled", true).text("Mengirim...");

      // Get form data
      var formData = {
        action: "ib_business_contact_submit",
        nonce: ibBusinessAjax.nonce,
        name: $form.find('[name="name"]').val(),
        email: $form.find('[name="email"]').val(),
        phone: $form.find('[name="phone"]').val(),
        subject: $form.find('[name="subject"]').val(),
        message: $form.find('[name="message"]').val(),
      };

      // Submit via AJAX
      $.ajax({
        url: ibBusinessAjax.ajaxurl,
        type: "POST",
        data: formData,
        success: function (response) {
          if (response.success) {
            $form[0].reset();
            IBBusiness.showMessage(
              "Pesan berhasil dikirim! Terima kasih.",
              "success"
            );
          } else {
            IBBusiness.showMessage(
              response.data || "Terjadi kesalahan. Silakan coba lagi.",
              "error"
            );
          }
        },
        error: function () {
          IBBusiness.showMessage(
            "Terjadi kesalahan koneksi. Silakan coba lagi.",
            "error"
          );
        },
        complete: function () {
          $submitBtn.prop("disabled", false).text(originalText);
        },
      });
    },

    initServiceFilters: function () {
      // Service category filters
      $(".ib-service-filter").on("click", "a", function (e) {
        e.preventDefault();

        var $link = $(this);
        var category = $link.data("category");

        // Update active state
        $link.closest(".ib-service-filter").find("a").removeClass("active");
        $link.addClass("active");

        // Filter services
        IBBusiness.filterServices(category);
      });
    },

    filterServices: function (category) {
      var $services = $(".ib-service-card");

      if (!category || category === "all") {
        $services.show().addClass("ib-fade-in");
      } else {
        $services.each(function () {
          var $service = $(this);
          var serviceCategories = $service.data("categories") || "";

          if (serviceCategories.indexOf(category) !== -1) {
            $service.show().addClass("ib-fade-in");
          } else {
            $service.hide().removeClass("ib-fade-in");
          }
        });
      }
    },

    showMessage: function (message, type) {
      var alertClass = type === "success" ? "alert-success" : "alert-danger";
      var icon =
        type === "success"
          ? "fas fa-check-circle"
          : "fas fa-exclamation-triangle";

      var $alert = $(
        '<div class="alert ' +
          alertClass +
          ' ib-alert" style="display: none;">' +
          '<i class="' +
          icon +
          '"></i> ' +
          message +
          '<button type="button" class="close" aria-label="Close">' +
          '<span aria-hidden="true">&times;</span>' +
          "</button>" +
          "</div>"
      );

      // Find the best place to show the message
      var $target = $(".ib-contact-form").length
        ? $(".ib-contact-form")
        : $("body");
      $target.prepend($alert);

      $alert.slideDown();

      // Auto-hide after 5 seconds
      setTimeout(function () {
        $alert.slideUp(function () {
          $(this).remove();
        });
      }, 5000);

      // Manual close
      $alert.find(".close").on("click", function () {
        $alert.slideUp(function () {
          $(this).remove();
        });
      });
    },

    // Utility functions
    utils: {
      debounce: function (func, wait, immediate) {
        var timeout;
        return function () {
          var context = this,
            args = arguments;
          var later = function () {
            timeout = null;
            if (!immediate) func.apply(context, args);
          };
          var callNow = immediate && !timeout;
          clearTimeout(timeout);
          timeout = setTimeout(later, wait);
          if (callNow) func.apply(context, args);
        };
      },

      throttle: function (func, limit) {
        var inThrottle;
        return function () {
          var args = arguments;
          var context = this;
          if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => (inThrottle = false), limit);
          }
        };
      },

      formatPrice: function (price) {
        return new Intl.NumberFormat("id-ID", {
          style: "currency",
          currency: "IDR",
        }).format(price);
      },

      formatPhoneNumber: function (phone) {
        // Simple Indonesian phone number formatting
        return phone.replace(/(\d{2,3})(\d{4})(\d{4,})/, "$1-$2-$3");
      },
    },
  };

  // REST API integration
  IBBusiness.api = {
    baseUrl: ibBusinessAjax.restUrl + "ib/v1/",

    getServices: function (params) {
      return $.get(this.baseUrl + "services", params);
    },

    getService: function (id) {
      return $.get(this.baseUrl + "services/" + id);
    },

    getCategories: function () {
      return $.get(this.baseUrl + "service-categories");
    },

    submitContact: function (data) {
      return $.ajax({
        url: this.baseUrl + "contact",
        type: "POST",
        data: data,
        beforeSend: function (xhr) {
          xhr.setRequestHeader("X-WP-Nonce", ibBusinessAjax.restNonce);
        },
      });
    },
  };

  // Indonesian business-specific features
  IBBusiness.indonesia = {
    formatCurrency: function (amount) {
      return "Rp " + new Intl.NumberFormat("id-ID").format(amount);
    },

    formatPhoneNumber: function (phone) {
      // Convert to Indonesian format
      return phone
        .replace(/^(\+62|62|0)/, "+62 ")
        .replace(/(\+62\s)(\d{2,3})(\d{4})(\d{4,})/, "$1$2-$3-$4");
    },

    businessHours: function () {
      // Typical Indonesian business hours
      return {
        monday: "08:00-17:00",
        tuesday: "08:00-17:00",
        wednesday: "08:00-17:00",
        thursday: "08:00-17:00",
        friday: "08:00-17:00",
        saturday: "08:00-12:00",
        sunday: "Tutup",
      };
    },

    provinces: [
      "DKI Jakarta",
      "Jawa Barat",
      "Jawa Tengah",
      "Jawa Timur",
      "DI Yogyakarta",
      "Banten",
      "Bali",
      "Sumatera Utara",
      "Sumatera Barat",
      "Sumatera Selatan",
      "Riau",
      "Jambi",
      "Bengkulu",
      "Lampung",
      "Kepulauan Bangka Belitung",
      "Kepulauan Riau",
      "Aceh",
      "Kalimantan Barat",
      "Kalimantan Tengah",
      "Kalimantan Selatan",
      "Kalimantan Timur",
      "Kalimantan Utara",
      "Sulawesi Utara",
      "Sulawesi Tengah",
      "Sulawesi Selatan",
      "Sulawesi Tenggara",
      "Gorontalo",
      "Sulawesi Barat",
      "Maluku",
      "Maluku Utara",
      "Papua",
      "Papua Barat",
      "Nusa Tenggara Barat",
      "Nusa Tenggara Timur",
    ],
  };

  // Initialize when DOM is ready
  $(document).ready(function () {
    IBBusiness.init();
  });

  // Expose to global scope for external use
  window.IBBusiness = IBBusiness;
})(jQuery);

// Vanilla JS fallback for non-jQuery environments
if (typeof jQuery === "undefined") {
  console.warn(
    "IB Business Plugin: jQuery not found. Some features may not work properly."
  );

  // Basic functionality without jQuery
  document.addEventListener("DOMContentLoaded", function () {
    // Basic animation observer
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("ib-fade-in");
        }
      });
    });

    // Observe service cards
    document.querySelectorAll(".ib-service-card").forEach(function (card) {
      observer.observe(card);
    });
  });
}
