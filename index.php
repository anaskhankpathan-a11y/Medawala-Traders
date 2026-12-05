
<?php

header("Content-Type: application/json");

$response = [
    "success" => true,
    "project" => "Mendawala Traders",
    "message" => "PHP Backend is running successfully!",
    "version" => "1.0"
];

echo json_encode($response);

?>
