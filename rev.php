<?php
header('Content-Type: application/json');
include "connect_to_mysqli.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

$response = ['success' => false];

if (isset($_POST['user'])) {
     $name = $_POST['user'];
    $first = $_POST['hod'];
 
   
    $stmt = $con->prepare("INSERT INTO review (code,comment) VALUES (?,?)");
    $stmt->bind_param("ss", $first,$name);


    if ($stmt->execute()) {
        $response = [
            'success' => true,
            'dad' => $name,
          
        ];
    } else {
        $response = [
            'success' => false,
            'message' => 'Insert failed: ' . $stmt->error
        ];
    }

    $stmt->close();
} else {
    $response = [
        'success' => false,
        'message' => 'Missing POST data'
    ];
}

echo json_encode($response);
exit;
?>