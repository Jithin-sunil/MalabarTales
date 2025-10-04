<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];
    $address = $_POST['txt_address'];
    $localplace = $_POST['sel_localplace'];
    $password = $_POST['txt_password'];
    $re_password = $_POST['txt_repass'];

    $photo = $_FILES["file_photo"]["name"];
    $path_photo = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($path_photo, "../Assets/Files/User/Photo/" . $photo);

    if ($password == $re_password) {
        $selQry = "SELECT * FROM tbl_user WHERE user_email = '" . $email . "'";
        $res = $Con->query($selQry);
        if ($res->num_rows > 0) {
?>
            <script>
                showNotification("This email address is already registered.", "error");
            </script>
        <?php
        } else {
            $insQry = "INSERT INTO tbl_user(user_name, user_email, user_contact, user_address, localplace_id, user_password, user_photo) 
                       VALUES ('" . $name . "','" . $email . "','" . $contact . "','" . $address . "','" . $localplace . "','" . $password . "','" . $photo . "')";
            if ($Con->query($insQry)) {
        ?>
                <script>
                    showNotification("Registration Successful! Welcome to MalabarTales.", "success");
                    setTimeout(() => {
                        window.location = "Login.php";
                    }, 3000);
                </script>
            <?php
            }
        }
    } else {
        ?>
        <script>
            showNotification("Passwords do not match.", "error");
        </script>
<?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration - MalabarTales</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 120vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            display: flex;
            min-height: 600px;
        }

        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .lottie-container {
            width: 200px;
            height: 200px;
            margin-bottom: 30px;
            z-index: 2;
            position: relative;
        }

        .welcome-text {
            text-align: center;
            z-index: 2;
            position: relative;
        }

        .welcome-text h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .welcome-text p {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        .right-panel {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h2 {
            color: #333;
            font-size: 2rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .form-header p {
            color: #666;
            font-size: 1rem;
        }

        .form-container {
            max-width: 100%;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            flex: 1;
            position: relative;
        }

        .form-group.full-width {
            flex: 100%;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fff;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-upload input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px 15px;
            border: 2px dashed #667eea;
            border-radius: 10px;
            background: #f8f9ff;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #667eea;
            font-weight: 500;
        }

        .file-upload-label:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        .file-upload-label i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: #f8f9fa;
            color: #666;
            border: 2px solid #e1e5e9;
        }

        .btn-secondary:hover {
            background: #e9ecef;
            transform: translateY(-2px);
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

        .loading {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .loading.show {
            display: block;
        }

        .password-strength {
            margin-top: 5px;
            height: 4px;
            background: #e1e5e9;
            border-radius: 2px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-weak { background: #f44336; width: 25%; }
        .strength-medium { background: #ff9800; width: 50%; }
        .strength-strong { background: #4CAF50; width: 75%; }
        .strength-very-strong { background: #4CAF50; width: 100%; }

        .photo-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #667eea;
            margin: 10px auto;
            display: none;
        }

        .photo-preview.show {
            display: block;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                margin: 10px;
            }

            .left-panel {
                padding: 30px 20px;
            }

            .right-panel {
                padding: 30px 20px;
            }

            .form-row {
                flex-direction: column;
                gap: 15px;
            }

            .welcome-text h1 {
                font-size: 2rem;
            }

            .lottie-container {
                width: 150px;
                height: 150px;
            }
        }

        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            transform: translateX(-5px);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <a href="../index.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Home
    </a>

    <div class="container">
        <div class="left-panel">
            <div class="lottie-container">
                <lottie-player 
                    src="https://assets5.lottiefiles.com/packages/lf20_jcikwtux.json" 
                    background="transparent" 
                    speed="1" 
                    style="width: 100%; height: 100%;" 
                    loop 
                    autoplay>
                </lottie-player>
            </div>
            <div class="welcome-text">
                <h1>Join MalabarTales</h1>
                <p>Discover amazing homemade food from local vendors. Order delicious meals, snacks, and traditional dishes delivered fresh to your doorstep!</p>
            </div>
        </div>

        <div class="right-panel">
            <div class="form-header">
                <h2>User Registration</h2>
                <p>Create your account to start ordering</p>
            </div>

            <form action="" method="post" enctype="multipart/form-data" id="userForm" class="form-container">
                <div class="form-row">
                    <div class="form-group">
                        <label for="txt_name"><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" name="txt_name" id="txt_name" required placeholder="Enter your full name">
                    </div>
                    <div class="form-group">
                        <label for="txt_email"><i class="fas fa-envelope"></i> Email Address</label>
                        <input type="email" name="txt_email" id="txt_email" required placeholder="Enter your email">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="txt_contact"><i class="fas fa-phone"></i> Contact Number</label>
                        <input type="tel" name="txt_contact" id="txt_contact" required placeholder="Enter 10-digit phone number" pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number">
                    </div>
                    <div class="form-group">
                        <label for="sel_place"><i class="fas fa-map-marker-alt"></i> Place</label>
                        <select name="sel_place" id="sel_place" onChange="getlocalplace(this.value)" required>
                            <option value="">--Select Place--</option>
                            <?php
                            $selQryDist = "SELECT * FROM tbl_place";
                            $rowDist = $Con->query($selQryDist);
                            while ($dataDist = $rowDist->fetch_assoc()) {
                            ?>
                                <option value="<?php echo $dataDist['place_id'] ?>"><?php echo $dataDist['place_name'] ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="sel_localplace"><i class="fas fa-location-dot"></i> Local Place</label>
                        <select name="sel_localplace" id="sel_localplace" required>
                            <option value="">--Select Local Place--</option>
                        </select>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="txt_address"><i class="fas fa-home"></i> Address</label>
                    <textarea name="txt_address" id="txt_address" required placeholder="Enter your complete address"></textarea>
                </div>

                <div class="form-group full-width">
                    <label for="file_photo"><i class="fas fa-camera"></i> Profile Photo</label>
                    <div class="file-upload">
                        <input type="file" name="file_photo" id="file_photo" accept="image/*" required>
                        <label for="file_photo" class="file-upload-label">
                            <i class="fas fa-upload"></i>
                            <span id="photo-text">Choose Profile Photo</span>
                        </label>
                    </div>
                    <img id="photo-preview" class="photo-preview" alt="Photo Preview">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="txt_password"><i class="fas fa-lock"></i> Password</label>
                        <input type="password" name="txt_password" id="txt_password" required placeholder="Create a strong password" onkeyup="checkPasswordStrength()">
                        <div class="password-strength">
                            <div class="password-strength-bar" id="strengthBar"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="txt_repass"><i class="fas fa-lock"></i> Confirm Password</label>
                        <input type="password" name="txt_repass" id="txt_repass" required placeholder="Confirm your password" onkeyup="checkPasswordMatch()">
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                    <button type="reset" name="btn_reset" id="btn_reset" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Reset
                    </button>
                </div>

                <div class="login-link">
                    Already have an account? <a href="Login.php">Login here</a>
                </div>
            </form>
        </div>
    </div>

    <div class="loading" id="loading">
        <lottie-player 
            src="https://assets5.lottiefiles.com/packages/lf20_p8bfn5to.json" 
            background="transparent" 
            speed="1" 
            style="width: 100px; height: 100px;" 
            loop 
            autoplay>
        </lottie-player>
    </div>

    <script src="../Assets/JQ/jQuery.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script>
        // Photo upload preview
        document.getElementById('file_photo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const fileName = file.name;
                document.getElementById('photo-text').textContent = fileName;
                
                // Show photo preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('photo-preview');
                    preview.src = e.target.result;
                    preview.classList.add('show');
                };
                reader.readAsDataURL(file);
            }
        });

        // Password strength checker
        function checkPasswordStrength() {
            const password = document.getElementById('txt_password').value;
            const strengthBar = document.getElementById('strengthBar');
            
            let strength = 0;
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;

            strengthBar.className = 'password-strength-bar';
            if (strength <= 2) {
                strengthBar.classList.add('strength-weak');
            } else if (strength === 3) {
                strengthBar.classList.add('strength-medium');
            } else if (strength === 4) {
                strengthBar.classList.add('strength-strong');
            } else if (strength === 5) {
                strengthBar.classList.add('strength-very-strong');
            }
        }

        // Password match checker
        function checkPasswordMatch() {
            const password = document.getElementById('txt_password').value;
            const confirmPassword = document.getElementById('txt_repass').value;
            const confirmField = document.getElementById('txt_repass');
            
            if (confirmPassword && password !== confirmPassword) {
                confirmField.style.borderColor = '#f44336';
            } else if (confirmPassword && password === confirmPassword) {
                confirmField.style.borderColor = '#4CAF50';
            } else {
                confirmField.style.borderColor = '#e1e5e9';
            }
        }

        // Form submission with loading animation
        document.getElementById('userForm').addEventListener('submit', function(e) {
            const password = document.getElementById('txt_password').value;
            const confirmPassword = document.getElementById('txt_repass').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                showNotification("Passwords do not match!", "error");
                return;
            }
            
            document.getElementById('loading').classList.add('show');
        });

        // AJAX function for local places
        function getlocalplace(did) {
            $.ajax({
                url: "../Assets/Ajaxpages/Ajaxlocalplace.php?did=" + did,
                success: function(html) {
                    $("#sel_localplace").html(html);
                }
            });
        }

        // Notification system
        function showNotification(message, type) {
            // Remove any existing notifications first
            const existingNotifications = document.querySelectorAll('.notification');
            existingNotifications.forEach(notification => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            });
            
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            `;
            document.body.appendChild(notification);
            
            // Force reflow to ensure the element is rendered
            notification.offsetHeight;
            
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
            const form = document.getElementById('userForm');
            const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
            
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value.trim() === '') {
                        this.style.borderColor = '#f44336';
                    } else {
                        this.style.borderColor = '#4CAF50';
                    }
                });
            });
            
            // Test notification on page load
            setTimeout(() => {
                showNotification("Welcome to MalabarTales! Please fill in your details to get started.", "success");
            }, 1000);
        });
    </script>
</body>
</html>
