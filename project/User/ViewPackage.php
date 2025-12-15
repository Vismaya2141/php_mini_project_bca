<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
//session_start();

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Package</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4">
  <form id="form1" name="form1" method="post" action="">
    <table width="50%" border="1" style="border-collapse: collapse; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
      <thead style="background-color: #4CAF50; color: white;">
        <tr>
          <th>S.No</th>
          <th>Package Name</th>
          <th>More</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry = "SELECT * FROM tbl_package WHERE hotel_id = " . $_GET["hotelid"];
        $result = $conn->query($selQry);
        while ($row = $result->fetch_assoc()) {
          $i++;
        ?>
        <tr style="border-bottom: 1px solid #ddd;">
          <td style="padding: 10px; text-align: center;"><?php echo $i; ?></td>
          <td style="padding: 10px;"><?php echo $row["package_name"]; ?></td>
          <td style="padding: 10px; text-align: center;">
            <a href="DetailPackage.php?packageid=<?php echo $row["package_id"]; ?>" style="color: #4CAF50; text-decoration: none; font-weight: bold;">View More</a>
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