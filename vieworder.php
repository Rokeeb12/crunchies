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

.table-responsive {
  overflow-x: auto !important;
  overflow-y: visible !important;
  position: relative;
}

table.dataTable {
  overflow: visible !important;
}

.dropdown-menu {
  z-index: 3000 !important;
  position: absolute !important;
}



@media (max-width: 768px) {
  .table-responsive {
    overflow-x: auto;
    display: block;
    width: 100%;
  }
  table {
    width: 100%;
    min-width: 600px; 
  }
  .dropdown-menu {
    font-size:14px;
}
}



@media (max-width: 991px) {
  .sidebar {
    width: 240px;
    position: fixed;
    left: -240px;
    top: 0;
    bottom: 0;
    background: #212529;
    transition: all 0.3s ease;
  }

  .sidebar.active {
    left: 0;
  }

  .main-wrap {
    margin-left: 0 !important;
    width: 100%;
  }

  .overlay.show {
    display:block;
}
}

.modal-dialog {
  max-width: 400px;
}

@media (max-width: 576px) {
  .modal-dialog {
    margin: 1rem;
    max-width:95%;
}
}

.sidebar, .main-wrap {
  transition: all 0.3s ease-in-out;
}



    /* Sidebar */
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
    .sidebar.collapsed {
      width: var(--sidebar-collapsed-w);
    }
    .sidebar .brand {
      color: #fff;
      font-weight: 700;
      text-align: center;
      margin-bottom: 12px;
      transition: opacity .3s;
    }
    .sidebar.collapsed .brand span {
      display: none;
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
      white-space: nowrap;
    }
    .sidebar .nav-link.active, .sidebar .nav-link:hover {
      background: #343a40;
      color: #fff;
    }
    .sidebar.collapsed .nav-link .label {
      display: none;
    }
    .sidebar.collapsed .nav-link {
      justify-content: center;
    }

    .main-wrap {
      margin-left: var(--sidebar-w);
      padding: 1rem;
      transition: margin-left .3s;
    }
    .main-wrap.expanded {
      margin-left: var(--sidebar-collapsed-w);
    }

    @media (max-width: 991px) {
      .sidebar {
        position: fixed;
        left: -280px;
        top: 0;
        height: 100%;
        transition: left 0.3s ease;
        z-index: 2000;
      }

      .sidebar.active {
        left: 0;
        box-shadow: 4px 0 12px rgba(0,0,0,0.45);
      }

      .overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        display: none;
      }

      .overlay.show {
        display: block;
      }

      .main-wrap {
        margin-left: 0 !important;
        padding: 0.8rem;
      }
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

     img {
  width: 50px;        
  height: 50px;        
  object-fit: cover;   
  border-radius: 8px; 
  border: 1px solid #ddd;
  transition: transform 0.2s ease, border-color 0.2s;
}

img:hover {
  transform: scale(1.05);
  border-color: var(--accent); 
}


[data-theme="dark"]  img {
  border-color:#444;
}
.table-responsive {
  overflow: visible !important;
  position: relative !important;
  z-index: 1;
}

.table td {
  position: static !important;
}
.table .dropdown {
  position: relative !important;
}


.table .dropdown-menu {
  min-width: 180px;
  border-radius: 10px;
  box-shadow: 0 6px 14px rgba(0,0,0,0.15);
 
  position: absolute; 
  top: auto;
  left: auto;
  transform: none;
}



@keyframes fadeIn {
  from { opacity: 0; transform: translateY(0px) scale(0.96); }
  to { opacity: 1; transform: translateY(6px) scale(1); }
}


.dropdown-menu[data-popper-placement^="top"] {
  top: auto !important;
  bottom: 100% !important;
  transform: translateX(-50%) translateY(-6px) !important;
  box-shadow: 0 -6px 14px rgba(0, 0, 0, 0.15);
}

