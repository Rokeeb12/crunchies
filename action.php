<?php
session_start();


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

    .menu-section {
      background: var(--card-bg);
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(16,24,40,0.04);
      padding: 1.5rem;
    }

    table.dataTable {
      width: 100% !important;
      border-collapse: collapse;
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

     /* Topbar */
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
  </style>
</head>


<?php
	  include "connect_to_mysqli.php";
	  
$codd = $_SESSION['ider'];

$stmt = $con->prepare("SELECT * FROM regg WHERE code = ?");
$stmt->bind_param("s", $codd);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
echo  '<script>alert;window.location.href = "register.php";</script>';
 
} else {
    $stmt2 = $con->prepare("SELECT * FROM regg WHERE code = ?");
    $stmt2->bind_param("s", $codd);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    while ($row = $result2->fetch_array()) {
        $sp = $row['name'];
       
           $sp6 = $row['status'];
    }
    
}
?>
<body data-theme="light">
  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <div class="brand"><i class="bi bi-shop me-1"></i>Crunchies</div>
    <nav class="nav flex-column px-2" id="sidebarNav">
          <a href="admin.php" class="nav-link active"><i class="bi bi-speedometer2"></i><span class="label">Dashboard</span></a>
      <a href="#" class="nav-link"><i class="bi bi-person-circle"></i><span class="label">Profile</span></a>
      <a href="category.php" class="nav-link"><i class="bi bi-card-list"></i><span class="label">Food Categories</span></a>
      <a href="menu.php" class="nav-link"><i class="bi bi-list-ul"></i><span class="label">Menu List</span></a>
      
    <li class="nav-item dropdown mb-2">
      <a class="nav-link dropdown-toggle text-white" href="#" id="ordersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        🍽 Orders
      </a>
      <ul class="dropdown-menu bg-white border-0" aria-labelledby="ordersDropdown">
        <li><a class="dropdown-item white" href="today.php">Today Orders</a></li>
        <li><a class="dropdown-item white" href="all.php">All Orders</a></li>
        <li><a class="dropdown-item" href="all2.php">Completed Orders</a></li>
     </ul>
    </li>
       <li class="nav-item dropdown mb-2">
      <a class="nav-link dropdown-toggle text-white" href="#" id="ordersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
         📊 Items Analysis
      </a>
      <ul class="dropdown-menu bg-white border-0" aria-labelledby="ordersDropdown">
        <li><a class="dropdown-item white" href="analysis.php">Total items Sold Today</a></li>
        <li><a class="dropdown-item white" href="analysis2.php">Total items Sold For the week</a></li>
        <li><a class="dropdown-item" href="analysis3.php">Total items Sold For the Month</a></li>
         <li><a class="dropdown-item" href="analysis4.php">Total items Sold For the Year</a></li>
     </ul>
    </li>
      <a href="#" class="nav-link"><i class="bi bi-clock-history"></i><span class="label">Working Hours</span></a>
      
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
        <input type="text" id='customSearch' class="form-control" placeholder="Search orders...">
      </div>

      <button class="btn btn-sm btn-outline-secondary" id="themeToggle"><i class="bi bi-moon-stars"></i></button>
    </div>

    <!-- Reviews List -->
  	
