<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
session_start();

$sel="select * from tbl_hotel where hotel_id=".$_SESSION["hid"];
$result=$conn->query($sel);
$row=$result->fetch_assoc();

if(isset($_POST["btn_update"]))
{
	$name=$_POST["txt_name"];
	$contact=$_POST["txt_contact"];
	$email=$_POST["txt_mail"];
	$update="update tbl_hotel set hotel_name='".$name."',hotel_contact='".$contact."',hotel_email='".$email."' where hotel_id='".$_SESSION["hid"]."'";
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
<title>Edit Profile</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table style="width: 60%; margin: 40px auto; border-collapse: collapse; font-family: Arial, sans-serif; background-color: #f9f9f9; border: 1px solid #ddd;">
    <thead style="background-color: #f2f2f2;">
      <tr>
        <th colspan="2" style="padding: 10px; text-align: center; font-size: 18px;">Update Hotel Details</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td style="padding: 10px; border: 1px solid #ddd;">Name</td>
        <td style="padding: 10px; border: 1px solid #ddd;">
          <input 
            required 
            type="text" 
            name="txt_name" 
            id="txt_name" 
            pattern="^[A-Z]+[a-zA-Z ]*$" 
            title="Name allows only alphabets, spaces, and the first letter must be capital" 
            style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" 
            value="<?php echo htmlspecialchars($row["hotel_name"]); ?>" 
          />
        </td>
      </tr>
      <tr>
        <td style="padding: 10px; border: 1px solid #ddd;">Email</td>
        <td style="padding: 10px; border: 1px solid #ddd;">
          <input 
            required 
            type="email" 
            name="txt_mail" 
            id="txt_mail" 
            style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" 
            value="<?php echo htmlspecialchars($row["hotel_email"]); ?>" 
          />
        </td>
      </tr>
      <tr>
        <td style="padding: 10px; border: 1px solid #ddd;">Contact</td>
        <td style="padding: 10px; border: 1px solid #ddd;">
          <input 
            required 
            type="text" 
            name="txt_contact" 
            id="txt_contact" 
            pattern="[7-9]{1}[0-9]{9}" 
            title="Phone number must start with 7-9 and contain 10 digits" 
            style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" 
            value="<?php echo htmlspecialchars($row["hotel_contact"]); ?>" 
          />
        </td>
      </tr>
      <tr>
        <td colspan="2" style="text-align: center; padding: 10px; border: 1px solid #ddd;">
          <input 
            type="submit" 
            name="btn_update" 
            id="btn_update" 
            value="Update" 
            style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;" 
          />
        </td>
      </tr>
    </tbody>
  </table>
</form>
</body>

</html>
<?php
include("Foot.php");
?>