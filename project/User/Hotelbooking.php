<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
session_start();

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Hotel Booking</title>
</head>

<body>
<form name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Book Date</td>
      <td>From Date</td>
      <td>To Date</td>
      <td>Status</td>
    </tr>
    <tr>
      <td><label for="txt_bdate"></label>
      <input required type="date" name="txt_bdate" id="txt_bdate"></td>
      <td><label for="txt_fdate"></label>
      <input required type="date" name="txt_fdate" id="txt_fdate"></td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>
</form>
</body>
</html>
<?php
include("Foot.php");
?>