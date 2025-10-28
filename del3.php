<?php
header('Content-Type: application/json');
include "connect_to_mysqli.php";


if (isset($_POST['fad'])) {
   $code  = $_POST['fad'];
    $codd=$_POST['zad'];
 
  $delStmt = $con->prepare("
    DELETE FROM cat
    WHERE code = ? AND cod = ?
    
  
");
$delStmt->bind_param("ss", $code,$codd );



  
   
if ($delStmt->execute()) {

    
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
