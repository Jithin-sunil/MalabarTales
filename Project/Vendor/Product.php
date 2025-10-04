<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $description = $_POST['txt_description'];
    $price = $_POST['txt_price'];
    $subcategory = $_POST['sel_subcategory'];
    $vendor_id = $_SESSION['sid'];

    $photo = $_FILES["file_photo"]["name"];
    $path = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($path, "../Assets/Files/food/Gallery/" . $photo);

    $insQry = "INSERT INTO tbl_food(food_name, food_description, food_price, subcategory_id, food_photo, vendor_id) 
               VALUES ('" . $name . "','" . $description . "','" . $price . "','" . $subcategory . "','" . $photo . "','" . $vendor_id . "')";

    if ($Con->query($insQry)) {
?>
        <script>
            showNotification("Food Added Successfully!", "success");
            setTimeout(() => {
                window.location = "Product.php";
            }, 2000);
        </script>
    <?php
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_food WHERE food_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
    ?>
        <script>
            showNotification("Food Deleted Successfully!", "success");
            setTimeout(() => {
                window.location = "Product.php";
            }, 2000);
        </script>
<?php
    }
}
?>

<?php include("Header.php"); ?>

<!-- Manage Foods Section -->
<section class="manage_foods_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Manage Foods</h2>
            <p>Add new dishes and manage your menu</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="add_food_card">
                    <h4><i class="fas fa-plus-circle"></i> Add New Food</h4>
                    <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1" class="add_food_form">
                        <div class="form_row">
                            <div class="form_group">
                                <label for="txt_name"><i class="fas fa-utensils"></i> Food Name</label>
                                <input type="text" name="txt_name" id="txt_name" required placeholder="Enter food name">
                            </div>
                            <div class="form_group">
                                <label for="txt_price"><i class="fas fa-rupee-sign"></i> Price (₹)</label>
                                <input type="text" name="txt_price" id="txt_price" required pattern="[0-9]+(\.[0-9]{1,2})?" title="Enter a valid price" placeholder="Enter price">
                            </div>
                        </div>

                        <div class="form_group full_width">
                            <label for="txt_description"><i class="fas fa-align-left"></i> Description</label>
                            <textarea name="txt_description" id="txt_description" required placeholder="Enter food description"></textarea>
                        </div>

                        <div class="form_group full_width">
                            <label for="file_photo"><i class="fas fa-camera"></i> Food Photo</label>
                            <div class="file-upload">
                                <input type="file" name="file_photo" id="file_photo" accept="image/*" required>
                                <label for="file_photo" class="file-upload-label">
                                    <i class="fas fa-upload"></i>
                                    <span id="photo-text">Choose Food Photo</span>
                                </label>
                            </div>
                            <img id="photo-preview" class="photo-preview" alt="Photo Preview">
                        </div>

                        <div class="form_row">
                            <div class="form_group">
                                <label for="sel_category"><i class="fas fa-list"></i> Category</label>
                                <select name="sel_category" id="sel_category" onChange="getSubcategory(this.value)" required>
                                    <option value="">--Select Category--</option>
                                    <?php
                                    $selCatQry = "SELECT * FROM tbl_category";
                                    $rowCat = $Con->query($selCatQry);
                                    while ($dataCat = $rowCat->fetch_assoc()) {
                                    ?>
                                        <option value="<?php echo $dataCat['category_id'] ?>"><?php echo $dataCat['category_name'] ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form_group">
                                <label for="sel_subcategory"><i class="fas fa-tags"></i> Subcategory</label>
                                <select name="sel_subcategory" id="sel_subcategory" required>
                                    <option value="">--Select Subcategory--</option>
                                </select>
                            </div>
                        </div>

                        <div class="form_actions">
                            <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Food
                            </button>
                            <button type="reset" name="btn_reset" id="btn_reset" class="btn btn-secondary">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="foods_list_section">
                    <h4><i class="fas fa-list"></i> My Foods</h4>
                    <div class="foods_table_container">
                        <table class="foods_table">
                            <thead>
                                <tr>
                                    <th>SI.NO</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Category</th>
                                    <th>Subcategory</th>
                                    <th>Photo</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $selQry = "SELECT * FROM tbl_food p
                                           INNER JOIN tbl_subcategory s ON p.subcategory_id=s.subcategory_id 
                                           INNER JOIN tbl_category c ON s.category_id=c.category_id 
                                           WHERE p.vendor_id='" . $_SESSION['sid'] . "'";
                                $i = 0;
                                $row = $Con->query($selQry);
                                if ($row->num_rows > 0) {
                                    while ($data = $row->fetch_assoc()) {
                                        $i++;
                                ?>
                                    <tr>
                                        <td><?php echo $i ?></td>
                                        <td><?php echo $data['food_name'] ?></td>
                                        <td><?php echo substr($data['food_description'], 0, 50) . (strlen($data['food_description']) > 50 ? '...' : '') ?></td>
                                        <td>₹<?php echo $data['food_price'] ?></td>
                                        <td><?php echo $data['category_name'] ?></td>
                                        <td><?php echo $data['subcategory_name'] ?></td>
                                        <td><img src="../Assets/Files/food/Gallery/<?php echo $data['food_photo'] ?>" alt="<?php echo $data['food_name'] ?>" class="table_photo"></td>
                                        <td>
                                            <a href="Product.php?did=<?php echo $data['food_id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this food?');">
                                                <i class="fas fa-trash"></i> Delete
                                            </a><br>
                                            <a href="Stock.php?pid=<?php echo $data['food_id'] ?>" class="btn btn-info">
                                                <i class="fas fa-box"></i> Manage Stock
                                            </a><br>
                                            <a href="Gallery.php?pid=<?php echo $data['food_id'] ?>" class="btn btn-secondary">
                                                <i class="fas fa-images"></i> Manage Gallery
                                            </a>
                                        </td>
                                    </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="8" class="no_data">No Foods Found. Add your first food above.</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.manage_foods_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.add_food_card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 40px;
    margin-bottom: 40px;
    transition: transform 0.3s ease;
}

.add_food_card:hover {
    transform: translateY(-5px);
}

.add_food_card h4 {
    margin-bottom: 25px;
    color: #333;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.add_food_form {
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
.form_group select,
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
.form_group select:focus,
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

.btn-info {
    background: #17a2b8;
    color: white;
    padding: 8px 15px;
    font-size: 0.9rem;
}

.btn-info:hover {
    background: #138496;
    transform: translateY(-2px);
    color: white;
    text-decoration: none;
}

.foods_list_section {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.foods_list_section:hover {
    transform: translateY(-5px);
}

.foods_list_section h4 {
    margin: 0;
    padding: 20px 30px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.foods_table_container {
    overflow-x: auto;
}

.foods_table {
    width: 100%;
    border-collapse: collapse;
}

.foods_table th,
.foods_table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

.foods_table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
}

.table_photo {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #e1e5e9;
}

.no_data {
    text-align: center;
    color: #666;
    font-style: italic;
    padding: 40px;
}

@media (max-width: 768px) {
    .add_food_card {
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
    
    .foods_table th,
    .foods_table td {
        padding: 10px 8px;
        font-size: 0.9rem;
    }
    
    .foods_list_section h4 {
        padding: 15px 20px;
    }
}
</style>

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

    function getSubcategory(did) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxSubcategory.php?did=" + did,
            success: function(html) {
                $("#sel_subcategory").html(html);
            }
        });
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
    });
</script>

<?php include("Footer.php"); ?>