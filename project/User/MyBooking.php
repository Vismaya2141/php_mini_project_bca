<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
//session_start();

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Booking</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4">
  <form id="form1" name="form1" method="post" action="">

    <!-- Hotel Booking Table -->
    <table border="1" cellpadding="5"; border-collapse: collapse; margin-bottom: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); background-color: #fff;">
      <thead style="background-color:rgb(2, 55, 75); color: white;">
        <tr>
          <th colspan="10" style="text-align: center;">Hotel Booking</th>
        </tr>
        <tr>
          <th>S.No</th>
          <th>Hotel Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>Package Name</th>
          <th>Number of Days</th>
          <th>From Date</th>
          <th>To Date</th>
          <th>Amount</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry1 = "SELECT * FROM tbl_hotelpackagebooking h INNER JOIN tbl_package p ON h.package_id = p.package_id INNER JOIN tbl_hotel b ON p.hotel_id = b.hotel_id";
        $result = $conn->query($selQry1);
        while ($row = $result->fetch_assoc()) {
          $i++;
        ?>
          <tr style="text-align: center; background-color: #f9f9f9; border-bottom: 1px solid #ddd;">
            <td><?php echo $i; ?></td>
            <td><?php echo $row["hotel_name"]; ?></td>
            <td><?php echo $row["hotel_email"]; ?></td>
            <td><?php echo $row["hotel_contact"]; ?></td>
            <td><?php echo $row["package_name"]; ?></td>
            <td><?php echo $row["package_days"]; ?></td>
            <td><?php echo $row["book_fromdate"]; ?></td>
            <td><?php echo $row["book_todate"]; ?></td>
            <td><?php echo $row["package_amount"]; ?></td>
            <td>
              <?php
              if ($row["book_status"] == 1) {
                echo "Accepted | <a href='Payment.php?bid=" . $row["book_id"] . "&vid=0'>Pay</a>";
              } else if ($row["book_status"] == 2) {
                echo "Rejected";
              } else if ($row["book_status"] == 3) {
                echo "Paid | <a href='Rating.php?hid=" . $row["hotel_id"] . "'>Rate</a>";
              } else {
                echo "Not Verified";
              }
              ?>
            </td>
          </tr>
        <?php
        }
        ?>
      </tbody>
    </table><br>

    <!-- Vehicle Booking Table -->
    <!-- <table border="1" cellpadding="5"; border-collapse: collapse; background-color: #fff;">
      <thead style="background-color:rgb(2, 55, 75); color: white;">
        <tr>
          <th colspan="11" style="text-align: center;">Vehicle Booking</th>
        </tr>
        <tr>
          <th>S.No</th>
          <th>Agency Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>Vehicle Name</th>
          <th>From Place</th>
          <th>To Place</th>
          <th>Book Date</th>
          <th>To Date</th>
          <th>Amount</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry2 = "SELECT * FROM tbl_vehiclebooking v INNER JOIN tbl_vehicle b ON v.vehicle_id = b.vehicle_id INNER JOIN tbl_travelagency a ON b.agency_id = a.agency_id INNER JOIN tbl_car c ON b.car_id = c.car_id";
        $result = $conn->query($selQry2);
        while ($row = $result->fetch_assoc()) {
          $i++;
        ?>
          <tr style="text-align: center; background-color: #f9f9f9; border-bottom: 1px solid #ddd;">
            <td><?php echo $i; ?></td>
            <td><?php echo $row["agency_name"]; ?></td>
            <td><?php echo $row["agency_email"]; ?></td>
            <td><?php echo $row["agency_contact"]; ?></td>
            <td><?php echo $row["car_name"]; ?></td>
            <td>
              <?php
              $sel1 = "SELECT * FROM tbl_place WHERE place_id = " . $row["vehiclebook_fromplace"];
              $result1 = $conn->query($sel1);
              $row1 = $result1->fetch_assoc();
              echo $row1["place_name"];
              ?>
            </td>
            <td>
              <?php
              $sel2 = "SELECT * FROM tbl_place WHERE place_id = " . $row["vehiclebook_toplace"];
              $result2 = $conn->query($sel2);
              $row2 = $result2->fetch_assoc();
              echo $row2["place_name"];
              ?>
            </td>
            <td><?php echo $row["vehiclebook_date"]; ?></td>
            <td><?php echo $row["vehiclebook_todate"]; ?></td>
            <td><?php echo $row["vehicle_price"]; ?></td>
            <td>
              <?php
              if ($row["vehiclebook_status"] == 1) {
                echo "Accepted | <a href='Payment.php?vid=" . $row["vehiclebook_id"] . "&bid=0'>Pay</a>";
              } else if ($row["vehiclebook_status"] == 2) {
                echo "Rejected";
              } else if ($row["vehiclebook_status"] == 3) {
                echo "Paid | <a href='AgencyRating.php?vid=" . $row["agency_id"] . "'>Rate</a>";
              } else {
                echo "Not Verified";
              }
              ?>
            </td>
          </tr>
        <?php
        }
        ?>
      </tbody>
    </table><br> -->

  </form>
</body>

</html>
<?php
include("Foot.php");
?>