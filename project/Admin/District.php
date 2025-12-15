<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
$districtname=$districtid="";
if(isset($_POST["btn_save"]))
{
	$district=$_POST["txt_district"];
	$districtid=$_POST["txt_id"];
	if($districtid=="")
	{
		$insQry="insert into tbl_district(district_name) values('".$district."')";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Data Inserted")
		window.location="District.php"
		</script>
        <?php
}
	}
	else
	{
		$update="update tbl_district set district_name='".$district."' where district_id=".$districtid;
		if($conn->query($update))
		{
			?>
			<script>
		alert("Data Updated")
		window.location="District.php"
		</script>
        <?php
		}
	}
	
}
if(isset($_GET["delid"]))
{
	$DelQry="delete from tbl_District where district_id=".$_GET["delid"];
	if($conn->query($DelQry))
	{
		?>
        <script>
		alert("Data Deleted")
		window.location="District.php"
		</script>
        <?php
}
}
if(isset($_GET["editid"]))
{
	$selQry="select * from tbl_district where district_id=".$_GET["editid"];
	$res=$conn->query($selQry);
	$data=$res->fetch_assoc();
	$districtname=$data["district_name"];
	$districtid=$data["district_id"];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>District</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;">

  <form id="form1" name="form1" method="post" action="" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h3 style="text-align: center; color: #333;">Manage Districts</h3>

    <!-- Input Form -->
    <table width="100%" cellpadding="10" style="border-collapse: collapse; margin-bottom: 20px;">
      <tr>
        <td style="width: 30%; font-weight: bold;">District Name</td>
        <td>
          <input 
            value="<?php echo $districtname; ?>" 
            type="text" 
            name="txt_district" 
            id="txt_district" 
            placeholder="Enter district name" 
            style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" 
          />
          <input 
            value="<?php echo $districtid; ?>" 
            type="hidden" 
            name="txt_id" 
            id="txt_id" 
          />
        </td>
      </tr>
      <tr>
        <td colspan="2" style="text-align: center;">
          <input 
            type="submit" 
            name="btn_save" 
            id="btn_save" 
            value="Save" 
            style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;" 
          />
        </td>
      </tr>
    </table>

    <!-- District List -->
    <h3 style="text-align: center; color: #333;">District List</h3>
    <table width="100%" border="1" cellpadding="10" style="border-collapse: collapse; text-align: center;">
      <tr style="background-color:rgb(249, 188, 4); color: white; font-weight: bold;">
        <td>#</td>
        <td>District</td>
        <td colspan="2">Action</td>
      </tr>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_district";
      $result = $conn->query($selQry);
      while ($row = $result->fetch_assoc()) {
          $i++;
      ?>
        <tr style="background-color: <?php echo ($i % 2 == 0) ? '#f9f9f9' : '#ffffff'; ?>;">
          <td><?php echo $i; ?></td>
          <td><?php echo $row["district_name"]; ?></td>
          <td>
            <a 
              href="District.php?delid=<?php echo $row["district_id"]; ?>" 
              style="color: #f44336; text-decoration: none;">Delete</a>
          </td>
          <td>
            <a 
              href="District.php?editid=<?php echo $row["district_id"]; ?>" 
              style="color: #2196F3; text-decoration: none;">Edit</a>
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