<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_GET['orderhead_id']) && isset($_GET['status'])) {
    $bid = $_GET['orderhead_id'];
    $newStatus = $_GET['status'];

    $updateQry = "UPDATE tbl_orderhead SET orderhead_status = '" . $newStatus . "' WHERE orderhead_id = '" . $bid . "'";
    
    if ($Con->query($updateQry)) {
        ?>
        <script>
            showNotification("Order Status Updated Successfully!", "success");
            setTimeout(() => {
                window.location = "ViewBooking.php";
            }, 2000);
        </script>
        <?php
    }
}
?>

<?php include("Header.php"); ?>

<!-- View Orders Section -->
<section class="view_orders_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Received Orders</h2>
            <p>Manage and track your incoming orders</p>
        </div>
        
        <div class="orders_container">
            <?php
            $selorderheads = "SELECT *  FROM tbl_orderhead b 
                            INNER JOIN tbl_orderdetails c ON c.orderhead_id = b.orderhead_id
                            INNER JOIN tbl_food p ON p.food_id = c.food_id
                            INNER JOIN tbl_user u ON u.user_id = b.user_id
                            WHERE p.vendor_id = '" . $_SESSION['sid'] . "' 
                            GROUP BY b.orderhead_id
                            ORDER BY b.orderhead_id DESC";
            
            $orderheadResult = $Con->query($selorderheads);

            if ($orderheadResult->num_rows > 0) {
                while ($orderheadData = $orderheadResult->fetch_assoc()) {
            ?>
                <div class="order_card">
                    <div class="order_header">
                        <div class="order_info">
                            <h3><i class="fas fa-receipt"></i> Order ID: #<?php echo $orderheadData['orderhead_id']; ?></h3>
                            <p class="customer_info">
                                <i class="fas fa-user"></i> <strong>Customer:</strong> <?php echo $orderheadData['user_name']; ?><br>
                                <i class="fas fa-envelope"></i> <strong>Email:</strong> <?php echo $orderheadData['user_email']; ?><br>
                                <i class="fas fa-calendar"></i> <strong>Date:</strong> <?php echo date('d M Y', strtotime($orderheadData['orderhead_date'])); ?>
                            </p>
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
                                            WHERE c.orderhead_id = '" . $orderheadData['orderhead_id'] . "' AND p.vendor_id = '" . $_SESSION['sid'] . "'";
                            
                            $orderdetailsResult = $Con->query($selorderdetailsItems);
                            $i = 0;
                            $vendorTotal = 0;
                            while ($orderdetailsData = $orderdetailsResult->fetch_assoc()) {
                                $i++;
                                $itemTotal = $orderdetailsData['food_price'] * $orderdetailsData['orderdetails_qty'];
                                $vendorTotal += $itemTotal;
                            ?>
                                <div class="order_item">
                                    <div class="item_image">
                                        <img src="../Assets/Files/food/photo/<?php echo $orderdetailsData['food_photo']; ?>" alt="<?php echo $orderdetailsData['food_name']; ?>">
                                    </div>
                                    
                                    <div class="item_details">
                                        <h5><?php echo $orderdetailsData['food_name']; ?></h5>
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
                                        <span class="total_value">₹<?php echo round($itemTotal, 2); ?></span>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                        
                        <div class="subtotal_row">
                            <span class="subtotal_label">Your Subtotal:</span>
                            <span class="subtotal_value">₹<?php echo round($vendorTotal, 2); ?></span>
                        </div>
                    </div>
                    
                    <div class="order_footer">
                        <div class="status_section">
                            <strong>Order Status:</strong>
                            <?php
                            $status = $orderheadData['orderhead_status'];
                            $statusClass = '';
                            $statusText = '';
                            $statusIcon = '';
                            
                            if ($status == 1) {
                                $statusClass = 'status_pending';
                                $statusText = 'Payment Pending';
                                $statusIcon = 'fas fa-clock';
                            } else if ($status == 2) {
                                $statusClass = 'status_confirmed';
                                $statusText = 'Payment Completed';
                                $statusIcon = 'fas fa-check-circle';
                            } else if ($status == 3) {
                                $statusClass = 'status_processing';
                                $statusText = 'Order Packed';
                                $statusIcon = 'fas fa-box';
                            } else if ($status == 4) {
                                $statusClass = 'status_shipped';
                                $statusText = 'Order Shipped';
                                $statusIcon = 'fas fa-shipping-fast';
                            } else if ($status == 5) {
                                $statusClass = 'status_out_for_delivery';
                                $statusText = 'Out for Delivery';
                                $statusIcon = 'fas fa-truck';
                            } else if ($status == 6) {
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
                            
                            <?php if ($status < 6): ?>
                                <?php
                                $nextStatus = $status + 1;
                                $nextAction = '';
                                if ($nextStatus == 3) $nextAction = 'Pack Order';
                                elseif ($nextStatus == 4) $nextAction = 'Ship Order';
                                elseif ($nextStatus == 5) $nextAction = 'Out for Delivery';
                                elseif ($nextStatus == 6) $nextAction = 'Mark as Delivered';
                                ?>
                                <a href="ViewBooking.php?orderhead_id=<?php echo $orderheadData['orderhead_id']; ?>&status=<?php echo $nextStatus; ?>" class="btn btn-primary">
                                    <i class="fas fa-forward"></i> <?php echo $nextAction; ?>
                                </a>
                            <?php endif; ?>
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
                    <p>You haven't received any orders yet.</p>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</section>

<style>
.view_orders_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.orders_container {
    max-width: 1200px;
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
    padding: 30px;
}

.order_info h3 {
    margin: 0 0 15px 0;
    font-size: 1.5rem;
    font-weight: 600;
}

.order_info h3 i {
    margin-right: 10px;
}

.customer_info {
    margin: 0;
    font-size: 1rem;
    line-height: 1.6;
}

.customer_info i {
    margin-right: 8px;
    width: 16px;
}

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
    font-size: 1.2rem;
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
    grid-template-columns: 80px 1fr auto auto auto;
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
    margin: 0 0 5px 0;
    color: #333;
    font-size: 1.1rem;
    font-weight: 600;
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

.subtotal_row {
    margin-top: 20px;
    padding: 15px;
    background: #e9ecef;
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 600;
    font-size: 1.1rem;
}

.subtotal_label {
    color: #333;
}

.subtotal_value {
    color: #667eea;
}

.order_footer {
    background: #f8f9fa;
    padding: 20px 30px;
    border-top: 1px solid #e9ecef;
}

.status_section {
    display: flex;
    flex-direction: column;
    gap: 15px;
    align-items: flex-start;
}

.status_section strong {
    color: #333;
    font-size: 1.1rem;
    margin-bottom: 10px;
}

.status_badge {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
}

.status_pending { background: #ffc107; color: #000; }
.status_confirmed { background: #17a2b8; color: white; }
.status_processing { background: #fd7e14; color: white; }
.status_shipped { background: #6f42c1; color: white; }
.status_out_for_delivery { background: #20c997; color: white; }
.status_delivered { background: #28a745; color: white; }
.status_unknown { background: #6c757d; color: white; }

.btn {
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    color: white;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    color: white;
    text-decoration: none;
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
    .order_header {
        padding: 20px;
    }
    
    .order_info h3 {
        font-size: 1.3rem;
    }
    
    .order_items {
        padding: 20px;
    }
    
    .order_item {
        grid-template-columns: 1fr;
        gap: 15px;
        text-align: center;
    }
    
    .subtotal_row {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
    
    .status_section {
        align-items: center;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script src="../Assets/JQ/jQuery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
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
</script>

<?php include("Footer.php"); ?>