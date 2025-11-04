/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./**/*.{php,html,js}",
    "./src/**/*.{js,css}",
    "./templates/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        "primary-blue": "#0A53B3",
        "secondary-blue": "#1976D2",
        "light-blue": "#E8F3FF",
        "accent-gold": "#E4A11B",
        "neutral-gray": "#F6F8FA",
        "dark-gray": "#333333",
      },
      fontFamily: {
        heading: ["Poppins", "Inter", "sans-serif"],
        body: ["Roboto", "Noto Sans", "sans-serif"],
      },
      spacing: {
        18: "4.5rem",
        72: "18rem",
        84: "21rem",
        96: "24rem",
      },
      screens: {
        xs: "475px",
      },
      container: {
        center: true,
        padding: {
          DEFAULT: "1rem",
          sm: "2rem",
          lg: "4rem",
          xl: "5rem",
          "2xl": "6rem",
        },
      },
      animation: {
        "fade-in": "fadeIn 0.5s ease-in-out",
        "slide-up": "slideUp 0.6s ease-out",
        "bounce-slow": "bounce 2s infinite",
      },
      keyframes: {
        fadeIn: {
          "0%": { opacity: "0" },
          "100%": { opacity: "1" },
        },
        slideUp: {
          "0%": { transform: "translateY(30px)", opacity: "0" },
          "100%": { transform: "translateY(0)", opacity: "1" },
        },
      },
      backgroundImage: {
        "batik-pattern":
          'url(\'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60"><g fill="%23E4A11B" opacity="0.1"><circle cx="30" cy="30" r="20"/><path d="M30 10c11.05 0 20 8.95 20 20s-8.95 20-20 20-20-8.95-20-20 8.95-20 20-20zm0 5c-8.28 0-15 6.72-15 15s6.72 15 15 15 15-6.72 15-15-6.72-15-15-15z"/></g></svg>\')',
        "tenun-pattern":
          'url(\'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40"><g fill="%23E4A11B" opacity="0.08"><rect width="40" height="4" y="18"/><rect width="4" height="40" x="18"/><rect width="20" height="2" y="9" x="10"/><rect width="2" height="20" x="29" y="10"/></g></svg>\')',
      },
    },
  },
  plugins: [
    require("@tailwindcss/typography"),
    require("@tailwindcss/forms"),
    require("@tailwindcss/aspect-ratio"),
  ],
};
