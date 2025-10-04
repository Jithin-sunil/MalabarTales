<?php
include("../Connection/Connection.php");
session_start();

$selQry = "SELECT *
           FROM tbl_food p 
           INNER JOIN tbl_subcategory s ON p.subcategory_id=s.subcategory_id 
           INNER JOIN tbl_category c ON c.category_id=s.category_id
           WHERE 1=1";

if (!empty($_GET['search'])) {
    $selQry .= " AND p.food_name LIKE '%" . $_GET['search'] . "%'";
}
if (!empty($_GET['category'])) {
    $selQry .= " AND c.category_id = '" . $_GET['category'] . "'";
}
if (!empty($_GET['subcategory'])) {
    $selQry .= " AND s.subcategory_id = '" . $_GET['subcategory'] . "'";
}

$ro = $Con->query($selQry);
$foods = array();
while($data = $ro->fetch_assoc()){
    $foods[] = $data;
}

if (count($foods) > 0) {
    foreach ($foods as $data) {
        $selstock = "SELECT sum(stock_qty) as stock FROM tbl_stock WHERE food_id='" . $data["food_id"] . "'";
        $selstock1 = "SELECT sum(orderdetails_qty) as orderdetails_qty FROM tbl_orderdetails WHERE food_id='" . $data["food_id"] . "' AND orderdetails_status > 0";
        $stockRes = $Con->query($selstock)->fetch_assoc();
        $orderdetailsRes = $Con->query($selstock1)->fetch_assoc();

        $totalStock = $stockRes['stock'] ? $stockRes['stock'] : 0;
        $totalorderdetails = $orderdetailsRes['orderdetails_qty'] ? $orderdetailsRes['orderdetails_qty'] : 0;
        $remaining = $totalStock - $totalorderdetails;
        
        // Get rating data
        $average_rating = 0;
        $total_review = 0;
        $query = "SELECT AVG(rating_data) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE food_id = '" . $data["food_id"] . "'";
        $result = $Con->query($query)->fetch_assoc();
        if($result['count_rate']>0) {
            $average_rating = $result['avg_rate'];
            $total_review = $result['count_rate'];
        }
?>
<div class="food_card">
    <img src="../Assets/Files/food/Gallery/<?php echo $data['food_photo'] ?>" alt="<?php echo $data['food_name'] ?>" class="food_image">
    <div class="food_content">
        <div class="vendor_info">
            <i class="fas fa-store"></i>
            <span><?php echo $data['category_name'] ?> - <?php echo $data['subcategory_name'] ?></span>
        </div>
        <h3 class="food_title"><?php echo $data['food_name'] ?></h3>
        <p class="food_description"><?php echo $data['food_description'] ?></p>
        <div class="food_rating">
            <?php
            $full_stars = floor($average_rating);
            $decimal_part = $average_rating - $full_stars;
            for ($s = 1; $s <= 5; $s++) {
                if ($s <= $full_stars) { 
                    echo '<i class="fas fa-star"></i>'; 
                } else if ($s == ($full_stars + 1) && $decimal_part >= 0.25) { 
                    echo '<i class="fas fa-star-half-alt"></i>'; 
                } else { 
                    echo '<i class="far fa-star"></i>'; 
                }
            }
            ?>
            <span class="rating_text"><?php echo number_format($average_rating, 1) . ' (' . $total_review . ' reviews)'; ?></span>
        </div>
        <div class="food_price">₹<?php echo $data['food_price'] ?></div>
        <div class="food_actions">
            <a href="ViewMore.php?pid=<?php echo $data['food_id'] ?>" class="btn_view_details">
                <i class="fas fa-eye"></i> View Details
            </a>
            <?php if ($remaining > 0) { ?>
                <button class="btn_add_cart" onclick="Addtoorderdetails(<?php echo $data['food_id'] ?>)">
                    <i class="fas fa-cart-plus"></i> Add to Cart
                </button>
            <?php } else { ?>
                <button class="btn_add_cart" disabled>
                    <i class="fas fa-times"></i> Out of Stock
                </button>
            <?php } ?>
        </div>
    </div>
</div>
<?php
    }
} else {
    echo '<div class="no_foods">
        <i class="fas fa-utensils"></i>
        <h4>No Foods Found</h4>
        <p>Try adjusting your search criteria or browse different categories.</p>
    </div>';
}
?>
