<?php
session_start();

?>


<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Crunchies Dashboard - Dashboard</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

  <style>
    :root {
      --sidebar-w: 260px;
      --sidebar-collapsed-w: 82px;
    }

    :root {
      --sidebar-bg: #212529;
      --sidebar-text: #adb5bd;
      --sidebar-active: #343a40;
      --main-bg: #f8f9fc;
      --text-color: #212529;
      --card-bg: #fff;
      --muted: #6c757d;
      --peach: #f9d7cf;
      --peach-accent: #f5bfb0;
    }

    [data-theme="dark"] {
      --sidebar-bg: #111316;
      --sidebar-text: #d1d5db;
      --sidebar-active: #1f2326;
      --main-bg: #0f1112;
      --text-color: #e9ecef;
      --card-bg: #17191b;
      --muted: #9aa0a6;
      --peach: #3d2b22;
      --peach-accent: #6d554a;
    }

    /* Make all text white in dark theme */
[data-theme="dark"] {
  --sidebar-bg: #111316;
  --sidebar-text: #ffffff; /* Changed to pure white */
  --sidebar-active: #1f2326;
  --main-bg: #0f1112;
  --text-color: #ffffff;   /* White text everywhere */
  --card-bg: #17191b;
  --muted: #cccccc;        /* Slightly dim white for muted text */
  --peach: #3d2b22;
  --peach-accent: #6d554a;
}

/* Ensure everything inside body switches text color properly */
[data-theme="dark"] body,
[data-theme="dark"] .card,
[data-theme="dark"] .nav-link,
[data-theme="dark"] .muted,
[data-theme="dark"] .sidebar,
[data-theme="dark"] .topbar,
[data-theme="dark"] h1,
[data-theme="dark"] h2,
[data-theme="dark"] h3,
[data-theme="dark"] h4,
[data-theme="dark"] h5,
[data-theme="dark"] h6,
[data-theme="dark"] p,
[data-theme="dark"] small,
[data-theme="dark"] span,
[data-theme="dark"] div,
[data-theme="dark"] label {
  color: #ffffff !important;
}

/* Optional: ensure input fields have light text too */
[data-theme="dark"] input,
[data-theme="dark"] textarea,
[data-theme="dark"] select {
  background-color: #222 !important;
  color: #ffffff !important;
  border-color: #444 !important;
}

/* Optional: make buttons readable */
[data-theme="dark"] .btn {
  color: #ffffff !important;
  border-color: #555 !important;
}


.close-store p {
  color: #000 !important;
}

.close-store a {
  color: #000 !important;
  text-decoration:underline;
}

#copyLinkBtn {
  color: #000 !important;
  border-color: #000 !important;
}

#copyLinkBtn:hover {
  background-color: #000 !important;
  color: #fff !important;
}


    body {
      background: var(--main-bg);
      color: var(--text-color);
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      transition: background .25s, color .25s;
      overflow-x: hidden;
    }

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-w);
      min-height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      background: var(--sidebar-bg);
      color: var(--sidebar-text);
      padding-top: 18px;
      transition: width .3s ease, left .35s ease;
      z-index: 1100;
    }

    /* Ensure dropdowns appear above sidebar on mobile */
.sidebar .dropdown-menu {
  position: absolute !important;
  z-index: 1300 !important;
}

