<?php
session_start();
if(!isset($_SESSION['hid'])){
    header("location: ../Guest/Login.php");
}
?>