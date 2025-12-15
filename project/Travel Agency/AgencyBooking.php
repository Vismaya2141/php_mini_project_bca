<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
// session_start();

if(isset($_GET["id"]))
{
  $update = "update tbl_vehiclebooking set vehiclebook_status='".$_GET["status"]."' where vehiclebook_id=".$_GET["id"];
  if($conn->query($update))
  {
    ?>
    <script>
      alert("Verified")
      window.location = "AgencyBooking.php"
    </script>
    <?php
  }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Agency Booking</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4">
  <form id="form1" name="form1" method="post" action="">
    <table cellpadding="10" border="1" style="width: 85%; border-collapse: collapse; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
      <thead style="background-color: #4CAF50; color: white;">
        <tr>
          <th>S.No</th>
          <th>User Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>Vehicle ID</th>
          <th>Vehicle Name</th>
          <th>From Place</th>
          <th>To Place</th>
          <th>Book Date</th>
          <th>To Date</th>
          <th>Amount</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry = "SELECT * FROM tbl_vehiclebooking v INNER JOIN tbl_user u ON v.user_id = u.user_id INNER JOIN tbl_vehicle t ON v.vehicle_id = t.vehicle_id INNER JOIN tbl_car c ON t.car_id = c.car_id";
        $result = $conn->query($selQry);
        while ($row = $result->fetch_assoc()) {
          $i++;
        ?>
        <tr style="border-bottom: 1px solid #ddd;">
          <td><?php echo $i; ?></td>
          <td><?php echo $row["user_name"]; ?></td>
          <td><?php echo $row["user_email"]; ?></td>
          <td><?php echo $row["user_contact"]; ?></td>
          <td><?php echo $row["vehicle_id"]; ?></td>
          <td><?php echo $row["car_name"]; ?></td>
          <td>
            <?php
            $sel1 = "SELECT * FROM tbl_place WHERE place_id = " . $row["vehiclebook_fromplace"];
            $result1 = $conn->query($sel1);
            $row1 = $result1->fetch_assoc();
            echo $row1["place_name"];
            ?>
          </td>
          <td>
            <?php
            $sel2 = "SELECT * FROM tbl_place WHERE place_id = " . $row["vehiclebook_toplace"];
            $result2 = $conn->query($sel2);
            $row2 = $result2->fetch_assoc();
            echo $row2["place_name"];
            ?>
          </td>
          <td><?php echo $row["vehiclebook_date"]; ?></td>
          <td><?php echo $row["vehiclebook_todate"]; ?></td>
          <td><?php echo $row["vehiclebook_amount"]; ?></td>
          <td>
            <?php
            if ($row["vehiclebook_status"] == 1) {
              echo "Accepted";
            } else if ($row["vehiclebook_status"] == 2) {
              echo "Rejected";
            } else if ($row["vehiclebook_status"] == 3) {
              echo "Paid";
            } else {
            ?>
            <a href="Add_Amount.php?id=<?php echo $row["vehiclebook_id"]; ?>" style="color: #4CAF50; text-decoration: none;">Accept</a> | 
            <a href="AgencyBooking.php?id=<?php echo $row["vehiclebook_id"]; ?>&status=2" style="color: #e74c3c; text-decoration: none;">Reject</a>
            <?php
            }
            ?>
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