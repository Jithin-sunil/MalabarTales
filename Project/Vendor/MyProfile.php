<?php
include("../Assets/connection/connection.php");
session_start();

$selQry = "SELECT * FROM tbl_vendor s 
           INNER JOIN tbl_localplace p ON s.localplace_id=p.localplace_id 
           INNER JOIN tbl_place d ON p.place_id=d.place_id 
           WHERE vendor_id='" . $_SESSION["sid"] . "'";

$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<?php include("Header.php"); ?>

<!-- Profile Section -->
<section class="profile_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>My Profile</h2>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="profile_card">
                    <div class="profile_header">
                        <div class="profile_image">
                            <img src="../Assets/Files/vendor/Logo/<?php echo $data['vendor_logo'] ?>" alt="Vendor Logo" class="profile_photo">
                        </div>
                        <div class="profile_info">
                            <h3><?php echo $data["vendor_name"] ?></h3>
                            <p class="profile_email"><?php echo $data["vendor_email"] ?></p>
                        </div>
                    </div>
                    
                    <div class="profile_details">
                        <div class="detail_row">
                            <div class="detail_label">
                                <i class="fas fa-phone"></i>
                                <span>Contact Number</span>
                            </div>
                            <div class="detail_value">
                                <?php echo $data["vendor_contact"] ?>
                            </div>
                        </div>
                        
                        <div class="detail_row">
                            <div class="detail_label">
                                <i class="fas fa-home"></i>
                                <span>Address</span>
                            </div>
                            <div class="detail_value">
                                <?php echo $data["vendor_address"] ?>
                            </div>
                        </div>
                        
                        <div class="detail_row">
                            <div class="detail_label">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Location</span>
                            </div>
                            <div class="detail_value">
                                <?php echo $data["place_name"] . ", " . $data["localplace_name"] ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="profile_actions">
                        <a href="EditProfile.php" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                        <a href="ChangePassword.php" class="btn btn-secondary">
                            <i class="fas fa-key"></i> Change Password
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.profile_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.profile_card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.profile_card:hover {
    transform: translateY(-5px);
}

.profile_header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px;
    text-align: center;
    color: white;
    position: relative;
}

.profile_image {
    margin-bottom: 20px;
}

.profile_photo {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 4px solid white;
    object-fit: cover;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.profile_info h3 {
    font-size: 2rem;
    margin-bottom: 10px;
    font-weight: 600;
}

.profile_email {
    font-size: 1.1rem;
    opacity: 0.9;
    margin: 0;
}

.profile_details {
    padding: 40px;
}

.detail_row {
    display: flex;
    align-items: center;
    padding: 20px 0;
    border-bottom: 1px solid #e9ecef;
}

.detail_row:last-child {
    border-bottom: none;
}

.detail_label {
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 200px;
    font-weight: 600;
    color: #333;
}

.detail_label i {
    width: 20px;
    color: #667eea;
    font-size: 1.2rem;
}

.detail_value {
    flex: 1;
    color: #666;
    font-size: 1.1rem;
}

.profile_actions {
    padding: 30px 40px;
    background: #f8f9fa;
    display: flex;
    gap: 20px;
    justify-content: center;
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
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    color: white;
    text-decoration: none;
}

.btn-secondary {
    background: #6c757d;
    color: white;
    border: none;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
    color: white;
    text-decoration: none;
}

@media (max-width: 768px) {
    .profile_header {
        padding: 30px 20px;
    }
    
    .profile_details {
        padding: 30px 20px;
    }
    
    .profile_actions {
        padding: 20px;
        flex-direction: column;
    }
    
    .detail_row {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .detail_label {
        min-width: auto;
    }
}
</style>

<?php include("Footer.php"); ?>