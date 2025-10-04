<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

if (isset($_GET['aid'])) {
    $vendor_id = $_GET['aid'];
    $upQry = "UPDATE tbl_vendor SET vendor_status=1 WHERE vendor_id='" . $vendor_id . "'";
    if ($Con->query($upQry)) {
?>
        <script>
            showNotification("Vendor Verified Successfully!", "success");
            setTimeout(() => {
                window.location = "vendorVerification.php";
            }, 2000);
        </script>
<?php
    }
}

if (isset($_GET['rid'])) {
    $vendor_id = $_GET['rid'];
    $upQry = "UPDATE tbl_vendor SET vendor_status=2 WHERE vendor_id='" . $vendor_id . "'";
    if ($Con->query($upQry)) {
?>
        <script>
            showNotification("Vendor Rejected Successfully!", "error");
            setTimeout(() => {
                window.location = "vendorVerification.php";
            }, 2000);
        </script>
<?php
    }
}
?>

<!-- Vendor Verification Section -->
<section class="vendor_verification_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Vendor Verification</h2>
            <p>Manage vendor registrations and approvals</p>
        </div>
        
        <!-- Pending Vendors -->
        <div class="table-container card p-4 shadow-sm mb-4">
            <h4 class="mb-3 text-primary"><i class="fas fa-clock"></i> Pending Vendor Verifications</h4>
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-warning">
                        <tr>
                            <th style="width:80px;">SI.NO</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Address</th>
                            <th>Place</th>
                            <th>Local Place</th>
                            <th style="width:100px;">Logo</th>
                            <th style="width:100px;">Proof</th>
                            <th style="width:150px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_vendor s
                                   INNER JOIN tbl_localplace p ON s.localplace_id=p.localplace_id 
                                   INNER JOIN tbl_place d ON p.place_id=d.place_id 
                                   WHERE s.vendor_status=0 ORDER BY s.vendor_id DESC";
                        $row = $Con->query($selQry);
                        if ($row->num_rows > 0) {
                            while ($data = $row->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $data['vendor_name']; ?></td>
                            <td><?php echo $data['vendor_email']; ?></td>
                            <td><?php echo $data['vendor_contact']; ?></td>
                            <td><?php echo $data['vendor_address']; ?></td>
                            <td><?php echo $data['place_name']; ?></td>
                            <td><?php echo $data['localplace_name']; ?></td>
                            <td><img src="../Assets/Files/vendor/Logo/<?php echo $data['vendor_logo']; ?>" width="80" height="80" class="rounded" alt="Logo"></td>
                            <td><img src="../Assets/Files/vendor/Proof/<?php echo $data['vendor_proof']; ?>" width="80" height="80" class="rounded" alt="Proof"></td>
                            <td>
                                <a href="vendorVerification.php?aid=<?php echo $data['vendor_id']; ?>" 
                                   class="btn btn-success btn-sm" onclick="return confirm('Are you sure you want to accept this vendor?')">
                                    <i class="fas fa-check"></i> Accept
                                </a>
                                <a href="vendorVerification.php?rid=<?php echo $data['vendor_id']; ?>" 
                                   class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to reject this vendor?')">
                                    <i class="fas fa-times"></i> Reject
                                </a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                        ?>
                        <tr><td colspan="10" class="text-muted">No Pending Vendors</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Accepted Vendors -->
        <div class="table-container card p-4 shadow-sm mb-4">
            <h4 class="mb-3 text-success"><i class="fas fa-check-circle"></i> Accepted Vendors</h4>
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-success">
                        <tr>
                            <th style="width:80px;">SI.NO</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Address</th>
                            <th>Place</th>
                            <th>Local Place</th>
                            <th style="width:100px;">Logo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $j = 0;
                        $selQryAccepted = "SELECT * FROM tbl_vendor s
                                           INNER JOIN tbl_localplace p ON s.localplace_id=p.localplace_id 
                                           INNER JOIN tbl_place d ON p.place_id=d.place_id 
                                           WHERE s.vendor_status=1 ORDER BY s.vendor_id DESC";
                        $rowAccepted = $Con->query($selQryAccepted);
                        if ($rowAccepted->num_rows > 0) {
                            while ($dataAccepted = $rowAccepted->fetch_assoc()) {
                                $j++;
                        ?>
                        <tr>
                            <td><?php echo $j; ?></td>
                            <td><?php echo $dataAccepted['vendor_name']; ?></td>
                            <td><?php echo $dataAccepted['vendor_email']; ?></td>
                            <td><?php echo $dataAccepted['vendor_contact']; ?></td>
                            <td><?php echo $dataAccepted['vendor_address']; ?></td>
                            <td><?php echo $dataAccepted['place_name']; ?></td>
                            <td><?php echo $dataAccepted['localplace_name']; ?></td>
                            <td><img src="../Assets/Files/vendor/Logo/<?php echo $dataAccepted['vendor_logo']; ?>" width="80" height="80" class="rounded" alt="Logo"></td>
                        </tr>
                        <?php
                            }
                        } else {
                        ?>
                        <tr><td colspan="8" class="text-muted">No Accepted Vendors</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Rejected Vendors -->
        <div class="table-container card p-4 shadow-sm">
            <h4 class="mb-3 text-danger"><i class="fas fa-times-circle"></i> Rejected Vendors</h4>
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-danger">
                        <tr>
                            <th style="width:80px;">SI.NO</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Address</th>
                            <th>Place</th>
                            <th>Local Place</th>
                            <th style="width:100px;">Logo</th>
                            <th style="width:100px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $k = 0;
                        $selQryRejected = "SELECT * FROM tbl_vendor s
                                           INNER JOIN tbl_localplace p ON s.localplace_id=p.localplace_id 
                                           INNER JOIN tbl_place d ON p.place_id=d.place_id 
                                           WHERE s.vendor_status=2 ORDER BY s.vendor_id DESC";
                        $rowRejected = $Con->query($selQryRejected);
                        if ($rowRejected->num_rows > 0) {
                            while ($dataRejected = $rowRejected->fetch_assoc()) {
                                $k++;
                        ?>
                        <tr>
                            <td><?php echo $k; ?></td>
                            <td><?php echo $dataRejected['vendor_name']; ?></td>
                            <td><?php echo $dataRejected['vendor_email']; ?></td>
                            <td><?php echo $dataRejected['vendor_contact']; ?></td>
                            <td><?php echo $dataRejected['vendor_address']; ?></td>
                            <td><?php echo $dataRejected['place_name']; ?></td>
                            <td><?php echo $dataRejected['localplace_name']; ?></td>
                            <td><img src="../Assets/Files/vendor/Logo/<?php echo $dataRejected['vendor_logo']; ?>" width="80" height="80" class="rounded" alt="Logo"></td>
                            <td>
                                <a href="vendorVerification.php?aid=<?php echo $dataRejected['vendor_id']; ?>" 
                                   class="btn btn-success btn-sm" onclick="return confirm('Accept this rejected vendor?')">
                                    <i class="fas fa-check"></i> Accept
                                </a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                        ?>
                        <tr><td colspan="9" class="text-muted">No Rejected Vendors</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<style>
.vendor_verification_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.table-container {
    width: 100%;
    margin-bottom: 30px;
}

.table-container h4 {
    margin-bottom: 20px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
    border: 1px solid #dee2e6;
}

.table td {
    vertical-align: middle;
    border: 1px solid #dee2e6;
}

.table img {
    object-fit: cover;
}

.btn {
    padding: 8px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border: none;
    cursor: pointer;
    font-size: 0.9rem;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover {
    background: #218838;
    transform: translateY(-1px);
    color: white;
    text-decoration: none;
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-danger:hover {
    background: #c82333;
    transform: translateY(-1px);
    color: white;
    text-decoration: none;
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
    .table th,
    .table td {
        padding: 10px 5px;
        font-size: 0.85rem;
    }
    
    .btn {
        padding: 6px 12px;
        font-size: 0.8rem;
    }
    
    .table-container {
        margin: 0 10px;
    }
}
</style>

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