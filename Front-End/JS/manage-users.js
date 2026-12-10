const tabs = document.querySelectorAll(".tabs button");
const searchInput = document.querySelector(".top-bar input");
const deleteButtons = document.querySelectorAll(".btn-delete");

let selectedRole = "All Users";

function filterUsers() {
  const searchText = searchInput.value.toLowerCase().trim();
  const rows = document.querySelectorAll("tbody tr");

  rows.forEach((row) => {
    const rowText = row.textContent.toLowerCase();
    const roleText = row.querySelector(".role").textContent.trim();

    let matchesRole = true;
    if (selectedRole === "Customers") {
      matchesRole = roleText === "Customer";
    } else if (selectedRole === "Admins") {
      matchesRole = roleText === "Admin";
    }

    const matchesSearch = rowText.includes(searchText);
    row.style.display = matchesRole && matchesSearch ? "" : "none";
  });
}

tabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    tabs.forEach((btn) => btn.classList.remove("active"));
    tab.classList.add("active");
    selectedRole = tab.textContent.trim();
    filterUsers();
  });
});

searchInput.addEventListener("input", filterUsers);

deleteButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    const row = btn.closest("tr");
    const userName = row.children[1].textContent;

    if (confirm(`Are you sure you want to delete ${userName}?`)) {
      row.remove();
    }
  });
});