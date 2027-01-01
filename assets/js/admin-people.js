document.addEventListener("DOMContentLoaded", () => {
  const search = document.querySelector("[data-people-search]");
  const rows = Array.from(document.querySelectorAll("[data-people-row]"));
  const empty = document.querySelector("[data-people-empty]");

  search?.addEventListener("input", () => {
    const query = search.value.trim().toLocaleLowerCase();
    let visibleRows = 0;

    rows.forEach((row) => {
      const matches = row.dataset.peopleName.includes(query);
      row.hidden = !matches;
      if (matches) visibleRows += 1;
    });

    if (empty) empty.hidden = visibleRows !== 0;
  });
});
