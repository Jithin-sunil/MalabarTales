<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST["btnsave"])) {
    $quantity = $_POST["txtqty"];
    $insQry = "INSERT INTO tbl_stock(stock_date, stock_qty, food_id) VALUES (curdate(), '" . $quantity . "', '" . $_GET["pid"] . "')";
    if ($Con->query($insQry)) {
?>
        <script>
            showNotification('Stock Added Successfully', "success");
            setTimeout(() => {
                window.location = 'Stock.php?pid=<?php echo $_GET["pid"]; ?>';
            }, 2000);
        </script>
    <?php
    }
}

if (isset($_GET["did"])) {
    $id = $_GET["did"];
    $delQry = "DELETE FROM tbl_stock WHERE stock_id='" . $id . "'";
    if ($Con->query($delQry)) {
    ?>
        <script>
            showNotification('Stock Entry Deleted', "success");
            setTimeout(() => {
                window.location = 'Stock.php?pid=<?php echo $_GET["pid"]; ?>';
            }, 2000);
        </script>
<?php
    }
}

$foodId = $_GET["pid"];

$selTotalStock = "SELECT SUM(stock_qty) as total_stock FROM tbl_stock WHERE food_id='" . $foodId . "'";
$resTotalStock = $Con->query($selTotalStock);
$dataTotalStock = $resTotalStock->fetch_assoc();
$totalStockAdded = $dataTotalStock['total_stock'] ? $dataTotalStock['total_stock'] : 0;

$selTotalSold = "SELECT SUM(orderdetails_qty) as total_sold FROM tbl_orderdetails WHERE food_id='" . $foodId . "' AND orderdetails_status > 0";
$resTotalSold = $Con->query($selTotalSold);
$dataTotalSold = $resTotalSold->fetch_assoc();
$totalStockSold = $dataTotalSold['total_sold'] ? $dataTotalSold['total_sold'] : 0;

$remainingStock = $totalStockAdded - $totalStockSold;
?>

<?php include("Header.php"); ?>

<!-- Manage Stock Section -->
<section class="manage_stock_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Manage Stock</h2>
            <p>Track and update stock for your food item</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="add_stock_card">
                    <h4><i class="fas fa-plus-circle"></i> Add Stock</h4>
                    <form id="addStockForm" name="form1" method="post" action="" class="add_stock_form">
                        <div class="form_group full_width">
                            <label for="txtqty"><i class="fas fa-boxes"></i> Quantity</label>
                            <input type="number" name="txtqty" id="txtqty" required autocomplete="off" placeholder="Enter stock quantity" min="1">
                        </div>

                        <div class="form_actions">
                            <button type="submit" name="btnsave" id="btnsubmit" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Stock
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="stock_history_section">
                    <h4><i class="fas fa-history"></i> Stock History</h4>
                    <?php
                    $i = 0;
                    $selQry = "SELECT * FROM tbl_stock WHERE food_id='" . $_GET["pid"] . "' ORDER BY stock_date DESC";
                    $res = $Con->query($selQry);
                    if ($res->num_rows > 0) {
                    ?>
                        <div class="history_table_container">
                            <table class="stock_history_table">
                                <thead>
                                    <tr>
                                        <th>Sl no</th>
                                        <th>Date</th>
                                        <th>Quantity</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($row = $res->fetch_assoc()) {
                                        $i++;
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo date('d M Y', strtotime($row["stock_date"])); ?></td>
                                            <td><?php echo $row["stock_qty"]; ?></td>
                                            <td>
                                                <a href="Stock.php?did=<?php echo $row["stock_id"]; ?>&pid=<?php echo $_GET["pid"]; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this stock entry?');">
                                                    <i class="fas fa-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="no_history">
                            <i class="fas fa-history"></i>
                            <h5>No Stock History Found</h5>
                            <p>Add your first stock entry above to get started.</p>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.manage_stock_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.add_stock_card,
.stock_summary_card,
.stock_history_section {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
    transition: transform 0.3s ease;
    overflow: hidden;
}

.add_stock_card:hover,
.stock_summary_card:hover,
.stock_history_section:hover {
    transform: translateY(-5px);
}

.add_stock_card h4,
.stock_summary_card h4,
.stock_history_section h4 {
    margin: 0;
    padding: 20px 30px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.add_stock_form {
    padding: 30px;
    max-width: 100%;
}

.form_group.full_width {
    margin-bottom: 25px;
}

.form_group label {
    display: block;
    margin-bottom: 8px;
    color: #333;
    font-weight: 500;
    font-size: 0.9rem;
}

.form_group input {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fff;
}

.form_group input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}

.form_actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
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
}

.btn-danger {
    background: #f44336;
    color: white;
    padding: 8px 15px;
    font-size: 0.9rem;
}

.btn-danger:hover {
    background: #d32f2f;
    transform: translateY(-2px);
    color: white;
    text-decoration: none;
}

.stock_summary_card {
    padding: 30px;
    text-align: center;
}

.summary_items {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.summary_item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
    border-left: 4px solid #6c757d;
}

.summary_item.highlight {
    border-left-color: #28a745;
    background: #d4edda;
}

.summary_label {
    font-weight: 600;
    color: #333;
}

.summary_value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #667eea;
}

.stock_history_section {
    padding: 30px;
}

.history_table_container {
    overflow-x: auto;
}

.stock_history_table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.stock_history_table th,
.stock_history_table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

.stock_history_table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
}

.no_history {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.no_history i {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 20px;
}

.no_history h5 {
    color: #333;
    margin-bottom: 10px;
    font-size: 1.3rem;
}

.no_history p {
    font-size: 1rem;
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
    .add_stock_card h4,
    .stock_summary_card h4,
    .stock_history_section h4 {
        padding: 15px 20px;
    }
    
    .add_stock_form,
    .stock_summary_card,
    .stock_history_section {
        padding: 20px;
    }
    
    .summary_items {
        gap: 15px;
    }
    
    .summary_item {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
    
    .form_actions {
        flex-direction: column;
        align-items: center;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
    
    .stock_history_table th,
    .stock_history_table td {
        padding: 10px 8px;
        font-size: 0.9rem;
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

    // Form validation
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('addStockForm');
        const inputs = form.querySelectorAll('input[required]');
        
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim() === '') {
                    this.style.borderColor = '#f44336';
                } else {
                    this.style.borderColor = '#4CAF50';
                }
            });
        });
    });
</script>

<?php include("Footer.php"); ?>