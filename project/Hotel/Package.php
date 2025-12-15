<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
session_start();

$sel="select * from tbl_package a inner join tbl_hotel p on a.hotel_id=p.hotel_id";	
$result=$conn->query($sel);
$row=$result->fetch_assoc();
if(isset($_POST["btn_submit"]))
{
	$name=$_POST["txt_name"];
	$des=$_POST["txt_description"];
	$amount=$_POST["txt_amount"];
	$days=$_POST["txt_days"];
	$insQry="insert into tbl_package(package_name,package_description,package_days,package_amount,hotel_id) values('".$name."','".$des."','".$days."','".$amount."','".$_SESSION["hid"]."')";
	if($conn->query($insQry))
{
	?>
<script>
alert("Data inserted")
window.location="Package.php"
</script>
<?php
	}
}
if(isset($_GET["delid"]))
{
	$DelQry="delete from tbl_package where package_id=".$_GET["delid"];
	if($conn->query($DelQry))
	{
		?>
        <script>
		alert("Data Deleted")
		window.location="Package.php"
		</script>
        <?php
}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Package</title>

</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="500" border="1" align="center">
  <tr>
        <td>Name</td>
        <td>
            <input type="text" required name="txt_name" title="Name Allows Only Alphabets, Spaces and First Letter Must Be a Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" id="txt_name" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" />
        </td>
    </tr>
    <tr>
        <td>Description</td>
        <td>
            <textarea name="txt_description" id="txt_description" cols="30" rows="4" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
        </td>
    </tr>
    <tr>
        <td>Number of Days</td>
        <td>
            <input type="text" name="txt_days" id="txt_days" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" />
        </td>
    </tr>
    <tr>
        <td>Amount</td>
        <td>
            <input type="text" name="txt_amount" id="txt_amount" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" />
        </td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: center;">
            <input type="submit" name="btn_submit" id="btn_submit" value="Submit" style="background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;" />
        </td>
    </tr>
  </table><br>
  <table width="200" border="1" align="center">
    <tr>
      <td>#</td>
      <td>Package</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
    $selQry="select * from tbl_package";
    $result=$conn->query($selQry);
    while($row=$result->fetch_assoc())
    {
		$i++;
    ?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $row["package_name"];?></td>
      <td><a href="Package.php?delid=<?php echo $row["package_id"] ?>">Delete</td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function (result) {

        $("#sel_place").html(result);
      }
    });
  }

</script>
<?php
include("Foot.php");
?>