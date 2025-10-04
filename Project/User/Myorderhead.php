<?php
include("../Assets/Connection/Connection.php");
session_start();
?>

<?php include("Header.php"); ?>

<!-- My Orders Section -->
<section class="my_orders_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>My Orders</h2>
            <p>Track your order history and status</p>
        </div>
        
        <div class="orders_container">
            <?php
            $selorderheads = "SELECT * FROM tbl_orderhead WHERE user_id = '" . $_SESSION['uid'] . "' ORDER BY orderhead_id DESC";
            $orderheadResult = $Con->query($selorderheads);

            if ($orderheadResult->num_rows > 0) {
                while ($orderheadData = $orderheadResult->fetch_assoc()) {
            ?>
                <div class="order_card">
                    <div class="order_header">
                        <div class="order_info">
                            <h3><i class="fas fa-receipt"></i> Order #<?php echo $orderheadData['orderhead_id']; ?></h3>
                            <p class="order_date"><i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($orderheadData['orderhead_date'])); ?></p>
                        </div>
                        <div class="order_status">
                            <?php
                            $statusClass = '';
                            $statusText = '';
                            $statusIcon = '';
                            
                            if ($orderheadData['orderhead_status'] == 1) {
                                $statusClass = 'status_pending';
                                $statusText = 'Payment Pending';
                                $statusIcon = 'fas fa-clock';
                            } else if ($orderheadData['orderhead_status'] == 2) {
                                $statusClass = 'status_confirmed';
                                $statusText = 'Payment Completed';
                                $statusIcon = 'fas fa-check-circle';
                            } else if ($orderheadData['orderhead_status'] == 3) {
                                $statusClass = 'status_processing';
                                $statusText = 'Food Packed';
                                $statusIcon = 'fas fa-box';
                            } else if ($orderheadData['orderhead_status'] == 4) {
                                $statusClass = 'status_shipped';
                                $statusText = 'Food Shipped';
                                $statusIcon = 'fas fa-shipping-fast';
                            } else if ($orderheadData['orderhead_status'] == 5) {
                                $statusClass = 'status_out_for_delivery';
                                $statusText = 'Out for Delivery';
                                $statusIcon = 'fas fa-truck';
                            } else if ($orderheadData['orderhead_status'] == 6) {
                                $statusClass = 'status_delivered';
                                $statusText = 'Delivered';
                                $statusIcon = 'fas fa-check-double';
                            } else {
                                $statusClass = 'status_unknown';
                                $statusText = 'Unknown Status';
                                $statusIcon = 'fas fa-question';
                            }
                            ?>
                            <span class="status_badge <?php echo $statusClass; ?>">
                                <i class="<?php echo $statusIcon; ?>"></i>
                                <?php echo $statusText; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="order_items">
                        <div class="items_header">
                            <h4><i class="fas fa-list"></i> Order Items</h4>
                        </div>
                        
                        <div class="items_list">
                            <?php
                            $selorderdetailsItems = "SELECT * FROM tbl_orderdetails c 
                                            INNER JOIN tbl_food p ON p.food_id = c.food_id 
                                            INNER JOIN tbl_vendor s ON s.vendor_id = p.vendor_id 
                                            WHERE c.orderhead_id = '" . $orderheadData['orderhead_id'] . "'";
                            $orderdetailsResult = $Con->query($selorderdetailsItems);
                            $i = 0;
                            
                            while ($orderdetailsData = $orderdetailsResult->fetch_assoc()) {
                                $i++;
                            ?>
                                <div class="order_item">
                                    <div class="item_image">
                                        <img src="../Assets/Files/food/Gallery/<?php echo $orderdetailsData['food_photo']; ?>" alt="<?php echo $orderdetailsData['food_name']; ?>">
                                    </div>
                                    
                                    <div class="item_details">
                                        <h5><?php echo $orderdetailsData['food_name']; ?></h5>
                                        <p class="vendor_info">
                                            <i class="fas fa-store"></i>
                                            <?php echo $orderdetailsData['vendor_name']; ?>
                                        </p>
                                        <p class="vendor_email">
                                            <i class="fas fa-envelope"></i>
                                            <?php echo $orderdetailsData['vendor_email']; ?>
                                        </p>
                                    </div>
                                    
                                    <div class="item_quantity">
                                        <span class="qty_label">Qty:</span>
                                        <span class="qty_value"><?php echo $orderdetailsData['orderdetails_qty']; ?></span>
                                    </div>
                                    
                                    <div class="item_price">
                                        <span class="price_label">Price:</span>
                                        <span class="price_value">₹<?php echo $orderdetailsData['food_price']; ?></span>
                                    </div>
                                    
                                    <div class="item_total">
                                        <span class="total_label">Total:</span>
                                        <span class="total_value">₹<?php echo round($orderdetailsData['food_price'] * $orderdetailsData['orderdetails_qty'], 2); ?></span>
                                    </div>
                                    
                                    <div class="item_actions">
                                        <?php
                                        if ($orderheadData['orderhead_status'] == 6) {
                                            echo '<a href="Rating.php?pid=' . $orderdetailsData['food_id'] . '" class="btn_rate">
                                                    <i class="fas fa-star"></i> Rate Food
                                                  </a>';
                                        } 
                                        ?>
                                        <a href="Invoice.php?bid=<?php echo $orderheadData['orderhead_id']?>" class="btn_invoice">
                                            <i class="fas fa-file-invoice"></i> View Invoice
                                        </a>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                    
                    <div class="order_footer">
                        <div class="order_total">
                            <span class="total_label">Grand Total:</span>
                            <span class="total_amount">₹<?php echo $orderheadData['orderhead_amount']; ?></span>
                        </div>
                    </div>
                </div>
            <?php
                }
            } else {
            ?>
                <div class="no_orders">
                    <i class="fas fa-shopping-bag"></i>
                    <h4>No Orders Found</h4>
                    <p>You haven't placed any orders yet.</p>
                    <a href="Viewfoods.php" class="btn btn-primary">
                        <i class="fas fa-utensils"></i> Start Shopping
                    </a>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</section>

<style>
.my_orders_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.orders_container {
    max-width: 1000px;
    margin: 0 auto;
}

.order_card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
    overflow: hidden;
    transition: transform 0.3s ease;
}

