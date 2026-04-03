const headers = document.querySelectorAll("th");

function applySort(index, order) {
    const tbody = document.querySelector("tbody");
    const rows = Array.from(tbody.querySelectorAll("tr"));

    rows.sort((a, b) => {
        const valA = a.cells[index].textContent;
        const valB = b.cells[index].textContent;

        if (!isNaN(Number(valA)) && !isNaN(Number(valB))) {
            const numA = Number(valA);
            const numB = Number(valB);
            return order === "asc" ? numA - numB : numB - numA;
        } else {
            return order === "asc" 
                ? valA.localeCompare(valB) 
                : valB.localeCompare(valA);
        }
    });

    rows.forEach(row => tbody.appendChild(row));
}

function sortColumn(e) {
    const header = e.target;
    const index = header.cellIndex;
    const currentOrder = header.dataset.order === "asc" ? "desc" : "asc";
    
    headers.forEach(h => h.removeAttribute("data-order"));
    header.dataset.order = currentOrder;
    
    applySort(index, currentOrder);
}

headers.forEach(header => {
    header.addEventListener("click", sortColumn);
});

document.getElementById("addRow").addEventListener("click", function() {
    const nameInput = document.getElementById("name");
    const ageInput = document.getElementById("age");
    const salaryInput = document.getElementById("salary");
    const tbody = document.querySelector("tbody");

    if (nameInput.value === "" || ageInput.value === "" || salaryInput.value === "") {
        alert("Te rugăm să completezi toate câmpurile!");
        return;
    }

    const newRow = document.createElement("tr");
    newRow.innerHTML = `
        <td>${nameInput.value}</td>
        <td>${ageInput.value}</td>
        <td>${salaryInput.value}</td>
    `;
    
    tbody.appendChild(newRow);

    const activeHeader = Array.from(headers).find(th => th.dataset.order);
    if (activeHeader) {
        applySort(activeHeader.cellIndex, activeHeader.dataset.order);
    }

    nameInput.value = "";
    ageInput.value = "";
    salaryInput.value = "";
});