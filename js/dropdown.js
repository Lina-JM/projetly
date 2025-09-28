document.addEventListener("DOMContentLoaded", () => {
  const dropdownBtn = document.querySelector(".profile-icon-circle");
  const dropdown = document.getElementById("dropdownMenu");

  if (dropdownBtn && dropdown) {
    dropdownBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      dropdown.classList.toggle("show");
    });

    window.addEventListener("click", (e) => {
      if (!dropdown.contains(e.target) && !dropdownBtn.contains(e.target)) {
        dropdown.classList.remove("show");
      }
    });
  }
});
