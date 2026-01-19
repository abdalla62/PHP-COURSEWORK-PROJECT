// ================== ELEMENTS ==================
const form = document.getElementById("medicineForm");
const table = document.getElementById("medicineTable");
const msg = document.getElementById("msg");

const name = document.getElementById("name");
const category = document.getElementById("category");
const price = document.getElementById("price");
const quantity = document.getElementById("quantity");
const expiry_date = document.getElementById("expiry_date");

const searchInput = document.getElementById("searchInput");
const filterCategory = document.getElementById("filterCategory");

// ================== LOAD MEDICINES ==================
async function loadMedicines() {
    const res = await fetch("read.php");
    const data = await res.json();

    const searchText = searchInput.value.toLowerCase();
    const categoryText = filterCategory.value.toLowerCase();

    table.innerHTML = "";

    data
        .filter(m =>
            m.name.toLowerCase().includes(searchText) &&
            m.category.toLowerCase().includes(categoryText)
        )
        .forEach(m => {
            const isExpired = new Date(m.expiry_date) < new Date();

            table.innerHTML += `
            <tr class="${isExpired ? 'expired' : ''}">
                <td>${m.name}</td>
                <td>${m.category}</td>
                <td>${m.price}</td>
                <td>${m.quantity}</td>
                <td>${m.expiry_date}</td>
                <td>
                    <button class="btn edit" onclick='editMedicine(${JSON.stringify(m)})'>✏️</button>
                    <button class="btn delete" onclick="deleteMedicine(${m.id})">🗑️</button>
                </td>
            </tr>`;
        });
}

// ================== CREATE / UPDATE ==================
form.addEventListener("submit", async e => {
    e.preventDefault();

    const data = {
        id: form.dataset.editId ?? null,
        name: name.value,
        category: category.value,
        price: price.value,
        quantity: quantity.value,
        expiry_date: expiry_date.value
    };

    const url = data.id ? "update.php" : "create.php";

    const res = await fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
    });

    const result = await res.json();
    msg.textContent = result.message;
    msg.style.color = "green";

    form.reset();
    form.removeAttribute("data-edit-id");
    loadMedicines();
});

// ================== EDIT ==================
function editMedicine(m) {
    name.value = m.name;
    category.value = m.category;
    price.value = m.price;
    quantity.value = m.quantity;
    expiry_date.value = m.expiry_date;

    form.dataset.editId = m.id;
}

// ================== DELETE ==================
async function deleteMedicine(id) {
    if (!confirm("Delete this medicine?")) return;

    await fetch("delete.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id })
    });

    loadMedicines();
}

// ================== SEARCH & FILTER ==================
searchInput.addEventListener("input", loadMedicines);
filterCategory.addEventListener("input", loadMedicines);

// ================== INIT ==================
loadMedicines();
