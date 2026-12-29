const memberSearch = document.getElementById("member-search");
const memberCards = document.querySelectorAll("[data-member-card]");
const memberEmpty = document.getElementById("member-empty");

memberSearch?.addEventListener("input", () => {
  if (memberCards.length === 0) return;

  const query = memberSearch.value.trim().toLowerCase();
  let visibleCount = 0;

  memberCards.forEach((card) => {
    const matches = card.dataset.search.toLowerCase().includes(query);
    card.hidden = !matches;
    if (matches) visibleCount++;
  });

  if (memberEmpty) {
    memberEmpty.hidden = visibleCount > 0;
    memberEmpty.textContent = "በፍለጋዎ የሚዛመድ አባል የለም።";
  }
});
