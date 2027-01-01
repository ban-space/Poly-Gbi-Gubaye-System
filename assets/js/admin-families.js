document.addEventListener("DOMContentLoaded", () => {
  const ancestorSearch = document.querySelector("[data-ancestor-search]");
  const familySearch = document.querySelector("[data-family-search]");

  ancestorSearch?.addEventListener("input", () => {
    const query = ancestorSearch.value.trim().toLocaleLowerCase();
    document.querySelectorAll("[data-ancestor-link]").forEach((link) => {
      link.hidden = !link.dataset.ancestorName.includes(query);
    });
  });

  familySearch?.addEventListener("input", () => {
    const query = familySearch.value.trim().toLocaleLowerCase();
    document.querySelectorAll("[data-family-link]").forEach((link) => {
      link.hidden = !link.dataset.familyName.includes(query);
    });
  });
});
