<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
$carname=$carid=$companyid="";
if(isset($_POST["btn_Save"]))
{
	$company=$_POST["sel_company"];
	$carname=$_POST["txt_carname"];
	$carid=$_POST["txt_id"];
	if($carid=="")
	{
	$insQry="insert into tbl_car(car_name,company_id) value('".$carname."','".$company."')";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Data Inserted")
		window.location="Car.php"
		</script>
        <?php
}
}
	else
	{
		$update="update tbl_car set car_name='".$carname."',company_id='".$company."' where car_id=".$carid;
		if($conn->query($update))
		{
			?>
			<script>
		alert("Data Updated")
		window.location="Car.php"
		</script>
        <?php
		}
	}
}
if(isset($_GET["delid"]))
{
	$DelQry="delete from tbl_car where car_id=".$_GET["delid"];
	if($conn->query($DelQry))
	{
		?>
        <script>
		alert("Data Deleted")
		window.location="Car.php"
		</script>
        <?php
}
}
if(isset($_GET["editid"]))
{
	$selQry="select * from tbl_car where car_id=".$_GET["editid"];
	$res=$conn->query($selQry);
	$data=$res->fetch_assoc();
	$carname=$data["car_name"];
	$carid=$data["car_id"];
	$companyid=$data["company_id"];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Car</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;">

  <form id="form1" name="form1" method="post" action="" style="max-width: 800px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h3 style="text-align: center; color: #333;">Manage Cars</h3>
    
    <table width="100%" cellpadding="10" style="border-collapse: collapse; margin-bottom: 20px;">
      <tr>
        <td style="width: 30%; font-weight: bold;">Company</td>
        <td>
          <select name="sel_company" id="sel_company" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            <option>...select...</option>
            <?php
            $selQry = "SELECT * FROM tbl_company";
            $result = $conn->query($selQry);
            while ($row = $result->fetch_assoc()) {
            ?>
              <option 
              <?php if ($companyid == $row["company_id"]) echo "selected"; ?>
              value="<?php echo $row["company_id"]; ?>">
                <?php echo $row["company_name"]; ?>
              </option>
            <?php
            }
            ?>
          </select>
        </td>
      </tr>
      <tr>
        <td style="font-weight: bold;">Car Name</td>
        <td>
          <input value="<?php echo $carname; ?>" type="text" name="txt_carname" id="txt_carname" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" />
          <input value="<?php echo $carid; ?>" type="hidden" name="txt_id" id="txt_id" />
        </td>
      </tr>
      <tr>
        <td colspan="2" style="text-align: center;">
          <input type="submit" name="btn_Save" id="btn_Save" value="Save" style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;" />
          <input type="submit" name="btn_Cancel" id="btn_Cancel" value="Cancel" style="padding: 10px 20px; background-color: #f44336; color: white; border: none; border-radius: 4px; cursor: pointer;" />
        </td>
      </tr>
    </table>

    <h3 style="text-align: center; color: #333;">Car List</h3>
    <table width="100%" border="1" cellpadding="10" style="border-collapse: collapse; margin-bottom: 20px; text-align: center;">
      <tr style="background-color: #4CAF50; color: white;">
        <td>S.No</td>
        <td>Company</td>
        <td>Car</td>
        <td colspan="2">Action</td>
      </tr>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_car p INNER JOIN tbl_company d ON p.company_id = d.company_id";
      $result = $conn->query($selQry);
      while ($row = $result->fetch_assoc()) {
        $i++;
      ?>
        <tr style="background-color: <?php echo ($i % 2 == 0) ? '#f9f9f9' : '#ffffff'; ?>; transition: background-color 0.3s;">
          <td><?php echo $i; ?></td>
          <td><?php echo $row["company_name"]; ?></td>
          <td><?php echo $row["car_name"]; ?></td>
          <td><a href="Car.php?delid=<?php echo $row["car_id"]; ?>" style="color: #f44336; text-decoration: none;">Delete</a></td>
          <td><a href="Car.php?editid=<?php echo $row["car_id"]; ?>" style="color: #4CAF50; text-decoration: none;">Edit</a></td>
        </tr>
      <?php
      }
      ?>
    </table>
  </form>
</body>

</html>
<?php
include("Foot.php");
?>