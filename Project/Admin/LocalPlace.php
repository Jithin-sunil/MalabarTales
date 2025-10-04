<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

$localplaceId = "";
$localplaceName = "";
$placeId = "";

if (isset($_POST['btn_submit'])) {
    $place = $_POST["sel_place"];
    $localplacename = $_POST["txt_localplace"];
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_localplace SET localplace_name='" . $localplacename . "', place_id='" . $place . "' WHERE localplace_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                showNotification("Local Place Updated Successfully!", "success");
                setTimeout(() => {
                    window.location = "LocalPlace.php";
                }, 2000);
            </script>
<?php
        }
    } else {
        $insQry = "INSERT INTO tbl_localplace(localplace_name, place_id) VALUES ('" . $localplacename . "','" . $place . "')";
        if ($Con->query($insQry)) {
?>
            <script>
                showNotification("Local Place Inserted Successfully!", "success");
                setTimeout(() => {
                    window.location = "LocalPlace.php";
                }, 2000);
            </script>
<?php
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_localplace WHERE localplace_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            showNotification("Local Place Deleted Successfully!", "success");
            setTimeout(() => {
                window.location = "LocalPlace.php";
            }, 2000);
        </script>
<?php
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_localplace WHERE localplace_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $localplaceId = $data['localplace_id'];
    $localplaceName = $data['localplace_name'];
    $placeId = $data['place_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Local Place Management</title>
    <style>
        .form-container, .table-container {width: 90%; margin: 20px auto;}
    </style>
</head>
<body>

<!-- Add/Edit Local Place Form -->
<div class="form-container card p-4 shadow-sm">
    <h4 class="mb-3 text-primary">Manage Local Place</h4>
    <form method="post" action="" id="localplaceForm">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="sel_place" class="form-label"><i class="fas fa-map-marker-alt"></i> Place</label>
                <select name="sel_place" id="sel_place" class="form-control" required>
                    <option value="">--Select Place--</option>
                    <?php
                    $selQryDist = "SELECT * FROM tbl_place";
                    $rowDist = $Con->query($selQryDist);
                    while ($dataDist = $rowDist->fetch_assoc()) {
                    ?>
                        <option <?php if ($placeId == $dataDist['place_id']) { echo "selected"; } ?> value="<?php echo $dataDist['place_id'] ?>">
                            <?php echo $dataDist['place_name'] ?>
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="txt_localplace" class="form-label"><i class="fas fa-location-dot"></i> Local Place Name</label>
                <input type="hidden" name="txt_hidden" value="<?php echo $localplaceId ?>" />
                <input type="text" name="txt_localplace" id="txt_localplace" class="form-control" required
                       value="<?php echo $localplaceName ?>" placeholder="Enter Local Place Name"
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

<!-- Local Place List -->
<div class="table-container card p-4 shadow-sm">
    <h4 class="mb-3 text-success">Local Place List</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:80px;">SI NO</th>
                    <th>Local Place Name</th>
                    <th>Place Name</th>
                    <th style="width:120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_localplace p INNER JOIN tbl_place d ON p.place_id=d.place_id ORDER BY p.localplace_id DESC";
                $res = $Con->query($selQry);

                if ($res->num_rows > 0) {
                    while ($data = $res->fetch_assoc()) {
                        $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $data['localplace_name']; ?></td>
                    <td><?php echo $data['place_name']; ?></td>
                    <td>
                        <a href="LocalPlace.php?eid=<?php echo $data['localplace_id']; ?>" class="btn btn-primary btn-sm">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="LocalPlace.php?did=<?php echo $data['localplace_id']; ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this local place?')">
                            <i class="fa fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="4" class="text-muted">No Local Places Found</td>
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
    const form = document.getElementById('localplaceForm');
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