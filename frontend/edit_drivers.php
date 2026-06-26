**edit_drivers.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details
$drivers = json_decode(file_get_contents('../backend/drivers.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Driver</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-orange-500 {
            background-color: #FF9900;
        }
        .text-gray-200 {
            color: #F7F7F7;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Edit Driver</h1>
        <form id="edit-driver-form">
            <div class="mb-4">
                <label for="name" class="block text-gray-200 text-sm font-bold mb-2">Name:</label>
                <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-200 leading-tight focus:outline-none focus:shadow-outline" value="<?= $drivers['name'] ?>">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-200 text-sm font-bold mb-2">Email:</label>
                <input type="email" id="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-200 leading-tight focus:outline-none focus:shadow-outline" value="<?= $drivers['email'] ?>">
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-gray-200 text-sm font-bold mb-2">Phone:</label>
                <input type="tel" id="phone" name="phone" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-200 leading-tight focus:outline-none focus:shadow-outline" value="<?= $drivers['phone'] ?>">
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Update Driver</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Populate form fields with existing record details
            $.ajax({
                type: 'GET',
                url: '../backend/drivers.php?id=<?= $id ?>',
                dataType: 'json',
                success: function(data) {
                    $('#name').val(data.name);
                    $('#email').val(data.email);
                    $('#phone').val(data.phone);
                }
            });

            // Handle form submission
            $('#edit-driver-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/drivers.php',
                    data: {
                        id: <?= $id ?>,
                        name: $('#name').val(),
                        email: $('#email').val(),
                        phone: $('#phone').val()
                    },
                    success: function() {
                        window.location.href = 'list_drivers.php';
                    }
                });
            });
        });
    </script>
</body>
</html>


**drivers.php (backend)**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    http_response_code(400);
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get existing record details
$stmt = $conn->prepare("SELECT * FROM drivers WHERE id = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();
$result = $stmt->get_result();

// Fetch data
$data = $result->fetch_assoc();

// Close connection
$conn->close();

// Output data
echo json_encode($data);
?>


**drivers.php (backend, PUT request)**

<?php
// Check if id is set
if (!isset($_GET['id']) || !isset($_POST['name']) || !isset($_POST['email']) || !isset($_POST['phone'])) {
    http_response_code(400);
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update existing record
$stmt = $conn->prepare("UPDATE drivers SET name = ?, email = ?, phone = ? WHERE id = ?");
$stmt->bind_param("sssi", $_POST['name'], $_POST['email'], $_POST['phone'], $_GET['id']);
$stmt->execute();

// Close connection
$conn->close();

// Output success message
http_response_code(200);
?>