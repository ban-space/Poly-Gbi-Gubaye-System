const yearInput = document.getElementById("academic_year");
const yearButtons = document.querySelectorAll("[data-year]");

for (const button of yearButtons) {
  button.addEventListener("click", () => {
    yearInput.value = button.dataset.year;
    yearButtons.forEach((yearButton) => yearButton.classList.remove("is-selected"));
    button.classList.add("is-selected");
  });
}
