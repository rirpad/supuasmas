document.addEventListener("DOMContentLoaded", function() {
  let previousScroll = 0;
  const topnav = document.getElementById("topnav");
  const navToggle = document.querySelector(".nav-toggle");
  const body = document.body;

  // Scroll behavior
  window.addEventListener("scroll", function() {
    const currentScroll = window.scrollY;

    if (window.innerWidth > 768) {
      if (currentScroll > previousScroll && currentScroll > 36) {
        topnav.classList.add("nav-up");
      } else if (currentScroll < previousScroll) {
        topnav.classList.remove("nav-up");
      }
      if (currentScroll <= 5) {
        topnav.classList.remove("nav-up");
      }
    }

    previousScroll = currentScroll;
  });

  // Toggle burger menu & overlay
  navToggle.addEventListener("click", function() {
    topnav.classList.toggle("active");
    body.classList.toggle("menu-open");

    // Animasi ikon burger
    navToggle.classList.toggle("open");
    navToggle.style.transform = navToggle.classList.contains("open") ? "rotate(90deg)" : "rotate(0deg)";
  });

  // Klik link → tutup menu & overlay
  const navLinks = topnav.querySelectorAll("ul li a");
  navLinks.forEach(function(link) {
    link.addEventListener("click", function() {
      if (window.innerWidth < 768) {
        topnav.classList.remove("active");
        body.classList.remove("menu-open");
        navToggle.classList.remove("open");
        navToggle.style.transform = "rotate(0deg)";
      }
    });
  });
}); 