<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
//session_start();

$sel="select * from tbl_travelagency a inner join tbl_place p on a.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id where agency_id=".$_SESSION["tid"];
$result=$conn->query($sel);
$row=$result->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Profile</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table style="width: 60%; margin: 40px auto; border-collapse: collapse; font-family: Arial, sans-serif; background-color: #f9f9f9; border: 1px solid #ddd;">
    <thead>
      <tr>
        <th colspan="2" style="text-align: center; padding: 20px; background-color: #f2f2f2;">
          <img 
            src="../Asset/Files/User/<?php echo htmlspecialchars($row["agency_logo"]); ?>" 
            alt="Agency Logo" 
            style="width: 200px; height: 200px; object-fit: cover; border-radius: 10px; border: 1px solid #ccc;" 
          />
        </th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">Name</td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row["agency_name"]); ?></td>
      </tr>
      <tr>
        <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">Email</td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row["agency_email"]); ?></td>
      </tr>
      <tr>
        <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">Contact</td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row["agency_contact"]); ?></td>
      </tr>
      <tr>
        <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">District</td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row["district_name"]); ?></td>
      </tr>
      <tr>
        <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">Place</td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row["place_name"]); ?></td>
      </tr>
      <tr>
        <td colspan="2" style="text-align: center; padding: 20px; border: 1px solid #ddd;">
          <a 
            href="EditProfile.php" 
            style="padding: 10px 20px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px; margin-right: 10px;">
            Edit Profile
          </a>
          <a 
            href="ChangePassword.php" 
            style="padding: 10px 20px; background-color: #2196F3; color: white; text-decoration: none; border-radius: 4px;">
            Change Password
          </a>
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