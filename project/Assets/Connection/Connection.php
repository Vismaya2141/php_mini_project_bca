<?php
$server="localhost";
$username="root";
$password="";
$db="db_Travelagency";
$conn=mysqli_connect($server,$username,$password,$db);
if(!$conn)
{
	echo "Error";
}
?>