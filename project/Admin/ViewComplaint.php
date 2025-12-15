<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Complaint </title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">

  <h3 style="text-align: center; color: #333;">View Complaints</h3>

  <!-- View Complaints Table -->
  <table border="1" cellpadding="8" style="width: 100%; border-collapse: collapse; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin-bottom: 20px;">
    <thead style="background-color: #4CAF50; color: white;">
      <tr>
        <th style="text-align: center;">#</th>
        <th style="text-align: center;">Complaint</th>
        <th style="text-align: center;">User</th>
        <th style="text-align: center;">Date</th>
        <th style="text-align: center;">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selqry = "SELECT * FROM tbl_complaint c INNER JOIN tbl_user u ON c.user_id = u.user_id WHERE c.complaint_status = '0' ";
      $result = $conn->query($selqry);
      while ($row = $result->fetch_assoc()) {
        $i++;
      ?>
        <tr style="text-align: center; background-color: #f9f9f9; border-bottom: 1px solid #ddd;">
          <td><?php echo $i; ?></td>
          <td><?php echo $row["complaint_content"]; ?></td>
          <td><?php echo $row["user_name"]; ?></td>
          <td><?php echo $row["complaint_date"]; ?></td>
          <td><a href="Reply.php?cid=<?php echo $row["complaint_id"]; ?>" style="color: #4CAF50; text-decoration: none;">Reply</a></td>
        </tr>
      <?php
      }
      ?>
    </tbody>
  </table>

  <h3 style="text-align: center; color: #333;">Replied Complaints</h3>

  <!-- Replied Complaints Table -->
  <table border="1" cellpadding="8" style="width: 100%; border-collapse: collapse; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
    <thead style="background-color: #4CAF50; color: white;">
      <tr>
        <th style="text-align: center;">#</th>
        <th style="text-align: center;">Complaint</th>
        <th style="text-align: center;">User</th>
        <th style="text-align: center;">Date</th>
        <th style="text-align: center;">Reply</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      $selqry = "SELECT * FROM tbl_complaint c INNER JOIN tbl_user u ON c.user_id = u.user_id WHERE c.complaint_status = '1' ";
      $result = $conn->query($selqry);
      while ($row = $result->fetch_assoc()) {
        $i++;
      ?>
        <tr style="text-align: center; background-color: #f9f9f9; border-bottom: 1px solid #ddd;">
          <td><?php echo $i; ?></td>
          <td><?php echo $row["complaint_content"]; ?></td>
          <td><?php echo $row["user_name"]; ?></td>
          <td><?php echo $row["complaint_date"]; ?></td>
          <td><?php echo $row["complaint_reply"]; ?></td>
        </tr>
      <?php
      }
      ?>
    </tbody>
  </table>

</body>


</html>
<?php
include("Foot.php");
?>