<?php
include("../Assets/Connection/Connection.php");
session_start();

if (!isset($_GET['pid'])) {
    echo "Food Not Found";
    exit();
}

$pid = $_GET['pid'];

$selfood = "SELECT * FROM tbl_food p 
               INNER JOIN tbl_subcategory s ON p.subcategory_id=s.subcategory_id 
               INNER JOIN tbl_category c ON c.category_id=s.category_id
               INNER JOIN tbl_vendor sh ON p.vendor_id=sh.vendor_id
               INNER JOIN tbl_localplace pl ON sh.localplace_id=pl.localplace_id
               INNER JOIN tbl_place d ON pl.place_id=d.place_id
               WHERE p.food_id='" . $pid . "'";
$resfood = $Con->query($selfood);
$datafood = $resfood->fetch_assoc();

$selstock = "SELECT sum(stock_qty) as stock FROM tbl_stock WHERE food_id='" . $pid . "'";
$selstock1 = "SELECT sum(orderdetails_qty) as orderdetails_qty FROM tbl_orderdetails WHERE food_id='" . $pid . "' AND orderdetails_status > 0";
$stockRes = $Con->query($selstock)->fetch_assoc();
$orderdetailsRes = $Con->query($selstock1)->fetch_assoc();

$totalStock = $stockRes['stock'] ? $stockRes['stock'] : 0;
$totalorderdetails = $orderdetailsRes['orderdetails_qty'] ? $orderdetailsRes['orderdetails_qty'] : 0;
$remaining = $totalStock - $totalorderdetails;

// Get average rating
$avgRatingQuery = "SELECT AVG(rating_data) as avg_rating, COUNT(*) as total_ratings FROM tbl_rating WHERE food_id='" . $pid . "'";
$avgRatingRes = $Con->query($avgRatingQuery);
$avgRatingData = $avgRatingRes->fetch_assoc();
$avgRating = $avgRatingData['avg_rating'] ? round($avgRatingData['avg_rating'], 1) : 0;
$totalRatings = $avgRatingData['total_ratings'];

include("Header.php");
?>

