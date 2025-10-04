<?php
include("../Assets/Connection/Connection.php");
session_start();

// Get the maximum price from the database to set the slider's range
$maxPriceQry = "SELECT MAX(food_price) as max_price FROM tbl_food";
$maxPriceRes = $Con->query($maxPriceQry);
$maxPriceData = $maxPriceRes->fetch_assoc();
$maxPrice = $maxPriceData['max_price'] ? $maxPriceData['max_price'] : 100000; // Default to 100000 if no foods exist
?>

<?php include("Header.php"); ?>

<!-- Food List Section -->
<section class="food_list_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Food Menu</h2>
            <p>Discover delicious homemade food from local vendors</p>
        </div>
        
        <!-- Search and Filter Section -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-10">
                <div class="search_filter_card">
                    <form id="form1" name="form1" method="post" action="" class="search_filter_form">
                        <div class="search_row">
                            <div class="search_group">
                                <label for="txt_search"><i class="fas fa-search"></i> Search Food</label>
                                <input type="text" name="txt_search" id="txt_search" placeholder="Search by food name" onkeyup="ajaxSearch()">
                            </div>
                            
                            <div class="filter_group">
                                <label for="sel_category"><i class="fas fa-filter"></i> Category</label>
                                <select name="sel_category" id="sel_category" onchange="getSubcategory(this.value); ajaxSearch()">
                                    <option value="">--Select Category--</option>
                                    <?php
                                    $catQry = "SELECT * FROM tbl_category";
                                    $catRes = $Con->query($catQry);
                                    while ($catData = $catRes->fetch_assoc()) {
                                        echo "<option value='" . $catData['category_id'] . "'>" . $catData['category_name'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="filter_group">
                                <label for="sel_subcategory"><i class="fas fa-tags"></i> Subcategory</label>
                                <select name="sel_subcategory" id="sel_subcategory" onchange="ajaxSearch()">
                                    <option value="">--Select Subcategory--</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Food List Display -->
        <div class="row">
            <div class="col-12">
                <div class="food_list_container">
                    <div id="food_list" class="food_grid">
                        <!-- Food data will be loaded here by AJAX -->
                        <div class="loading_placeholder">
                            <i class="fas fa-spinner fa-spin"></i>
                            <p>Loading delicious food items...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.food_list_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.search_filter_card {
    background: #ffffff2b;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 30px;
    margin-bottom: 30px;
    transition: transform 0.3s ease;
}

.search_filter_card:hover {
    transform: translateY(-5px);
}

.search_filter_form {
    max-width: 100%;
}

.search_row {
    display: flex;
    gap: 20px;
    align-items: end;
}

.search_group,
.filter_group {
    flex: 1;
    position: relative;
}

.search_group label,
.filter_group label {
    display: block;
    margin-bottom: 8px;
    color: #333;
    font-weight: 500;
    font-size: 0.9rem;
}

.search_group input,
.filter_group select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fff;
}

.search_group input:focus,
.filter_group select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}

.food_list_container {
    background: #ffffff2b;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 30px;
    min-height: 400px;
}

.food_grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 30px;
    padding: 20px 0;
}

.food_card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.food_card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

.food_image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-bottom: 1px solid #e9ecef;
}

.food_content {
    padding: 20px;
}

.food_title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
    line-height: 1.4;
}

.food_description {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 15px;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.food_price {
    font-size: 1.3rem;
    font-weight: 700;
    color: #667eea;
    margin-bottom: 15px;
}

.food_actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.btn_add_cart {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn_add_cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn_add_cart:disabled {
    background: #ccc;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.vendor_info {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #666;
    font-size: 0.8rem;
    margin-bottom: 10px;
}

.vendor_info i {
    color: #667eea;
}

.food_rating {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 15px;
}

.food_rating i {
    color: #ffc107;
    font-size: 0.9rem;
}

.rating_text {
    font-size: 0.8rem;
    color: #666;
    margin-left: 5px;
}

.btn_view_details {
    background: #f8f9fa;
    color: #667eea;
    border: 2px solid #667eea;
    padding: 8px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    flex: 1;
}

.btn_view_details:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
    text-decoration: none;
}

.loading_placeholder {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.loading_placeholder i {
    font-size: 3rem;
    color: #667eea;
    margin-bottom: 20px;
}

.no_foods {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.no_foods i {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 20px;
}

.no_foods h4 {
    color: #333;
    margin-bottom: 10px;
}

.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 20px;
    border-radius: 10px;
    color: white;
    font-weight: 500;
    z-index: 1000;
    transform: translateX(400px);
    transition: transform 0.3s ease;
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 300px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.notification.show {
    transform: translateX(0);
}

.notification.success {
    background: linear-gradient(135deg, #4CAF50, #45a049);
}

.notification.error {
    background: linear-gradient(135deg, #f44336, #d32f2f);
}

@media (max-width: 768px) {
    .search_row {
        flex-direction: column;
        gap: 15px;
    }
    
    .food_grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .search_filter_card,
    .food_list_container {
        padding: 20px;
    }
}
</style>

<script src="../Assets/JQ/JQuery.js"></script>
<script>
function Addtoorderdetails(pid) {
    $.ajax({
        url: "../Assets/AjaxPages/AjaxAddCart.php?pid=" + pid,
        success: function(result) {
            showNotification(result, "success");
        },
        error: function() {
            showNotification("Failed to add item to cart", "error");
        }
    });
}

function getSubcategory(did) {
    $.ajax({
        url: "../Assets/AjaxPages/AjaxSubcategory.php?did=" + did,
        success: function(html) {
            $("#sel_subcategory").html(html);
        }
    });
}

function ajaxSearch() {
    var search = document.getElementById("txt_search").value;
    var category = document.getElementById("sel_category").value;
    var subcategory = document.getElementById("sel_subcategory").value;

    $.ajax({
        url: "../Assets/AjaxPages/AjaxSearchfood.php",
        data: {
            search: search,
            category: category,
            subcategory: subcategory,
        },
        success: function(response) {
            $("#food_list").html(response);
        },
        error: function() {
            $("#food_list").html('<div class="no_foods"><i class="fas fa-exclamation-triangle"></i><h4>Error Loading Foods</h4><p>Please try again later.</p></div>');
        }
    });
}

// Notification system
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Initial load of all foods when the page is ready
document.addEventListener('DOMContentLoaded', function() {
    ajaxSearch();
});
</script>

<?php include("Footer.php"); ?>