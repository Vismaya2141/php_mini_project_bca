<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
if(isset($_POST["btn_submit"]))
{
	$logo=$_FILES["file_logo"]["name"];
	$path=$_FILES["file_logo"]["tmp_name"];
	move_uploaded_file($path,"../Asset/Files/User/".$logo);
	$proof=$_FILES["file_proof"]["name"];
	$paath=$_FILES["file_proof"]["tmp_name"];
	move_uploaded_file($paath,"../Asset/Files/User/".$proof);
	
	$name=$_POST["txt_name"];
	$contact=$_POST["txt_contact"];
	$email=$_POST["txt_mail"];
	$address=$_POST["txt_address"];
	$district=$_POST["sel_district"];
	$place=$_POST["sel_place"];
	$password=$_POST["txt_password"];
	
	$insQry="insert into tbl_travelagency(agency_name,agency_email,agency_contact,agency_address,agency_logo,agency_proof,agency_password,place_id) values('".$name."','".$email."','".$contact."','".$address."','".$logo."','".$proof."','".$password."','".$place."')";
if($conn->query($insQry))
{
	?>
<script>
alert("Data inserted")
window.location="HotelRegistration.php"
</script>
<?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Travel Agency Registration</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            /* padding: 20px; */
        }
        
        h1 {
            text-align: center;
            color: #333;
        }
        
        table {
            margin: 0 auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 80%;
            max-width: 600px;
            padding: 20px;
        }
        
        td {
            padding: 10px;
            vertical-align: top;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="password"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        
        input[type="file"] {
            padding: 5px;
        }
        
        input[type="submit"] {
            background-color: #5cb85c;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        
        input[type="submit"]:hover {
            background-color: #4cae4c;
        }
        
        .error {
            color: red;
            font-size: 14px;
        }
        
        .success {
            color: green;
            font-size: 14px;
        }
    </style>
</head>

<body>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="200" border="1">
    <tr>
      <td width="86">Name</td>
      <td width="98"><label for="txt_name"></label>
      <input required type="text" name="txt_name" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" id="txt_name" /></td>
    </tr>
    <tr>
      <td><p>Email</p></td>
      <td><label for="txt_mail"></label>
      <input type="email" required name="txt_mail" id="txt_mail" /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" required name="txt_contact" pattern="[7-9]{1}[0-9]{9}" 
      title="Phone number with 7-9 and remaing 9 digit with 0-9" id="txt_contact" /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address" required></label>
      <textarea name="txt_address" id="txt_address" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td>District</td>
      <td><label for="sel_district" required></label>
        <select name="sel_district" id="sel_district" onChange="getPlace(this.value)">
        <option value="">...select...</option>
        <?php
		$selQry="select * from tbl_district";
		$result=$conn->query($selQry);
		while($row=$result->fetch_assoc())
		{
			 ?>
             <option value="<?php echo $row["district_id"];?>">
             <?php echo $row["district_name"];?>
             </option>
            <?php
		}
		?>
      </select></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><label for="sel_place" required></label>
        <select name="sel_place" id="sel_place">
        <option value="">...select...</option>
        <label for="txt_place"></label>
      </select></td>
    </tr>
    <tr>
      <td>Logo</td>
      <td><label for="file_logo" required></label>
      <input type="file" name="file_logo" id="file_logo" /></td>
    </tr>
    <tr>
      <td>Proof</td>
      <td><label for="file_proof" required></label>
      <input type="file" name="file_proof" id="file_proof" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required name="txt_password" id="txt_password" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" required autocomplete=""/></td>
    </tr>
  </table>
</form>
</body>
</html>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function (result) {

        $("#sel_place").html(result);
      }
    });
  }

</script>