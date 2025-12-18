<?php
session_start();


?>

<?php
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
 

  
    








<br><br>


 
</form>
      <div class="table-responsive">
        <table id="orderTable" class="table table-striped align-middle">
          <thead>
            <tr>
              <th>ORDER ID</th>
              <th>ORDER  CODE</th>
              <th>CUSTOMER</th>
            
              <th>LOCATION</th>
            
            </tr>
          </thead>
          <tbody>

<?php

include "connect_to_mysqli.php";


$query="SELECT * From ord ";

$result=mysqli_query($con, $query);


while ($row=mysqli_fetch_assoc($result)){
 $id=$row['id'];
  $code=$row['code'];
 $customer=$row['customer'];
  $location=$row['location'];






         
          echo"
          
            <tr>
            <td>$id</td>
              <td>$code</td>
              <td>$customer</td>
              <td>$location</td>
             
            
 
        </tr>
   ";
}
    ?>


          </tbody>
        </table>
      </div>
    </div>

    <footer class="site-footer">
      2025 © Cruchies. A product of <a href="#" class="text-success text-decoration-none">Crunchies</a>
    </footer>
  </main>

  <!-- JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

  <script>
;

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