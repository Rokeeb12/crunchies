<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require 'connect_to_mysqli.php';
 $user = trim($_POST['kod'] ?? '');
    $password = $_POST['pass'] ?? '';
    $confirmPassword = $_POST['mass'] ?? '';
    $status = trim($_POST['stat'] ?? '');

    $errors = [];

 
    if (empty($user) ||  empty($password) || empty($confirmPassword) ||  empty($status)  )     {
        echo '<script>alert("All fields are required."); window.location.href = "register.php";</script>';
        exit();
    }





    if ($password !== $confirmPassword) {
        echo '<script>alert("Passwords do not match."); window.location.href = "register.php";</script>';
        exit();
    }

    $stmt = $con->prepare("SELECT id FROM  regg WHERE name = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo '<script>alert("username is already registered."); window.location.href = "register.php";</script>';
        exit();
    }
    $stmt->close();

 
    $code = "DC" . substr(md5(uniqid(mt_rand(), true)), 0, 7);
   


    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $hashedPasswordd = password_hash( $confirmPassword, PASSWORD_DEFAULT);
  
    $stmt = $con->prepare("INSERT INTO regg (code, name, password, compassword, status ) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $code, $user, $hashedPassword, $hashedPasswordd, $status );

    if ($stmt->execute()) {
     
 
       
header("Location:admin.php");


    $_SESSION['ider']=$code;
     
        
      

       

    } else {
        echo '<script>alert("Registration failed. Try again."); window.location.href = "register.php";</script>';
        exit();
    }

    $stmt->close();
    $con->close();
} else {
    // Invalid access
    header("Location: register.php");
    exit();
}
?>
