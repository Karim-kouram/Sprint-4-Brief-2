const sidebar = document.getElementById("sidebar"),
  overlay = document.getElementById("overlay");
document.getElementById("openMenu")?.addEventListener("click", () => {
  sidebar?.classList.add("show");
  overlay?.classList.add("show");
});
function closeMenu() {
  sidebar?.classList.remove("show");
  overlay?.classList.remove("show");
}
document.getElementById("closeMenu")?.addEventListener("click", closeMenu);
overlay?.addEventListener("click", closeMenu);
document.getElementById("search")?.addEventListener("input", filterPlants);
document.getElementById("category")?.addEventListener("change", filterPlants);
function filterPlants() {
  const q = document.getElementById("search").value.toLowerCase(),
    c = document.getElementById("category").value;
  document.querySelectorAll("#plantRows tr").forEach((row) => {
    row.hidden = !(
      row.innerText.toLowerCase().includes(q) &&
      (!c || row.dataset.category === c)
    );
  });
}


