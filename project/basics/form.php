<?php
$grade=" ";
if(isset($_POST["btn_submit"]))
{
$fname = $_POST["txt_fname"];
$lname = $_POST["txt_lname"];
$name = $fname . " " . $lname;
$con=$_POST["txt_con"];
$contact=$con;
$gender=$_POST["radio"];
$mark1=$_POST["txt_mark1"];
$mark2=$_POST["txt_mark2"];
$mark3=$_POST["txt_mark3"];
$result=($mark1+$mark2+$mark3);
$average=($mark1+$mark2+$mark3)/3;
$percentage=($result/300)*100;

if($result>=250 && $result<=300)
{
$grade="A";
}
else if($result>=200 && $result<250)
{
$grade="B";
}
else if($result>=150 && $result<200)
{
$grade="C";
}
else if($result>=50 && $result<150)
{
$grade="D";
}
else if($result>=0 && $result<50)
{
$grade="E";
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
  <table width="200" border="1">
    <tr>
      <td width="94">First Name</td>
      <td width="90"><label for="txt_fname"></label>
      <input type="text" name="txt_fname" id="txt_fname" /></td>
    </tr>
    <tr>
      <td>Last Name</td>
      <td><label for="txt_lname"></label>
      <input type="text" name="txt_lname" id="txt_lname" /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_con"></label>
      <input type="text" name="txt_con" id="txt_con" /></td>
    </tr>
    <tr>
      <td>Gender</td>
      <td><input type="radio" name="radio" id="radio" value="Male " />
      <label for="btn_gender ">M 
        <input type="radio" name="radio" id="radio" value="Female" />
      F</label></td>
    </tr>
    <tr>
      <td>Mark 1</td>
      <td><label for="txt_mark1"></label>
      <input type="text" name="txt_mark1" id="txt_mark1" /></td>
    </tr>
    <tr>
      <td>Mark 2</td>
      <td><label for="txt_mark2"></label>
      <input type="text" name="txt_mark2" id="txt_mark2" /></td>
    </tr>
    <tr>
      <td>Mark 3</td>
      <td><label for="txt_mark3"></label>
      <input type="text" name="txt_mark3" id="txt_mark3" /></td>
    </tr>
    <tr>
      <td height="34" colspan="2" align="center"> <input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
<table width="200" border="1">
  <tr>
    <td>Name: <?php echo $name ?><br><br>
    Contact:<?php echo $contact ?><br><br>
    Gender:<?php echo $gender ?><br><br>
    Total mark:<?php echo $result ?><br><br>
    Average mark:<?php echo $average ?><br><br>
    Grade:<?php echo $grade ?><br><br>
    Percentage:<?php echo $percentage ?><br></td>
  </tr>
</table>
</form>
</body>
</html>