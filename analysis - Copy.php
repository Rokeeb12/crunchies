<?php
session_start();
include "connect_to_mysqli.php"; 

$delete_query = "DELETE FROM ord WHERE payment_status='Pending' AND DATE(Date) < NOW() - INTERVAL 2 DAY";
mysqli_query($con, $delete_query);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CTtaste Dashboard</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">

  <style>
    :root {
      --sidebar-w: 260px;
      --sidebar-collapsed-w: 82px;
      --accent: #ff7b45;
      --bg: #fbfaf9;
      --card-bg: #ffffff;
      --muted: #6c757d;
    }

    [data-theme="dark"] {
      --bg: #0f1112;
      --card-bg: #121416;
      --muted: #e0e0e0;
      --accent: #ff7b45;
      --text-color: #ffffff;
      --table-border: #333;
    }

    body {
      background: var(--bg);
      color: var(--text-color);
      transition: background .3s, color .3s;
    }










.sidebar {
      width: var(--sidebar-w);
      min-height: 100vh;
      background: #212529;
      color: #adb5bd;
      position: fixed;
      top: 0;
      left: 0;
      transition: width .3s, left .3s;
      z-index: 1100;
      padding-top: 18px;
    }
    .sidebar.collapsed { width: var(--sidebar-collapsed-w); }
    .sidebar .brand {
      color: #fff;
      font-weight: 700;
      text-align: center;
      margin-bottom: 12px;
    }
    .sidebar .nav-link {
      color: #adb5bd;
      padding: .6rem .85rem;
      border-radius: 8px;
      display: flex;
      align-items: center;
      gap: .75rem;
      margin: 4px 6px;
      transition: background .2s;
    }
    .sidebar .nav-link.active, .sidebar .nav-link:hover {
      background: #343a40;
      color: #fff;
    }

    .main-wrap {
      margin-left: var(--sidebar-w);
      padding: 1rem;
      transition: margin-left .3s;
    }
    .main-wrap.expanded { margin-left: var(--sidebar-collapsed-w); }

    @media (max-width: 991px) {
      .sidebar { left: -280px; }
      .sidebar.active { left: 0; box-shadow: 4px 0 12px rgba(0,0,0,0.25); }
      .main-wrap { margin-left: 0 !important; padding: 0.8rem; }
    }

    .topbar {
      background: var(--card-bg);
      border-radius: 10px;
      padding: .6rem 1rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      border: 1px solid rgba(0,0,0,0.04);
      margin-bottom: 1rem;
      gap: .75rem;
    }

    .search-box {
      position: relative;
      width: 320px;
      max-width: 100%;
    }

    .search-box input {
      width: 100%;
      border-radius: 30px;
      padding-left: 40px;
      border: 1px solid rgba(0,0,0,0.06);
    }

    .search-box .bi-search {
      position: absolute;
      left: 14px;
      top: 8px;
      color: #aaa;
    }

    table.dataTable th {
      background: #f8f9fa;
      color: #333;
      font-weight: 600;
    }

    [data-theme="dark"] table.dataTable th {
      background-color: #222529;
      color: #fff;
    }

    [data-theme="dark"] table.dataTable td {
      background-color: #1a1d20;
      color: #f1f1f1;
      border-bottom: 1px solid #333;
    }

    .site-footer {
      text-align: center;
      font-size: 14px;
      margin-top: 2rem;
      color: var(--muted);
    }

    @media (max-width: 576px) {
      .sidebar {
        position: fixed;
        z-index: 1200;
      }
    }
  </style>
</head>

<?php
$codd = $_SESSION['ider'];

$stmt = $con->prepare("SELECT * FROM regg WHERE code = ?");
$stmt->bind_param("s", $codd);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
  echo '<script>alert("Unauthorized access!");window.location.href = "register.php";</script>';
  exit;
}

$row = $result->fetch_assoc();
$sp = $row['name'];
?>

