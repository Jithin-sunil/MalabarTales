<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

$subcategoryId = "";
$subcategoryName = "";
$categoryId = "";

if (isset($_POST['btn_submit'])) {
    $category = $_POST['sel_category'];
    $subcategory = $_POST['txt_subcategory'];
    $hiddenId = $_POST['txt_hidden'];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_subcategory SET subcategory_name='" . $subcategory . "', category_id='" . $category . "' WHERE subcategory_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                showNotification("Subcategory Updated Successfully!", "success");
                setTimeout(() => {
                    window.location = "Subcategory.php";
                }, 2000);
            </script>
<?php
        }
    } else {
        $insQry = "INSERT INTO tbl_subcategory(subcategory_name, category_id) VALUES ('" . $subcategory . "','" . $category . "')";
        if ($Con->query($insQry)) {
?>
            <script>
                showNotification("Subcategory Inserted Successfully!", "success");
                setTimeout(() => {
                    window.location = "Subcategory.php";
                }, 2000);
            </script>
<?php
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_subcategory WHERE subcategory_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            showNotification("Subcategory Deleted Successfully!", "success");
            setTimeout(() => {
                window.location = "Subcategory.php";
            }, 2000);
        </script>
<?php
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_subcategory WHERE subcategory_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $subcategoryId = $data['subcategory_id'];
    $subcategoryName = $data['subcategory_name'];
    $categoryId = $data['category_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Subcategory Management</title>
    <style>
        .form-container, .table-container {width: 90%; margin: 20px auto;}
    </style>
</head>
<body>

<!-- Add/Edit Subcategory Form -->
<div class="form-container card p-4 shadow-sm">
    <h4 class="mb-3 text-primary">Manage Subcategory</h4>
    <form method="post" action="" id="subcategoryForm">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="sel_category" class="form-label"><i class="fas fa-list"></i> Category</label>
                <select name="sel_category" id="sel_category" class="form-control" required>
                    <option value="">--Select Category--</option>
                    <?php
                    $selQryCat = "SELECT * FROM tbl_category";
                    $rowCat = $Con->query($selQryCat);
                    while ($dataCat = $rowCat->fetch_assoc()) {
                    ?>
                        <option <?php if ($categoryId == $dataCat['category_id']) { echo "selected"; } ?> value="<?php echo $dataCat['category_id'] ?>">
                            <?php echo $dataCat['category_name'] ?>
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="txt_subcategory" class="form-label"><i class="fas fa-tags"></i> Subcategory Name</label>
                <input type="hidden" name="txt_hidden" value="<?php echo $subcategoryId ?>" />
                <input type="text" name="txt_subcategory" id="txt_subcategory" class="form-control" required
                       value="<?php echo $subcategoryName ?>" placeholder="Enter Subcategory Name"
                       pattern="^[A-Z]+[a-zA-Z ]*$" title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"/>
            </div>
        </div>
        <div class="text-center">
            <button type="submit" name="btn_submit" class="btn btn-success">
                <i class="fa fa-save"></i> Submit
            </button>
            <button type="reset" name="btn_clear" id="btn_clear" class="btn btn-secondary">
                <i class="fa fa-refresh"></i> Reset
            </button>
        </div>
    </form>
</div>

<!-- Subcategory List -->
<div class="table-container card p-4 shadow-sm">
    <h4 class="mb-3 text-success">Subcategory List</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:80px;">SI NO</th>
                    <th>Category</th>
                    <th>Subcategory Name</th>
                    <th style="width:120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_subcategory s INNER JOIN tbl_category c ON s.category_id=c.category_id ORDER BY s.subcategory_id DESC";
                $res = $Con->query($selQry);

                if ($res->num_rows > 0) {
                    while ($data = $res->fetch_assoc()) {
                        $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $data['category_name']; ?></td>
                    <td><?php echo $data['subcategory_name']; ?></td>
                    <td>
                        <a href="Subcategory.php?eid=<?php echo $data['subcategory_id']; ?>" class="btn btn-primary btn-sm">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="Subcategory.php?did=<?php echo $data['subcategory_id']; ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this subcategory?')">
                            <i class="fa fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="4" class="text-muted">No Subcategories Found</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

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
    const form = document.getElementById('subcategoryForm');
    const inputs = form.querySelectorAll('input[required], select[required]');
    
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

<?php include('Footer.php'); ?>
</body>
</html>