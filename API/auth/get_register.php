<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// ✅ Allow only GET method
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(["status" => "Error", "message" => "Only GET method is allowed"]);
    exit;
}

// Include DB connection
include "../../config.php";

// Fetch data from register table
$sql = "SELECT * FROM register";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode([
        "status" => "Success",
        "message" => "Data fetched successfully",
        "data" => $data
    ]);
} else {
    echo json_encode([
        "status" => "Success",
        "message" => "No records found",
        "data" => []
    ]);
}

$conn->close();
?>
