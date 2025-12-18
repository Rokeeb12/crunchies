<?php
include "connect_to_mysqli.php";

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_id      = $_POST['code'] ?? "";
    $name         = $_POST['dod'] ?? "";

    $new_pass     = $_POST['new_password'] ?? "";
    $confirm_pass = $_POST['confirm_password'] ?? "";


    if ($new_pass !== $confirm_pass) {

      echo '<script>alert("password does not match."); window.location.href = "change.php";</script>';
        exit();
    } else {

    
        $sql = "SELECT code FROM regg WHERE code = '$user_id'";
        $result = mysqli_query($con, $sql);

        if (mysqli_num_rows($result) == 0) {

           echo '<script>alert("user not found."); window.location.href = "change.php";</script>';
        exit();

        } else {

            $row = mysqli_fetch_assoc($result);
            $nam = $row['code'];

            
            if ($nam!==$user_id ) {

                   echo '<script>alert("user not found"); window.location.href = "change.php";</script>';
        exit();

            } else {

        
                $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);

          
                $update_sql = "UPDATE regg SET password = '$new_hash' WHERE code = '$user_id'";
                $update_result = mysqli_query($con, $update_sql);

                if ($update_result) {
                       echo '<script>alert("Account updated sucessfully."); window.location.href = "login.php";</script>';
        exit();
                } else {
                        echo '<script>alert("failed to updated password."); window.location.href = "change.php";</script>';
        exit();
                }
            }
    }
}
}
?>