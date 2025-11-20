<?php
// Database configuration
$db_host = 'awseb-e-xpxxvdz3vv-stack-awsebrdsdatabase-k0j4x66zb7bu.ct0qyo6kklfb.us-east-1.rds.amazonaws.com';    
$db_name = 'chacationdb';    // Your database name
$db_user = 'uts';         
$db_pass = '5tingbaby';            

// Create connection
try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Set charset to utf8mb4
    $conn->set_charset("utf8mb4");

} catch (Exception $e) {
    // Log the error (in a production environment, you'd want to log this more securely)
    error_log("Database connection error: " . $e->getMessage());
    
    // Return a generic error message
    die("Sorry, there was a problem connecting to the database. Please try again later.");
}
?> 