<?php
require_once 'db_connection.php';

try {
    // Get the confirmation token from URL
    $token = isset($_GET['token']) ? $_GET['token'] : null;
    if (!$token) {
        throw new Exception("Invalid confirmation link");
    }

    // Find the order with this token
    $sql = "SELECT o.*, v.availability as current_availability 
            FROM orders o 
            JOIN vehicles v ON o.VIN = v.VIN 
            WHERE o.confirmationToken = ? AND o.orderStatus = 'pending' LIMIT 1";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        throw new Exception("Error preparing select statement: " . $conn->error);
    }

    $stmt->bind_param("s", $token);
    if (!$stmt->execute()) {
        throw new Exception("Error executing select statement: " . $stmt->error);
    }

    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        throw new Exception("Invalid or expired confirmation link");
    }

    $order = $result->fetch_assoc();
    $stmt->close();

    // Check if vehicle has enough availability
    if ($order['current_availability'] <= 0) {
        throw new Exception("Sorry, this vehicle is no longer available.");
    }

    // Update order status to confirmed
    $updateSql = "UPDATE orders SET orderStatus = 'confirmed' WHERE orderID = ?";
    $updateStmt = $conn->prepare($updateSql);
    if ($updateStmt === false) {
        throw new Exception("Error preparing update statement: " . $conn->error);
    }

    $updateStmt->bind_param("i", $order['orderID']);
    if (!$updateStmt->execute()) {
        throw new Exception("Error updating order status: " . $updateStmt->error);
    }
    $updateStmt->close();

    // Update vehicle availability by decreasing it by 1
    $updateVehicleSql = "UPDATE vehicles SET availability = availability - ? WHERE VIN = ? AND availability > 0";
    $updateVehicleStmt = $conn->prepare($updateVehicleSql);
    if ($updateVehicleStmt === false) {
        throw new Exception("Error preparing vehicle update statement: " . $conn->error);
    }

    $quantity = $order['quantity']; // Get the quantity from the order
    $updateVehicleStmt->bind_param("is", $quantity, $order['VIN']);
    if (!$updateVehicleStmt->execute()) {
        throw new Exception("Error updating vehicle availability: " . $updateVehicleStmt->error);
    }

    // Check if any rows were affected
    if ($updateVehicleStmt->affected_rows === 0) {
        throw new Exception("Could not update vehicle availability. The vehicle might not be available.");
    }
    
    $updateVehicleStmt->close();

    // Show success message
    $message = "Success! Your order has been confirmed.";
    $status = "success";

} catch (Exception $e) {
    error_log("Error in confirm-order.php: " . $e->getMessage());
    $message = $e->getMessage();
    $status = "error";
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #0C2140 0%, #1a3b5c 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 20px;
        }

        .confirmation-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 25px 50px rgba(12, 33, 64, 0.25);
            border: 1px solid rgba(242, 206, 92, 0.2);
        }

        .icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .success {
            color: #10B981;
        }

        .error {
            color: #EF4444;
        }

        h1 {
            color: #0C2140;
            margin-bottom: 20px;
        }

        p {
            color: #64748B;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #F2CE5C, #e6bc4a);
            color: #0C2140;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(242, 206, 92, 0.4);
        }
    </style>
</head>
<body>
    <div class="confirmation-container">
        <div class="icon <?php echo $status ?>">
            <?php echo $status === 'success' ? '✓' : '✕' ?>
        </div>
        <h1><?php echo $status === 'success' ? 'Order Confirmed!' : 'Error' ?></h1>
        <p><?php echo htmlspecialchars($message) ?></p>
        <a href="index.php" class="btn">Return to Home</a>
    </div>
</body>
</html> 