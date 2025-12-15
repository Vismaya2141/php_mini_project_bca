<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
session_start();

if(isset($_GET["acceptid"]))
{
	$accept="update tbl_hotelpackagebooking set book_status='1' where book_id=".$_GET["acceptid"];
if($conn->query($accept))
		{
			?>
			<script>
		alert("Data Accepted")
		window.location="ViewBooking.php"
		</script>
        <?php
		}
}
if(isset($_GET["rejectid"]))
{
	$reject="update tbl_hotelpackagebooking set book_status='2' where book_id=".$_GET["rejectid"];
	if($conn->query($reject))
	{
		?>
        <script>
		alert("Data Rejected")
		window.location="ViewBooking.php"
		</script>
        <?php
}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table style="width: 95%; border-collapse: collapse; margin: 20px auto; font-family: Arial, sans-serif; background-color: #f9f9f9; border: 1px solid #ddd;">
    <thead style="background-color: #f2f2f2;">
      <tr>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">S.No</th>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Hotel Name</th>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Photo</th>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Email</th>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Contact</th>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Package Name</th>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Number of Days</th>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">From Date</th>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">To Date</th>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Amount</th>
        <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Action</th>
      </tr>
    </thead>
    <tbody>
     <?php
	$i=0;
	$selQry="select * from tbl_hotelpackagebooking h inner join tbl_package p on h.package_id=p.package_id inner join tbl_hotel b on p.hotel_id=b.hotel_id";
	$result=$conn->query($selQry);
    while($row=$result->fetch_assoc())
	{
		$i++;
    ?>
    <tr>
      <td style="padding: 10px; border: 1px solid #ddd; text-align: center;"><?php echo $i;?></td>
      <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row["hotel_name"];?></td>
      <td style="padding: 10px; border: 1px solid #ddd; text-align: center;"><img src="../Asset/Files/User/<?php echo $row["hotel_photo"]?>" style="width: 150px; height: 150px; object-fit: cover; border-radius: 8px;" /></td>
      <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row["hotel_email"];?></td>
      <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row["hotel_contact"];?></td>
      <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row["package_name"];?></td>
      <td style="padding: 10px; border: 1px solid #ddd; text-align: center;"><?php echo $row["package_days"];?></td>
      <td style="padding: 10px; border: 1px solid #ddd; text-align: center;"><?php echo $row["book_fromdate"];?></td>
      <td style="padding: 10px; border: 1px solid #ddd; text-align: center;"><?php echo $row["book_todate"];?></td>
      <td style="padding: 10px; border: 1px solid #ddd; text-align: right;">&#8377; <?php echo $row["package_amount"];?></td>
      <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
      <?php
        if($row["book_status"] == 1)
        {
          ?>
          <span style="color: green; font-weight: bold;">Accepted</span>
          <?php
        }
        else if($row["book_status"] == 2)
        {
          ?>
          <span style="color: red; font-weight: bold;">Rejected</span>
          <?php
        }
        else if($row["book_status"] == 3)
        {
          ?>
          <span style="color: blue; font-weight: bold;">Paid</span>
          <?php
        }
        else 
        {
          ?>
          <a href="ViewBooking.php?acceptid=<?php echo $row["book_id"] ?>" style="color: green; text-decoration: none; margin-right: 10px;">Accept</a>
          <a href="ViewBooking.php?rejectid=<?php echo $row["book_id"] ?>" style="color: red; text-decoration: none;">Reject</a>
          <?php
        }
        ?>
      </td>
    </tr>
    <?php
	}
	?>
    </tbody>
  </table>
</form>
</body>
</html>
<?php
include("Foot.php");
?>