/* Fix sidebar links for mobile clicks */
@media (max-width: 991px) {
  .sidebar .dropdown-toggle::after {
    float: right;
    margin-top:0.3rem;
  }
}

    .sidebar.collapsed {
      width: var(--sidebar-collapsed-w);
    }

    .sidebar .brand {
      font-weight: 700;
      color: white;
      font-size: 1.25rem;
      text-align: center;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: .5rem;
      justify-content: center;
    }

    .sidebar .nav-link {
      color: var(--sidebar-text);
      padding: .55rem .85rem;
      border-radius: 8px;
      margin: 6px 8px;
      display: flex;
      align-items: center;
      gap: .8rem;
      transition: background .2s, color .2s;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background: var(--sidebar-active);
      color: #fff;
    }

    .sidebar .nav-link .label { white-space: nowrap; }
    .sidebar.collapsed .label { display: none; }
    .sidebar.collapsed .brand span { display: none; }

    /* Main content */
    .main-wrap {
      margin-left: var(--sidebar-w);
      padding: 1.25rem;
      transition: margin-left .3s ease;
    }

    .main-wrap.expanded {
      margin-left: var(--sidebar-collapsed-w);
    }

    @media (max-width: 991px) {
      .sidebar { left: -280px; }
      .sidebar.active { left: 0; }
      .main-wrap { margin-left: 0 !important; }
      
    }

    /* Smooth slide effect for sidebar mobile */
    @media (max-width: 991px) {
      .sidebar {
        box-shadow: 2px 0 8px rgba(0, 0, 0, 0.25);
      }
    }

    /* Topbar */
    .topbar {
      background: var(--card-bg);
      border-radius: 8px;
      padding: .6rem 1rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      border: 1px solid rgba(0, 0, 0, .04);
    }

    .search-input {
      width: 340px;
      max-width: 100%;
    }

    .card {
      background: var(--card-bg);
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(16, 24, 40, 0.04);
      border: none;
    }

    .banner {
      border-radius: 12px;
      overflow: hidden;
      height: 360px;
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      background: #ddd center/cover no-repeat;
    }

    .banner .link-box {
      width: 90%;
      margin: 12px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 8px;
      padding: .6rem .8rem;
      display: flex;
      align-items: center;
      gap: .6rem;
    }

    .close-store {
      margin: 12px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 10px;
      padding: .6rem;
    }

    .close-store .btn-close-store {
      background: #4fd1c5;
      color: #062a2a;
      border-radius: 12px;
      padding: .6rem 1rem;
      border: none;
    }

    .stat-card {
      min-height: 110px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .chart-box {
      background: var(--peach);
      border-radius: 12px;
      padding: 18px;
      box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.02);
    }

    .muted { color: var(--muted);
     }
  </style>
</head>
<?php
	  include "connect_to_mysqli.php";
	  
$code = $_SESSION['ider'];

$stmt = $con->prepare("SELECT * FROM regg WHERE code = ?");
$stmt->bind_param("s", $code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
echo  '<script>alert;window.location.href = "register.php";</script>';
 
} else {
    $stmt2 = $con->prepare("SELECT * FROM regg WHERE code = ?");
    $stmt2->bind_param("s", $code);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    while ($row = $result2->fetch_array()) {
        $sp = $row['name'];
       
           $sp6 = $row['status'];
    }
    
}
?>




