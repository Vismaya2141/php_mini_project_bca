<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
//session_start();

if(isset($_POST["btn_submit"]))
{
	$fromdate=$_POST["txt_fromdate"];
	$sel = "select package_days from tbl_package where package_id=".$_GET["packageid"];
	$res = $conn->query($sel);
	$data = $res->fetch_assoc();
	$number = $data["package_days"];
	$date = new DateTime($fromdate);  // Create a DateTime object from $fromdate
	$date->modify("+$number days");   // Add the number of days
	
	$result_day = $date->format('Y-m-d'); 
	//echo $result_day;
	$insQry="insert into tbl_hotelpackagebooking(book_date,book_fromdate,package_id,user_id,book_todate) values(curdate(),'".$fromdate."','".$_GET["packageid"]."','".$_SESSION["uid"]."','".$result_day."')";
	if($conn->query($insQry))
{
	?>
<script>
alert("Data Submitted")
window.location="BookVehicle.php"
</script>
<?php
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Detail Package</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4">
  <form id="form1" name="form1" method="post" action="">
    <table width="50%" border="1" style="border-collapse: collapse; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
      <thead style="background-color:rgb(6, 52, 57); color: white;">
        <tr>
          <th>S.No</th>
          <th>Package Name</th>
          <th>Description</th>
          <th>Number of Days</th>
          <th>Amount</th>
          <th>From Date</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 1;
        $selQry = "SELECT * FROM tbl_package WHERE package_id= ". $_GET["packageid"];
        $result = $conn->query($selQry);
        $row = $result->fetch_assoc();
        ?>
        <tr style="border-bottom: 1px solid #ddd;">
          <td style="padding: 10px; text-align: center;"><?php echo $i; ?></td>
          <td style="padding: 10px;"><?php echo $row["package_name"]; ?></td>
          <td style="padding: 10px;"><?php echo $row["package_description"]; ?></td>
          <td style="padding: 10px; text-align: center;"><?php echo $row["package_days"]; ?></td>
          <td style="padding: 10px; text-align: center;"><?php echo $row["package_amount"]; ?></td>
          <td style="padding: 10px;">
            <label for="txt_fromdate" style="display: block; margin-bottom: 5px;">From Date:</label>
            <input type="date" name="txt_fromdate" id="txt_fromdate" style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;" required />
          </td>
        </tr>
        <tr>
          <td colspan="6" align="center">
            <input type="submit" name="btn_submit" id="btn_submit" value="Submit" style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer;" />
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