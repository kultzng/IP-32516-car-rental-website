<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("awseb-e-xpxxvdz3vv-stack-awsebrdsdatabase-k0j4x66zb7bu.ct0qyo6kklfb.us-east-1.rds.amazonaws.com", "uts", "5tingbaby", "chacationdb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$type = isset($_GET['types']) ? $conn->real_escape_string($_GET['types']) : null;
$brand = isset($_GET['brands']) ? $conn->real_escape_string($_GET['brands']) : null;
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : null;

$sql = "SELECT * FROM vehicles WHERE 1";

if ($type) {
    $sql .= " AND types = '$type'";
}

if ($brand) {
    $sql .= " AND brands = '$brand'";
}

if ($search) {
    $searchLike = '%' . $search . '%';
    $sql .= " AND (types LIKE '$searchLike' OR brands LIKE '$searchLike' OR model LIKE '$searchLike' OR description LIKE '$searchLike')";
}

$result = $conn->query($sql);

$vehicles = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $vehicles[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($vehicles);

$conn->close();