<body data-theme="light">

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="brand px-3">
      <i class="bi bi-shop" style="font-size:1.2rem;color:#fff"></i><span>crunchies</span>
    </div>

    <nav class="nav flex-column px-2" id="sidebarNav">
  <a href="admin.php" class="nav-link active"><i class="bi bi-speedometer2"></i><span class="label">Dashboard</span></a>
  <a href="profile.php" class="nav-link"><i class="bi bi-person-circle"></i><span class="label">Profile</span></a>
  <a href="category.php" class="nav-link"><i class="bi bi-card-list"></i><span class="label">Food Categories</span></a>
  <a href="menu.php" class="nav-link"><i class="bi bi-list-ul"></i><span class="label">Menu List</span></a>

  <!-- Orders Dropdown -->
  <li class="nav-item dropdown mb-2">
    <a class="nav-link dropdown-toggle" href="#" id="ordersDropdown1" role="button" data-bs-toggle="dropdown" aria-expanded="false">
      🍽 Orders
    </a>
    <ul class="dropdown-menu bg-white border-0" aria-labelledby="ordersDropdown1">
      <li><a class="dropdown-item" href="today.php">Today Orders</a></li>
      <li><a class="dropdown-item" href="all.php">All Orders</a></li>
      <li><a class="dropdown-item" href="all2.php">Completed Orders</a></li>
    </ul>
  </li>

  <!-- Items Analysis Dropdown -->
  <li class="nav-item dropdown mb-2">
    <a class="nav-link dropdown-toggle" href="#" id="itemsDropdown2" role="button" data-bs-toggle="dropdown" aria-expanded="false">
      📊 Items Analysis
    </a>
    <ul class="dropdown-menu bg-white border-0" aria-labelledby="itemsDropdown2">
      <li><a class="dropdown-item" href="analysis.php">Total Items Sold Today</a></li>
      <li><a class="dropdown-item" href="analysis2.php">Total Items Sold This Week</a></li>
      <li><a class="dropdown-item" href="analysis3.php">Total Items Sold This Month</a></li>
      <li><a class="dropdown-item" href="analysis4.php">Total Items Sold This Year</a></li>
    </ul>
  </li>

  <a href="working.php" class="nav-link"><i class="bi bi-clock-history"></i><span class="label">Working Hours</span></a>
  <a href="#" class="nav-link"><i class="bi bi-credit-card"></i><span class="label">Transactions</span></a>
  <a href="review.php" class="nav-link"><i class="bi bi-chat-dots"></i><span class="label">Reviews</span></a>
  <a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i><span class="label">Logout</span></a>
</nav>

  </aside>

  <!-- MAIN -->
  <main class="main-wrap" id="mainWrap">

    <!-- TOPBAR -->
    <div class="topbar mb-3">
      <div class="d-flex align-items-center gap-2">
        <button class="btn btn-sm btn-outline-secondary" id="btnToggle"><i class="bi bi-list"></i></button>
        <h5 class="mb-0">WELCOME! <?php echo $sp; ?></h5>
      </div>

      <div class="d-flex align-items-center gap-2">
        <div class="input-group search-input me-2 d-none d-md-flex">
          <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
          <input id="headerSearch" class="form-control form-control-sm border-0" placeholder="Search..." aria-label="Search">
        </div>

        <i class="bi bi-moon-stars theme-toggle" id="themeToggle" style="font-size:1.25rem;cursor:pointer"></i>
        <div class="position-relative">
          <i class="bi bi-bell" style="font-size:1.25rem"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">1</span>
        </div>
      </div>
    </div>

    <div style="height:6px; background:linear-gradient(90deg,#ffd6cc,#fff); border-radius:6px; margin-bottom:14px"></div>

    <div class="row g-3">
      <!-- LEFT column -->
      <div class="col-lg-4">
        <div class="banner card" style="background-image:url('item7.jpeg');">
          <div class="link-box ms-3" style="margin-bottom:10px; max-width:86%;">
            <small class="text-truncate" id="storeLink">https://Crunchies.com/</small>
            <button class="btn btn-sm btn-outline-secondary ms-auto" style="color:#000;" id="copyLinkBtn" ><i class="bi bi-clipboard"></i></button>
          </div>
          <div class="close-store card" style="width:90%; margin-left:12px; margin-bottom:12px;">
            <div class="card-body p-3">







    <?php
$sqli = $con->prepare("SELECT * FROM regg WHERE code = ?");
$sqli->bind_param("s", $code);
$sqli->execute();
$result = $sqli->get_result();

while ($row = $result->fetch_assoc()) {
  $madd = $row['store'];

  if ($madd == 'OPEN') {
    echo "
    <form method='post' class='sam_formm'>
      <input type='hidden' name='code' value='$code'/>
      <button  type='submit' class='btn btn-close-store w-100 mb-2'>ClOSE Store</button>
    </form>
    ";
  
  }
    elseif($madd == 'CLOSED') {
    echo "
    <form method='post' class='sam_formm'>
      <input type='hidden' name='code' value='$code'/>
      <button  type='submit' class='btn btn-close-store w-100 mb-2'>OPEN Store</button>
    </form>
    ";
  
  }
  
}
?>
<p class="mb-0" style="font-size:.92rem; color:#000;">
  Kindly follow us on 
  <a href="#" style="color:#000; text-decoration:underline;">Instagram</a> and 
  <a href="#" style="color:#000; text-decoration:underline;">Twitter</a>.