@media (max-width: 768px) {
  .table-responsive {
    overflow-x: auto !important;
    overflow-y: visible !important;
  }

  .table .dropdown-menu {
    width: 200px !important;
    max-width: 90vw !important;
    left: 50% !important;
    transform: translateX(-50%) translateY(6px) !important;
  }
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
  echo '<script>alert("");window.location.href = "register.php";</script>';
  exit();
} else {
  $row = $result->fetch_assoc();
  $sp = $row['name'];
  $sp6 = $row['status'];
}
?>
<body data-theme="light">

  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <div class="brand"><i class="bi bi-shop me-1"></i> <span>Crunchies</span></div>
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
          <li><a class="dropdown-item" href="today.php">Today Orders</a></li>
          <li><a class="dropdown-item" href="all.php">All Orders</a></li>
        </ul>
      </li>

      <a href="#" class="nav-link"><i class="bi bi-graph-up"></i><span class="label">Analysis</span></a>
      <a href="#" class="nav-link"><i class="bi bi-clock-history"></i><span class="label">Working Hours</span></a>
      <a href="#" class="nav-link"><i class="bi bi-credit-card"></i><span class="label">Transactions</span></a>
      <a href="#" class="nav-link"><i class="bi bi-chat-dots"></i><span class="label">Reviews</span></a>
      <a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i><span class="label">Logout</span></a>
    </nav>
  </aside>

  <div class="overlay" id="overlay"></div>

  <main class="main-wrap" id="mainWrap">
    <div class="topbar">
      <button id="btnToggle" class="btn btn-sm btn-outline-secondary"><i class="bi bi-list"></i></button>
      <h6 class="mb-0 fw-bold">Welcome!</h6>
      <button class="btn btn-sm btn-outline-secondary" id="themeToggle"><i class="bi bi-moon-stars"></i></button>
    </div>

    <!-- TODAY'S ORDERS -->
    <div class="menu-section mb-4">
      <h5 class="fw-bold mb-3">
        <?php
        $user = $_SESSION['cad'];
        date_default_timezone_set("Africa/Lagos");
        $dear = date("Y-m-d");

        $sqli = "SELECT sum(quantity) FROM enter WHERE DATE(Date) ='$dear' AND code='$user'";
        $sqli2 = mysqli_query($con, $sqli);
        $tot = mysqli_fetch_array($sqli2)[0] ?? 0;

  $sqli = "SELECT sum(quantity) FROM pak WHERE DATE(Date) ='$dear' AND cod='$user' AND num='2'";
        $sqli2 = mysqli_query($con, $sqli);
        $toz = mysqli_fetch_array($sqli2)[0] ?? 0;



          $sqli = "SELECT sum(quantity) FROM pak WHERE DATE(Date) ='$dear' AND cod='$user' AND num='3'";
        $sqli2 = mysqli_query($con, $sqli);
        $tok = mysqli_fetch_array($sqli2)[0] ?? 0;

        
          $sqli = "SELECT sum(quantity) FROM pak WHERE DATE(Date) ='$dear' AND cod='$user' AND num='4'";
        $sqli2 = mysqli_query($con, $sqli);
        $tor = mysqli_fetch_array($sqli2)[0] ?? 0;

        
          $sqli = "SELECT sum(quantity) FROM pak WHERE DATE(Date) ='$dear' AND cod='$user' AND num='5'";
        $sqli2 = mysqli_query($con, $sqli);
        $tox = mysqli_fetch_array($sqli2)[0] ?? 0;

