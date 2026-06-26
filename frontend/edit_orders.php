**edit_orders.php**

<?php
session_start();

// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get order ID from URL
$id = $_GET['id'];

// Fetch order details via AJAX
$js = "
    $(document).ready(function() {
        $.get('../backend/orders.php?id=" . $id . "')
            .done(function(data) {
                $('#order_id').val(data.id);
                $('#customer_name').val(data.customer_name);
                $('#order_date').val(data.order_date);
                $('#total').val(data.total);
                $('#status').val(data.status);
            })
            .fail(function() {
                console.error('Failed to fetch order details');
            });
    });
";

// Include JavaScript code
echo "<script>$js</script>";

?>

<!-- Edit Order Form -->
<div class="max-w-md mx-auto p-8 bg-gray-200 rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-orange-500 mb-4">Edit Order</h2>
    <form id="edit-order-form" method="post" action="../backend/orders.php">
        <input type="hidden" id="order_id" name="order_id" value="<?php echo $id; ?>">
        <div class="mb-4">
            <label for="customer_name" class="block text-gray-700 text-sm font-bold mb-2">Customer Name:</label>
            <input type="text" id="customer_name" name="customer_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>
        <div class="mb-4">
            <label for="order_date" class="block text-gray-700 text-sm font-bold mb-2">Order Date:</label>
            <input type="date" id="order_date" name="order_date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>
        <div class="mb-4">
            <label for="total" class="block text-gray-700 text-sm font-bold mb-2">Total:</label>
            <input type="number" id="total" name="total" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>
        <div class="mb-4">
            <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status:</label>
            <select id="status" name="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                <option value="">Select Status</option>
                <option value="pending">Pending</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
            </select>
        </div>
        <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">Update Order</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#edit-order-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'PUT',
                url: '../backend/orders.php',
                data: $(this).serialize(),
                success: function(data) {
                    if (data.success) {
                        window.location.href = 'list_orders.php';
                    } else {
                        console.error('Failed to update order');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error updating order:', error);
                }
            });
        });
    });
</script>


**orders.php (backend)**

<?php
// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get order ID from URL
$id = $_GET['id'];

// Fetch order details from database
$order = get_order($id);

// Update order details
if (isset($_POST['order_id']) && isset($_POST['customer_name']) && isset($_POST['order_date']) && isset($_POST['total']) && isset($_POST['status'])) {
    $order_id = $_POST['order_id'];
    $customer_name = $_POST['customer_name'];
    $order_date = $_POST['order_date'];
    $total = $_POST['total'];
    $status = $_POST['status'];

    // Update order in database
    update_order($order_id, $customer_name, $order_date, $total, $status);

    // Return success message
    echo json_encode(array('success' => true));
} else {
    // Return order details
    echo json_encode(array(
        'id' => $order['id'],
        'customer_name' => $order['customer_name'],
        'order_date' => $order['order_date'],
        'total' => $order['total'],
        'status' => $order['status']
    ));
}

// Helper functions
function get_order($id) {
    // Fetch order from database
    // ...
}

function update_order($id, $customer_name, $order_date, $total, $status) {
    // Update order in database
    // ...
}
?>