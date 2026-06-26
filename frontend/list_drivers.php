**list_drivers.php**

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
    <title>Drivers List</title>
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
<body>
    <div class="container mx-auto p-4">
        <div class="flex justify-between mb-4">
            <a href="index.php" class="text-gray-200 hover:text-gray-900">Back to Index</a>
            <div class="flex items-center">
                <p class="text-gray-200 mr-2">Welcome, <?php echo $_SESSION['username']; ?></p>
                <a href="logout.php" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Logout</a>
            </div>
        </div>
        <div class="bg-orange-500 p-4 rounded mb-4">
            <h2 class="text-gray-200 text-lg font-bold mb-2">Drivers List</h2>
            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_drivers.php'">Add New Item</button>
            <input type="search" id="search" placeholder="Search..." class="w-full p-2 mb-4 border border-gray-200 rounded">
        </div>
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr>
                    <th class="border border-gray-200 p-2">ID</th>
                    <th class="border border-gray-200 p-2">Name</th>
                    <th class="border border-gray-200 p-2">Actions</th>
                </tr>
            </thead>
            <tbody id="drivers-list">
                <?php
                // Fetch list records from backend
                $url = '../backend/drivers.php';
                $response = fetch($url);
                $drivers = json_decode($response, true);
                foreach ($drivers as $driver) {
                    ?>
                    <tr>
                        <td class="border border-gray-200 p-2"><?php echo $driver['id']; ?></td>
                        <td class="border border-gray-200 p-2"><?php echo $driver['name']; ?></td>
                        <td class="border border-gray-200 p-2">
                            <a href="edit_drivers.php?id=<?php echo $driver['id']; ?>" class="text-orange-500 hover:text-orange-700">Edit</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteDriver(<?php echo $driver['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function fetch(url) {
            return fetch(url)
                .then(response => response.json())
                .then(data => data)
                .catch(error => console.error('Error:', error));
        }

        function deleteDriver(id) {
            fetch('../backend/drivers.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error deleting driver');
                }
            })
            .catch(error => console.error('Error:', error));
        }

        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const driversList = document.getElementById('drivers-list');
            const rows = driversList.getElementsByTagName('tr');
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                let match = false;
                for (let j = 0; j < cells.length; j++) {
                    const cell = cells[j];
                    const text = cell.textContent.toLowerCase();
                    if (text.includes(searchValue)) {
                        match = true;
                        break;
                    }
                }
                if (match) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>

Note: This code assumes that you have a `drivers.php` file in the `../backend` directory that returns a JSON response with the list of drivers. The `deleteDriver` function sends a DELETE request to the same URL to delete a driver. You may need to modify the code to fit your specific backend implementation.