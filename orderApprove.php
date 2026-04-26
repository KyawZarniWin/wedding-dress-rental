<?php
include 'connection.php';

// Function to fetch pending orders from the database
function fetchPendingOrders() {
    global $con;
    $query = "SELECT * FROM uniqueorders WHERE order_status ='pending'";
    $result = mysqli_query($con, $query);
    return $result;
}

// Function to update order status
function updateOrderStatus($orderId, $status) {
    global $con;
    $query = "UPDATE uniqueorders SET order_status = '$status' WHERE Order_Id = $orderId";
    $result = mysqli_query($con, $query);
    return $result;
}

// Function to delete cancelled order
function deleteOrder($orderId) {
    global $con;
    $query = "DELETE FROM uniqueorders WHERE Order_Id = $orderId";
    $result = mysqli_query($con, $query);
    return $result;
}

// Fetch pending orders
$pendingOrders = fetchPendingOrders();

// Check if form is submitted for order approval or cancellation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orderId = $_POST['order_id'];
    $action = $_POST['action'];
    
    // Update order status based on action
    if ($action == 'approve') {
        $status = 'Approved';
    } elseif ($action == 'cancel') {
        $status = 'Cancelled';
        // Delete the cancelled order from the database
        deleteOrder($orderId);
    }
    
    // Update order status in the database
    if (updateOrderStatus($orderId, $status)) {
        // Order status updated successfully
        echo "Order $action successfully!";
        // Redirect to prevent form resubmission
        header("Location: {$_SERVER['PHP_SELF']}");
        exit();
    } else {
        // Error updating order status
        echo "Error updating order status!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Designer Dashboard</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container">
    <h2>Designer Dashboard</h2>
    <div class="row">
        <?php if (mysqli_num_rows($pendingOrders) > 0) { ?>
            <?php while ($order = mysqli_fetch_assoc($pendingOrders)) { ?>
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Order #<?php echo $order['Order_Id']; ?></h5>
                        <p class="card-text">Customer: <?php echo $order['name']; ?></p>
                        <p class="card-text">Email: <?php echo $order['email']; ?></p>
                        <p class="card-text">Phone: <?php echo $order['phone']; ?></p>
                        <!-- Display other order details here -->
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                            <input type="hidden" name="order_id" value="<?php echo $order['Order_Id']; ?>">
                            <button type="submit" class="btn btn-success" name="action" value="approve">Approve</button>
                            <button type="submit" class="btn btn-danger" name="action" value="cancel">Cancel</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-md-12">
                <div class="alert alert-info" role="alert">
                    No pending orders.
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
