<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
if(isset($_POST["btn_save"]))
{
	$category=$_POST["sel_category"];
	$subcat=$_POST["txt_subcat"];
	$insQry="insert into tbl_subcategory(subcat_subcat,category_id) value('".$subcat."','".$category."')";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Data Inserted")
		window.location="Subcategory.php"
		</script>
        <?php
}
}
if(isset($_GET["delid"]))
{
	$DelQry="delete from tbl_subcat where subcat_id=".$_GET["delid"];
	if($conn->query($DelQry))
	{
		?>
        <script>
		alert("Data Deleted")
		window.location="Subcategory.php"
		</script>
        <?php
}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Sub-Category</title>
</head>

<body>

<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Category</td>
      <td><label for="sel_category"></label>
        <select name="sel_category" id="sel_category">
        <option>...select...</option>
        <?php
		$selQry="select * from tbl_category";
		$result=$conn->query($selQry);
		while($row=$result->fetch_assoc())
		{
			 ?>
      <option value="<?php echo $row["category_id"];?>">
	  <?php echo $row["category_name"];?></option>
      <?php
		}
		?>
      </select></td>
    </tr>
    <tr>
      <td>Sub-category</td>
      <td><label for="txt_subcat"></label>
      <input type="text" name="txt_subcat" id="txt_subcat" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_save" id="btn_save" value="Save" />
      <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" /></td>
    </tr>
  </table>
  <table width="268" border="1">
    <tr>
      <td width="35">SNo</td>
      <td width="71">Category</td>
      <td width="71">Sub-Category</td>
      <td width="63">Action</td>
    </tr>
     <?php
	$i=0;
    $selQry="select * from tbl_subcategory s inner join tbl_category c on s.category_id=c.category_id";
    $result=$conn->query($selQry);
    while($row=$result->fetch_assoc())
    {
		$i++;
    ?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $row["category_name"];?></td>
      <td><?php echo $row["subcat_subcat"];?></td>
      <td><a href="Subcategory.php?delid=<?php echo $row["subcat_id"] ?>">Delete</td>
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