<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Header.php');
?>

<!-- View Complaints Section -->
<!-- <section class="view_complaints_section layout_padding"> -->
    <div class="container">
        <div class="heading_container heading_center">
            <h2>View Complaints</h2>
            <p>Manage customer complaints and feedback</p>
        </div>
        
        <!-- Pending Complaints -->
        <div class="table-container card p-4 shadow-sm mb-4">
            <h4 class="mb-3 text-primary"><i class="fas fa-exclamation-triangle"></i> Pending Complaints</h4>
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-warning">
                        <tr>
                            <th style="width:80px;">SI.NO</th>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Title</th>
                            <th>Content</th>
                            <th style="width:120px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $selqry = "SELECT * 
                                   FROM tbl_complaint c 
                                   INNER JOIN tbl_user u ON c.user_id = u.user_id 
                                   WHERE c.complaint_status = 0
                                   ORDER BY c.complaint_date DESC";
                        $result = $Con->query($selqry);
                        if ($result->num_rows > 0) {
                            while ($data = $result->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $data['user_name']; ?></td>
                            <td><?php echo $data['user_email']; ?></td>
                            <td><?php echo $data['user_contact']; ?></td>
                            <td><?php echo $data['complaint_title']; ?></td>
                            <td><?php echo substr($data['complaint_content'], 0, 50) . (strlen($data['complaint_content']) > 50 ? '...' : ''); ?></td>
                            <td>
                                <a href="Reply.php?cid=<?php echo $data['complaint_id']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-reply"></i> Reply
                                </a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                        ?>
                        <tr><td colspan="7" class="text-muted">No Pending Complaints</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Replied Complaints -->
        <div class="table-container card p-4 shadow-sm">
            <h4 class="mb-3 text-success"><i class="fas fa-check-circle"></i> Replied Complaints</h4>
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-success">
                        <tr>
                            <th style="width:80px;">SI.NO</th>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Title</th>
                            <th>Content</th>
                            <th style="width:200px;">Reply</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $selqry = "SELECT * 
                                   FROM tbl_complaint c 
                                   INNER JOIN tbl_user u ON c.user_id = u.user_id 
                                   WHERE c.complaint_status=1
                                   ORDER BY c.complaint_date DESC";
                        $result = $Con->query($selqry);
                        if ($result->num_rows > 0) {
                            while ($data = $result->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $data['user_name']; ?></td>
                            <td><?php echo $data['user_email']; ?></td>
                            <td><?php echo $data['user_contact']; ?></td>
                            <td><?php echo $data['complaint_title']; ?></td>
                            <td><?php echo substr($data['complaint_content'], 0, 50) . (strlen($data['complaint_content']) > 50 ? '...' : ''); ?></td>
                            <td><?php echo substr($data['complaint_reply'], 0, 50) . (strlen($data['complaint_reply']) > 50 ? '...' : ''); ?></td>
                        </tr>
                        <?php
                            }
                        } else {
                        ?>
                        <tr><td colspan="7" class="text-muted">No Replied Complaints</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<style>
.view_complaints_section {
    padding: 60px 0;
    background: #f8f9fa;
    min-height: 80vh;
}

.table-container {
    width: 100%;
    margin-bottom: 30px;
}

.table-container h4 {
    margin-bottom: 20px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
    border: 1px solid #dee2e6;
}

.table td {
    vertical-align: middle;
    border: 1px solid #dee2e6;
}

.btn {
    padding: 8px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border: none;
    cursor: pointer;
    font-size: 0.9rem;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 10px rgba(102, 126, 234, 0.4);
    color: white;
    text-decoration: none;
}

@media (max-width: 768px) {
    .table th,
    .table td {
        padding: 10px 5px;
        font-size: 0.85rem;
    }
    
    .table-container {
        margin: 0 10px;
    }
}
</style>

<?php include('Footer.php'); ?>