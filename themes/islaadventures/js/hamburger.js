"use strict"; 

const menuToggle = document.querySelector(".menu-toggle");
const mainNav = document.querySelector("#mainnav");

menuToggle.addEventListener("click", () => {
  const isOpen = mainNav.classList.toggle("open");

  menuToggle.setAttribute("aria-expanded", isOpen);
  menuToggle.setAttribute(
    "aria-label",
    isOpen ? "Close menu" : "Open menu"
  );
});
