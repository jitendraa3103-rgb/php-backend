<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Read JSON
$rawData = file_get_contents("php://input");
$data = json_decode($rawData, true);

// ❗ SAFETY CHECK
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Invalid request method"]);
    exit;
}

if (!$data) {
    echo json_encode(["error" => "No JSON data received"]);
    exit;
}

/* ---------- TABLE 1 ---------- */
$occupation_type = $data['occupation_type'] ?? '';
$employee_id     = $data['employee_id'] ?? '';
$department      = $data['department'] ?? '';
$payment_status  = $data['payment_status'] ?? '';

$sql1 = "INSERT INTO company 
(occupation_type, employee_id, department, payment_status)
VALUES (?, ?, ?, ?)";

$stmt1 = $conn->prepare($sql1);
$stmt1->bind_param("ssss",
    $occupation_type,
    $employee_id,
    $department,
    $payment_status
);
$stmt1->execute();

$company_id = $conn->insert_id;

/* ---------- TABLE 2 ---------- */
$user_name = $data['user_name'] ?? '';
$mobile_no = $data['mobile_no'] ?? '';
$address   = $data['address'] ?? '';
$district  = $data['district'] ?? '';
$state     = $data['state'] ?? '';
$pincode   = $data['pincode'] ?? '';

$sql2 = "INSERT INTO user_details
(company_id, user_name, mobile_no, address, district, state, pincode)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param(
    "issssss",
    $company_id,
    $user_name,
    $mobile_no,
    $address,
    $district,
    $state,
    $pincode
);

$stmt2->execute();

echo json_encode(["success" => true]);
