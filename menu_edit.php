<?php
header('Content-Type: application/json');
include "connect_to_mysqli.php";

if (isset($_POST['sod'])) {
    $code = $_POST['sod'];
    $cad = 'Available';
    $cad2 = 'Unavailable';

    $sql = "SELECT * FROM kod WHERE code = '$code'";
    $sql2 = mysqli_query($con, $sql);

    if (!$sql2) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database query failed: ' . mysqli_error($con)
        ]);
        exit;
    }

    if (mysqli_num_rows($sql2) === 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'No record found for the given code.'
        ]);
        exit;
    }

    $row = mysqli_fetch_assoc($sql2);
    $status = $row['stat'];

    if ($status == $cad2) {
        $update = mysqli_query($con, "UPDATE kod SET stat = '$cad' WHERE code = '$code'");
        if ($update) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Status changed to Available.',
                'new_status' => $status
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to update status: ' . mysqli_error($con)
            ]);
        }
    } elseif ($status == $cad) {
        $update = mysqli_query($con, "UPDATE kod SET stat = '$cad2' WHERE code = '$code'");
        if ($update) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Status changed to Unavailable.',
                'new_status' => $status
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to update status: ' . mysqli_error($con)
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Unknown status value.'
        ]);
    }

} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing parameter: sod'
]);
}
?>