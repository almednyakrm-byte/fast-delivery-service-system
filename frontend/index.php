<?php
session_start();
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
    <title>تطبيق لخدمات التوصيل السريع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-gray-200">
        <h1 class="text-3xl font-bold">تطبيق لخدمات التوصيل السريع</h1>
        <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold mb-4">مرحباً <?php echo $_SESSION['username']; ?></h2>
            <div class="flex justify-between items-center mb-4">
                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='orders.php'">إدارة الطلبات</button>
                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='drivers.php'">إدارة السائقين</button>
                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='customers.php'">إدارة العملاء</button>
                <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='payments.php'">إدارة الدفع</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                <div class="glassmorphism-card p-4">
                    <h3 class="text-lg font-bold mb-2">إجمالي الطلبات</h3>
                    <p id="total-orders" class="text-2xl font-bold"></p>
                </div>
                <div class="glassmorphism-card p-4">
                    <h3 class="text-lg font-bold mb-2">إجمالي السائقين</h3>
                    <p id="total-drivers" class="text-2xl font-bold"></p>
                </div>
                <div class="glassmorphism-card p-4">
                    <h3 class="text-lg font-bold mb-2">إجمالي العملاء</h3>
                    <p id="total-customers" class="text-2xl font-bold"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-orders').innerText = data.totalOrders;
                document.getElementById('total-drivers').innerText = data.totalDrivers;
                document.getElementById('total-customers').innerText = data.totalCustomers;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a JavaScript API call from the backend files.

Note: This code assumes that you have a backend API set up to handle the stats request and return the data in JSON format. You will need to replace the `/api/stats` URL with the actual URL of your backend API.