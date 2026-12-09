document.addEventListener("DOMContentLoaded", function () {
  const year = document.getElementById("currentYear");
  if (year) year.textContent = new Date().getFullYear();

  const leadForm = document.getElementById("leadForm");
  const feedback = document.getElementById("formFeedback");

  if (leadForm && feedback) {
    leadForm.addEventListener("submit", function (event) {
      event.preventDefault();
      if (!leadForm.reportValidity()) return;
      feedback.textContent = "Thank you. Your form is ready to be connected to your enquiry handler.";
      leadForm.reset();
    });
  }

  // Close the mobile navigation after a navigation link is selected.
  document.querySelectorAll("#mainNavigation .nav-link").forEach(function (link) {
    link.addEventListener("click", function () {
      const menu = document.getElementById("mainNavigation");
      if (menu && menu.classList.contains("show") && window.bootstrap) {
        bootstrap.Collapse.getOrCreateInstance(menu).hide();
      }
    });
  });

  // Scroll-triggered reveal animations.
  const revealItems = document.querySelectorAll("[data-reveal]");
  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  if (prefersReducedMotion || !("IntersectionObserver" in window)) {
    revealItems.forEach(function (el) { el.classList.add("is-visible"); });
  } else {
    const observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: "0px 0px -30px 0px" }
    );
    revealItems.forEach(function (el) { observer.observe(el); });
  }
});
