document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("[data-news-delete]").forEach((form) => {
    form.addEventListener("submit", (event) => {
      if (!window.confirm("ይህን ዜና መሰረዝ ይፈልጋሉ?")) event.preventDefault();
    });
  });

  const search = document.querySelector("[data-news-search]");
  const rows = Array.from(document.querySelectorAll("[data-news-row]"));
  const emptyMessage = document.querySelector("[data-news-empty]");

  if (!search || rows.length === 0) return;

  search.addEventListener("input", () => {
    const query = search.value.trim().toLocaleLowerCase();
    let visibleRows = 0;

    rows.forEach((row) => {
      const matches = row.dataset.newsTitle.includes(query);
      row.hidden = !matches;
      if (matches) visibleRows += 1;
    });

    if (emptyMessage) emptyMessage.hidden = visibleRows !== 0;
  });
});
