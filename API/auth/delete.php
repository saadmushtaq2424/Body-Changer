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

// Check if user_id is provided
if (empty($data['user_id'])) {
    echo json_encode(["status" => "Error", "message" => "User ID is required"]);
    exit;
}

// Sanitize user_id
$user_id = $conn->real_escape_string($data['user_id']);

// Delete query
$sql = "DELETE FROM register WHERE id = '$user_id'";

if ($conn->query($sql)) {
    if ($conn->affected_rows > 0) {
        echo json_encode(["status" => "Success", "message" => "User deleted successfully"]);
    } else {
        echo json_encode(["status" => "Error", "message" => "User not found or already deleted"]);
    }
} else {
    echo json_encode(["status" => "Error", "message" => "Failed to delete user: " . $conn->error]);
}

$conn->close();
?>