$pof=$tot+$toz+$tok+$tor+$tox;


  $sqli = "SELECT * FROM ord WHERE DATE(Date) ='$dear' AND code='$user'";
            $sqli2 = mysqli_query($con,  $sqli);
            while ($row = mysqli_fetch_array( $sqli2 )) {
              $nam = $row['customer'];
            }

        ?>
        Total's Orders For <?php echo $nam; ?>(<?php echo $pof; ?>) 
      </h5>





    <!-- ALL ORDERS (50 per page) -->
    <div class="menu-section">
    
      <div class="table-responsive">
        <table id="allOrderTable" class="table table-striped align-middle">
          <thead>
            <tr>
               <th>ORDER ID</th>
        <th>CUSTOMER</th>
        <th>TOTAL</th>
        <th>DATE ADDED</th>
        <th>LOCATION</th>
        <th>Payment status</th>
           <th>Delivery status</th>
        <th class="text-center">ACTION</th>
              </tr>
          </thead>
          <tbody>
           <?php
        date_default_timezone_set("Africa/Lagos");
        $dear = date("Y-m-d");
        $sqli = "SELECT * FROM ord WHERE DATE(date) ='$dear' AND code='$user'";
        $sqli2 = mysqli_query($con, $sqli);
        while ($row = mysqli_fetch_array($sqli2)) {
           $id = $row['id'];
          $code = $row['code'];
          $name = $row['customer'];
          $total = $row['total'];
          $date = $row['Date'];
          $location = $row['location'];
    $status = $row['payment_status'];
    $status2 = $row['order_status'];
       $modalId = "modal_$id";
      echo"
      <tr>
        <td> $code</td>
        <td> $name </td>
        <td>₦ $total</td>
        <td>$date</td>
        <td> $location </td>
        <td> $status </td>
        <td> $status2 </td>
        <td class='text-center;'>
          <div class='dropdown'>
            <button button class='btn btn-sm btn-outline-dark dropdown-toggle' data-bs-toggle='dropdown' aria-expanded='false'>
              Actions
            </button>
            <ul class='dropdown-menu shadow-sm p-2' style='min-width:180px;'>
              <li><a class='dropdown-item text-success fw-semibold'>
                <i class='bi bi-cash-stack me-2'></i>Mark as Paid
              </a></li>
              <li>
                <button type='submit' class='dropdown-item text-warning fw-semibold ' 
data-bs-toggle='modal' data-bs-target='#partial' ><i class='bi bi-wallet2 me-2'></i>Mark as Partial</button>
                <!-- Partial Payment Modal -->





              </li>






              <li><a class='dropdown-item text-primary fw-semibold'>
                <i class='bi bi-truck me-2'></i>Mark as Delivered
              </a></li>
              <li><hr class='dropdown-divider'></li>
              <li><a class='dropdown-item text-danger fw-semibold' href=''>
                <i class='bi bi-trash3 me-2'></i>Delete Order
              </a></li>
            </ul>
          </div>
        </td>
      </tr>
      ";
        }
        ?>
          </tbody>
        </table>
      </div>
    </div>
<div class='modal fade' id='partial' tabindex='-1'>
    <div class='modal-dialog'>
      <div class='modal-content p-3'>
        <div class='modal-header border-0'>
          <h4 class='modal-title fw-bold'>Amount Paid</h4>
          <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
        </div>
       <form class='sam_for' method='POST'>
         <div class='mb-3'>
               <input type='hidden' name='sod' value= "" placeholder="input amount"  >
          </div>
        
   <div class='mb-3'>
               <input type='hidden' name='sok' value= "<?php echo $user; ?>"  >
          </div>
            <div class='mb-3'>
           
            <label>Input Amount</label><br>
            <input type='number' name='kod'  class='form-control'  >
         
          </div>
  <div class='mb-3 modal-footer border-0'>
            <button type='submit' class='btn btn-create' style="background-color:#f57c00;">Submit</button>
          </div>
      
