<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

$categoryName = "";
$categoryId = "";

if (isset($_POST['btn_submit'])) {
    $category = $_POST['txt_category'];
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_category SET category_name='" . $category . "' WHERE category_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                showNotification("Category Updated Successfully!", "success");
                setTimeout(() => {
                    window.location = "Category.php";
                }, 2000);
            </script>
<?php
        }
    } else {
        $inQry = "INSERT INTO tbl_category(category_name) VALUES ('" . $category . "')";
        if ($Con->query($inQry)) {
?>
            <script>
                showNotification("Category Inserted Successfully!", "success");
                setTimeout(() => {
                    window.location = "Category.php";
                }, 2000);
            </script>
<?php
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_category WHERE category_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            showNotification("Category Deleted Successfully!", "success");
            setTimeout(() => {
                window.location = "Category.php";
            }, 2000);
        </script>
<?php
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_category WHERE category_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $categoryName = $data['category_name'];
    $categoryId = $data['category_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Category Management</title>
    <style>
        .form-container, .table-container {width: 90%; margin: 20px auto;}
    </style>
</head>
<body>

<!-- Add/Edit Category Form -->
<div class="form-container card p-4 shadow-sm">
    <h4 class="mb-3 text-primary">Manage Category</h4>
    <form method="post" action="" id="categoryForm">
        <div class="mb-3">
            <label for="txt_category" class="form-label"><i class="fas fa-tags"></i> Category Name</label>
            <input type="hidden" name="txt_hidden" value="<?php echo $categoryId ?>" />
            <input type="text" name="txt_category" id="txt_category" class="form-control" required
                   value="<?php echo $categoryName ?>" placeholder="Enter Category Name"
                   pattern="^[A-Z]+[a-zA-Z ]*$" title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"/>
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

<!-- Category List -->
<div class="table-container card p-4 shadow-sm">
    <h4 class="mb-3 text-success">Category List</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:80px;">SI NO</th>
                    <th>Category Name</th>
                    <th style="width:120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_category ORDER BY category_name ASC";
                $res = $Con->query($selQry);

                if ($res->num_rows > 0) {
                    while ($data = $res->fetch_assoc()) {
                        $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $data['category_name']; ?></td>
                    <td>
                        <a href="Category.php?eid=<?php echo $data['category_id']; ?>" class="btn btn-primary btn-sm">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="Category.php?did=<?php echo $data['category_id']; ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this category?')">
                            <i class="fa fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="3" class="text-muted">No Categories Found</td>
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
    const form = document.getElementById('categoryForm');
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

<?php include('Footer.php'); ?>
</body>
</html>