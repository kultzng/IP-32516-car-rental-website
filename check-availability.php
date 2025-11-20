<?php
require_once 'db_connection.php';

header('Content-Type: application/json');

try {
    if (!isset($_GET['VIN'])) {
        throw new Exception('VIN is required');
    }

    $VIN = $_GET['VIN'];
    
    // Get the current availability from the database
    $sql = "SELECT availability FROM vehicles WHERE VIN = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $VIN);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Vehicle not found");
    }
    
    $vehicle = $result->fetch_assoc();
    
    echo json_encode([
        'success' => true,
        'availability' => (int)$vehicle['availability']
    ]);

} catch (Exception $e) {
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