</form>
  
      </div>
    </div>
  </div>
       




    <div class="menu-section">
      <h5 class="fw-bold mb-3">All Orders For Pack1 (<?php echo $tot; ?>)</h5>

      <div class="table-responsive">
        <table id="allOrderTable" class="table table-striped align-middle">
          <thead>
            <tr>
              <th>ORDER ID</th>
              <th>Item</th>
              <th>item Quantity</th>
              <th>Item Price</th>
              <th>Image</th>
                  <th>Date</th>
              </tr>
          </thead>
          <tbody>
            <?php

  date_default_timezone_set("Africa/Lagos");
        $dear = date("Y-m-d");

            
             $sqli = "SELECT * FROM enter WHERE DATE(date) ='$dear' AND code='$user' AND status='pending'";
            $sqli2 = mysqli_query($con, $sqli);
            while ($row = mysqli_fetch_array($sqli2)) {
              $code = $row['code'];
              $name = $row['item'];
           $price = $row['price'];
              $date = $row['date'];
                $stat = $row['status'];
           	$wee =  $row['file'];

$q1 = $con->prepare("SELECT SUM(quantity) AS item_qty
                             FROM enter WHERE code = ? AND item = ? AND  DATE(Date) =?");
        $q1->bind_param("sss", $code, $name,$dear);
        $q1->execute();
        $ton = (int)$q1->get_result()->fetch_assoc()['item_qty'];
        $q1->close();


              echo "
              <tr>
                <td>#$code</td>
                <td>$name</td>
                <td>$ton</td>
                <td>$price</td>
                  
                 <td><img src='$wee'/></td>
                <td>$date</td>
             
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>

<br>

    <!-- ALL ORDERS (50 per page) -->
    <div class="menu-section">
      <h5 class="fw-bold mb-3">All Orders For Pack2 (<?php echo $toz; ?>)</h5>

      <div class="table-responsive">
        <table id="allOrderTable" class="table table-striped align-middle">
          <thead>
            <tr>
              <th>ORDER ID</th>
              <th>Item</th>
              <th>item Quantity</th>
              <th>Item Price</th>
              <th>Image</th>
                  <th>Date</th>
              </tr>
          </thead>
          <tbody>
            <?php

  date_default_timezone_set("Africa/Lagos");
        $dear = date("Y-m-d");

            
             $sqli = "SELECT * FROM pak WHERE DATE(date) ='$dear' AND cod='$user' AND status='pending' AND num='2'";
            $sqli2 = mysqli_query($con, $sqli);
            while ($row = mysqli_fetch_array($sqli2)) {
              $code2 = $row['cod'];
              $name2 = $row['item'];
           $price2 = $row['price'];
              $date2 = $row['date'];
                $stat2 = $row['status'];
           	$wee2 =  $row['file'];
$fo=2;
$q1 = $con->prepare("SELECT SUM(quantity) AS item_qty
                             FROM pak WHERE cod = ? AND item = ? AND  DATE(date) =? AND num=?");
        $q1->bind_param("sssi", $code2, $name2,$dear,$fo);
        $q1->execute();
        $ton2 = (int)$q1->get_result()->fetch_assoc()['item_qty'];
        $q1->close();


              echo "
              <tr>
                <td>#$code2</td>
                <td>$name2</td>
                <td>$ton2</td>
                <td>$stat2</td>
                 <td><img src='$wee2'/></td>
                <td>$date2</td>
             
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
<br>


        <!-- ALL ORDERS (50 per page) -->
    <div class="menu-section">
      <h5 class="fw-bold mb-3">All Orders For Pack3 (<?php echo $tok; ?>)</h5>

      <div class="table-responsive">
        <table id="allOrderTable" class="table table-striped align-middle">
          <thead>
            <tr>
              <th>ORDER ID</th>
              <th>Item</th>
              <th>item Quantity</th>
              <th>Item Price</th>
              <th>Image</th>
                  <th>Date</th>
              </tr>
          </thead>
          <tbody>
            <?php

  date_default_timezone_set("Africa/Lagos");
        $dear = date("Y-m-d");

            
             $sqli = "SELECT * FROM pak WHERE DATE(date) ='$dear' AND cod='$user' AND status='pending' AND num='3'";
            $sqli2 = mysqli_query($con, $sqli);
            while ($row = mysqli_fetch_array($sqli2)) {
              $code3 = $row['cod'];
              $name3 = $row['item'];
           $price3 = $row['price'];
              $date3 = $row['date'];
                $stat3 = $row['status'];
           	$wee3 =  $row['file'];
$do=3;
$q1 = $con->prepare("SELECT SUM(quantity) AS item_qty
                             FROM pak WHERE cod = ? AND item = ? AND  DATE(date) =? AND num=?");
        $q1->bind_param("sssi", $code3, $name3,$dear,$do);
        $q1->execute();
        $ton3 = (int)$q1->get_result()->fetch_assoc()['item_qty'];
        $q1->close();


              echo "
              <tr>
                <td>#$code3</td>
                <td>$name3</td>
                <td>$ton3</td>
                <td>$stat3</td>
                 <td><img src='$wee3'/></td>
                <td>$date3</td>
             
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
<br>

    <!-- ALL ORDERS (50 per page) -->
    <div class="menu-section">
      <h5 class="fw-bold mb-3">All Orders For Pack4 (<?php echo $tor; ?>)</h5>

      <div class="table-responsive">
        <table id="allOrderTable" class="table table-striped align-middle">
          <thead>
            <tr>
              <th>ORDER ID</th>
              <th>Item</th>
              <th>item Quantity</th>
              <th>Item Price</th>
              <th>Image</th>
                  <th>Date</th>
              </tr>
          </thead>
          <tbody>
            <?php

  date_default_timezone_set("Africa/Lagos");
        $dear = date("Y-m-d");

            
             $sqli = "SELECT * FROM pak WHERE DATE(date) ='$dear' AND cod='$user' AND status='pending' AND num='4'";
            $sqli2 = mysqli_query($con, $sqli);
            while ($row = mysqli_fetch_array($sqli2)) {
              $code4 = $row['cod'];
              $name4 = $row['item'];
           $price4 = $row['price'];
              $date4 = $row['date'];
                $stat4 = $row['status'];
           	$wee4 =  $row['file'];
$zo=4;
$q1 = $con->prepare("SELECT SUM(quantity) AS item_qty
                             FROM pak WHERE cod = ? AND item = ? AND  DATE(date) =? AND num=?");
        $q1->bind_param("sssi", $code4, $name4,$dear,$zo);
        $q1->execute();
        $ton4 = (int)$q1->get_result()->fetch_assoc()['item_qty'];
        $q1->close();


              echo "
              <tr>
                <td>#$code4</td>
                <td>$name4</td>
                <td>$ton4</td>
                <td>$stat4</td>
                 <td><img src='$wee4'/></td>
                <td>$date4</td>
             
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>

<br>
<div class="menu-section">
      <h5 class="fw-bold mb-3">All Orders For Pack5 (<?php echo $tox; ?>)</h5>

      <div class="table-responsive">
        <table id="allOrderTable" class="table table-striped align-middle">
          <thead>
            <tr>
              <th>ORDER ID</th>
              <th>Item</th>
              <th>item Quantity</th>
              <th>Item Price</th>
              <th>Image</th>
                  <th>Date</th>
              </tr>
          </thead>
          <tbody>
            <?php

  date_default_timezone_set("Africa/Lagos");
        $dear = date("Y-m-d");

            
             $sqli = "SELECT * FROM pak WHERE DATE(date) ='$dear' AND cod='$user' AND status='pending' AND num='5'";
            $sqli2 = mysqli_query($con, $sqli);
            while ($row = mysqli_fetch_array($sqli2)) {
              $code5 = $row['cod'];
              $name5 = $row['item'];
           $price5 = $row['price'];
              $date5 = $row['date'];
                $stat5 = $row['status'];
           	$wee5 =  $row['file'];
$po=5;
$q1 = $con->prepare("SELECT SUM(quantity) AS item_qty
                             FROM pak WHERE cod = ? AND item = ? AND  DATE(date) =? AND num=?");
        $q1->bind_param("sssi", $code5, $name5,$dear,$po);
        $q1->execute();
        $ton5 = (int)$q1->get_result()->fetch_assoc()['item_qty'];
        $q1->close();


              echo "
              <tr>
                <td>#$code5</td>
                <td>$name5</td>
                <td>$ton5</td>
                <td>$stat5</td>
                 <td><img src='$wee5'/></td>
                <td>$date5</td>
             
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>









    <footer class="site-footer">
      2025 © CTTaste. A product of <a href="#" class="text-success text-decoration-none">Crunchies</a>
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
  const overlay = document.getElementById("overlay");
  const mainWrap = document.getElementById("mainWrap");
  const btnToggle = document.getElementById("btnToggle");
  const themeToggle = document.getElementById("themeToggle");
  const themeIcon = themeToggle.querySelector("i");

  const savedTheme = localStorage.getItem("theme") || "light";
  body.setAttribute("data-theme", savedTheme);
  updateThemeIcon(savedTheme);

  btnToggle.addEventListener("click", () => {
    if (window.innerWidth <= 991) {
      sidebar.classList.toggle("active");
      overlay.classList.toggle("show");
      document.body.style.overflow = sidebar.classList.contains("active") ? "hidden" : "auto";
    } else {
      sidebar.classList.toggle("collapsed");
      mainWrap.classList.toggle("expanded");
    }
  });

  overlay.addEventListener("click", () => {
    sidebar.classList.remove("active");
    overlay.classList.remove("show");
    document.body.style.overflow = "auto";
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

  $(document).ready(function() {
    // Today table - no search box
    $('#todayOrderTable').DataTable({
      searching: false,
      lengthChange: false,
      pageLength: 10
    });

    // All orders table - 50 per page
    $('#allOrderTable').DataTable({
      pageLength: 50
    });
  });
  </script>

<script>




  </script>





</body>
</html>