**list_customers.php**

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
    <title>Customers</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .bg-orange-500 {
            background-color: #FF9900;
        }
        .text-gray-200 {
            color: #D3D3D3;
        }
    </style>
</head>
<body class="bg-gray-200">
    <div class="container mx-auto p-4">
        <div class="flex justify-between mb-4">
            <a href="index.php" class="text-lg font-bold text-orange-500">Back to Index</a>
            <div class="flex items-center">
                <p class="text-lg font-bold text-gray-200 mr-2">Welcome, <?= $_SESSION['username'] ?></p>
                <a href="logout.php" class="text-lg font-bold text-orange-500">Logout</a>
            </div>
        </div>
        <div class="flex justify-between mb-4">
            <h1 class="text-3xl font-bold text-orange-500">Customers</h1>
            <a href="create_customers.php" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
        </div>
        <div class="flex justify-between mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search...">
            <button id="search-btn" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Search</button>
        </div>
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr>
                    <th class="border border-gray-200 p-2">ID</th>
                    <th class="border border-gray-200 p-2">Name</th>
                    <th class="border border-gray-200 p-2">Email</th>
                    <th class="border border-gray-200 p-2">Actions</th>
                </tr>
            </thead>
            <tbody id="customer-list">
                <?php
                // Fetch data from backend
                $url = '../backend/customers.php';
                $response = file_get_contents($url);
                $data = json_decode($response, true);
                foreach ($data as $customer) {
                    ?>
                    <tr>
                        <td class="border border-gray-200 p-2"><?= $customer['id'] ?></td>
                        <td class="border border-gray-200 p-2"><?= $customer['name'] ?></td>
                        <td class="border border-gray-200 p-2"><?= $customer['email'] ?></td>
                        <td class="border border-gray-200 p-2">
                            <a href="edit_customers.php?id=<?= $customer['id'] ?>" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="deleteCustomer(<?= $customer['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        // Search functionality
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');
        searchBtn.addEventListener('click', () => {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/customers.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(data => {
                        const customerList = document.getElementById('customer-list');
                        customerList.innerHTML = '';
                        data.forEach(customer => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-gray-200 p-2">${customer.id}</td>
                                <td class="border border-gray-200 p-2">${customer.name}</td>
                                <td class="border border-gray-200 p-2">${customer.email}</td>
                                <td class="border border-gray-200 p-2">
                                    <a href="edit_customers.php?id=${customer.id}" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                                    <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="deleteCustomer(${customer.id})">Delete</button>
                                </td>
                            `;
                            customerList.appendChild(row);
                        });
                    });
            } else {
                fetch('../backend/customers.php')
                    .then(response => response.json())
                    .then(data => {
                        const customerList = document.getElementById('customer-list');
                        customerList.innerHTML = '';
                        data.forEach(customer => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-gray-200 p-2">${customer.id}</td>
                                <td class="border border-gray-200 p-2">${customer.name}</td>
                                <td class="border border-gray-200 p-2">${customer.email}</td>
                                <td class="border border-gray-200 p-2">
                                    <a href="edit_customers.php?id=${customer.id}" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                                    <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="deleteCustomer(${customer.id})">Delete</button>
                                </td>
                            `;
                            customerList.appendChild(row);
                        });
                    });
            }
        });

        // Delete customer functionality
        function deleteCustomer(id) {
            if (confirm('Are you sure you want to delete this customer?')) {
                fetch('../backend/customers.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Customer deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting customer!');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
    </script>
</body>
</html>

This code includes a premium Tailwind UI layout with a custom color palette, session validation, and a list of customers with actions to edit and delete. The search functionality is implemented using JavaScript and the Fetch API. The delete functionality is also implemented using JavaScript and the Fetch API.