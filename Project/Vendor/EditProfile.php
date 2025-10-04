<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];

    $upQry = "UPDATE tbl_vendor SET vendor_name='" . $name . "', vendor_email='" . $email . "', vendor_contact='" . $contact . "', vendor_address='" . $address . "' 
              WHERE vendor_id='" . $_SESSION['sid'] . "'";

    if ($Con->query($upQry)) {
?>
        <script>
            showNotification("Profile Updated Successfully!", "success");
            setTimeout(() => {
                window.location = "MyProfile.php";
            }, 2000);
        </script>
<?php
    }
}

$selQry = "SELECT * FROM tbl_vendor WHERE vendor_id='" . $_SESSION["sid"] . "'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<?php include("Header.php"); ?>

<!-- Edit Profile Section -->
<section class="edit_profile_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Edit Profile</h2>
            <p>Update your personal information</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="edit_profile_card">
                    <form id="form1" name="form1" method="post" action="" class="edit_profile_form">
                    <div class="form_row">
                        <div class="form_group">
                            <label for="txt_name"><i class="fas fa-user"></i> Name</label>
                            <input type="text" name="txt_name" id="txt_name" value="<?php echo $data['vendor_name'] ?>" required placeholder="Enter your name">
                        </div>
                        <div class="form_group">
                            <label for="txt_email"><i class="fas fa-envelope"></i> Email Address</label>
                            <input type="email" name="txt_email" id="txt_email" value="<?php echo $data['vendor_email'] ?>" required placeholder="Enter your email">
                        </div>
                    </div>

                    <div class="form_row">
                        <div class="form_group">
                            <label for="txt_contact"><i class="fas fa-phone"></i> Contact Number</label>
                            <input type="tel" name="txt_contact" id="txt_contact" value="<?php echo $data['vendor_contact'] ?>" required placeholder="Enter 10-digit phone number" pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number">
                        </div>
                    </div>

                    <div class="form_group full_width">
                        <label for="txt_address"><i class="fas fa-home"></i> Address</label>
                        <textarea name="txt_address" id="txt_address" required placeholder="Enter your complete address"><?php echo $data['vendor_address'] ?></textarea>
                    </div>

                    <div class="form_actions">
                        <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                        <button type="reset" name="btn_reset" id="btn_reset" class="btn btn-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                        <a href="MyProfile.php" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i> Back to Profile
                        </a>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.edit_profile_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.edit_profile_card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 40px;
    transition: transform 0.3s ease;
}

.edit_profile_card:hover {
    transform: translateY(-5px);
}

.edit_profile_form {
    max-width: 100%;
}

.form_row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.form_group {
    flex: 1;
    position: relative;
}

.form_group.full_width {
    flex: 100%;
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
    min-height: 100px;
}

.form_actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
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

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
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
    .edit_profile_card {
        padding: 30px 20px;
    }
    
    .form_row {
        flex-direction: column;
        gap: 15px;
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