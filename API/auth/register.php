<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); 

// ✅ Allow only POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(["status" => "Error", "message" => "Only POST method is allowed"]);
    exit;
}

// Include DB connection
include "../../config.php";

// Get input from POST (JSON)
$data = json_decode(file_get_contents("php://input"), true);

// Required fields
if (
    empty($data['name']) || empty($data['gender']) ||
    empty($data['password'])
) {
    echo json_encode(["status" => "Error", "message" => "Name, Gender, and Password are required"]);
    exit;
}

// Sanitize input
$name = $conn->real_escape_string($data['name']);
$gender = $conn->real_escape_string($data['gender']);
$dob = isset($data['dob']) ? $conn->real_escape_string($data['dob']) : NULL;
$phone = isset($data['phone']) ? $conn->real_escape_string($data['phone']) : NULL;
$email = isset($data['email']) ? $conn->real_escape_string($data['email']) : NULL;
$address = isset($data['address']) ? $conn->real_escape_string($data['address']) : NULL;
$status = 'Active';
$password = password_hash($data['password'], PASSWORD_BCRYPT); // Secure password hash

// Insert Query
$sql = "INSERT INTO register (name, gender, dob, phone, email, address, status, password)
        VALUES ('$name', '$gender', " . ($dob ? "'$dob'" : "NULL") . ", " .
        ($phone ? "'$phone'" : "NULL") . ", " .
        ($email ? "'$email'" : "NULL") . ", " .
        ($address ? "'$address'" : "NULL") . ", '$status', '$password')";

if ($conn->query($sql)) {
    echo json_encode(["status" => "Success", "message" => "User registered successfully"]);
} else {
    echo json_encode(["status" => "Error", "message" => "Failed to register: " . $conn->error]);
}

$conn->close();
?>
