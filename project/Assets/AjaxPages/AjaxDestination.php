<?php
include("../Connection/Connection.php");
?>
<div class="container py-md-5">
		  <h3 class="heading text-center mb-3 mb-sm-5">Tour Prices</h3>
		<div class="row inner-sec-w3layouts-w3pvt-lauinfo">
        <?php
                    $select = "select * from tbl_destination d inner join tbl_place p on d.place_id=p.place_id inner join tbl_district di on p.district_id=di.district_id where di.district_id=".$_GET['did'];
                    $result = $conn->query($select);
                    while($data=$result->fetch_assoc())
                    {
                    ?>
			<div class="col-md-3 col-sm-6 col-6 destinations-grids text-center mb-4">
				<h4 class="destination mb-3"><?php echo $data["district_name"]?></h4>
				<div class="image-position position-relative">
					<img src="../Asset/Files/User/<?php echo $data["destination_photo"]?>" class="img-fluid g-img" alt="">
					<div class="rating">
						
					</div>
				</div>
				<div class="destinations-info">
					<div class="caption mb-lg-3">
						<h4><?php echo $data["destination_name"]?></h4>
						<a href="ViewHotels.php?pid=<?php echo $data["place_id"]?>">Book Hotels</a>
					</div>
				</div>
			</div>
            <?php
            }
            ?>
		</div>
	</div>