<?php
include "connect_to_mysqli.php";
header('Content-Type: application/json');

if (isset($_POST['sod'])) {

    $user = trim($_POST['sod']);
    
    
    $cadd = 'Delivered';

    
    $check = $con->prepare("SELECT code FROM ord WHERE code = ?");
    $check->bind_param("s", $user);
    $check->execute();
    $result = $check->get_result();

    if ($result && $result->num_rows > 0) {

        $update = $con->prepare("UPDATE ord SET order_status = ? WHERE code = ?");
        $update->bind_param("ss", $cadd, $user);

        if ($update->execute()) {
            echo json_encode([
                'success' => true,
                   'pay'=> $cadd,
                'message' => 'Payment marked as paid successfully.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
             
                'message' => 'Database update failed: ' . $con->error
            ]);
        }

        $update->close();
    } else {
        echo json_encode([
            'success' => false,

            'message' => 'Order not found.'

        ]);
    }

    $check->close();
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request. Missing required fields.'
    ]);
}

$con->close();
?>
