<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
$companyname=$companyid="";
if(isset($_POST["btn_save"]))
{
	$company=$_POST["txt_company"];
	$companyid=$_POST["txt_id"];
	if($companyid=="")
	{
		$insQry="insert into tbl_company(company_name) values('".$company."')";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Data Inserted")
		window.location="Company.php"
		</script>
        <?php
}
	}
	else
	{
		$update="update tbl_company set company_name='".$company."' where company_id=".$companyid;
		if($conn->query($update))
		{
			?>
			<script>
		alert("Data Updated")
		window.location="Company.php"
		</script>
        <?php
		}
	}
	
}
if(isset($_GET["delid"]))
{
	$DelQry="delete from tbl_company where company_id=".$_GET["delid"];
	if($conn->query($DelQry))
	{
		?>
        <script>
		alert("Data Deleted")
		window.location="Company.php"
		</script>
        <?php
}
}
if(isset($_GET["editid"]))
{
	$selQry="select * from tbl_company where company_id=".$_GET["editid"];
	$res=$conn->query($selQry);
	$data=$res->fetch_assoc();
	$companyname=$data["company_name"];
	$companyid=$data["company_id"];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Company</title>
</head>

<body>

<form id="form1" name="form1" method="post" action="">
  <table width="25%" border="1">
    <tr>
      <td width="71">Company</td>
      <td width="113"><label for="txt_company"></label>
      <input value="<?php echo $companyname;?>"type="text" name="txt_company" id="txt_company" /></td>
      <input value="<?php echo $companyid;?>"type="hidden" name="txt_id" id="txt_id" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_save" id="btn_save" value="Save" /></td>
    </tr>
  </table> 
  <table width="25%" border="1">
    <tr>
      <td>#</td>
      <td>Company</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
    $selQry="select * from tbl_company";
    $result=$conn->query($selQry);
    while($row=$result->fetch_assoc())
    {
		$i++;
    ?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $row["company_name"];?></td>
      <td><a href="Company.php?delid=<?php echo $row["company_id"] ?>">Delete|<a href="Company.php?editid=<?php echo $row["company_id"] ?>">Edit</td>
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