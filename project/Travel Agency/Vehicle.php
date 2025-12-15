<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
session_start();

$details=$vehicleid=$price=$carid="";
if(isset($_POST["btn_submit"]))
{
	$car=$_POST["sel_car"];
	$details=$_POST["txt_details"];
	$price=$_POST["txt_price"];
	$vehicleid=$_POST["txt_id"];
	$photo=$_FILES['txt_photo']['name'];
	$path=$_FILES['txt_photo']['tmp_name'];
	move_uploaded_file($path,'../Assets/Files/Vehicle/'.$photo);
	if($vehicleid=="")
	{
	$insQry="insert into tbl_vehicle(vehicle_details,vehicle_price,car_id,agency_id,vehicle_photo) value('".$details."','".$price."','".$car."','".$_SESSION["tid"]."','".$photo."')";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Data Inserted")
		window.location="Vehicle.php"
		</script>
        <?php
}
}
	else
	{
		$update="update tbl_vehicle set vehicle_details='".$details."',vehicle_price='".$price."',car_id='".$car."' where vehicle_id=".$vehicleid;
		if($conn->query($update))
		{
			?>
			<script>
		alert("Data Updated")
		window.location="Vehicle.php"
		</script>
        <?php
		}
	}
}
if(isset($_GET["delid"]))
{
	$DelQry="delete from tbl_vehicle where vehicle_id=".$_GET["delid"];
	if($conn->query($DelQry))
	{
		?>
        <script>
		alert("Data Deleted")
		window.location="Vehicle.php"
		</script>
        <?php
}
}
if(isset($_GET["editid"]))
{
	$selQry="select * from tbl_vehicle where vehicle_id=".$_GET["editid"];
	$res=$conn->query($selQry);
	$data=$res->fetch_assoc();
	$details=$data["vehicle_details"];
	$vehicleid=$data["vehicle_id"];
	$price=$data["vehicle_price"];
	$carid=$data["car_id"];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Vehicle</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
  <table width="200" border="1">
    <tr>
      <td>Car</td>
      <td><label for="sel_car" required></label>
        <select name="sel_car" id="sel_car">
        <option value="">...select...</option>
        <?php
		$selQry="select * from tbl_car";
		$result=$conn->query($selQry);
		while($row=$result->fetch_assoc())
		{
			 ?>
      <option 
      <?php
	  if($carid==$row["car_id"])
	  {
		  echo "Selected";
	  }
	  ?>
      value="<?php echo $row["car_id"];?>">
	  <?php echo $row["car_name"];?>
      </option>
    
    <?php
    }
	?>
      </select></td>
    </tr>
    <tr>
      <td>Details</td>
      <td><label for="txt_details" required></label>
      <textarea name="txt_details" id="txt_details" cols="45" rows="5"></textarea>
      </td>
    </tr>
    <tr>
      <td>Price</td>
      <td><label for="txt_price" required></label>
      <input value="<?php echo $price;?>"type="text" name="txt_price" id="txt_price" />
    </td>
    </tr>
	 <tr>
      <td>Photo</td>
      <td><label for="txt_photo" required></label>
      <input type="file" name="txt_photo" id="txt_photo" />
    </td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" required autocomplete="" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>#</td>
      <td>Car</td>
      <td>Company</td>
      <td>Details</td>
      <td>Price</td>
      <td>Photo</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
    $selQry="select * from tbl_vehicle p inner join tbl_car d on p.car_id=d.car_id inner join tbl_company c on d.company_id=c.company_id";
    $result=$conn->query($selQry);
    while($row=$result->fetch_assoc())
    {
		$i++;
    ?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $row["car_name"];?></td>
      <td><?php echo $row["company_name"];?></td>
      <td><?php echo $row["vehicle_details"];?></td>
      <td><?php echo $row["vehicle_price"];?></td>
       <td><img src="../Assets/Files/Vehicle/<?php echo $row["vehicle_photo"];?>" width="50px" height="50px"/></td>
      <td><a href="Vehicle.php?delid=<?php echo $row["vehicle_id"] ?>">Delete</td>
      <td><a href="Vehicle.php?editid=<?php echo $row["vehicle_id"] ?>">Edit</td>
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