document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("[data-course-delete]").forEach((form) => {
    form.addEventListener("submit", (event) => {
      if (!window.confirm("ይህን ኮርስ መሰረዝ ይፈልጋሉ?")) event.preventDefault();
    });
  });

  const search = document.querySelector("[data-course-search]");
  const rows = Array.from(document.querySelectorAll("[data-course-row]"));
  const emptyMessage = document.querySelector("[data-course-empty]");

  if (!search || rows.length === 0) return;

  search.addEventListener("input", () => {
    const query = search.value.trim().toLocaleLowerCase();
    let visibleRows = 0;

    rows.forEach((row) => {
      const matches = row.dataset.courseTitle.includes(query);
      row.hidden = !matches;
      if (matches) visibleRows += 1;
    });

    if (emptyMessage) emptyMessage.hidden = visibleRows !== 0;
  });
});
