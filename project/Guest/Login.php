<?php

include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST["btn_login"]))
{
	$email=$_POST["txt_mail"];
	$password=$_POST["txt_pswd"];
	$sel="select * from tbl_user where user_email='".$email."' and user_password='".$password."'";
	$result=$conn->query($sel);
	$sel1="select * from tbl_admin where admin_email='".$email."' and admin_password='".$password."'";
	$result1=$conn->query($sel1);
	$sel2="select * from tbl_hotel where hotel_email='".$email."' and hotel_password='".$password."'";
	$result2=$conn->query($sel2);
	$sel3="select * from tbl_travelagency where agency_email='".$email."' and agency_password='".$password."'";
	$result3=$conn->query($sel3);
	if($row=$result->fetch_assoc())
	{
		$_SESSION["uid"]=$row["user_id"];
		header("location:../User/HomePage.php");
	}
	else if($row1=$result1->fetch_assoc())
	{
		$_SESSION["aid"]=$row1["admin_id"];
		header("location:../Admin/HomePage.php");
	}
	else if($row2=$result2->fetch_assoc())
	{
		$_SESSION["hid"]=$row2["hotel_id"];
		header("location:../Hotel/Homepage.php");
	}
	else if($row3=$result3->fetch_assoc())
	{
		$_SESSION["tid"]=$row3["agency_id"];
		header("location:../Travel Agency/Homepage.php");
	}
	else
	{
		?>
        <script>
		alert("Invalid Error")
		window.location="Login.php"
		</script>
        <?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Login</title>
</head>

<body>
<!-- <form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Email</td>
      <td><label for="txt_mail"></label>
      <input type="email" required name="txt_mail" id="txt_mail" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_pswd"></label>
      <input type="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required name="txt_pswd" id="txt_pswd" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_login" id="btn_login" value="Login" /></td>
    </tr>
  </table>
</form> -->
</body>
</html>
<!DOCTYPE html>
<!-- Coding By CodingNepal - www.codingnepalweb.com -->
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Glassmorphism Login Form | CodingNepal</title>
  <!-- <link rel="stylesheet" href="../Assets/Template/Login/style.css"> -->
   <style>
    @import url("https://fonts.googleapis.com/css2?family=Open+Sans:wght@200;300;400;500;600;700&display=swap");

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Open Sans", sans-serif;
}

body {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  width: 100%;
  padding: 0 10px;
}

body::before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  /* background: url("https://www.codingnepalweb.com/demos/create-glassmorphism-login-form-html-css/hero-bg.jpg"), #000; */
  background-position: center;
  background-size: cover;
}

.wrapper {
  width: 400px;
  border-radius: 8px;
  padding: 30px;
  text-align: center;
  border: 1px solid rgba(255, 255, 255, 0.5);
  backdrop-filter: blur(9px);
  -webkit-backdrop-filter: blur(9px);
}

form {
  display: flex;
  flex-direction: column;
}

h2 {
  font-size: 2rem;
  margin-bottom: 20px;
  color: #fff;
}

.input-field {
  position: relative;
  border-bottom: 2px solid #ccc;
  margin: 15px 0;
}

.input-field label {
  position: absolute;
  top: 50%;
  left: 0;
  transform: translateY(-50%);
  color: #fff;
  font-size: 16px;
  pointer-events: none;
  transition: 0.15s ease;
}

.input-field input {
  width: 100%;
  height: 40px;
  background: transparent;
  border: none;
  outline: none;
  font-size: 16px;
  color: #fff;
}

.input-field input:focus~label,
.input-field input:valid~label {
  font-size: 0.8rem;
  top: 10px;
  transform: translateY(-120%);
}

.forget {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin: 25px 0 35px 0;
  color: #fff;
}

#remember {
  accent-color: #fff;
}

.forget label {
  display: flex;
  align-items: center;
}

.forget label p {
  margin-left: 8px;
}

.wrapper a {
  color: #efefef;
  text-decoration: none;
}

.wrapper a:hover {
  text-decoration: underline;
}

button {
  background: #fff;
  color: #000;
  font-weight: 600;
  border: none;
  padding: 12px 20px;
  cursor: pointer;
  border-radius: 3px;
  font-size: 16px;
  border: 2px solid transparent;
  transition: 0.3s ease;
}

button:hover {
  color: #fff;
  border-color: #fff;
  background: rgba(255, 255, 255, 0.15);
}

.register {
  text-align: center;
  margin-top: 30px;
  color: #fff;
}
   </style>
</head>
<body style="background:url('../Assets/Template/Login/hero-bg.jpg')">
  <div class="wrapper">
    <form action="#" method="post">
      <h2>Login</h2>
        <div class="input-field">
        <input type="text"name="txt_mail" required>
        <label>Enter your email</label>
      </div>
      <div class="input-field">
        <input type="password" name="txt_pswd"required>
        <label>Enter your password</label>
      </div>
      <div class="forget">
        <label for="remember">
          <input type="checkbox" id="remember">
          <p>Remember me</p>
        </label>
        <!-- <a href="#">Forgot password?</a> -->
      </div>
      <button type="submit" name="btn_login">Log In</button>
      <div class="register">
        <p>Don't have an account? <a href="Userregistration.php">Register</a></p>
      </div>
    </form>
  </div>
</body>
</html>