<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include 'db.php';

$sql = "
SELECT 
    c.company_id,
    c.occupation_type,
    c.employee_id,
    c.department,
    c.payment_status,
    u.user_name,
    u.mobile_no,
    u.address,
    u.district,
    u.state,
    u.pincode,
    u.created_at
FROM company c
JOIN user_details u ON c.company_id = u.company_id
ORDER BY u.created_at DESC
";

$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
