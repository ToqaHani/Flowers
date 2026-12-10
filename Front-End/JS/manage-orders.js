const tabs = document.querySelectorAll(".tabs button");
const searchInput = document.querySelector(".top-bar input");
const rows = document.querySelectorAll("tbody tr");
const viewButtons = document.querySelectorAll(".btn-view");

let selectedStatus = "All";

function filterOrders() {
  const searchText = searchInput.value.toLowerCase().trim();

  rows.forEach((row) => {
    const rowText = row.textContent.toLowerCase();
    const statusText = row.querySelector(".status").textContent.trim();

    const matchesStatus = selectedStatus === "All" || statusText === selectedStatus;
    const matchesSearch = rowText.includes(searchText);

    row.style.display = matchesStatus && matchesSearch ? "" : "none";
  });
}

tabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    tabs.forEach((btn) => btn.classList.remove("active"));
    tab.classList.add("active");
    selectedStatus = tab.textContent.trim();
    filterOrders();
  });
});

searchInput.addEventListener("input", filterOrders);

viewButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    const cells = btn.closest("tr").querySelectorAll("td");
    const orderId = cells[0].textContent;
    const customer = cells[1].textContent;
    const product = cells[2].textContent;
    const total = cells[4].textContent;
    const status = cells[5].textContent;

    alert(
      `Order: ${orderId}\nCustomer: ${customer}\nProduct: ${product}\nTotal: ${total}\nStatus: ${status}`
    );
  });
});