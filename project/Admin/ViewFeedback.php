<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Feedback</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">

  <form id="form1" name="form1" method="post" action="" style="max-width: 800px; margin: 0 auto; background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h3 style="text-align: center; color: #333;">User Feedback</h3>
    
    <table width="100%" border="1" cellpadding="10" style="border-collapse: collapse; margin-bottom: 20px;">
      <tr style="background-color:rgb(251, 201, 0); color: white; text-align: center; font-weight: bold;">
        <td>S.No</td>
        <td>Feedback</td>
        <td>User</td>
        <td>Date</td>
      </tr>

      <?php
      $i = 0;
      $selqry = "SELECT * FROM tbl_feedback c INNER JOIN tbl_user u ON c.user_id = u.user_id";
      $result = $conn->query($selqry);
      while ($row = $result->fetch_assoc()) {
          $i++;
      ?>
        <tr style="text-align: center;">
          <td><?php echo $i; ?></td>
          <td><?php echo $row["feedback_content"]; ?></td>
          <td><?php echo $row["user_name"]; ?></td>
          <td><?php echo $row["feedback_date"]; ?></td>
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