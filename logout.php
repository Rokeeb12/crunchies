<?php
session_start();
$_SESSION["ider"]="";
session_destroy();
header("location:login.php");
?>