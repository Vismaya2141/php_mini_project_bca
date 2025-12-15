<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
$categoryname=$categoryid="";
if(isset($_POST["btn_save"]))
{
	$category=$_POST["txt_cat"];
	$categoryid=$_POST["txt_id"];
	if($categoryid=="")
	{
	$insQry="insert into tbl_category(category_name) values('".$category."')";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Data Inserted")
		window.location="Category.php"
		</script>
        <?php
}
}
	else
	{
		$update="update tbl_category set category_name='".$category."' where category_id=".$categoryid;
		if($conn->query($update))
		{
			?>
			<script>
		alert("Data Updated")
		window.location="Category.php"
		</script>
        <?php
		}
	}
}
if(isset($_GET["delid"]))
{
	$DelQry="delete from tbl_category where category_id=".$_GET["delid"];
	if($conn->query($DelQry))
	{
		?>
        <script>
		alert("Data Deleted")
		window.location="Category.php"
		</script>
        <?php
}
}
if(isset($_GET["editid"]))
{
	$selQry="select * from tbl_category where category_id=".$_GET["editid"];
	$res=$conn->query($selQry);
	$data=$res->fetch_assoc();
	$categoryname=$data["category_name"];
	$categoryid=$data["category_id"];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>TravelGuide::Category</title>
</head>

<body>

<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Category</td>
      <td><label for="txt_cat"></label>
      <input value="<?php echo $categoryname;?>"type="text" name="txt_cat" id="txt_cat" /></td>
      <input value="<?php echo $categoryid;?>"type="hidden" name="txt_id" id="txt_id" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_save" id="btn_save" value="Save" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>#</td>
      <td>Category</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
    $selQry="select * from tbl_category";
    $result=$conn->query($selQry);
    while($row=$result->fetch_assoc())
    {
		$i++;
    ?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $row["category_name"];?></td>
      <td><a href="Category.php?delid=<?php echo $row["category_id"] ?>">Delete</a></td>
      <td><a href="Category.php?editid=<?php echo $row["category_id"] ?>">Edit</td>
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