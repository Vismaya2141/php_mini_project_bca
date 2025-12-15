<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
//session_start();

$sel="select agency_password from tbl_travelagency where agency_id=".$_SESSION["tid"];
$result=$conn->query($sel);
$row=$result->fetch_assoc();
if(isset($_POST["btn_update"]))
{
	$pass=$row["agency_password"];
	$oldpass=$_POST["txt_oldpswd"];
	$newpass=$_POST["txt_newpswd"];
	$confpass=$_POST["txt_confpswd"];
	if($pass==$oldpass)
	{
		if($newpass==$confpass)
		{
			$update="update tbl_travelagency set agency_password='".$confpass."' where agency_id='".$_SESSION["tid"]."'";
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
<title>Change Password</title>

</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table style="width: 60%; margin: 40px auto; border-collapse: collapse; font-family: Arial, sans-serif; background-color: #f9f9f9; border: 1px solid #ddd;">
    <thead style="background-color: #f2f2f2;">
      <tr>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Old Password</th>
        <td style="padding: 10px; border: 1px solid #ddd;">
          <input type="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required name="txt_oldpswd" id="txt_oldpswd" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"/>
        </td>
      </tr>
      <tr>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">New Password</th>
        <td style="padding: 10px; border: 1px solid #ddd;">
          <input type="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required name="txt_newpswd" id="txt_newpswd" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"/>
        </td>
      </tr>
      <tr>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Confirm Password</th>
        <td style="padding: 10px; border: 1px solid #ddd;">
          <input type="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required name="txt_confpswd" id="txt_confpswd" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"/>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="padding: 10px; text-align: center; border: 1px solid #ddd;">
          <input type="submit" name="btn_update" id="btn_update" value="Update" style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;"/>
        </td>
      </tr>
    </thead>
  </table>
</form>
</body>
</html>
<?php
include("Foot.php");
?>