<?php
include("../Assets/Connection/Connection.php");
include('Header.php');
?>

<!-- View Users Section -->
<!-- <section class="view_users_section layout_padding"> -->
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Registered Users</h2>
            <p>View all registered customer details</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="users_card">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:80px;">SI.NO</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>Address</th>
                                    <th>Place</th>
                                    <th>Local Place</th>
                                    <th style="width:120px;">Photo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $selQry = "SELECT * FROM tbl_user u
                                           INNER JOIN tbl_localplace p ON u.localplace_id=p.localplace_id 
                                           INNER JOIN tbl_place d ON p.place_id =d.place_id
                                           ORDER BY u.user_id DESC";
                                $i = 0;
                                $row = $Con->query($selQry);
                                if ($row->num_rows > 0) {
                                    while ($data = $row->fetch_assoc()) {
                                        $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $data['user_name']; ?></td>
                                    <td><?php echo $data['user_email']; ?></td>
                                    <td><?php echo $data['user_contact']; ?></td>
                                    <td><?php echo $data['user_address']; ?></td>
                                    <td><?php echo $data['place_name']; ?></td>
                                    <td><?php echo $data['localplace_name']; ?></td>
                                    <td>
                                        <img src="../Assets/Files/User/Photo/<?php echo $data['user_photo']; ?>" 
                                             alt="<?php echo $data['user_name']; ?>" 
                                             width="80" height="80" 
                                             class="rounded-circle" 
                                             style="object-fit: cover;">
                                    </td>
                                </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                <tr>
                                    <td colspan="8" class="text-muted">No Users Found</td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.view_users_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.users_card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.users_card:hover {
    transform: translateY(-5px);
}

.table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
    border: 1px solid #dee2e6;
}

.table td {
    border: 1px solid #dee2e6;
    vertical-align: middle;
}

@media (max-width: 768px) {
    .table th,
    .table td {
        padding: 10px 8px;
        font-size: 0.9rem;
    }
    
    .users_card {
        margin: 0 10px;
    }
}
</style>

<?php include('Footer.php'); ?>