const medicineSelect = document.getElementById("medicineSelect");
const qtyInput = document.getElementById("qty");
const cartTable = document.getElementById("cartTable");
const totalSpan = document.getElementById("total");

let medicines = [];
let cart = [];

// ================= HELPERS =================
// base URL for this folder (…/frontend/sales)
const SALES_BASE = window.location.pathname.replace(/\/sale\.php$/i, "");

// ================= LOAD MEDICINES =================
async function loadMedicines() {
    medicineSelect.disabled = true;
    medicineSelect.innerHTML = `<option value="">Loading medicines...</option>`;

    try {
        // relative path from /frontend/sales/sale.php → /frontend/medicines/read.php
        const res = await fetch("../medicines/read.php");
        if (!res.ok) throw new Error(`HTTP ${res.status}`);

        medicines = await res.json();
        medicineSelect.innerHTML = "";

        if (!Array.isArray(medicines) || medicines.length === 0) {
            medicineSelect.innerHTML = `<option value="">No medicines available</option>`;
            return;
        }

        medicines.forEach(m => {
            const option = document.createElement("option");
            option.value = m.id;
            option.textContent = `${m.name} ($${m.price})`;
            medicineSelect.appendChild(option);
        });

        medicineSelect.disabled = false;
    } catch (err) {
        console.error("Failed to load medicines:", err);
        medicineSelect.innerHTML = `<option value="">Failed to load medicines</option>`;
    }
}

loadMedicines();

// ================= ADD TO CART =================
// ⚠️ MUST BE GLOBAL (NOT inside another function)
function addToCart() {
    const medicineId = medicineSelect.value;
    const quantity = parseInt(qtyInput.value);

    if (!medicineId || medicineSelect.disabled) {
        alert("Select a medicine first");
        return;
    }

    if (quantity <= 0) {
        alert("Invalid quantity");
        return;
    }

    const medicine = medicines.find(m => m.id == medicineId);
    if (!medicine) {
        alert("Medicine not found");
        return;
    }

    const existing = cart.find(i => i.medicine_id == medicineId);

    if (existing) {
        existing.quantity += quantity;
    } else {
        cart.push({
            medicine_id: medicine.id,
            name: medicine.name,
            price: parseFloat(medicine.price),
            quantity: quantity
        });
    }

    renderCart();
}

// ================= RENDER CART =================
function renderCart() {
    cartTable.innerHTML = "";
    let total = 0;

    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;

        cartTable.innerHTML += `
            <tr>
                <td>${item.name}</td>
                <td>${item.quantity}</td>
                <td>$${item.price}</td>
                <td>$${itemTotal.toFixed(2)}</td>
            </tr>
        `;
    });

    totalSpan.textContent = total.toFixed(2);
}

// ================= CHECKOUT =================
async function checkout() {
    if (cart.length === 0) {
        alert("Add at least one item to the cart");
        return;
    }

    const payload = {
        user_id: typeof CURRENT_USER_ID !== "undefined" ? CURRENT_USER_ID : null,
        total: totalSpan.textContent,
        items: cart
    };

    try {
        const res = await fetch("create_sale.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });

        const result = await res.json();

        if (res.ok && result.sale_id) {
            // redirect to receipt in the same folder, case‑insensitive
            window.location.href = `${SALES_BASE}/receipt.php?sale_id=${result.sale_id}`;
        } else {
            alert(result.message || "Checkout failed");
        }
    } catch (err) {
        console.error("Checkout failed:", err);
        alert("Checkout failed. Please try again.");
    }
}
