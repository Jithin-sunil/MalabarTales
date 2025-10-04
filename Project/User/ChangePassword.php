<?php
session_start();
include("../Assets/connection/connection.php");

if(isset($_POST["btn_submit"]))
{
    $currentPassword = $_POST["txt_password"];
    $newPassword = $_POST["txt_newpassword"];
    $rePassword = $_POST["txt_repassword"];

    $selQry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
    $res = $Con->query($selQry);
    $data = $res->fetch_assoc();

    if($data['user_password'] == $currentPassword)
    {
        if($newPassword == $rePassword)
        {
            $upQry="UPDATE tbl_user SET user_password ='".$newPassword."' WHERE user_id='".$_SESSION['uid']."'";
            if($Con->query($upQry))
            {
?>
                <script>
                    showNotification("Password Updated Successfully!", "success");
                    setTimeout(() => {
                        window.location = "MyProfile.php";
                    }, 2000);
                </script>
<?php 
            }
        }
        else
        {
?>
            <script>
                showNotification("The new passwords do not match.", "error");
            </script>
<?php
        }
    }
    else
    {
?>
        <script>
            showNotification("The current password you entered is incorrect.", "error");
        </script>
<?php
    }
}
?>

<?php include("Header.php"); ?>

<!-- Change Password Section -->
<section class="change_password_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Change Password</h2>
            <p>Update your account password for better security</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="change_password_card">
                    <form id="form1" name="form1" method="post" action="" class="change_password_form">
                        <div class="form_group">
                            <label for="txt_password"><i class="fas fa-lock"></i> Current Password</label>
                            <input type="password" name="txt_password" id="txt_password" required placeholder="Enter your current password">
                        </div>

                        <div class="form_group">
                            <label for="txt_newpassword"><i class="fas fa-key"></i> New Password</label>
                            <input type="password" name="txt_newpassword" id="txt_newpassword" required placeholder="Enter your new password" onkeyup="checkPasswordStrength()">
                            <div class="password_strength">
                                <div class="password_strength_bar" id="strengthBar"></div>
                            </div>
                        </div>

                        <div class="form_group">
                            <label for="txt_repassword"><i class="fas fa-check-circle"></i> Confirm New Password</label>
                            <input type="password" name="txt_repassword" id="txt_repassword" required placeholder="Confirm your new password" onkeyup="checkPasswordMatch()">
                        </div>

                        <div class="form_actions">
                            <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Password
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
.change_password_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.change_password_card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 40px;
    transition: transform 0.3s ease;
}

.change_password_card:hover {
    transform: translateY(-5px);
}

.change_password_form {
    max-width: 100%;
}

.form_group {
    margin-bottom: 25px;
    position: relative;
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

.password_strength {
    margin-top: 5px;
    height: 4px;
    background: #e1e5e9;
    border-radius: 2px;
    overflow: hidden;
}

.password_strength_bar {
    height: 100%;
    transition: all 0.3s ease;
    border-radius: 2px;
}

.strength_weak { background: #f44336; width: 25%; }
.strength_medium { background: #ff9800; width: 50%; }
.strength_strong { background: #4CAF50; width: 75%; }
.strength_very_strong { background: #4CAF50; width: 100%; }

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
    .change_password_card {
        padding: 30px 20px;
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
// Password strength checker
function checkPasswordStrength() {
    const password = document.getElementById('txt_newpassword').value;
    const strengthBar = document.getElementById('strengthBar');
    
    let strength = 0;
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;

    strengthBar.className = 'password_strength_bar';
    if (strength <= 2) {
        strengthBar.classList.add('strength_weak');
    } else if (strength === 3) {
        strengthBar.classList.add('strength_medium');
    } else if (strength === 4) {
        strengthBar.classList.add('strength_strong');
    } else if (strength === 5) {
        strengthBar.classList.add('strength_very_strong');
    }
}

// Password match checker
function checkPasswordMatch() {
    const newPassword = document.getElementById('txt_newpassword').value;
    const confirmPassword = document.getElementById('txt_repassword').value;
    const confirmField = document.getElementById('txt_repassword');
    
    if (confirmPassword && newPassword !== confirmPassword) {
        confirmField.style.borderColor = '#f44336';
    } else if (confirmPassword && newPassword === confirmPassword) {
        confirmField.style.borderColor = '#4CAF50';
    } else {
        confirmField.style.borderColor = '#e1e5e9';
    }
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

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('form1');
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