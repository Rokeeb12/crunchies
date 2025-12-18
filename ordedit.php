<?php
include "connect_to_mysqli.php";
header('Content-Type: application/json');

if (isset($_POST['sod'])) {
    $user = trim($_POST['sod']);
    $cad = 'Paid';

    $check = $con->prepare("SELECT code FROM ord WHERE code = ?");
    $check->bind_param("s", $user);
    $check->execute();
    $result = $check->get_result();

    if ($result && $result->num_rows > 0) {

        $update1 = $con->prepare("UPDATE ord SET payment_status = ? WHERE code = ?");
        $update1->bind_param("ss", $cad, $user);
        $ordUpdated = $update1->execute();
        $update1->close();

        $update2 = $con->prepare("UPDATE enter SET stat2 = ? WHERE code = ?");
        $update2->bind_param("ss", $cad, $user);
        $enterUpdated = $update2->execute();
        $update2->close();


        $update3 = $con->prepare("UPDATE pak SET stat2 = ? WHERE cod = ?");
        $update3->bind_param("ss", $cad, $user);
        $pakUpdated = $update3->execute();
        $update3->close();

        if ($ordUpdated || $enterUpdated || $pakUpdated) {
            echo json_encode([
                'success' => true,
                'pay' => $cad,
                'message' => 'Payment marked as paid successfully.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update payment status in one or more tables.'
            ]);
        }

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
