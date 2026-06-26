<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Get module slug
$mod_slug = 'customers';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto p-4 mt-10 bg-gray-200 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-orange-500 mb-4">Create Customer</h2>
        <form id="create-customer-form">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input type="text" id="name" name="name" class="block w-full p-2 bg-gray-100 border border-gray-300 rounded-lg focus:outline-none focus:ring-orange-500 focus:border-orange-500" required>
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" class="block w-full p-2 bg-gray-100 border border-gray-300 rounded-lg focus:outline-none focus:ring-orange-500 focus:border-orange-500" required>
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-gray-700 text-sm font-bold mb-2">Phone</label>
                <input type="tel" id="phone" name="phone" class="block w-full p-2 bg-gray-100 border border-gray-300 rounded-lg focus:outline-none focus:ring-orange-500 focus:border-orange-500" required>
            </div>
            <div class="mb-4">
                <label for="address" class="block text-gray-700 text-sm font-bold mb-2">Address</label>
                <textarea id="address" name="address" class="block w-full p-2 bg-gray-100 border border-gray-300 rounded-lg focus:outline-none focus:ring-orange-500 focus:border-orange-500" required></textarea>
            </div>
            <button type="submit" class="w-full p-2 bg-orange-500 text-white rounded-lg hover:bg-orange-700 focus:outline-none focus:ring-orange-500 focus:border-orange-500">Create Customer</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-customer-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: '../backend/customers.php',
                    data: $(this).serialize(),
                    success: function() {
                        window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                    }
                });
            });
        });
    </script>
</body>
</html>