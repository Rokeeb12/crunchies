<?php


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require 'connect_to_mysqli.php';
 $user = trim($_POST['kod'] ?? '');
    $ser = trim($_POST['sod'] ?? ''); 
     $sop = trim($_POST['sox'] ?? ''); 



$newUser = mb_substr($user, 0,1);
    




 
 if (empty($user))     {
        echo '<script>alert("choose a category."); window.location.href = "category.php";</script>';
        exit();
    }



    $stmt = $con->prepare("SELECT id FROM  cat WHERE item = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo '<script>alert("category already exist."); window.location.href = "category.php";</script>';
        exit();
    }
    $stmt->close();

 
    $code = "DC" . substr(md5(uniqid(mt_rand(), true)), 0, 7);
   
$top=0;
$cab=1;
 
  
    $stmt = $con->prepare("INSERT INTO cat (code, item,first,tot,cod ) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $code, $user, $newUser, $top,$sop );

    if ($stmt->execute()) {
     
 
       
 echo '<script>alert("category added successfully."); window.location.href = "category.php";</script>';
        exit();


   

     
        
      

       

    } else {
        echo '<script>alert("Not added. Try again."); window.location.href = "category.php";</script>';
        exit();
    }

    $stmt->close();
    $con->close();
} else {
  
    header("Location: menu.php");
    exit();
}
?>
