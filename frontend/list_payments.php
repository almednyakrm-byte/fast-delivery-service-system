**list_payments.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .orange-500 {
            color: #FF9900;
        }
        .gray-200 {
            color: #F7F7F7;
        }
    </style>
</head>
<body class="bg-gray-200">
    <div class="container mx-auto p-4">
        <div class="flex justify-between mb-4">
            <a href="index.php" class="text-orange-500 hover:text-orange-700">Back to Dashboard</a>
            <div class="flex items-center">
                <span class="text-gray-700 mr-2">Welcome, <?php echo $_SESSION['username']; ?></span>
                <a href="logout.php" class="text-orange-500 hover:text-orange-700">Logout</a>
            </div>
        </div>
        <div class="flex justify-between mb-4">
            <h1 class="text-2xl text-orange-500">Payments</h1>
            <a href="create_payments.php" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
        </div>
        <div class="flex justify-between mb-4">
            <input type="search" id="search" placeholder="Search..." class="bg-gray-200 border border-gray-400 rounded py-2 px-4 w-full">
            <button id="search-btn" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Search</button>
        </div>
        <table class="w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Amount</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="payment-list">
                <!-- Payment records will be rendered here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');
        const paymentList = document.getElementById('payment-list');

        searchBtn.addEventListener('click', () => {
            const searchTerm = searchInput.value.trim();
            if (searchTerm) {
                fetch('../backend/payments.php?search=' + searchTerm)
                    .then(response => response.json())
                    .then(data => {
                        paymentList.innerHTML = '';
                        data.forEach(payment => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${payment.id}</td>
                                <td class="px-4 py-2">${payment.date}</td>
                                <td class="px-4 py-2">${payment.amount}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_payments.php?id=${payment.id}" class="text-orange-500 hover:text-orange-700">Edit</a>
                                    <button class="text-orange-500 hover:text-orange-700" onclick="deletePayment(${payment.id})">Delete</button>
                                </td>
                            `;
                            paymentList.appendChild(row);
                        });
                    });
            } else {
                fetch('../backend/payments.php')
                    .then(response => response.json())
                    .then(data => {
                        paymentList.innerHTML = '';
                        data.forEach(payment => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${payment.id}</td>
                                <td class="px-4 py-2">${payment.date}</td>
                                <td class="px-4 py-2">${payment.amount}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_payments.php?id=${payment.id}" class="text-orange-500 hover:text-orange-700">Edit</a>
                                    <button class="text-orange-500 hover:text-orange-700" onclick="deletePayment(${payment.id})">Delete</button>
                                </td>
                            `;
                            paymentList.appendChild(row);
                        });
                    });
            }
        });

        function deletePayment(id) {
            if (confirm('Are you sure you want to delete this payment?')) {
                fetch('../backend/payments.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Payment deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting payment!');
                    }
                });
            }
        }
    </script>
</body>
</html>

**backend/payments.php**

<?php
// Database connection
require_once 'db.php';

// Search query
if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
    $query = "SELECT * FROM payments WHERE date LIKE '%$searchTerm%' OR amount LIKE '%$searchTerm%'";
} else {
    $query = "SELECT * FROM payments";
}

// Fetch data
$data = array();
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

// Output data
if (isset($_GET['search'])) {
    echo json_encode($data);
} else {
    echo json_encode($data);
}
?>

Note: This code assumes you have a `db.php` file that establishes a connection to your database. You'll need to modify the database connection and query to match your specific database schema.