<body data-theme="light">

  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <div class="brand"><i class="bi bi-shop me-1"></i>Crunchies</div>
    <nav class="nav flex-column px-2" id="sidebarNav">
      <a href="admin.php" class="nav-link active"><i class="bi bi-speedometer2"></i><span class="label">Dashboard</span></a>
      <a href="profile.php" class="nav-link"><i class="bi bi-person-circle"></i><span class="label">Profile</span></a>
      <a href="category.php" class="nav-link"><i class="bi bi-card-list"></i><span class="label">Food Categories</span></a>
      <a href="menu.php" class="nav-link"><i class="bi bi-list-ul"></i><span class="label">Menu List</span></a>
      <li class="nav-item dropdown mb-2">
        <a class="nav-link dropdown-toggle text-white" href="#" id="ordersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">🍽 Orders</a>
        <ul class="dropdown-menu bg-white border-0" aria-labelledby="ordersDropdown">
          <li><a class="dropdown-item" href="today.php">Today Orders</a></li>
          <li><a class="dropdown-item" href="all.php">All Orders</a></li>
          <li><a class="dropdown-item" href="all2.php">Completed Orders</a></li>
        </ul>
      </li>

      <li class="nav-item dropdown mb-2">
        <a class="nav-link dropdown-toggle text-white" href="#" id="analysisDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">📊 Items Analysis</a>
        <ul class="dropdown-menu bg-white border-0" aria-labelledby="analysisDropdown">
          <li><a class="dropdown-item" href="analysis.php">Total Sales Per Item (Today)</a></li>
          <li><a class="dropdown-item" href="analysis2.php">Total Sales Per Item (Week)</a></li>
          <li><a class="dropdown-item" href="analysis3.php">Total Sales Per Item (Month)</a></li>
          <li><a class="dropdown-item" href="analysis4.php">Total Sales Per Item (Year)</a></li>
        </ul>
      </li>

      <a href="working.php" class="nav-link"><i class="bi bi-clock-history"></i><span class="label">Working Hours</span></a>
      <a href="#" class="nav-link"><i class="bi bi-credit-card"></i><span class="label">Transactions</span></a>
      <a href="review.php" class="nav-link"><i class="bi bi-chat-dots"></i><span class="label">Reviews</span></a>
      <a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i><span class="label">Logout</span></a>
    </nav>
  </aside>

  <!-- Main -->
  <main class="main-wrap" id="mainWrap">
    <div class="topbar">
      <button id="btnToggle" class="btn btn-sm btn-outline-secondary"><i class="bi bi-list"></i></button>
      <h6 class="mb-0 fw-bold">Welcome, <?php echo $sp ?></h6>
      <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" id='customSearch' class="form-control" placeholder="Search items...">
      </div>
      <button class="btn btn-sm btn-outline-secondary" id="themeToggle"><i class="bi bi-moon-stars"></i></button>
    </div>

 <br>
      <div class="card-body">
        
<form action="transact5.php" method="post" target="_blank">
  <input type="hidden" name="from_date">
  <input type="hidden" name="to_date" >
  <button type="submit" class="btn btn-danger mb-3">Download as PDF</button>
</form>



 
</form>
<div class="table-responsive">
          <table id="orderTable" class="table table-striped table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Item</th>
                <th>Quantity Sold</th>
                <th>Unit Price (₦)</th>
                <th>Total Sales (₦)</th>
                <th>% of Total</th>
              </tr>
            </thead>
            <tbody>
                

               <?php
include "connect_to_mysqli.php";

ini_set('display_errors',0);
$dear=date("Y-m-d");
$sqli ="SELECT item,   MAX(price) AS price, SUM(CASE WHEN DATE(Date) = '$dear' THEN quantity*price ELSE 0 END) AS sales
FROM (
    SELECT item, quantity, price, Date FROM enter WHERE quantity > 0 AND DATE(Date) = '$dear' AND stat2='Paid'
    UNION ALL
    SELECT item, quantity, price, Date FROM pak   WHERE quantity > 0 AND DATE(date) = '$dear' AND stat2='Paid'
) AS combined
GROUP BY item
ORDER BY item ASC
";
$result2 = $con->query($sqli);

$grandTotal2 = 0;

if ($result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        $item = $row['item'];
        $soldToday2 = $row['sales'];
$grandTotal2 +=  $soldToday2;
     

    }
}



?>




<?php
include "connect_to_mysqli.php";


 


$dear = date('Y-m-d'); 




 
    
$sqli = "SELECT 
    item, 
     MAX(price) AS price,
    SUM(CASE WHEN DATE(Date) = '$dear' THEN quantity ELSE 0 END) AS sold_today
    
    
FROM (
    SELECT item, quantity, price, Date FROM enter WHERE quantity > 0  AND stat2='Paid'
    UNION ALL
    SELECT item, quantity, price, Date FROM pak WHERE quantity > 0  AND stat2='Paid'
) AS combined
GROUP BY item
ORDER BY item ASC
";



$result = $con->query($sqli);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $item = $row['item'];
        $soldToday = $row['sold_today'];
     $price2 = $row['price'];

     $cad=$soldToday*$price2;
if ($grandTotal2 != 0) {
    $bad = ($cad / $grandTotal2) * 100;
} else {
    $bad = 0; 
}


   echo"
              <tr><td>$item</td><td>$soldToday</td><td>$price2</td><td>$cad</td><td>".round($bad,2 )."%</td></tr>
             
          
            ";
             }
    }
    ?>
            <tfoot class="table-light fw-bold">
                <?php
include "connect_to_mysqli.php";

