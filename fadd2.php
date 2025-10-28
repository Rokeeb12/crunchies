<?php 

include "connect_to_mysqli.php";
if (isset( $_POST['hod'])){
$code= $_POST['hod'];
$cod= $_POST['kod'];
session_start();
$_SESSION['cad']=$code;

header("location:vieworder2.php");
}
?>
