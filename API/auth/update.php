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

// Validate required fields
if (
    empty($data['user_id']) ||
    empty($data['name']) ||
    empty($data['gender']) ||
    empty($data['email'])
) {
    echo json_encode(["status" => "Error", "message" => "User ID, Name, Gender, and Email are required"]);
    exit;
}

// Sanitize inputs
$user_id = $conn->real_escape_string($data['user_id']);
$name = $conn->real_escape_string($data['name']);
$gender = $conn->real_escape_string($data['gender']);
$email = $conn->real_escape_string($data['email']);

// Update query
$sql = "UPDATE register SET name = '$name', gender = '$gender', email = '$email' WHERE id = '$user_id'";

if ($conn->query($sql)) {
    if ($conn->affected_rows > 0) {
        echo json_encode(["status" => "Success", "message" => "User updated successfully"]);
    } else {
        echo json_encode(["status" => "Warning", "message" => "No changes made or user not found"]);
    }
} else {
    echo json_encode(["status" => "Error", "message" => "Failed to update user: " . $conn->error]);
}

$conn->close();
?>
