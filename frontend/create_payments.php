**create_payments.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'nav.php';

// Include form script
include 'form_script.php';

?>

<div class="container mx-auto p-4 pt-6">
    <div class="bg-gray-200 p-4 rounded-lg shadow-md">
        <h2 class="text-lg font-bold text-orange-500 mb-4">Create Payment</h2>
        <form id="payment-form">
            <div class="mb-4">
                <label for="payment_date" class="block text-gray-700 text-sm font-bold mb-2">Payment Date:</label>
                <input type="date" id="payment_date" name="payment_date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="amount" class="block text-gray-700 text-sm font-bold mb-2">Amount:</label>
                <input type="number" id="amount" name="amount" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="payment_method" class="block text-gray-700 text-sm font-bold mb-2">Payment Method:</label>
                <select id="payment_method" name="payment_method" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="">Select Payment Method</option>
                    <option value="Credit Card">Credit Card</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Cash">Cash</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
                <textarea id="description" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Create Payment</button>
        </form>
    </div>
</div>

<?php
// Include footer
include 'footer.php';
?>

<script>
    $(document).ready(function() {
        $('#payment-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/payments.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_payments.php';
                    } else {
                        alert('Error creating payment');
                    }
                }
            });
        });
    });
</script>


**form_script.php**

<?php
// Include form script
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation-unobtrusive@3.2.12/dist/jquery.validate.unobtrusive.min.js"></script>


**header.php**

<?php
// Include header
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Payment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <header class="bg-gray-200 p-4">
        <nav class="container mx-auto flex justify-between">
            <a href="#" class="text-lg font-bold text-orange-500">Payment System</a>
            <ul class="flex items-center space-x-4">
                <li><a href="#" class="text-gray-700 hover:text-orange-500">Home</a></li>
                <li><a href="#" class="text-gray-700 hover:text-orange-500">Payments</a></li>
                <li><a href="#" class="text-gray-700 hover:text-orange-500">Users</a></li>
                <li><a href="#" class="text-gray-700 hover:text-orange-500">Settings</a></li>
                <li><a href="#" class="text-gray-700 hover:text-orange-500">Logout</a></li>
            </ul>
        </nav>
    </header>


**footer.php**

<?php
// Include footer
?>
<footer class="bg-gray-200 p-4 text-center">
    <p>&copy; 2023 Payment System</p>
</footer>


**backend/payments.php**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['payment_date']) && isset($_POST['amount']) && isset($_POST['payment_method']) && isset($_POST['description'])) {
    // Insert payment data into database
    $payment_date = $_POST['payment_date'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $description = $_POST['description'];

    $query = "INSERT INTO payments (payment_date, amount, payment_method, description) VALUES ('$payment_date', '$amount', '$payment_method', '$description')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo 'success';
    } else {
        echo 'Error creating payment';
    }
}
?>