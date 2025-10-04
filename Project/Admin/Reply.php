<?php
include("../Assets/Connection/Connection.php");
session_start();

$complaintId = $_GET['cid'];

if (isset($_POST['btn_submit'])) {
    $reply = $_POST['txt_reply'];

    $upQry = "UPDATE tbl_complaint 
              SET complaint_reply = '" . $reply . "', complaint_status = 1 
              WHERE complaint_id = '" . $complaintId . "'";

    if ($Con->query($upQry)) {
?>
        <script>
            showNotification("Reply Sent Successfully!", "success");
            setTimeout(() => {
                window.location = 'ViewComplaint.php';
            }, 2000);
        </script>
<?php
    } else {
?>
        <script>
            showNotification("Failed to send reply.", "error");
        </script>
<?php
    }
}

$selComp = "SELECT c.*, u.user_name FROM tbl_complaint c 
            INNER JOIN tbl_user u ON c.user_id = u.user_id 
            WHERE c.complaint_id = '" . $complaintId . "'";
$resComp = $Con->query($selComp);
$dataComp = $resComp->fetch_assoc();
?>

<?php include("Header.php"); ?>

<!-- Reply to Complaint Section -->
<section class="reply_complaint_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Reply to Complaint</h2>
            <p>Respond to customer feedback</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="complaint_card">
                    <div class="complaint_header">
                        <h4><i class="fas fa-exclamation-triangle"></i> Complaint Details</h4>
                    </div>
                    
                    <div class="complaint_details">
                       
                    
                    <div class="reply_form_section">
                        <h5><i class="fas fa-reply"></i> Your Reply</h5>
                        <form id="replyForm" name="form1" method="post" action="" class="reply_form">
                            <div class="form_group full_width">
                                <textarea name="txt_reply" id="txt_reply" required rows="5" placeholder="Enter your reply here..." class="form-control"></textarea>
                            </div>

                            <div class="form_actions">
                                <button type="submit" name="btn_submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i> Submit Reply
                                </button>
                                <a href="ViewComplaint.php" class="btn btn-outline">
                                    <i class="fas fa-arrow-left"></i> Back to Complaints
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.reply_complaint_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.complaint_card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.complaint_card:hover {
    transform: translateY(-5px);
}

.complaint_header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px 30px;
    color: white;
    text-align: center;
}

.complaint_header h4 {
    margin: 0;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    justify-content: center;
}

.complaint_details {
    padding: 30px;
}

.detail_row {
    display: flex;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #e9ecef;
}

.detail_row:last-child {
    border-bottom: none;
}

.detail_label {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 150px;
    font-weight: 600;
    color: #333;
}

.detail_label i {
    width: 20px;
    color: #667eea;
    font-size: 1.1rem;
}

.detail_value {
    flex: 1;
    color: #666;
    font-size: 1rem;
    padding-left: 10px;
}

.reply_form_section {
    padding: 30px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
}

.reply_form_section h5 {
    margin-bottom: 20px;
    color: #333;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.reply_form {
    max-width: 100%;
}

.form_group.full_width {
    margin-bottom: 20px;
}

.form_group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fff;
    resize: vertical;
    min-height: 120px;
}

.form_group textarea:focus {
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

.btn-outline {
    background: transparent;
    color: #667eea;
    border: 2px solid #667eea;
}

.btn-outline:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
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
    .complaint_details {
        padding: 20px;
    }
    
    .detail_row {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .detail_label {
        min-width: auto;
    }
    
    .reply_form_section {
        padding: 20px;
    }
    
    .form_actions {
        flex-direction: column;
        align-items: center;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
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
    const form = document.getElementById('replyForm');
    const textarea = document.getElementById('txt_reply');
    
    textarea.addEventListener('blur', function() {
        if (this.value.trim() === '') {
            this.style.borderColor = '#f44336';
        } else {
            this.style.borderColor = '#4CAF50';
        }
    });
});
</script>

<?php include("Footer.php"); ?>
</body>
</html>