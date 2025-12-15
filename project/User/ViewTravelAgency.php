<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
//session_start();

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Travel agency</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
  .card{
    padding: 20px;
    border-radius: 14px;
    display: flex;
    flex-direction: column;
    align-content: center;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 10px gray;
  }
  .main{
    display: flex;
    gap: 3rem;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
  }
</style>
</head>

<body>
<div class="main">
    <?php
	$i=0;
	$selQry="select * from tbl_travelagency";
	$result=$conn->query($selQry);
    while($row=$result->fetch_assoc())
    {
		$i++;
    ?>
    <div class="card">
      <div><img src="../Assets/Files/User/<?php echo $row["agency_logo"]?>" width="200" height="200" /></div>
      <div><?php echo $row["agency_address"];?></div>
      <div><?php echo $row["agency_email"];?></div>
      <div><?php echo $row["agency_contact"];?></div>
      <div><?php
										
											
                    $average_rating = 0;
                    $total_review = 0;
                    $five_star_review = 0;
                    $four_star_review = 0;
                    $three_star_review = 0;
                    $two_star_review = 0;
                    $one_star_review = 0;
                    $total_user_rating = 0;
                    $review_content = array();
                  
                    $query = "SELECT * FROM tbl_rating where agency_id = '".$row["agency_id"]."' ORDER BY rating_id DESC";
                  
                    $result1 = $conn->query($query);
                  
                    while($row1 = $result1->fetch_assoc())
                    {
                      
                  
                      if($row1["rating_value"] == '5')
                      {
                        $five_star_review++;
                      }
                  
                      if($row1["rating_value"] == '4')
                      {
                        $four_star_review++;
                      }
                  
                      if($row1["rating_value"] == '3')
                      {
                        $three_star_review++;
                      }
                  
                      if($row1["rating_value"] == '2')
                      {
                        $two_star_review++;
                      }
                  
                      if($row1["rating_value"] == '1')
                      {
                        $one_star_review++;
                      }
                  
                      $total_review++;
                  
                      $total_user_rating = $total_user_rating + $row1["rating_value"];
                  
                    }
                    
                    
                    if($total_review==0 || $total_user_rating==0 )
                    {
                      $average_rating = 0 ; 			
                    }
                    else
                    {
                      $average_rating = $total_user_rating / $total_review;
                    }
                    
                    ?>
                                          <p align="center" style="color:#F96;font-size:20px">
                                         <?php
                     if($average_rating==5 || $average_rating==4.5)
                     {
                       ?>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                             <?php
                     }
                     if($average_rating==4 || $average_rating==3.5)
                     {
                       ?>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                             <?php
                     }
                     if($average_rating==3 || $average_rating==2.5)
                     {
                       ?>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                             <?php
                     }
                     if($average_rating==2 || $average_rating==1.5)
                     {
                       ?>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                             <?php
                     }
                     if($average_rating==1)
                     {
                       ?>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                             <?php
                     }
                     if($average_rating==0)
                     {
                       ?>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                              <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                                             <?php
                     }
                     ?>
                                         
                                      </p>
                                          <?php
                  
                    $output = array(
                      'average_rating'	=>	number_format($average_rating, 1),
                      'total_review'		=>	$total_review,
                      'five_star_review'	=>	$five_star_review,
                      'four_star_review'	=>	$four_star_review,
                      'three_star_review'	=>	$three_star_review,
                      'two_star_review'	=>	$two_star_review,
                      'one_star_review'	=>	$one_star_review,
                      'review_data'		=>	$review_content
                    );
          ?>        
      </div>
      <div><a href="ViewVehicle.php?agncyid=<?php echo $row["agency_id"] ?>">ViewMore</a></div>
      </div>
       <?php
	}
	?>
    </div>
</body>
</html>
<?php
include("Foot.php");
?>