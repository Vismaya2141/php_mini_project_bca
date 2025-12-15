<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
//session_start();

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Vehicle</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4">
  <form id="form1" name="form1" method="post" action="">
    <table width="50%" border="1" style="border-collapse: collapse; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
      <thead style="background-color:rgb(10, 58, 84); color: white;">
        <tr>
          <th style="padding: 10px;">S.No</th>
          <th style="padding: 10px;">Agency Name</th>
          <th style="padding: 10px;">Company Name</th>
          <th style="padding: 10px;">Vehicle Name</th>
          <th style="padding: 10px;">Price</th>
          <th style="padding: 10px;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry = "SELECT * FROM tbl_car c INNER JOIN tbl_vehicle v ON c.car_id = v.car_id INNER JOIN tbl_company p ON c.company_id = p.company_id INNER JOIN tbl_travelagency a ON v.agency_id = a.agency_id WHERE v.agency_id = " . $_GET["agncyid"];
        $result = $conn->query($selQry);
        while ($row = $result->fetch_assoc()) {
          $i++;
        ?>
        <tr style="border-bottom: 1px solid #ddd;">
          <td style="padding: 10px; text-align: center;"><?php echo $i; ?></td>
          <td style="padding: 10px;"><?php echo $row["agency_name"]; ?></td>
          <td style="padding: 10px;"><?php echo $row["company_name"]; ?></td>
          <td style="padding: 10px;"><?php echo $row["vehicle_details"]; ?></td>
          <td style="padding: 10px; text-align: right;"><?php echo $row["vehicle_price"]; ?></td>
          <td style="padding: 10px; text-align: center;">
            <a href="BookVehicle.php?vehicleid=<?php echo $row["vehicle_id"]; ?>" style="text-decoration: none; color: #fff; background-color: #4CAF50; padding: 5px 10px; border-radius: 5px; display: inline-block;">
              Vehicle Booking
            </a>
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