</p>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT column -->
      <div class="col-lg-8">
        <!-- top two boxes -->
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <div class="card p-3 stat-card">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <small class="text-muted">Promote your brand</small>
                  <div class="fw-semibold">Get featured and boost visibility</div>
                </div>
                <div><button class="btn btn-outline-secondary btn-sm">Promote</button></div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card p-3 stat-card">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <small class="text-muted">View your sales</small>
                  <div class="fw-semibold">Track performance and insights</div>
                </div>
                <div><button class="btn btn-outline-secondary btn-sm">View sales</button></div>
              </div>
            </div>
          </div>
        </div>

               <?php
include "connect_to_mysqli.php";

$dear=date("Y-m-d");
$sqli ="SELECT item,   MAX(price) AS price, SUM(CASE WHEN YEAR(Date) = YEAR(CURDATE()) THEN quantity*price ELSE 0 END) AS sales
FROM (
    SELECT item, quantity, price, Date FROM enter WHERE quantity > 0 AND stat2='Paid'
    UNION ALL
    SELECT item, quantity, price, Date FROM pak   WHERE quantity > 0 AND stat2='Paid'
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

        <!-- stat boxes -->
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <div class="card p-4 stat-card text-center">
              <div class="mb-2"><i class="bi bi-wallet2" style="font-size:1.6rem;color:#ff7b6b;"></i></div>
              <div class="h5 mb-0">₦<?php echo $grandTotal2 ; ?></div>
              <small class="muted">Total Revenue</small>
            </div>
          </div>

          <?php

          $q1 = $con->prepare("SELECT SUM(num) AS item_qty
                             FROM kod WHERE cod = ?");
        $q1->bind_param("s", $code);
        $q1->execute();
        $ton = (int)$q1->get_result()->fetch_assoc()['item_qty'];
        $q1->close();

          ?>

          <div class="col-md-4">
            <div class="card p-4 stat-card text-center">
              <div class="mb-2"><i class="bi bi-grid-3x3-gap" style="font-size:1.6rem;color:#1aa773;"></i></div>
              <div class="h5 mb-0"><?php echo $ton; ?></div>
              <small class="muted">Total Menus</small>
            </div>
          </div>
          <?php
    date_default_timezone_set("Africa/Lagos");
          $dear=date("Y-m-d ");


 $sqli = "SELECT sum(num) from ord WHERE DATE(Date) ='$dear' ";
			
		   $sqli2 = mysqli_query($con,$sqli);
			  
			   while($row = mysqli_fetch_array($sqli2))
				    
					{
					$k=$row[0];
					$tot=$k;
					
					} 

?> 
          <div class="col-md-4">
            <div class="card p-4 stat-card text-center">
              <div class="mb-2"><i class="bi bi-basket" style="font-size:1.6rem;color:#2ea4ff;"></i></div>
              <div class="h5 mb-0"><?php if($tot>0){
 echo $tot;
              }
               else{
                echo 0;
               }
                 ?></div>
              <small class="muted">Today's Orders</small>
            </div>
          </div>
        </div>

        <!-- Monthly Analysis -->
        <div class="card mt-3">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div>
                <h6 class="mb-0">Monthly Analysis</h6>
                <small class="muted">Monthly Orders Analysis</small>
              </div>
            </div>
            <div class="chart-box mt-2">
              <canvas id="monthlyChart" height="160"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>







<script>
$(function () {
  $(document).on('submit', '.sam_formm', function (e) {
 

     var $form = $(this);

   $.ajax({
      url: 'store.php',
      type: 'POST',
      data: $form.serialize(),
      dataType: 'json',
      success: function (res) {
        if (res.success) {
         
      console.log(res.new_status)    
     $('#pack_' + res.code).text(res.new_status);

 

 

        } else {
           console.log( res.message);

        }
      },
      error: function (xhr) {
        console.log('AJAX error:', xhr.responseText);
      }
    });
  });
});
</script>




















<script>
  const sidebar = document.getElementById('sidebar');
  const btnToggle = document.getElementById('btnToggle');
  const mainWrap = document.getElementById('mainWrap');
  const themeToggle = document.getElementById('themeToggle');
  const body = document.body;

  // ✅ Load saved theme from localStorage (persistent)
  const savedTheme = localStorage.getItem("theme") || "light";
  body.setAttribute("data-theme", savedTheme);
  updateThemeIcon(savedTheme);

  // Sidebar Toggle
  btnToggle.addEventListener('click', () => {
    if (window.innerWidth < 992) {
      sidebar.classList.toggle('active');
    } else {
      const isCollapsed = sidebar.classList.toggle('collapsed');
      mainWrap.classList.toggle('expanded', isCollapsed);
    }
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth >= 992) {
      sidebar.classList.remove('active');
    } else {
      sidebar.classList.remove('collapsed');
      mainWrap.classList.remove('expanded');
    }
  });

  // ✅ Auto collapse sidebar on link click
  document.querySelectorAll('#sidebarNav .nav-link').forEach(link => {
    link.addEventListener('click', e => {
      document.querySelectorAll('#sidebarNav .nav-link').forEach(l => l.classList.remove('active'));
      link.classList.add('active');
      if (window.innerWidth < 992) sidebar.classList.remove('active');
      else {
        sidebar.classList.add('collapsed');
        mainWrap.classList.add('expanded');
      }
    });
  });

  // ✅ Theme Toggle (dark/light with persistence)
  themeToggle.addEventListener("click", function () {
    const current = body.getAttribute("data-theme");
    const newTheme = current === "light" ? "dark" : "light";
    body.setAttribute("data-theme", newTheme);
    localStorage.setItem("theme", newTheme);
    updateThemeIcon(newTheme);
  });

  function updateThemeIcon(theme) {
    if (theme === "dark") {
      themeToggle.classList.remove("bi-moon-stars");
      themeToggle.classList.add("bi-sun");
    } else {
      themeToggle.classList.remove("bi-sun");
      themeToggle.classList.add("bi-moon-stars");
    }
  }

  // ✅ Chart.js
  const ctx = document.getElementById('monthlyChart').getContext('2d');
  const data = {
    labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
    datasets: [{
      label: 'Total Orders',
      data: [12,19,10,14,9,16,20,18,12,10,8,15],
      tension: 0.35,
      fill: true,
      borderColor: '#f5bfb0',
      pointBackgroundColor: '#f5bfb0',
      borderWidth: 2,
      backgroundColor: (context) => {
        const chart = context.chart;
        const { ctx, chartArea } = chart;
        if (!chartArea) return 'rgba(245,191,176,0.45)';
        const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
        gradient.addColorStop(0, 'rgba(245,191,176,0.8)');
        gradient.addColorStop(1, 'rgba(249,215,207,0.1)');
        return gradient;
      }
    }]
  };

  new Chart(ctx, {
    type: 'line',
    data,
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        x: { grid: { display: false } },
        y: { grid: { color: 'rgba(0,0,0,0.05)' }, beginAtZero: true }
      }
    }
});
</script>
<script>
 document.querySelectorAll('.sidebar .dropdown-toggle').forEach(drop => {
  drop.addEventListener('click', () => {
    if (window.innerWidth < 992) {
      sidebar.classList.remove('active'); 
    }
  });
});

  </script>
</html>
