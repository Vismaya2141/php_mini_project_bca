<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
if(isset($_GET["acceptid"]))
{
	$accept="update tbl_hotel set hotel_status='accepted' where hotel_id=".$_GET["acceptid"];
if($conn->query($accept))
		{
			?>
			<script>
		alert("Data Accepted")
		window.location="Newhotels.php"
		</script>
        <?php
		}
}
if(isset($_GET["rejectid"]))
{
	$reject="update tbl_hotel set hotel_status='rejected' where hotel_id=".$_GET["rejectid"];
	if($conn->query($reject))
	{
		?>
        <script>
		alert("Data Rejected")
		window.location="Newhotels.php"
		</script>
        <?php
}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>New Hotels</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
  <h1 style="text-align: center;">Request List</h1>

  <!-- Request List Table -->
  <form id="form1" name="form1" method="post" action="">
    <table border="1" cellpadding="8" style="width: 100%; border-collapse: collapse; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin-bottom: 20px;">
      <thead style="background-color: #4CAF50; color: white;">
        <tr>
          <th>S.no</th>
          <th>Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>District</th>
          <th>Place</th>
          <th>Photo</th>
          <th>Proof</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry = "SELECT * FROM tbl_hotel h INNER JOIN tbl_place p ON h.place_id = p.place_id INNER JOIN tbl_district d ON p.district_id = d.district_id WHERE hotel_status = 0";
        $result = $conn->query($selQry);
        while ($row = $result->fetch_assoc()) {
          $i++;
        ?>
          <tr style="text-align: center; background-color: #f9f9f9; border-bottom: 1px solid #ddd;">
            <td><?php echo $i; ?></td>
            <td><?php echo $row["hotel_name"]; ?></td>
            <td><?php echo $row["hotel_email"]; ?></td>
            <td><?php echo $row["hotel_contact"]; ?></td>
            <td><?php echo $row["district_name"]; ?></td>
            <td><?php echo $row["place_name"]; ?></td>
            <td><img src="../Asset/Files/User/<?php echo $row["hotel_photo"]; ?>" width="100" height="100" /></td>
            <td><img src="../Asset/Files/User/<?php echo $row["hotel_proof"]; ?>" width="100" height="100" /></td>
            <td>
              <a href="Newhotels.php?acceptid=<?php echo $row["hotel_id"]; ?>">Accept</a> | 
              <a href="Newhotels.php?rejectid=<?php echo $row["hotel_id"]; ?>">Reject</a>
            </td>
          </tr>
        <?php
        }
        ?>
      </tbody>
    </table>
  </form>

  <h2 style="text-align: center;">Accepted List</h2>

  <!-- Accepted List Table -->
  <form id="form1" name="form1" method="post" action="">
    <table border="1" cellpadding="8" style="width: 100%; border-collapse: collapse; background-color: #fff; margin-bottom: 20px;">
      <thead style="background-color: #4CAF50; color: white;">
        <tr>
          <th>S.no</th>
          <th>Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>District</th>
          <th>Place</th>
          <th>Photo</th>
          <th>Proof</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry = "SELECT * FROM tbl_hotel h INNER JOIN tbl_place p ON h.place_id = p.place_id INNER JOIN tbl_district d ON p.district_id = d.district_id WHERE hotel_status = 'accepted'";
        $result = $conn->query($selQry);
        while ($row = $result->fetch_assoc()) {
          $i++;
        ?>
          <tr style="text-align: center; background-color: #f9f9f9; border-bottom: 1px solid #ddd;">
            <td><?php echo $i; ?></td>
            <td><?php echo $row["hotel_name"]; ?></td>
            <td><?php echo $row["hotel_email"]; ?></td>
            <td><?php echo $row["hotel_contact"]; ?></td>
            <td><?php echo $row["district_name"]; ?></td>
            <td><?php echo $row["place_name"]; ?></td>
            <td><img src="../Asset/Files/User/<?php echo $row["hotel_photo"]; ?>" width="100" height="100" /></td>
            <td><img src="../Asset/Files/User/<?php echo $row["hotel_proof"]; ?>" width="100" height="100" /></td>
            <td>
              <a href="Newhotels.php?rejectid=<?php echo $row["hotel_id"]; ?>">Reject</a>
            </td>
          </tr>
        <?php
        }
        ?>
      </tbody>
    </table>
  </form>

  <h2 style="text-align: center;">Rejected List</h2>

  <!-- Rejected List Table -->
  <form id="form1" name="form1" method="post" action="">
    <table border="1" cellpadding="8" style="width: 100%; border-collapse: collapse; background-color: #fff;">
      <thead style="background-color: #4CAF50; color: white;">
        <tr>
          <th>S.no</th>
          <th>Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>District</th>
          <th>Place</th>
          <th>Photo</th>
          <th>Proof</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry = "SELECT * FROM tbl_hotel h INNER JOIN tbl_place p ON h.place_id = p.place_id INNER JOIN tbl_district d ON p.district_id = d.district_id WHERE hotel_status = 'rejected'";
        $result = $conn->query($selQry);
        while ($row = $result->fetch_assoc()) {
          $i++;
        ?>
          <tr style="text-align: center; background-color: #f9f9f9; border-bottom: 1px solid #ddd;">
            <td><?php echo $i; ?></td>
            <td><?php echo $row["hotel_name"]; ?></td>
            <td><?php echo $row["hotel_email"]; ?></td>
            <td><?php echo $row["hotel_contact"]; ?></td>
            <td><?php echo $row["district_name"]; ?></td>
            <td><?php echo $row["place_name"]; ?></td>
            <td><img src="../Asset/Files/User/<?php echo $row["hotel_photo"]; ?>" width="100" height="100" /></td>
            <td><img src="../Asset/Files/User/<?php echo $row["hotel_proof"]; ?>" width="100" height="100" /></td>
            <td>
              <a href="Newhotels.php?acceptid=<?php echo $row["hotel_id"]; ?>">Accept</a>
            </td>
          </tr>
        <?php
        }
        ?>
      </tbody>
    </table>
  </form>
</body>

</html>
<?php
include("Foot.php");
?>