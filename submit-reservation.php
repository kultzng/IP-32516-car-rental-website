<?php
require_once 'db_connection.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

try {
    // Log the raw input
    error_log("Raw input: " . file_get_contents('php://input'));
    
    // Get form data
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Log the decoded data
    error_log("Decoded data: " . print_r($data, true));
    
    // Validate required fields
    $requiredFields = ['userName', 'phoneNumber', 'email', 'driversLicense', 'startDate', 'endDate', 'totalPrice', 'quantity', 'VIN'];
    foreach ($requiredFields as $field) {
        if (empty($data[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    $VIN = $data['VIN'];
    error_log("VIN from request: " . $VIN);

    // Generate a unique confirmation token
    $confirmationToken = bin2hex(random_bytes(32));

    // Log the SQL query
    error_log("Preparing to insert order with token: " . $confirmationToken);

    // Prepare and execute the SQL query
    $sql = "INSERT INTO orders (userName, phoneNumber, email, driversLicense, VIN, startDate, endDate, totalPrice, quantity, confirmationToken) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sssssssdis", 
        $data['userName'],
        $data['phoneNumber'],
        $data['email'],
        $data['driversLicense'],
        $VIN,
        $data['startDate'],
        $data['endDate'],
        $data['totalPrice'],
        $data['quantity'],
        $confirmationToken
    );

    if ($stmt->execute()) {
        $orderID = $conn->insert_id;
        error_log("Order inserted successfully with ID: " . $orderID);
        
        // Create confirmation link
        $confirmationLink = "confirm-order.php?token=" . $confirmationToken;

        // Return success response with order details and confirmation link
        echo json_encode([
            'success' => true,
            'message' => 'Order created successfully. Please click the confirmation link below to complete your reservation.',
            'orderID' => $orderID,
            'confirmationLink' => $confirmationLink
        ]);
    } else {
        throw new Exception("Error executing query: " . $stmt->error);
    }

} catch (Exception $e) {
    error_log("Error in submit-reservation.php: " . $e->getMessage());
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

if (isset($stmt)) {
    $stmt->close();
}
$conn->close();
?>
