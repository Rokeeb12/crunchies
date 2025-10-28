<?php 
session_start();
include "connect_to_mysqli.php";
if (isset( $_POST['zod'])){
$code= $_POST['zod'];
$_SESSION['sop']=$code;
header("location:menu.php");
  exit();
}
?>
