<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
if(isset($_POST["btn_submit"]))
{
	$destname=$_POST["txt_destname"];
	$photo=$_FILES["file_pic"]["name"];
	$path=$_FILES["file_pic"]["tmp_name"];
	move_uploaded_file($path,"../Asset/Files/User/".$photo);
	$insQry="insert into tbl_destination(destination_name,destination_photo,place_id) value('".$destname."','".$photo."','".$_GET["pid"]."')";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Data Inserted")
		window.location="AddDestination.php"
		</script>
        <?php
}
}
if(isset($_GET["delid"]))
{
	$DelQry="delete from tbl_destination where destination_id=".$_GET["delid"];
	if($conn->query($DelQry))
	{
		?>
        <script>
		alert("Data Deleted")
		window.location="AddDestination.php"
		</script>
        <?php
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;">

  <form action="" method="post" enctype="multipart/form-data" name="form1" style="max-width: 800px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h3 style="text-align: center; color: #333;">Add Destination</h3>

    <!-- Input Form -->
    <table width="100%" cellpadding="10" style="border-collapse: collapse; margin-bottom: 20px;">
      <tr>
        <td style="width: 30%; font-weight: bold;">Destination Name</td>
        <td>
          <input type="text" name="txt_destname" id="txt_destname" placeholder="Enter destination name" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" />
        </td>
      </tr>
      <tr>
        <td style="font-weight: bold;">Photo</td>
        <td>
          <input type="file" name="file_pic" id="file_pic" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" />
        </td>
      </tr>
      <tr>
        <td colspan="2" style="text-align: center;">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;" />
        </td>
      </tr>
    </table>

    <!-- Destination List -->
    <h3 style="text-align: center; color: #333;">Destination List</h3>
    <table width="100%" border="1" cellpadding="10" style="border-collapse: collapse; text-align: center;">
      <tr style="background-color:rgb(248, 179, 6); color: white; font-weight: bold;">
        <td>S.No</td>
        <td>Destination Name</td>
        <td>Photo</td>
        <td>Action</td>
      </tr>
      <?php
      $i = 0;
      $selQry = "SELECT * FROM tbl_destination d INNER JOIN tbl_place p ON d.place_id = p.place_id";
      $result = $conn->query($selQry);
      while ($row = $result->fetch_assoc()) {
        $i++;
      ?>
        <tr style="background-color: <?php echo ($i % 2 == 0) ? '#f9f9f9' : '#ffffff'; ?>; transition: background-color 0.3s;">
          <td><?php echo $i; ?></td>
          <td><?php echo $row["destination_name"]; ?></td>
          <td>
            <img src="../Asset/Files/User/<?php echo $row["destination_photo"]; ?>" alt="Destination Photo" width="150" height="150" style="border-radius: 8px;" />
          </td>
          <td>
            <a href="AddDestination.php?delid=<?php echo $row["destination_id"]; ?>" style="color: #f44336; text-decoration: none;">Delete</a>
          </td>
        </tr>
      <?php
      }
      ?>
    </table>
  </form>

  <!-- Footer -->
  <?php include("Foot.php"); ?>

</body>

</html>