$dear=date("Y-m-d");
$sqli ="SELECT item, SUM(CASE WHEN DATE(Date) = '$dear' THEN quantity ELSE 0 END) AS sold_today
FROM (
    SELECT item, quantity, Date FROM enter WHERE quantity > 0 AND DATE(Date) = '$dear'  AND stat2='Paid'
    UNION ALL
    SELECT item, quantity, Date FROM pak   WHERE quantity > 0 AND DATE(date) = '$dear'  AND stat2='Paid'
) AS combined
GROUP BY item
ORDER BY item ASC
";
$result = $con->query($sqli);

$grandTotal = 0;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $item = $row['item'];
        $soldToday = $row['sold_today'];

        $grandTotal += $soldToday;

    }
}



?>


               <?php
include "connect_to_mysqli.php";

$dear=date("Y-m-d");
$sqli ="SELECT item,   MAX(price) AS price, SUM(CASE WHEN DATE(Date) = '$dear' THEN quantity*price ELSE 0 END) AS sales
FROM (
    SELECT item, quantity, price, Date FROM enter WHERE quantity > 0 AND DATE(Date) = '$dear'  AND stat2='Paid'
    UNION ALL
    SELECT item, quantity, price, Date FROM pak   WHERE quantity > 0 AND DATE(date) = '$dear'  AND stat2='Paid'
) AS combined
GROUP BY item
ORDER BY item ASC
";
$result2 = $con->query($sqli);

$grandTotal2 = 0;

if ($result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        $item = $row['item'];
        $soldToday2 = $row['sales'];
         $price2 = $row['price'];
$grandTotal2 +=  $soldToday2;
    


    }
}



?>



 <?php
include "connect_to_mysqli.php";

$dear=date("Y-m-d");
$sqli ="SELECT item,   MAX(price) AS price, SUM(CASE WHEN DATE(Date) = '$dear' THEN (quantity * price / $grandTotal2) * 100 ELSE 0 END) AS salesbot
FROM (
    SELECT item, quantity, price, Date FROM enter WHERE quantity > 0 AND DATE(Date) = '$dear'  AND stat2='Paid'
    UNION ALL
    SELECT item, quantity, price, Date FROM pak   WHERE quantity > 0 AND DATE(date) = '$dear'   AND stat2='Paid'
) AS combined
GROUP BY item
ORDER BY item ASC
";
$result2 = $con->query($sqli);

$grandTotal3 = 0;

if ($result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        $item = $row['item'];
        $soldToday3 = $row['salesbot'];
   
$grandTotal3 +=  $soldToday3;
    


    }
}



?>




              <tr><td>Total</td><td> <?php echo $grandTotal; ?></td><td>-</td><td> <?php echo $grandTotal2; ?></td><td><?php echo $grandTotal3; ?>%</td></tr>
               </tbody>
            </tfoot>
             
          </table>
        </div>
      </div>
    </div>
    <footer class="site-footer">
      2025 © Crunchies. A product of <a href="#" class="text-success text-decoration-none">Crunchies</a>
    </footer>
  </main>

  <!-- JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
 <script>


  const body = document.body;
  const sidebar = document.getElementById("sidebar");
  const mainWrap = document.getElementById("mainWrap");
  const btnToggle = document.getElementById("btnToggle");
  const themeToggle = document.getElementById("themeToggle");
  const themeIcon = themeToggle.querySelector("i");

  const savedTheme = localStorage.getItem("theme") || "light";
  body.setAttribute("data-theme", savedTheme);
  updateThemeIcon(savedTheme);

  btnToggle.addEventListener("click", () => {
    if (window.innerWidth <= 991) sidebar.classList.toggle("active");
    else {
      sidebar.classList.toggle("collapsed");
      mainWrap.classList.toggle("expanded");
    }
  });

  themeToggle.addEventListener("click", () => {
    const current = body.getAttribute("data-theme");
    const newTheme = current === "light" ? "dark" : "light";
    body.setAttribute("data-theme", newTheme);
    localStorage.setItem("theme", newTheme);
    updateThemeIcon(newTheme);
  });

  function updateThemeIcon(theme) {
    if (theme === "dark") {
      themeIcon.classList.replace("bi-moon-stars", "bi-sun");
    } else {
      themeIcon.classList.replace("bi-sun", "bi-moon-stars");
    }
  }

  document.addEventListener("click", e => {
    if (window.innerWidth <= 991 && sidebar.classList.contains("active")) {
      if (!sidebar.contains(e.target) && !btnToggle.contains(e.target)) {
        sidebar.classList.remove("active");
      }
    }
  });




  </script>






<script>
var table = $('#orderTable').DataTable();

$('#customSearch').on('keyup', function () {
  table.search(this.value).draw();
});

</script>

</body>
</html>