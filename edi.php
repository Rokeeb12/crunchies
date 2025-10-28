<?php
include "connect_to_mysqli.php";
header('Content-Type: application/json');

if (isset($_POST['sod'])) {
    $user =  $_POST['sod']; 
    $cad  =  $_POST['kod']; 
  $bad  =  $_POST['sok']; 

    $new = mb_substr($cad, 0, 1);


    $sql = "SELECT * FROM cat WHERE code = '$user'";
    $sql2 = mysqli_query($con, $sql);

    if ($sql2 && mysqli_num_rows($sql2) > 0) {
     
        $update = mysqli_query($con, "
            UPDATE cat 
            SET item = '$cad', first = '$new' 
            WHERE code = '$user' AND cod = '$bad'
        ");


$sqli = "SELECT * from cat where code='$user'  AND cod ='$bad'  ";
			
		   $sqli2 = mysqli_query($con,$sqli);
			  
			   while($row = mysqli_fetch_array($sqli2))
				    
					{
					
					  
					  
					 $name = $row["item"];   
            $dox = $row["first"];   
					}
          



        if ($update) {
            echo json_encode([
                'success' => true,
					 'name' => $name,
					'nam' => $dox,
					'code'=>$user,
                'message' => 'Category updated successfully.'
			 
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Database update failed: ' . mysqli_error($con)
            ]);
        }

    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Category not found. Try again.'
        ]);
    }

} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request. Missing required fields.'
    ]);
}
?>
