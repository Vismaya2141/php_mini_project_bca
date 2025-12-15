<?php
include("../Assets/Connection/Connection.php");
//session_start();
include("Head.php");
$sel="select user_password from tbl_user where user_id=".$_SESSION["uid"];
$result=$conn->query($sel);
$row=$result->fetch_assoc();
if(isset($_POST["btn_update"]))
{
	$pass=$row["user_password"];
	$oldpass=$_POST["txt_oldpass"];
	$newpass=$_POST["txt_newpass"];
	$confpass=$_POST["txt_conpass"];
	if($pass==$oldpass)
	{
		if($newpass==$confpass)
		{
			$update="update tbl_user set user_password='".$confpass."' where user_id='".$_SESSION["uid"]."'";
			if($conn->query($update))
			{
			?>
        	<script>
			alert("Password Changed")
			window.location="ChangePassword.php"
			</script>
        	<?php
			}
		}
		else
		{
			?>
            <script>
			alert("Password is not Same")
			window.location="ChangePassword.php"
		</script>
        <?php
		}
	}
else
{
	 ?>
        <script>
		alert("Invalid Password")
		window.location="ChangePassword.php"
		</script>
        <?php
}	
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Travel Guide</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="258" border="1">
    <tr>
      <td width="78">Old Password</td>
      <td width="168"><label for="txt_oldpass"></label>
      <input required type="password" name="txt_oldpass" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required id="txt_oldpass" /></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><label for="txt_newpass"></label>
      <input required type="password" name="txt_newpass" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required id="txt_newpass" /></td>
    </tr>
    <tr>
      <td>Confirm Password</td>
      <td><label for="txt_conpass"></label>
      <input required type="password" name="txt_conpass" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required id="txt_conpass" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_update" id="btn_update" value="Update" required autocomplete="" /></td>
    </tr>
  </table>
</form>
</body>
</html>
<?php
include("Foot.php");
?>