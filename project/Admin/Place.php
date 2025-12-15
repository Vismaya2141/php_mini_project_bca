<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
$placename=$placeid=$pincode=$districtid="";
if(isset($_POST["btn_Save"]))
{
	$district=$_POST["sel_district"];
	$placename=$_POST["txt_placename"];
	$pincode=$_POST["txt_pincode"];
	$placeid=$_POST["txt_id"];
	if($placeid=="")
	{
	$insQry="insert into tbl_place(place_name,place_pincode,district_id) value('".$placename."','".$pincode."','".$district."')";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Data Inserted")
		window.location="Place.php"
		</script>
        <?php
}
}
	else
	{
		$update="update tbl_place set place_name='".$placename."',place_pincode='".$pincode."',district_id='".$district."' where place_id=".$placeid;
		if($conn->query($update))
		{
			?>
			<script>
		alert("Data Updated")
		window.location="Place.php"
		</script>
        <?php
		}
	}
}
if(isset($_GET["delid"]))
{
	$DelQry="delete from tbl_place where place_id=".$_GET["delid"];
	if($conn->query($DelQry))
	{
		?>
        <script>
		alert("Data Deleted")
		window.location="Place.php"
		</script>
        <?php
}
}
if(isset($_GET["editid"]))
{
	$selQry="select * from tbl_place where place_id=".$_GET["editid"];
	$res=$conn->query($selQry);
	$data=$res->fetch_assoc();
	$placename=$data["place_name"];
	$placeid=$data["place_id"];
	$pincode=$data["place_pincode"];
	$districtid=$data["district_id"];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Place</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;">

  <form id="form1" name="form1" method="post" action="" style="max-width: 800px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h3 style="text-align: center; color: #333;">Manage Places</h3>

    <!-- Form Section -->
    <table width="100%" cellpadding="10" style="border-collapse: collapse; margin-bottom: 20px;">
      <tr>
        <td style="width: 30%; font-weight: bold;">District</td>
        <td>
          <select name="sel_district" id="sel_district" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            <option>...select...</option>
            <?php
            $selQry = "SELECT * FROM tbl_district";
            $result = $conn->query($selQry);
            while ($row = $result->fetch_assoc()) {
            ?>
              <option 
              <?php if ($districtid == $row["district_id"]) echo "selected"; ?>
              value="<?php echo $row["district_id"]; ?>">
                <?php echo $row["district_name"]; ?>
              </option>
            <?php
            }
            ?>
          </select>
        </td>
      </tr>
      <tr>
        <td style="font-weight: bold;">Place Name</td>
        <td>
          <input value="<?php echo $placename; ?>" type="text" name="txt_placename" id="txt_placename" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" />
          <input value="<?php echo $placeid; ?>" type="hidden" name="txt_id" id="txt_id" />
        </td>
      </tr>
      <tr>
        <td style="font-weight: bold;">Pincode</td>
        <td>
          <input value="<?php echo $pincode; ?>" type="text" name="txt_pincode" id="txt_pincode" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" />
        </td>
      </tr>
      <tr>
        <td colspan="2" style="text-align: center;">
          <input type="submit" name="btn_Save" id="btn_Save" value="Save" style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;" />
          <input type="submit" name="btn_Cancel" id="btn_Cancel" value="Cancel" style="padding: 10px 20px; background-color: #f44336; color: white; border: none; border-radius: 4px; cursor: pointer;" />
        </td>
      </tr>
    </table>

    <!-- Places List Section -->
    <h3 style="text-align: center; color: #333;">Place List</h3>
    <table width="100%" border="1" cellpadding="10" style="border-collapse: collapse; text-align: center;">
      <tr style="background-color: #4CAF50; color: white;">
        <td>SNo</td>
        <td>District</td>
        <td>Place</td>
        <td>Pincode</td>
        <td>Action</td>
      </tr>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON p.district_id = d.district_id";
      $result = $conn->query($selQry);
      while ($row = $result->fetch_assoc()) {
        $i++;
      ?>
        <tr style="background-color: <?php echo ($i % 2 == 0) ? '#f9f9f9' : '#ffffff'; ?>; transition: background-color 0.3s;">
          <td><?php echo $i; ?></td>
          <td><?php echo $row["district_name"]; ?></td>
          <td><?php echo $row["place_name"]; ?></td>
          <td><?php echo $row["place_pincode"]; ?></td>
          <td>
            <a href="Place.php?delid=<?php echo $row["place_id"]; ?>" style="color: #f44336; text-decoration: none; margin-right: 10px;">Delete</a>
            <a href="Place.php?editid=<?php echo $row["place_id"]; ?>" style="color: #4CAF50; text-decoration: none; margin-right: 10px;">Edit</a>
            <a href="AddDestination.php?pid=<?php echo $row["place_id"]; ?>" style="color: #2196F3; text-decoration: none;">Add Destination</a>
          </td>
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