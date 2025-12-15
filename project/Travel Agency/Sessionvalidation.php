<?php
session_start();
if(!isset($_SESSION['tid'])){
    header("location: ../Guest/Login.php");
}
?>