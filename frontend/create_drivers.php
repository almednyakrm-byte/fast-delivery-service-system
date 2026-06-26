**create_drivers.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include_once 'header.php';
include_once 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-12">
        <h2 class="text-lg font-bold text-orange-500 mb-4">Create New Driver</h2>
        <form id="create-driver-form">
            <div class="mb-4">
                <label for="name" class="block text-gray-200 text-sm font-bold mb-2">Name:</label>
                <input type="text" id="name" name="name" class="block w-full p-2 text-gray-200 border-gray-200 rounded-lg focus:outline-none focus:ring-orange-500 focus:border-orange-500" required>
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-200 text-sm font-bold mb-2">Email:</label>
                <input type="email" id="email" name="email" class="block w-full p-2 text-gray-200 border-gray-200 rounded-lg focus:outline-none focus:ring-orange-500 focus:border-orange-500" required>
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-gray-200 text-sm font-bold mb-2">Phone:</label>
                <input type="tel" id="phone" name="phone" class="block w-full p-2 text-gray-200 border-gray-200 rounded-lg focus:outline-none focus:ring-orange-500 focus:border-orange-500" required>
            </div>
            <div class="mb-4">
                <label for="license_number" class="block text-gray-200 text-sm font-bold mb-2">License Number:</label>
                <input type="text" id="license_number" name="license_number" class="block w-full p-2 text-gray-200 border-gray-200 rounded-lg focus:outline-none focus:ring-orange-500 focus:border-orange-500" required>
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded-lg">Create Driver</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-driver-form').submit(function(event) {
            event.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/drivers.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'drivers_list.php';
                    } else {
                        alert('Error creating driver: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include_once 'footer.php';
?>


**drivers.php (backend)**

<?php
// Include database connection
include_once 'db.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['phone']) && isset($_POST['license_number'])) {
    // Prepare SQL query
    $sql = "INSERT INTO drivers (name, email, phone, license_number) VALUES (:name, :email, :phone, :license_number)";
    
    // Prepare and execute query
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $_POST['name']);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':phone', $_POST['phone']);
    $stmt->bindParam(':license_number', $_POST['license_number']);
    $stmt->execute();
    
    // Check if query was successful
    if ($stmt->rowCount() > 0) {
        echo 'success';
    } else {
        echo 'Error creating driver: ' . $pdo->errorInfo()[2];
    }
}
?>


**drivers_list.php (example)**

<?php
// Include header and navigation
include_once 'header.php';
include_once 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-12">
        <h2 class="text-lg font-bold text-orange-500 mb-4">Drivers List</h2>
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr>
                    <th class="p-2 text-gray-200 text-sm font-bold">Name</th>
                    <th class="p-2 text-gray-200 text-sm font-bold">Email</th>
                    <th class="p-2 text-gray-200 text-sm font-bold">Phone</th>
                    <th class="p-2 text-gray-200 text-sm font-bold">License Number</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Include database connection
                include_once 'db.php';
                
                // Prepare SQL query
                $sql = "SELECT * FROM drivers";
                
                // Prepare and execute query
                $stmt = $pdo->query($sql);
                
                // Fetch and display results
                while ($row = $stmt->fetch()) {
                    echo '<tr>';
                    echo '<td class="p-2">' . $row['name'] . '</td>';
                    echo '<td class="p-2">' . $row['email'] . '</td>';
                    echo '<td class="p-2">' . $row['phone'] . '</td>';
                    echo '<td class="p-2">' . $row['license_number'] . '</td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Include footer
include_once 'footer.php';
?>