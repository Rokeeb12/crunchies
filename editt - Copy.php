<?php
include "connect_to_mysqli.php";

if (isset($_POST['code'])) {
    $code = $_POST['code'];
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $amount = $_POST['amount'];
    $pack = $_POST['pack'];
    $catt = $_POST['cat'];

    $file1Name = basename($_FILES["file1"]["name"]);

    $sql = "SELECT * FROM kod WHERE code = '".$code."'";
    $sql2 = mysqli_query($con, $sql);

    while ($row = mysqli_fetch_array($sql2)) {
        $d_pass = $row['code'];
        $image = $row['filename'];
  $cats = $row['cat'];
        if ($code != $d_pass) {
            echo '<script>alert("Item not found."); window.location.href = "menu.php";</script>';
        }

        if ($d_pass != "") {
        
            if (empty($file1Name)) {
                $file1Name = $image;
            }
  if (empty($catt)) {
                $catt = $cats;
            }
            $insert = mysqli_query($con, "UPDATE kod 
                SET name = '$name', 
                    age = '$quantity', 
                    price = '$amount', 
                    filename = '$file1Name', 
                    pack = '$pack', 
                    cat = '$catt' 
                WHERE code = '$code'") or die('Could not connect: ' . mysqli_error($con));

            echo '<script>alert("Menu edited successfully."); window.location.href = "menu.php";</script>';
    }
}
}
?>