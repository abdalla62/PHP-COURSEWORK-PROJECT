
<?php
include "../../auth/guard.php";
onlyAdmin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medicines Management</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background:rgb(109, 142, 193);
            padding: 20px;
        }

        h1 {  color: #1e3a8a;  }

        .card {
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        input { width: 80%; padding: 10px; margin-bottom: 10px; margin-left:10% }

        button {
            padding: 10px;
            background: #1e3a8a;
            color: white;
            border: none;
            cursor: pointer;
            margin-left:10%
        }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; }
        th { background: #e0e7ff; }

        .btn { padding: 5px 8px; border: none; cursor: pointer; }
        .edit { background: #22c55e; color: white;  }
        .delete { background: #ef4444; color: white; }
        .edit, .delete{
            margin:20px;
        }
        .expired {
    background-color: #fee2e2;
    color: #991b1b;
    font-weight: bold;
}

h3{
    margin-left:10%
}




    </style>
</head>

<body>

<h1>💊 Medicines Management</h1>

<div class="card">
    <h3>Search & Filter</h3>

    <input 
        type="text" 
        id="searchInput" 
        placeholder="Search by medicine name..."
    >

    <input 
        type="text" 
        id="filterCategory" 
        placeholder="Filter by category..."
    >
</div>


<div class="card">
    <h3>Add / Edit Medicine</h3>
    <form id="medicineForm">
  
        <input type="text" id="name" placeholder="Medicine Name" required>
        <input type="text" id="category" placeholder="Category" required>
        <input type="number" id="price" placeholder="Price" required>
        <input type="number" id="quantity" placeholder="Quantity" required>
        <input type="date" id="expiry_date" required>
        <button type="submit">Save Medicine</button>
    </form>
    <p id="msg"></p>
</div>

<div class="card">
    <h3>Medicines List</h3>
    <table>
    

        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Expiry</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="medicineTable"></tbody>
    </table>
</div>

<!-- ✅ ONLY THIS -->
<script src="medicines.js"></script>


</body>
</html>
