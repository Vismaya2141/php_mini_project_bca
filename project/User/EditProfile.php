<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
//session_start();

$sel="select * from tbl_user where user_id=".$_SESSION["uid"];
$result=$conn->query($sel);
$row=$result->fetch_assoc();

if(isset($_POST["btn_update"]))
{
	$name=$_POST["txt_name"];
	$contact=$_POST["txt_contact"];
	$email=$_POST["txt_mail"];
	$address=$_POST["txt_address"];
	$update="update tbl_user set user_name='".$name."',user_contact='".$contact."',user_email='".$email."',user_address='".$address."' where user_id='".$_SESSION["uid"]."'";
		if($conn->query($update))
		{
			?>
			<script>
		alert("Data Updated")
		window.location="EditProfile.php"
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
  <table width="200" border="1">
    <tr>
      <td width="72">Name</td>
      <td width="112"><label for="txt_name"></label>
      <input required type="text" name="txt_name" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" id="txt_name" value="<?php echo $row["user_name"];?>"/></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input required type="text" name="txt_contact" pattern="[7-9]{1}[0-9]{9}" 
      title="Phone number with 7-9 and remaing 9 digit with 0-9" id="txt_contact" value="<?php echo $row["user_contact"];?>"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_mail"></label>
      <input type="email" required name="txt_mail" id="txt_mail" value="<?php echo $row["user_email"];?>"/></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address"></label>
        <label for="txt_address" required></label>
      <textarea name="txt_address" id="txt_address" cols="45" rows="5"><?php echo $row["user_address"];?></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_update" id="btn_update" value="Update" required autocomplete=""/></td>
    </tr>
  </table>
</form>
</body>
</html>
<?php
include("Foot.php");
?>