<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_GET['del_id'])) {
    $complaintId = $_GET['del_id'];
    $delQry = "DELETE FROM tbl_complaint WHERE complaint_id = '" . $complaintId . "' AND user_id = '" . $_SESSION['uid'] . "'";
    if ($Con->query($delQry)) {
        header("Location: Complaint.php");
        exit();
    }
}

if (isset($_POST['btn_submit'])) {
    $title = $_POST['txt_title'];
    $content = $_POST['txt_content'];
    $userId = $_SESSION['uid'];

    $insQry = "INSERT INTO tbl_complaint(complaint_title, complaint_content, user_id, complaint_date) 
               VALUES ('" . $title . "', '" . $content . "', '" . $userId . "', curdate())";
               
    if ($Con->query($insQry)) {
        echo "<script>showNotification('Complaint Submitted Successfully!', 'success'); setTimeout(() => { window.location='Complaint.php'; }, 2000);</script>";
    } else {
        echo "<script>showNotification('Failed to Submit Complaint', 'error');</script>";
    }
}
?>

<?php include("Header.php"); ?>

<!-- Complaint Section -->
<section class="complaint_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>My Complaints</h2>
            <p>Submit a new complaint or view your existing complaints</p>
        </div>
        
        <!-- New Complaint Form -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <div class="complaint_form_card">
                    <h3><i class="fas fa-plus-circle"></i> File a New Complaint</h3>
                    <form id="form1" name="form1" method="post" action="" class="complaint_form">
                        <div class="form_group">
                            <label for="txt_title"><i class="fas fa-heading"></i> Complaint Title</label>
                            <input type="text" name="txt_title" id="txt_title" required placeholder="Enter complaint title">
                        </div>
                        
                        <div class="form_group">
                            <label for="txt_content"><i class="fas fa-comment"></i> Complaint Details</label>
                            <textarea name="txt_content" id="txt_content" required rows="4" placeholder="Describe your complaint in detail"></textarea>
                        </div>
                        
                        <div class="form_actions">
                            <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Submit Complaint
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Existing Complaints -->
        <div class="row">
            <div class="col-12">
                <div class="complaints_list_card">
                    <h3><i class="fas fa-list"></i> My Complaints History</h3>
                    <div class="complaints_table">
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_complaint WHERE user_id = '" . $_SESSION['uid'] . "' ORDER BY complaint_date DESC";
                        $result = $Con->query($selQry);
                        
                        if ($result->num_rows > 0) {
                        ?>
                        <div class="table-responsive">
                            <table class="complaints_table">
                                <thead>
                                    <tr>
                                        <th>SI.NO</th>
                                        <th>Date</th>
                                        <th>Title</th>
                                        <th>Content</th>
                                        <th>Status</th>
                                        <th>Reply</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($data = $result->fetch_assoc()) {
                                        $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i ?></td>
                                        <td><?php echo date('d M Y', strtotime($data['complaint_date'])) ?></td>
                                        <td><?php echo $data['complaint_title'] ?></td>
                                        <td><?php echo substr($data['complaint_content'], 0, 50) . (strlen($data['complaint_content']) > 50 ? '...' : '') ?></td>
                                        <td>
                                            <?php if ($data['complaint_status'] == 0) { ?>
                                                <span class="status_pending">Pending</span>
                                            <?php } else { ?>
                                                <span class="status_replied">Replied</span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <?php
                                            if ($data['complaint_status'] == 0) {
                                                echo "Not Replied Yet";
                                            } else {
                                                echo $data['complaint_reply'];
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="Complaint.php?del_id=<?php echo $data['complaint_id'] ?>" 
                                               onclick="return confirm('Are you sure you want to delete this complaint?');" 
                                               class="btn_delete">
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
                        <div class="no_complaints">
                            <i class="fas fa-inbox"></i>
                            <h4>No Complaints Found</h4>
                            <p>You haven't submitted any complaints yet.</p>
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.complaint_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.complaint_form_card,
.complaints_list_card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 40px;
    margin-bottom: 30px;
    transition: transform 0.3s ease;
}

.complaint_form_card:hover,
.complaints_list_card:hover {
    transform: translateY(-5px);
}

.complaint_form_card h3,
.complaints_list_card h3 {
    color: #333;
    margin-bottom: 30px;
    font-size: 1.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.complaint_form_card h3 i,
.complaints_list_card h3 i {
    color: #667eea;
}

.complaint_form {
    max-width: 100%;
}

.form_group {
    margin-bottom: 25px;
}

.form_group label {
    display: block;
    margin-bottom: 8px;
    color: #333;
    font-weight: 500;
    font-size: 0.9rem;
}

.form_group input,
.form_group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fff;
}

.form_group input:focus,
.form_group textarea:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}

.form_group textarea {
    resize: vertical;
    min-height: 120px;
}

.form_actions {
    display: flex;
    justify-content: center;
    margin-top: 30px;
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

.complaints_table {
    overflow-x: auto;
}

.complaints_table table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.complaints_table th,
.complaints_table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

.complaints_table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
}

.complaints_table tr:hover {
    background: #f8f9fa;
}

.status_pending {
    background: #ffc107;
    color: #000;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.status_replied {
    background: #28a745;
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.btn_delete {
    background: #dc3545;
    color: white;
    padding: 6px 12px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 0.8rem;
    transition: all 0.3s ease;
}

.btn_delete:hover {
    background: #c82333;
    color: white;
    text-decoration: none;
    transform: translateY(-1px);
}

.no_complaints {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.no_complaints i {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 20px;
}

.no_complaints h4 {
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
    .complaint_form_card,
    .complaints_list_card {
        padding: 30px 20px;
    }
    
    .complaints_table {
        font-size: 0.9rem;
    }
    
    .complaints_table th,
    .complaints_table td {
        padding: 10px 8px;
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

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('form1');
    const inputs = form.querySelectorAll('input[required], textarea[required]');
    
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