.order_card:hover {
    transform: translateY(-5px);
}

.order_header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 25px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.order_info h3 {
    margin: 0 0 5px 0;
    font-size: 1.3rem;
    font-weight: 600;
}

.order_info h3 i {
    margin-right: 10px;
}

.order_date {
    margin: 0;
    opacity: 0.9;
    font-size: 0.9rem;
}

.order_date i {
    margin-right: 8px;
}

.status_badge {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
}

.status_pending { background: #ffc107; color: #000; }
.status_confirmed { background: #17a2b8; color: white; }
.status_processing { background: #fd7e14; color: white; }
.status_shipped { background: #6f42c1; color: white; }
.status_out_for_delivery { background: #20c997; color: white; }
.status_delivered { background: #28a745; color: white; }
.status_unknown { background: #6c757d; color: white; }

.order_items {
    padding: 30px;
}

.items_header {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e9ecef;
}

.items_header h4 {
    margin: 0;
    color: #333;
    font-size: 1.1rem;
    font-weight: 600;
}

.items_header h4 i {
    margin-right: 10px;
    color: #667eea;
}

.items_list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.order_item {
    display: grid;
    grid-template-columns: 80px 1fr auto auto auto auto;
    gap: 20px;
    align-items: center;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 15px;
    border: 1px solid #e9ecef;
}

.item_image img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #e9ecef;
}

.item_details h5 {
    margin: 0 0 8px 0;
    color: #333;
    font-size: 1.1rem;
    font-weight: 600;
}

.vendor_info,
.vendor_email {
    margin: 4px 0;
    color: #666;
    font-size: 0.9rem;
}

.vendor_info i,
.vendor_email i {
    margin-right: 6px;
    color: #667eea;
    width: 12px;
}

.item_quantity,
.item_price,
.item_total {
    text-align: center;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.qty_label,
.price_label,
.total_label {
    font-size: 0.8rem;
    color: #666;
    font-weight: 500;
}

.qty_value,
.price_value,
.total_value {
    font-weight: 600;
    color: #333;
}

.total_value {
    font-size: 1.1rem;
    color: #667eea;
}

.item_actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.btn_rate,
.btn_invoice {
    padding: 8px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 6px;
    justify-content: center;
}

.btn_rate {
    background: #ffc107;
    color: #000;
}

.btn_rate:hover {
    background: #e0a800;
    color: #000;
    text-decoration: none;
    transform: translateY(-1px);
}

.btn_invoice {
    background: #6c757d;
    color: white;
}

.btn_invoice:hover {
    background: #5a6268;
    color: white;
    text-decoration: none;
    transform: translateY(-1px);
}

.order_footer {
    background: #f8f9fa;
    padding: 20px 30px;
    border-top: 1px solid #e9ecef;
}

.order_total {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.total_label {
    font-size: 1.2rem;
    font-weight: 600;
    color: #333;
}

.total_amount {
    font-size: 1.5rem;
    font-weight: 700;
    color: #667eea;
}

.no_orders {
    text-align: center;
    padding: 80px 20px;
    color: #666;
}

.no_orders i {
    font-size: 5rem;
    color: #ddd;
    margin-bottom: 30px;
}

.no_orders h4 {
    color: #333;
    margin-bottom: 15px;
    font-size: 1.5rem;
}

.no_orders p {
    margin-bottom: 30px;
    font-size: 1.1rem;
}

.btn {
    padding: 12px 30px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    border: none;
    cursor: pointer;
    font-size: 1rem;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    color: white;
    text-decoration: none;
}

@media (max-width: 768px) {
    .order_header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .order_item {
        grid-template-columns: 1fr;
        gap: 15px;
        text-align: center;
    }
    
    .item_actions {
        flex-direction: row;
        justify-content: center;
    }
    
    .order_items {
        padding: 20px;
    }
    
    .order_footer {
        padding: 15px 20px;
    }
}
</style>

<?php include("Footer.php"); ?>