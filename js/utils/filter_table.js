function filterTable() {
    let searchValue = document.getElementById('searchBox').value.toLowerCase();
    let statusValue = document.getElementById('statusFilter').value;
    let tableRows = document.querySelectorAll("#orderTable tr");

    tableRows.forEach(row => {
        let orderId = row.cells[0].textContent.toLowerCase();
        let name = row.cells[1].textContent.toLowerCase();
        let status = row.cells[3].textContent;

        let matchesSearch = orderId.includes(searchValue) || name.includes(searchValue);
        let matchesStatus = statusValue === "" || status === statusValue;

        if (matchesSearch && matchesStatus) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
}