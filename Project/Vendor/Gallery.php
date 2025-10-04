<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST["btn_add"])) {
    $photo = $_FILES["file_photo"]["name"];
    $path = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($path, "../Assets/Files/food/Gallery/" . $photo);

    $insQry = "INSERT INTO tbl_gallery(gallery_image, food_id) VALUES ('" . $photo . "','" . $_GET["pid"] . "')";
    if ($Con->query($insQry)) {
?>
        <script>
            showNotification("Image Added to Gallery", "success");
            setTimeout(() => {
                window.location = 'Gallery.php?pid=<?php echo $_GET["pid"]; ?>';
            }, 2000);
        </script>
    <?php
    }
}

if (isset($_GET["did"])) {
    $delQry = "DELETE FROM tbl_gallery WHERE gallery_id='" . $_GET["did"] . "'";
    if ($Con->query($delQry)) {
    ?>
        <script>
            showNotification("Image Removed from Gallery", "success");
            setTimeout(() => {
                window.location = 'Gallery.php?pid=<?php echo $_GET["pid"]; ?>';
            }, 2000);
        </script>
<?php
    }
}
?>

<?php include("Header.php"); ?>

<!-- Manage Gallery Section -->
<section class="manage_gallery_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Manage Food Gallery</h2>
            <p>Add and manage images for your food item</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="gallery_card">
                    <div class="add_image_form">
                        <h4><i class="fas fa-plus-circle"></i> Add New Image</h4>
                        <form id="addImageForm" name="form1" method="post" action="" enctype="multipart/form-data" class="gallery_upload_form">
                            <div class="form_group full_width">
                                <label for="file_photo"><i class="fas fa-image"></i> Select Image</label>
                                <div class="file-upload">
                                    <input type="file" name="file_photo" id="file_photo" accept="image/*" required>
                                    <label for="file_photo" class="file-upload-label">
                                        <i class="fas fa-upload"></i>
                                        <span id="photo-text">Choose Gallery Image</span>
                                    </label>
                                </div>
                                <img id="photo-preview" class="photo-preview" alt="Image Preview">
                            </div>

                            <div class="form_actions">
                                <button type="submit" name="btn_add" id="btn_add" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add Image
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="gallery_images_section">
                    <h4><i class="fas fa-images"></i> Gallery Images</h4>
                    <div class="images_grid" id="imagesGrid">
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_gallery WHERE food_id='" . $_GET["pid"] . "' ORDER BY gallery_id DESC";
                        $res = $Con->query($selQry);
                        if ($res->num_rows > 0) {
                            while ($row = $res->fetch_assoc()) {
                                $i++;
                        ?>
                            <div class="image_item" data-id="<?php echo $row["gallery_id"]; ?>">
                                <img src="../Assets/Files/food/Gallery/<?php echo $row["gallery_image"]; ?>" alt="Gallery Image <?php echo $i; ?>" class="gallery_img">
                                <div class="image_overlay">
                                    <a href="Gallery.php?did=<?php echo $row["gallery_id"]; ?>&pid=<?php echo $_GET["pid"]; ?>" class="delete_btn" onclick="return confirm('Are you sure you want to delete this image?');">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                                <div class="image_number"><?php echo $i; ?></div>
                            </div>
                        <?php
                            }
                        } else {
                        ?>
                            <div class="no_images">
                                <i class="fas fa-images"></i>
                                <h5>No Images Found in Gallery</h5>
                                <p>Add your first image above to get started.</p>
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
.manage_gallery_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.gallery_card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 40px;
    margin-bottom: 40px;
    transition: transform 0.3s ease;
}

.gallery_card:hover {
    transform: translateY(-5px);
}

.add_image_form h4 {
    margin-bottom: 20px;
    color: #333;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.gallery_upload_form {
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
    padding: 15px;
    border: 2px dashed #667eea;
    border-radius: 10px;
    background: #f8f9ff;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #667eea;
    font-weight: 500;
    text-align: center;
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

.photo-preview {
    width: 120px;
    height: 120px;
    border-radius: 10px;
    object-fit: cover;
    border: 2px solid #e1e5e9;
    margin: 10px auto;
    display: none;
}

.photo-preview.show {
    display: block;
}

.gallery_images_section {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 40px;
    transition: transform 0.3s ease;
}

.gallery_images_section:hover {
    transform: translateY(-5px);
}

.gallery_images_section h4 {
    margin-bottom: 30px;
    color: #333;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.images_grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
}

.image_item {
    position: relative;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.image_item:hover {
    transform: translateY(-5px);
}

.gallery_img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
}

.image_overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.image_item:hover .image_overlay {
    opacity: 1;
}

.delete_btn {
    background: #f44336;
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.delete_btn:hover {
    background: #d32f2f;
    transform: translateY(-2px);
    text-decoration: none;
    color: white;
}

.image_number {
    position: absolute;
    top: 10px;
    left: 10px;
    background: rgba(102, 126, 234, 0.9);
    color: white;
    padding: 5px 10px;
    border-radius: 50%;
    font-size: 0.8rem;
    font-weight: 600;
}

.no_images {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.no_images i {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 20px;
}

.no_images h5 {
    color: #333;
    margin-bottom: 10px;
    font-size: 1.3rem;
}

.no_images p {
    font-size: 1rem;
    margin-bottom: 20px;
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
    .gallery_card,
    .gallery_images_section {
        padding: 30px 20px;
    }
    
    .images_grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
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

// Form submission with loading (optional)
document.getElementById('addImageForm').addEventListener('submit', function(e) {
    // Add loading if needed
});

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
    const form = document.getElementById('addImageForm');
    const fileInput = document.getElementById('file_photo');
    
    fileInput.addEventListener('blur', function() {
        if (!this.files.length) {
            this.nextElementSibling.style.borderColor = '#f44336';
        } else {
            this.nextElementSibling.style.borderColor = '#4CAF50';
        }
    });
});
</script>

<?php include("Footer.php"); ?>