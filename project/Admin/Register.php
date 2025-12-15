<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
if(isset($_POST["btn_register"]))
{
	$name=$_POST["txt_name"];
	$email=$_POST["txt_email"];
	$password=$_POST["txt_pswd"];
	$repassword=$_POST["txt_repswd"];
	if($password!=$repassword)
	{
		 ?>
        <script>
		alert("Invalid Password")
		window.location="Register.php"
		</script>
        <?php
}
	$insQry = "INSERT INTO tbl_admin(admin_name,admin_email,admin_password,admin_repassword) VALUES('".$name."','".$email."','".$password."','".$repassword."')";
	if($conn->query($insQry))
	{
		?>
	
        <script>
		alert("Data Inserted")
		window.location="Register.php"
		</script>
        <?php
}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Register</title>
</head>

<body>

<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td width="88">Name</td>
      <td width="96"><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="email" required name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_pswd"></label>
      <input type="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required name="txt_pswd" id="txt_pswd" /></td>
    </tr>
    <tr>
      <td>Re-Type Password</td>
      <td><label for="txt_repswd"></label>
      <input type="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required name="txt_repswd" id="txt_repswd" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_register" id="btn_register" value="Register" /></td>
    </tr>
  </table>
</form>
</body>
</html>
<?php
include("Foot.php");
?>