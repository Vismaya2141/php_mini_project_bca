<?php
include("../Connection/Connection.php");
$selqry="select * from tbl_car where company_id IN(".$_GET["data"].")";
$result=$conn->query($selqry);
while($row=$result->fetch_assoc())
{
	?>
        <li class="list-group-item">
            <div class="form-check">
                <label class="form-check-label">
                    <input onchange="productCheck()"  type="checkbox" class="form-check-input product_check" value="<?php echo $row["car_id"]; ?>" id="subcategory"><?php echo $row["car_name"]; ?>
                </label>
            </div>
        </li>
    <?php 
}
?>