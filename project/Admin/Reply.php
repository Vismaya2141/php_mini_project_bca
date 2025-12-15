<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
//session_start();

if(isset($_POST["btn_submit"]))
{
$reply=$_POST["txt_reply"];

$update="update tbl_complaint set complaint_reply ='".$reply."',complaint_status=1 where complaint_id=".$_GET["cid"];
if($conn->query($update))
{
?>
<script>
alert("Data inserted")
window.location="Reply.php"
</script>
<?php
}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Reply</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4">

  <form id="form1" name="form1" method="post" action="" style="max-width: 600px; margin: 0 auto; background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h3 style="text-align: center; color: #333;">Reply to Complaint</h3>
    <table width="100%" border="1" cellpadding="10" style="border-collapse: collapse; margin-bottom: 20px;">
      <tr>
        <td style="text-align: center; font-weight: bold;">Reply</td>
        <td>
          <textarea name="txt_reply" id="txt_reply" cols="45" rows="5" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px;"></textarea>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="text-align: center;">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" style="background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;"/>
        </td>
      </tr>
    </table>
  </form>

</body>

</html>
<?php
include("Foot.php");
?>