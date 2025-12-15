<?php
include("../Connection/Connection.php");

    if (isset($_GET["action"])) {

        $sqlQry = "SELECT * from tbl_vehicle v inner join tbl_car c on c.car_id=v.car_id inner join tbl_company ca on ca.company_id=c.company_id  where true ";
       
        if ($_GET["category"]!=null) {

            $company = $_GET["category"];

            $sqlQry = $sqlQry." AND ca.company_id IN(".$company.")";
        }
        if ($_GET["subcategory"]!=null) {

            $car = $_GET["subcategory"];

            $sqlQry = $sqlQry." AND c.car_id IN(".$car.")";
        }
		
		if ($_GET["name"]!=null) {

            $name = $_GET["name"];

            $sqlQry = $sqlQry." AND (car_name LIKE '".$name."%' or company_name LIKE '".$name."%')";
        }
        $resultS = $conn->query($sqlQry);
        
       

        if ($resultS->num_rows > 0) {
            while ($rowS = $resultS->fetch_assoc()) {
?>

<div class="col-md-3 mb-2">
                            <div class="card-deck">
                                <div class="card border-secondary">
                                    <img src="../Assets/Files/Vehicle/<?php echo $rowS["vehicle_photo"]; ?>" class="card-img-top" height="250">
                                    <div class="card-img-secondary">
                                        <h6  class="text-light bg-info text-center rounded p-1"><?php echo $rowS["car_name"]; ?></h6>
                                    </div>
                                    <div class="card-body">
                                        <h4 class="card-title text-danger" align="center">
                                            Price : <?php echo $rowS["vehicle_price"]; ?>/-
                                        </h4>
                                        <p align="center">
                                            <?php echo $rowS["company_name"]; ?><br>
                                            <?php echo $rowS["vehicle_details"]; ?><br>
                                        </p>
                                        <?php
										
										
                                        ?>
                                        <a href="ViewMore.php?id=<?php echo $rowS["vehicle_id"]; ?>" class="btn btn-warning btn-block">View More</a>
                                    </div>
                                </div>
                            </div>
                        </div>

<?php
            }
        } else {
             echo "<h4 align='center'>vehicle Not Found!!!!</h4>";
        }
    }

?>