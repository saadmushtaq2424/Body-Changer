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

// Check required fields
if (empty($data['email']) || empty($data['password'])) {
    echo json_encode(["status" => "Error", "message" => "Email and Password are required"]);
    exit;
}

$email = $conn->real_escape_string($data['email']);
$password = $data['password'];

// Query user by email
$sql = "SELECT * FROM register WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Verify password
    if (password_verify($password, $user['password'])) {
        // Optional: remove password from response
        unset($user['password']);

        echo json_encode([
            "status" => "Success",
            "message" => "Login successful",
            "user" => $user
        ]);
    } else {
        echo json_encode(["status" => "Error", "message" => "Invalid email or password"]);
    }
} else {
    echo json_encode(["status" => "Error", "message" => "User not found"]);
}

$conn->close();
?>
