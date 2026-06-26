**list_orders.php**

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
    <title>Orders</title>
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
    <header class="bg-orange-500 p-4 text-white">
        <nav class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <span class="mr-2"><?= $_SESSION['username'] ?></span>
                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">Logout</button>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Orders</h1>
        <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_orders.php'">Add New Item</button>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-orange-500 focus:border-orange-500" placeholder="Search...">
            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="searchOrders()">Search</button>
        </div>
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr>
                    <th class="border border-gray-200 p-2">ID</th>
                    <th class="border border-gray-200 p-2">Name</th>
                    <th class="border border-gray-200 p-2">Action</th>
                </tr>
            </thead>
            <tbody id="orders-list">
                <?php
                // Fetch orders list from backend
                $orders = json_decode(file_get_contents('../backend/orders.php'), true);
                foreach ($orders as $order) {
                    ?>
                    <tr>
                        <td class="border border-gray-200 p-2"><?= $order['id'] ?></td>
                        <td class="border border-gray-200 p-2"><?= $order['name'] ?></td>
                        <td class="border border-gray-200 p-2">
                            <a href="edit_orders.php?id=<?= $order['id'] ?>" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="deleteOrder(<?= $order['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>
    <script>
        // Search orders
        function searchOrders() {
            const search = document.getElementById('search').value.trim();
            fetch('../backend/orders.php?search=' + search)
                .then(response => response.json())
                .then(data => {
                    const ordersList = document.getElementById('orders-list');
                    ordersList.innerHTML = '';
                    data.forEach(order => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-200 p-2">${order.id}</td>
                            <td class="border border-gray-200 p-2">${order.name}</td>
                            <td class="border border-gray-200 p-2">
                                <a href="edit_orders.php?id=${order.id}" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="deleteOrder(${order.id})">Delete</button>
                            </td>
                        `;
                        ordersList.appendChild(row);
                    });
                });
        }

        // Delete order
        function deleteOrder(id) {
            if (confirm('Are you sure you want to delete this order?')) {
                fetch('../backend/orders.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Order deleted successfully!');
                        location.reload();
                    } else {
                        alert('Error deleting order!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

**orders.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch orders list
$query = "SELECT * FROM orders";
$result = $conn->query($query);

$orders = array();
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

// Search orders
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM orders WHERE name LIKE '%$search%'";
    $result = $conn->query($query);
    $orders = array();
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

// Delete order
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM orders WHERE id = '$id'";
    $conn->query($query);
    echo json_encode(array('success' => true));
}

// Output orders list
echo json_encode($orders);

// Close connection
$conn->close();
?>