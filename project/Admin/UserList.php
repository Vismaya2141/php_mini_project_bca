<?php
			include("../Assets/Connection/Connection.php");
      include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>TravelGuide::UserList</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
  
  <!-- User List Table -->
  <h1 style="text-align: center;">User List</h1>

  <table border="1" cellpadding="8" style="width: 100%; border-collapse: collapse; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin-bottom: 20px;">
    <thead style="background-color: #4CAF50; color: white;">
      <tr>
        <th>SNo</th>
        <th>Photo</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Address</th>
        <th>District</th>
        <th>Place</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_user u INNER JOIN tbl_place p ON u.place_id = p.place_id INNER JOIN tbl_district d ON d.district_id = p.district_id";
      $result = $conn->query($selQry);
      while ($row = $result->fetch_assoc()) {
        $i++;
      ?>
        <tr style="text-align: center; background-color: #f9f9f9; border-bottom: 1px solid #ddd;">
          <td><?php echo $i; ?></td>
          <td><img src="../Asset/Files/User/<?php echo $row["user_photo"]; ?>" width="90" height="90" style="border-radius: 50%;" /></td>
          <td><?php echo $row["user_name"]; ?></td>
          <td><?php echo $row["user_contact"]; ?></td>
          <td><?php echo $row["user_email"]; ?></td>
          <td><?php echo $row["user_address"]; ?></td>
          <td><?php echo $row["district_name"]; ?></td>
          <td><?php echo $row["place_name"]; ?></td>
        </tr>
      <?php
      }
      ?>
    </tbody>
  </table>

</body>

</html>
<?php
include("Foot.php");
?>