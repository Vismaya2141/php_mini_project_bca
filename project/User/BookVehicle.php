<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
//session_start();
if(isset($_POST["btn_submit"]))
{
	$fromplace=$_POST["sel_place1"];
	$toplace=$_POST["sel_place2"];
	$result_day=$_POST["txt_todate"];
	$insQry="insert into tbl_vehiclebooking(vehiclebook_date,vehiclebook_todate,vehicle_id,user_id,vehiclebook_fromplace,vehiclebook_toplace) value(curdate(),'".$result_day."','".$_GET["vehicleid"]."','".$_SESSION["uid"]."','".$fromplace."','".$toplace."')";
	if($conn->query($insQry))
{
	?>
<script>
alert("Booking Confirmed")
window.location="MyBooking.php"
</script>
<?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Book Vehicle</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f9f9f9">
  <form id="form1" name="form1" method="post" action="">
    <table width="50%" border="1" style="border-collapse: collapse; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin: 0 auto;">
      <thead style="background-color:rgb(12, 52, 92); color: white;">
        <tr>
          <th colspan="3" style="padding: 10px; text-align: center;">Vehicle Booking Form</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="padding: 10px;">ToDate</td>
          <td colspan="2" style="padding: 10px;">
            <input type="date" name="txt_todate" id="txt_todate" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;"/>
          </td>
        </tr>
        <tr>
          <td style="padding: 10px;">From</td>
          <td style="padding: 10px;">
            <select name="sel_district1" id="sel_district1" onchange="fromPlace(this.value)" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
              <option value="">...select...</option>
              <?php
              $selQry = "SELECT * FROM tbl_district";
              $result = $conn->query($selQry);
              while ($row = $result->fetch_assoc()) {
              ?>
                <option value="<?php echo $row["district_id"]; ?>"><?php echo $row["district_name"]; ?></option>
              <?php
              }
              ?>
            </select>
          </td>
          <td style="padding: 10px;">
            <select name="sel_place1" id="sel_place1" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
              <option value="">...select...</option>
            </select>
          </td>
        </tr>
        <tr>
          <td style="padding: 10px;">To</td>
          <td style="padding: 10px;">
            <select name="sel_district2" id="sel_district2" onchange="toPlace(this.value)" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
              <option value="">...select...</option>
              <?php
              $selQry = "SELECT * FROM tbl_district";
              $result = $conn->query($selQry);
              while ($row = $result->fetch_assoc()) {
              ?>
                <option value="<?php echo $row["district_id"]; ?>"><?php echo $row["district_name"]; ?></option>
              <?php
              }
              ?>
            </select>
          </td>
          <td style="padding: 10px;">
            <select name="sel_place2" id="sel_place2" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
              <option value="">...select...</option>
            </select>
          </td>
        </tr>
        <tr>
          <td colspan="3" style="text-align: center; padding: 20px;">
            <input type="submit" name="btn_submit" id="btn_submit" value="Submit" style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer;"/>
          </td>
        </tr>
      </tbody>
    </table>
  </form>
</body>

</html>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function fromPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function (result) {

        $("#sel_place1").html(result);
      }
    });
  }
  
  function toPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function (result) {

        $("#sel_place2").html(result);
      }
    });
  }

</script>
<?php
include("Foot.php");
?>