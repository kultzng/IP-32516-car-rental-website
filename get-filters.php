<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("awseb-e-xpxxvdz3vv-stack-awsebrdsdatabase-k0j4x66zb7bu.ct0qyo6kklfb.us-east-1.rds.amazonaws.com", "uts", "5tingbaby", "chacationdb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Use DISTINCT to get unique values
$typesResult = $conn->query("SELECT DISTINCT types FROM vehicles");
$brandsResult = $conn->query("SELECT DISTINCT brands FROM vehicles");

$types = [];
$brands = [];

if ($typesResult->num_rows > 0) {
    while($row = $typesResult->fetch_assoc()) {
        $types[] = $row['types'];
    }
}

if ($brandsResult->num_rows > 0) {
    while($row = $brandsResult->fetch_assoc()) {
        $brands[] = $row['brands'];
    }
}

header('Content-Type: application/json');
echo json_encode([
    'types' => $types,
    'brands' => $brands
]);

$conn->close();
?>