<!-- Food Details Section -->
<section class="food_section layout_padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="food_detail_img">
                    <img src="../Assets/Files/food/Photo/<?php echo $datafood['food_photo']; ?>" 
                         alt="<?php echo $datafood['food_name']; ?>" 
                         id="main_image" 
                         class="img-fluid rounded shadow">
                    
                    <!-- Gallery Thumbnails -->
                    <?php
                    $selGallery = "SELECT * FROM tbl_gallery WHERE food_id='" . $pid . "'";
                    $resGallery = $Con->query($selGallery);
                    if($resGallery->num_rows > 0) {
                    ?>
                    <div class="gallery_thumbnails mt-3">
                        <h6 class="mb-2">Gallery</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <?php while ($dataGallery = $resGallery->fetch_assoc()) { ?>
                                <img src="../Assets/Files/food/Gallery/<?php echo $dataGallery['gallery_image']; ?>" 
                                     width="60" height="60" 
                                     class="rounded border cursor-pointer" 
                                     style="cursor:pointer; object-fit: cover;" 
                                     onclick="changeImage(this.src)" />
                            <?php } ?>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="food_detail_content">
                    <h2 class="food_name"><?php echo $datafood['food_name']; ?></h2>
                    
                    <!-- Rating Display -->
                    <div class="rating_section mb-3">
                        <div class="d-flex align-items-center">
                            <div class="stars me-2">
                                <?php
                                for ($s = 1; $s <= 5; $s++) {
                                    if ($s <= floor($avgRating)) {
                                        echo '<i class="fas fa-star text-warning"></i>';
                                    } elseif ($s - 0.5 <= $avgRating) {
                                        echo '<i class="fas fa-star-half-alt text-warning"></i>';
                                    } else {
                                        echo '<i class="far fa-star text-warning"></i>';
                                    }
                                }
                                ?>
                            </div>
                            <span class="rating_text"><?php echo $avgRating; ?> (<?php echo $totalRatings; ?> reviews)</span>
                        </div>
                    </div>
                    
                    <!-- Price -->
                    <div class="price_section mb-4">
                        <h3 class="price text-primary">₹<?php echo $datafood['food_price']; ?></h3>
                        <span class="price_label">per serving</span>
                    </div>
                    
                    <!-- Description -->
                    <div class="description_section mb-4">
                        <h5>Description</h5>
                        <p class="text-muted"><?php echo $datafood['food_description']; ?></p>
                    </div>
                    
                    <!-- Category -->
                    <div class="category_section mb-4">
                        <h6>Category</h6>
                        <span class="badge bg-secondary me-2"><?php echo $datafood['category_name']; ?></span>
                        <span class="badge bg-info"><?php echo $datafood['subcategory_name']; ?></span>
                    </div>
                    
                    <!-- Vendor Info -->
                    <div class="vendor_section mb-4">
                        <h6>Sold By</h6>
                        <div class="vendor_info p-3 bg-light rounded">
                            <h6 class="vendor_name mb-1"><?php echo $datafood['vendor_name']; ?></h6>
                            <p class="vendor_location mb-1">
                                <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                <?php echo $datafood['localplace_name']; ?>, <?php echo $datafood['place_name']; ?>
                            </p>
                            <p class="vendor_contact mb-0">
                                <i class="fas fa-phone text-success me-1"></i>
                                <?php echo $datafood['vendor_contact']; ?>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Stock Status -->
                    <div class="stock_section mb-4">
                        <?php if ($remaining > 0) { ?>
                            <div class="d-flex align-items-center mb-3">
                                <span class="text-success me-2">
                                    <i class="fas fa-check-circle"></i> In Stock
                                </span>
                                <span class="text-muted">(<?php echo $remaining; ?> available)</span>
                            </div>
                            <button class="btn btn-primary btn-lg" onclick="Addtoorderdetails(<?php echo $datafood['food_id'] ?>)">
                                <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                            </button>
                        <?php } else { ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>Out of Stock
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reviews Section -->
<section class="reviews_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Customer Reviews</h2>
        </div>
        
        <div class="row">
            <div class="col-lg-12">
                <?php
                $selRating = "SELECT * FROM tbl_rating r INNER JOIN tbl_user u ON r.user_id=u.user_id WHERE r.food_id='" . $pid . "' ORDER BY r.rating_datetime DESC";
                $resRating = $Con->query($selRating);
                if($resRating->num_rows > 0) {
                ?>
                <div class="reviews_container">
                    <?php while ($dataRating = $resRating->fetch_assoc()) { ?>
                    <div class="review_item mb-4 p-4 border rounded">
                        <div class="review_header d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="reviewer_name mb-1"><?php echo $dataRating['user_name']; ?></h6>
                                <div class="review_rating">
                                    <?php
                                    for ($s = 1; $s <= 5; $s++) {
                                        if ($s <= $dataRating['rating_data']) {
                                            echo '<i class="fas fa-star text-warning"></i>';
                                        } else {
                                            echo '<i class="far fa-star text-warning"></i>';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                            <small class="text-muted"><?php echo date('M d, Y', strtotime($dataRating['rating_datetime'])); ?></small>
                        </div>
                        <p class="review_content mb-0"><?php echo $dataRating['rating_content']; ?></p>
                    </div>
                    <?php } ?>
                </div>
                <?php } else { ?>
                <div class="text-center py-5">
                    <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Reviews Yet</h5>
                    <p class="text-muted">Be the first to review this food item!</p>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<!-- Custom Styles -->
<style>
.food_detail_img img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 10px;
}

.gallery_thumbnails img {
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.gallery_thumbnails img:hover {
    border-color: #007bff;
    transform: scale(1.05);
}

.food_name {
    color: #333;
    font-weight: 700;
    margin-bottom: 1rem;
}

.price {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0;
}

.price_label {
    color: #6c757d;
    font-size: 0.9rem;
}

.rating_section .stars {
    font-size: 1.2rem;
}

.vendor_info {
    border-left: 4px solid #007bff;
}

.review_item {
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.review_item:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.review_rating {
    font-size: 0.9rem;
}

.btn-primary {
    background: linear-gradient(45deg, #007bff, #0056b3);
    border: none;
    padding: 12px 30px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,123,255,0.3);
}

.alert-danger {
    border-left: 4px solid #dc3545;
}

@media (max-width: 768px) {
    .food_detail_img img {
        height: 300px;
    }
    
    .price {
        font-size: 2rem;
    }
    
    .gallery_thumbnails {
        text-align: center;
    }
}
</style>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function Addtoorderdetails(pid) {
    $.ajax({
        url: "../Assets/AjaxPages/AjaxAddCart.php?pid=" + pid,
        success: function(result) {
            if(result.includes("Added")) {
                // Show success message with better styling
                showNotification("Item added to cart successfully!", "success");
            } else if(result.includes("Already")) {
                showNotification("Item already in cart!", "warning");
            } else {
                showNotification("Failed to add item to cart", "error");
            }
        },
        error: function() {
            showNotification("Error occurred while adding to cart", "error");
        }
    });
}

function changeImage(src) {
    document.getElementById('main_image').src = src;
}

function showNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'danger'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if(notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 3000);
}
</script>

<?php include("Footer.php"); ?>
