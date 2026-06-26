**create_orders.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-12">
        <h2 class="text-lg font-bold text-orange-500 mb-4">Create Order</h2>
        <form id="create-order-form">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                <div>
                    <label class="block text-gray-200 text-sm font-bold mb-2" for="customer_name">Customer Name:</label>
                    <input type="text" id="customer_name" name="customer_name" class="block w-full px-4 py-2 text-gray-700 bg-gray-200 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                </div>
                <div>
                    <label class="block text-gray-200 text-sm font-bold mb-2" for="order_date">Order Date:</label>
                    <input type="date" id="order_date" name="order_date" class="block w-full px-4 py-2 text-gray-700 bg-gray-200 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                </div>
                <div>
                    <label class="block text-gray-200 text-sm font-bold mb-2" for="total_amount">Total Amount:</label>
                    <input type="number" id="total_amount" name="total_amount" class="block w-full px-4 py-2 text-gray-700 bg-gray-200 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                </div>
                <div>
                    <label class="block text-gray-200 text-sm font-bold mb-2" for="status">Status:</label>
                    <select id="status" name="status" class="block w-full px-4 py-2 text-gray-700 bg-gray-200 border border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                        <option value="">Select Status</option>
                        <option value="pending">Pending</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded-lg">Create Order</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-order-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/orders.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_orders.php';
                    } else {
                        alert('Error creating order');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**orders.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['customer_name']) && isset($_POST['order_date']) && isset($_POST['total_amount']) && isset($_POST['status'])) {
    // Prepare SQL query
    $sql = "INSERT INTO orders (customer_name, order_date, total_amount, status) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssis", $_POST['customer_name'], $_POST['order_date'], $_POST['total_amount'], $_POST['status']);
    // Execute query
    $stmt->execute();
    // Check if query is successful
    if ($stmt->affected_rows === 1) {
        echo 'success';
    } else {
        echo 'Error creating order';
    }
    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>