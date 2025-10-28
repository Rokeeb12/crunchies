<?php
header('Content-Type: application/json');
include "connect_to_mysqli.php";


if (isset($_POST['fad'])) {
   $code  = $_POST['fad'];
    $codd=$_POST['zad'];
     $catt=$_POST['dad'];
  
$delStmt = $con->prepare("
    DELETE FROM kod
    WHERE code = ? 
    
  
");
$delStmt->bind_param("s", $code );



  
   
if ($delStmt->execute()) {

    

$stmt = $con->prepare("SELECT SUM(num) AS total_quantity FROM kod WHERE cat = ?");
$stmt->bind_param("s", $catt);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$tom = $row['total_quantity'] ?? 0; 
$stmt->close();


$stmt2 = $con->prepare("UPDATE cat SET tot = ? WHERE item = ?  ");
$stmt2->bind_param("is", $tom, $catt);
$stmt2->execute();
$stmt2->close();







$fox='deleted successfully';


    $response = [
        'success'        => true,
        'message'    => $fox
      
    ];
}

    $delStmt->close();
}

echo json_encode($response);
exit;