<div class="container py-5">
  <div class="card shadow-sm">
    <div class="card-header bg-light">
      <h5 class="mb-0">Restaurant Working Hours</h5>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle table-bordered text-center">
          <thead class="table-light">
            <tr>
              <th>Day</th>
              <th>Opening Time</th>
              <th>Opening (Text)</th>
              <th>Closing Time</th>
              <th>Closing (Text)</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <!-- Monday -->
            <tr>
              <form action="work.php" method="POST">
            <input type="hidden" name="cod" value="<?php echo $codd; ?>">
                <input type="hidden" name="don" value="monday">
                <td>Monday</td>
                <td><input type="time" class="form-control open-time" name="mon"></td>
                <td><input type="text" class="form-control "></td>
                <td><input type="time" class="form-control close-time" name="mon2"></td>
                <td><input type="text" class="form-control "></td>
                <td><button type="submit" class="btn btn-success btn-sm w-100">Save</button></td>
              </form>
            </tr>

            <!-- Tuesday -->
            <tr>
              <form action="work.php" method="POST">
                <input type="hidden" name="cod" value="<?php echo $codd; ?>">
                <input type="hidden" name="don" value="tuesday">
                <td>Tuesday</td>
                <td><input type="time" class="form-control " name="mon"></td>
                <td><input type="text" class="form-control" ></td>
                <td><input type="time" class="form-control " name="mon2"></td>
                <td><input type="text" class="form-control " ></td>
                <td><button type="submit" class="btn btn-success btn-sm w-100">Save</button></td>
              </form>
            </tr>

            <!-- Wednesday -->
            <tr>
              <form action="work.php" method="POST">
                <input type="hidden" name="don" value="wednesday">
                <td>Wednesday</td>
                <td><input type="time" class="form-control open-time" name="mon"></td>
                <td><input type="text" class="form-control open-display" readonly placeholder="--:--"></td>
                <td><input type="time" class="form-control close-time" name="mon2"></td>
                <td><input type="text" class="form-control close-display" readonly placeholder="--:--"></td>
                <td><button type="submit" class="btn btn-success btn-sm w-100">Save</button></td>
              </form>
            </tr>

            <!-- Thursday -->
            <tr>
              <form action="work.php" method="POST">
                <input type="hidden" name="don" value="thursday">
                <td>Thursday</td>
                <td><input type="time" class="form-control open-time" name="mon"></td>
                <td><input type="text" class="form-control open-display" readonly placeholder="--:--"></td>
                <td><input type="time" class="form-control close-time" name="mon2"></td>
                <td><input type="text" class="form-control close-display" readonly placeholder="--:--"></td>
                <td><button type="submit" class="btn btn-success btn-sm w-100">Save</button></td>
              </form>
            </tr>

            <!-- Friday -->
            <tr>
              <form action="work.php" method="POST">
                <input type="hidden" name="don" value="friday">
                <td>Friday</td>
                <td><input type="time" class="form-control open-time" name="mon"></td>
                <td><input type="text" class="form-control open-display" ></td>
                <td><input type="time" class="form-control close-time" name="mon2"></td>
                <td><input type="text" class="form-control close-display" ></td>
                <td><button type="submit" class="btn btn-success btn-sm w-100">Save</button></td>
              </form>
            </tr>

            <!-- Saturday -->
            <tr>
              <form action="work.php" method="POST">
                <input type="hidden" name="don" value="saturday">
                <td>Saturday</td>
                <td><input type="time" class="form-control open-time" name="mon"></td>
                <td><input type="text" class="form-control open-display" ></td>
                <td><input type="time" class="form-control close-time" name="mon2"></td>
                <td><input type="text" class="form-control close-display"></td>
                <td><button type="submit" class="btn btn-success btn-sm w-100">Save</button></td>
              </form>
            </tr>

            <!-- Sunday -->
            <tr>
              <form action="work.php" method="POST">
                <input type="hidden" name="don" value="sunday">
                <td>Sunday</td>
                <td><input type="time" class="form-control open-time" name="mon"></td>
                <td><input type="text" class="form-control open-display" readonly placeholder="--:--"></td>
                <td><input type="time" class="form-control close-time" name="mon2"></td>
                <td><input type="text" class="form-control close-display" readonly placeholder="--:--"></td>
                <td><button type="submit" class="btn btn-success btn-sm w-100">Save</button></td>
              </form>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
// Auto-display selected time into the text boxes
document.querySelectorAll(".open-time").forEach(input => {
  input.addEventListener("input", function() {
    this.closest("tr").querySelector(".open-display").value = this.value;
  });
});

document.querySelectorAll(".close-time").forEach(input => {
  input.addEventListener("input", function() {
    this.closest("tr").querySelector(".close-display").value = this.value;
  });
});
</script>





    <footer class="site-footer">
      2025 © CTTaste. A product of <a href="#" class="text-success text-decoration-none">CTHostel</a>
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