<?php
include("../Assets/Connection/Connection.php");
include("Head.php");


$sel="select * from tbl_user u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id where user_id=".$_SESSION["uid"];
$result=$conn->query($sel);
$row=$result->fetch_assoc();
?>
<!-- <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Travel Guide</title>
</head>

<body>

<form id="form1" name="form1" method="post" action="">
  <table width="202" border="1">
    <tr>
      <td colspan="2"><img src="../Asset/Files/User/<?php echo $row["user_photo"]?>" width="200" height="200" /></td>
    </tr>
    <tr>
      <td width="87">Name</td>
      <td width="99"><?php echo $row["user_name"];?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $row["user_contact"];?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $row["user_email"];?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $row["user_address"];?></td>
    </tr>
    <tr>
      <td>District</td>
      <td><?php echo $row["district_name"];?></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><?php echo $row["place_name"];?></td>
    </tr>
    <tr>
      <td colspan="2"><a href="EditProfile.php" title="Edit" target="blank">Editprofile</a>&nbsp;<a href="ChangePassword.php" title="change" target="blank">Changepassword</a></td>
    </tr>
  </table>
</form>

</body>
</html> -->
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Travel Guide</title>
<style>

    /* Form table styling */
    table {
        width: 300px;
        border-collapse: collapse;
        margin: 20px auto;
        background: rgba(255, 255, 255, 0.9);
        box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
        border-radius: 10px;
        overflow: hidden;
        font-size: 14px;
    }

    /* Table header image */
    table img {
        display: block;
        margin: 15px auto;
        border-radius: 50%;
        border: 4px solid white;
    }

    /* Table cells */
    table td {
        padding: 10px;
        border: none;
        color: #444;
    }

    table td:first-child {
        font-weight: bold;
        color: #333;
        background-color: #f9f9f9;
    }

    table td:last-child {
        text-align: center;
    }

    /* Table header styling */
    table tr:first-child td {
        text-align: center;
        padding: 15px;
        font-size: 1.4em;
        font-weight: bold;
        background-color: white;
        color: #333;
        border-bottom: 2px solid #ddd;
    }

    /* Links */
    table a {
        display: inline-block;
        text-decoration: none;
        padding: 5px 10px;
        color: black;
        background-color: white;
        border: 2px solid black;
        border-radius: 5px;
        margin: 5px;
        transition: background-color 0.3s, transform 0.2s, color 0.3s;
    }

    table a:hover {
        background-color: black;
        color: white;
        transform: scale(1.1);
    }
</style>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Add hover effect to table rows
        const rows = document.querySelectorAll("table tr");
        rows.forEach((row, index) => {
            if (index > 0) { // Skip the first row (header row)
                row.addEventListener("mouseover", () => {
                    row.style.backgroundColor = "rgba(255, 255, 255, 0.7)";
                });
                row.addEventListener("mouseout", () => {
                    row.style.backgroundColor = "transparent";
                });
            }
        });

        // Highlight links when clicked
        const links = document.querySelectorAll("table a");
        links.forEach((link) => {
            link.addEventListener("click", () => {
                link.style.backgroundColor = "#28a745";
                link.style.color = "white";
            });
        });
    });
</script>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <td colspan="2">
        <img src="../Assets/Files/User/<?php echo $row["user_photo"]?>" width="200" height="200" />
      </td>
    </tr>
    <tr>
      <td>Name</td>
      <td><?php echo $row["user_name"];?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $row["user_contact"];?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $row["user_email"];?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $row["user_address"];?></td>
    </tr>
    <tr>
      <td>District</td>
      <td><?php echo $row["district_name"];?></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><?php echo $row["place_name"];?></td>
    </tr>
    <tr>
      <td colspan="2">
        <a href="EditProfile.php" title="Edit" target="_blank">Edit Profile</a>
        <a href="ChangePassword.php" title="Change" target="_blank">Change Password</a>
      </td>
    </tr>
  </table>
</form>
</body>
</html>

