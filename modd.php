
<?php

include "connect_to_mysqli.php";

if(isset($_POST['name'])){
$first=$_POST['name'];
$user=$_POST['quan'];
$gog=$_POST['amount'];
$dog=$_POST['amon'];
$doz=$_POST['cat'];
$dop=$_POST['cod'];
$file1Name= basename($_FILES["file1"]["name"]);  

 
 
 
$targetDir = "lists/";
$fileName = basename($_FILES["file1"]["name"]);
$targetFilePath = $targetDir . $fileName;
$fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

if (!empty($_FILES["file1"]["name"])) {
    $allowTypes = ['jpg', 'png', 'jpeg', 'gif', 'pdf'];
    if (in_array(strtolower($fileType), $allowTypes)) {
        if (move_uploaded_file($_FILES["file1"]["tmp_name"], $targetFilePath)) {
            echo "File uploaded successfully!";
        } else {
            echo "Failed to move uploaded file.";
        }
    } else {
        echo "Invalid file type.";
}
}







$dok = "item";
$code = "DC".$randomString = substr(md5(microtime()), 0, 7);	
$cab=1;
$dear=date("Y-m-d"); 
$status='admin';






			
	if($dop!=""){		


$stmt = $con->prepare("INSERT INTO kod (name,age,code,status,filename,price,date,pack,cat,cod,num) VALUES (?, ?, ?, ?, ?,?,?,?,?,?,?)");
$stmt->bind_param("ssssssssssi",  $first,$user,$code, $status, $file1Name,$gog, $dear,$dog,$doz,$dop,$cab);
$stmt->execute();		
$stmt->close();






$stmt = $con->prepare("SELECT SUM(num) AS total_quantity FROM kod WHERE cat = ?");
$stmt->bind_param("s", $doz);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$tom = $row['total_quantity'] ?? 0; 
$stmt->close();


$stmt2 = $con->prepare("UPDATE cat SET tot = ? WHERE item = ?  ");
$stmt2->bind_param("is", $tom, $doz);
$stmt2->execute();
$stmt2->close();




	 header("Location: menu.php");
exit;



			
		   			  
					 
					}	  
			
				}


	
			
					   



			
		   			  
					 
		  
				
					 

			
		   			  
					 
			
        
		  	  ?>