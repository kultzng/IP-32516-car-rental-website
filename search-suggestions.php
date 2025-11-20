<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("awseb-e-xpxxvdz3vv-stack-awsebrdsdatabase-k0j4x66zb7bu.ct0qyo6kklfb.us-east-1.rds.amazonaws.com", "uts", "5tingbaby", "chacationdb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$q = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

$suggestions = [
    'brands' => [],
    'types' => [],
    'models' => [],
    'descriptions' => []
];

if ($q !== '') {
    $like = '%' . $q . '%';

    // Brands
    $res = $conn->query("SELECT DISTINCT brands FROM vehicles WHERE brands LIKE '$like' LIMIT 5");
    while ($row = $res->fetch_assoc()) {
        $suggestions['brands'][] = $row['brands'];
    }

    // Types
    $res = $conn->query("SELECT DISTINCT types FROM vehicles WHERE types LIKE '$like' LIMIT 5");
    while ($row = $res->fetch_assoc()) {
        $suggestions['types'][] = $row['types'];
    }

    // Models
    $res = $conn->query("SELECT DISTINCT model FROM vehicles WHERE model LIKE '$like' LIMIT 5");
    while ($row = $res->fetch_assoc()) {
        $suggestions['models'][] = $row['model'];
    }

    // Descriptions
    $res = $conn->query("SELECT DISTINCT description FROM vehicles WHERE description LIKE '$like' LIMIT 5");
    while ($row = $res->fetch_assoc()) {
        $suggestions['descriptions'][] = $row['description'];
    }
}

header('Content-Type: application/json');
echo json_encode($suggestions);

$conn->close();
