<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
if(isset($_POST["btnamount"]))
{
    $update = "update tbl_vehiclebooking set vehiclebook_amount='".$_POST["txt_amount"]."', vehiclebook_status=1 where vehiclebook_id=".$_GET["id"];
    if($conn->query($update))
  {
    ?>
    <script>
      alert("Amount Updated")
      window.location = "AgencyBooking.php"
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
<body>
    <form action="" method="post">
        <table>
            <tr>
                <td>Amount</td>
                <td><input type="text" required name="txt_amount" id=""></td>
            </tr>
            <tr>
                <td colspan="2" align="center"><input type="submit" name="btnamount" value="Add" required autocomplete=""></td>
            </tr>
        </table>
    </form>
</body>
</html>
<?php
include("Foot.php");
?>