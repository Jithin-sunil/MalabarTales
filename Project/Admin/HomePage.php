<?php
include('Header.php');
include('../Assets/Connection/Connection.php');

// Fetch counts
$userCount   = $Con->query("SELECT COUNT(*) as c FROM tbl_user")->fetch_assoc()['c'];
$vendorCount = $Con->query("SELECT COUNT(*) as c FROM tbl_vendor")->fetch_assoc()['c'];
$orderCount = $Con->query("SELECT COUNT(*) as c FROM tbl_orderhead")->fetch_assoc()['c'];
$totalIncome  = $Con->query("SELECT IFNULL(SUM(orderhead_amount*0.05),0) as amt 
                             FROM tbl_orderhead 
                             WHERE orderhead_status=6")->fetch_assoc()['amt'];
?>

<div class="row">
  <!-- Users -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-primary text-white rounded-circle p-3 me-3">
          <i class="ti ti-users fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Users</h6>
          <h4 class="fw-bold mb-0"><?php echo $userCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Vendors -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-success text-white rounded-circle p-3 me-3">
          <i class="ti ti-user fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Vendors</h6>
          <h4 class="fw-bold mb-0"><?php echo $vendorCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Orders -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-warning text-white rounded-circle p-3 me-3">
          <i class="ti ti-calendar fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Orders</h6>
          <h4 class="fw-bold mb-0"><?php echo $orderCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Income -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-danger text-white rounded-circle p-3 me-3">
          <i class="ti ti-currency-rupee fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Income (5%)</h6>
          <h4 class="fw-bold mb-0">₹<?php echo $totalIncome; ?></h4>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Recent Foods -->
<div class="col-lg-12">
  <div class="card w-100">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Recent Foods</h5>
      <div class="row">
        <?php
        $foods = $Con->query("SELECT f.*, v.vendor_name, c.category_name 
                              FROM tbl_food f 
                              INNER JOIN tbl_vendor v ON f.vendor_id=v.vendor_id
                              INNER JOIN tbl_subcategory sc ON f.subcategory_id=sc.subcategory_id
                              INNER JOIN tbl_category c ON sc.category_id=c.category_id
                              ORDER BY f.food_id DESC LIMIT 4");
        while($row = $foods->fetch_assoc()) {
        ?>
        <div class="col-sm-6 col-xl-3">
          <div class="card overflow-hidden rounded-2">
            <div class="card-body pt-3 p-4">
              <h6 class="fw-semibold fs-4"><?php echo $row['food_name']; ?></h6>
              <p class="mb-1">Vendor: <?php echo $row['vendor_name']; ?> (<?php echo $row['category_name']; ?>)</p>
              <p class="mb-1">Details: <?php echo $row['food_description']; ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold fs-4 mb-0">₹<?php echo $row['food_price']; ?></h6>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Recent Orders -->
  <div class="col-lg-6">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Recent Orders</h5>
        <div class="table-responsive">
          <table class="table text-nowrap mb-0 align-middle">
            <thead class="text-dark fs-4">
              <tr>
                <th>ID</th>
                <th>User</th>
                <th>Order Details</th>
                <th>Amount</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $qry = $Con->query("SELECT oh.*, u.user_name 
                                  FROM tbl_orderhead oh
                                  INNER JOIN tbl_user u ON oh.user_id=u.user_id 
                                  ORDER BY oh.orderhead_id DESC LIMIT 5");
              while($r = $qry->fetch_assoc()) {
                $status = ($r['orderhead_status']==6) ? 'Completed' : 'Pending';
              ?>
              <tr>
                <td><?php echo $r['orderhead_id']; ?></td>
                <td><?php echo $r['user_name']; ?></td>
                <td>Food Order #<?php echo $r['orderhead_id']; ?></td>
                <td>₹<?php echo $r['orderhead_amount'] ?: 'N/A'; ?></td>
                <td>
                  <span class="badge bg-<?php echo ($status=='Completed')?'success':'warning'; ?>">
                    <?php echo $status; ?>
                  </span>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Latest Complaints -->
  <div class="col-lg-6">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Latest Complaints</h5>
        <div class="table-responsive">
          <table class="table text-nowrap mb-0 align-middle">
            <thead class="text-dark fs-4">
              <tr>
                <th>ID</th>
                <th>From</th>
                <th>Title</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $complaints = $Con->query("SELECT c.*, u.user_name 
                                         FROM tbl_complaint c 
                                         LEFT JOIN tbl_user u ON c.user_id=u.user_id 
                                         ORDER BY c.complaint_id DESC LIMIT 5");
              while($c = $complaints->fetch_assoc()) {
                $cstatus = ($c['complaint_status']==0) ? "Pending" : "Replied";
                $from = $c['user_name'] ?: 'Unknown';
              ?>
              <tr>
                <td><?php echo $c['complaint_id']; ?></td>
                <td><?php echo $from; ?></td>
                <td><?php echo $c['complaint_title']; ?></td>
                <td><?php echo $cstatus; ?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
include('Footer.php');
?>