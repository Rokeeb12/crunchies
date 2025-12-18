<?php

session_start();

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Crunchies Dashboard</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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
  --table-border: #333;
}

    body {
  background: var(--bg);
  color: var(--text-color);
  transition: background .3s, color .3s;
}

[data-theme="dark"] .text-dark,
[data-theme="dark"] .menu-table th,
[data-theme="dark"] .menu-table td,
[data-theme="dark"] .fw-bold,
[data-theme="dark"] h5,
[data-theme="dark"] h6,
[data-theme="dark"] p,
[data-theme="dark"] label,
[data-theme="dark"] option,
[data-theme="dark"] select,
[data-theme="dark"] input,
[data-theme="dark"] textarea {
  color: #ffffff !important;
}
[data-theme="dark"] .menu-table th,
[data-theme="dark"] .menu-table td {
  border-bottom: 1px solid var(--table-border);
}


[data-theme="dark"] .menu-section,
[data-theme="dark"] .modal-content,
[data-theme="dark"] .topbar {
  background-color: var(--card-bg);
}


[data-theme="dark"] .menu-table {
  background-color: #1a1d20; 
  color: #ffffff; 
}

[data-theme="dark"] .menu-table th {
  background-color: #222529; 
  color: #ffffff;
  border-bottom: 1px solid #333;
}

[data-theme="dark"] .menu-table td {
  background-color: #1a1d20;
  color: #f1f1f1;
  border-bottom: 1px solid #333;
}


[data-theme="dark"] .menu-table tr:hover td {
  background-color: #2a2d31;
}


[data-theme="dark"] .menu-table img {
  border: 1px solid #444;
}




    /* Sidebar */
    .sidebar {
      width: var(--sidebar-w);
      min-height: 100vh;
      background: #212529;
      color: #adb5bd;
      position: fixed;
      top: 0; left: 0;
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
    .sidebar.collapsed .label { display: none; }

    @media (max-width: 991px) {
      .sidebar {
        left: -280px;
        width: var(--sidebar-w);
      }
      .sidebar.active {
        left: 0;
        box-shadow: 4px 0 12px rgba(0,0,0,0.25);
      }
    }

    /* Main */
    .main-wrap {
      margin-left: var(--sidebar-w);
      padding: 1rem;
      transition: margin-left .3s;
    }
    .main-wrap.expanded { margin-left: var(--sidebar-collapsed-w); }

    @media (max-width: 991px) {
      .main-wrap {
        margin-left: 0 !important;
        padding: 0.8rem;
      }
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

    /* Menu Section */
    .menu-section {
      background: var(--card-bg);
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(16,24,40,0.04);
      padding: 1.5rem;
      margin-top: 1rem;
    }

    .menu-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
      flex-wrap: wrap;
      gap: .5rem;
    }

    .menu-table {
      width: 100%;
      border-collapse: collapse;
    }

    .menu-table th, .menu-table td {
      padding: 0.9rem 1rem;
      border-bottom: 1px solid #eee;
      text-align: left;
      color: #333;
      vertical-align: middle;
    }

    .menu-table th {
      font-weight: 600;
      background-color: #f8f9fa;
    }

    .table-responsive {
      overflow-x: auto;
    }

    .btn-create {
      background-color: var(--accent);
      color: #fff;
      border: none;
      border-radius: 5px;
      padding: .5rem 1rem;
    }

    .success-toast {
      position: fixed;
      top: 15px;
      left: 280px;
      z-index: 1200;
      background-color: #198754;
      color: #fff;
      padding: 12px 20px;
      border-radius: 8px;
      font-weight: 500;
      display: none;
      opacity: 0;
      transition: all .4s ease;
    }

    .success-toast.show {
      display: block;
      opacity: 1;
      transform: translateY(0);
    }

    .sidebar.collapsed ~ .success-toast {
      left: 100px;
    }

    @media (max-width: 991px) {
      .success-toast {
        left: 15px !important;
        width: calc(100% - 30px);
        text-align: center;
      }
    }

    .site-footer {
      text-align: center;
      font-size: 14px;
      margin-top: 2rem;
      color: var(--muted);
    }
    [data-theme="dark"] .dataTables_wrapper .dataTables_length select,
[data-theme="dark"] .dataTables_wrapper .dataTables_filter input {
  background-color: #1a1d20;
  border: 1px solid #444;
  color: #fff;
}
[data-theme="dark"] .dataTables_wrapper .dataTables_length label,
[data-theme="dark"] .dataTables_wrapper .dataTables_filter label {
color:#ccc;
}

/* --- Wrapper alignment --- */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 15px;
}

/* --- Label text --- */
.dataTables_wrapper .dataTables_length label,
.dataTables_wrapper .dataTables_filter label {
  font-weight: 500;
  color: #444;
  font-size: 14px;
}

/* --- Dropdown (Show entries) --- */
.dataTables_wrapper .dataTables_length select {
  border: 1px solid #d0d0d0;
  border-radius: 6px;
  padding: 6px 10px;
  background-color: #f8f9fa;
  color: #333;
  font-size: 14px;
  transition: all 0.2s ease-in-out;
}
.dataTables_wrapper .dataTables_length select:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 3px rgba(13, 110, 253, 0.3);
  outline: none;
}

/* --- Search input --- */
.dataTables_wrapper .dataTables_filter input {
  border: 1px solid #d0d0d0;
  border-radius: 6px;
  padding: 6px 12px;
  background-color: #f8f9fa;
  color: #333;
  font-size: 14px;
  margin-left: 6px;
  transition: all 0.2s ease-in-out;
}
.dataTables_wrapper .dataTables_filter input:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 3px rgba(13, 110, 253, 0.3);
  outline: none;
}

/* --- Pagination --- */
.dataTables_wrapper .dataTables_paginate .paginate_button {
  border-radius: 6px !important;
  padding: 5px 10px !important;
  margin: 0 2px;
  border: 1px solid #ddd !important;
  background: #f8f9fa !important;
  color: #333 !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
  background: #0d6efd !important;
  color: #fff !important;
  border-color: #0d6efd !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
  background: #0d6efd !important;
  color: #fff!important;
}
/* --- Align top controls (entries + search) on one line --- */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 15px;
}

.dataTables_wrapper .dataTables_length {
  float: left;
}

.dataTables_wrapper .dataTables_filter {
  float: right;
}

/* --- Dropdown (Show entries) --- */
.dataTables_wrapper .dataTables_length select {
  border: 1px solid #d0d0d0;
  border-radius: 6px;
  padding: 6px 10px;
  background-color: #f8f9fa;
  color: #333;
  font-size: 14px;
  transition: all 0.2s ease-in-out;
}
.dataTables_wrapper .dataTables_length select:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 3px rgba(13, 110, 253, 0.3);
  outline: none;
}

/* --- Search input --- */
.dataTables_wrapper .dataTables_filter input {
  border: 1px solid #d0d0d0;
  border-radius: 6px;
  padding: 6px 12px;
  background-color: #f8f9fa;
  color: #333;
  font-size: 14px;
  margin-left: 6px;
  transition: all 0.2s ease-in-out;
}
.dataTables_wrapper .dataTables_filter input:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 3px rgba(13, 110, 253, 0.3);
  outline: none;
}

/* --- Pagination --- */
.dataTables_wrapper .dataTables_paginate {
  margin-top: 15px;
  display: flex;
  justify-content: center;
}
.dataTables_wrapper .dataTables_paginate .paginate_button {
  border-radius: 6px !important;
  padding: 5px 10px !important;
  margin: 0 2px;
  border: 1px solid #ddd !important;
  background: #f8f9fa !important;
  color: #333 !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
  background: #0d6efd !important;
  color: #fff !important;
  border-color: #0d6efd !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
  background: #0d6efd !important;
  color: #fff !important;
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
    <div class="brand">
      <i class="bi bi-shop me-1"></i><span>Crunchies</span>
    </div>
    <nav class="nav flex-column px-2" id="sidebarNav">
      <a href="admin.php" class="nav-link active"><i class="bi bi-speedometer2"></i><span class="label">Dashboard</span></a>
      <a href="profile.php" class="nav-link"><i class="bi bi-person-circle"></i><span class="label">Profile</span></a>
      <a href="category.php" class="nav-link"><i class="bi bi-card-list"></i><span class="label">Food Categories</span></a>
      <a href="menu.php" class="nav-link"><i class="bi bi-list-ul"></i><span class="label">Menu List</span></a>
     <li class="nav-item dropdown mb-2">
      <a class="nav-link dropdown-toggle text-white" href="" id="ordersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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
      <a href="working.php" class="nav-link"><i class="bi bi-clock-history"></i><span class="label">Working Hours</span></a>
      
      <a href="#" class="nav-link"><i class="bi bi-credit-card"></i><span class="label">Transactions</span></a>
      <a href="review.php" class="nav-link"><i class="bi bi-chat-dots"></i><span class="label">Reviews</span></a>
      <a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i><span class="label">Logout</span></a>
    </nav>
  </aside>


  <main class="main-wrap" id="mainWrap">
    <div class="topbar">
      <button id="btnToggle" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-list"></i>
      </button>

      <h6 class="mb-0 fw-bold text-dark"> Welcome <?php echo $sp ?></h6>

      <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="customSearch" class="form-control" placeholder="Search category...">
      </div>

      <button class="btn btn-sm btn-outline-secondary" id="themeToggle">
        <i class="bi bi-moon-stars"></i>
      </button>
    </div>

    <!-- Menu Section -->
    <section class="menu-section">
      <div class="menu-header">
        <h5 class="fw-bold text-dark">Category List</h5>
        <button class="btn-create" data-bs-toggle="modal" data-bs-target="#createMenuModal">
          <i class="bi bi-plus-circle"></i> Create Categories
        </button>
      </div>

      <div class="table-responsive">
        <table id="orderTable" class="table table-striped align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Name (#)</th>
              <th>No.of menu</th>
              <th>Actions</th>
              
            </tr>
          </thead>
          <tbody>
            <tr>
                <?php 




$codd = $_SESSION['ider'];

include "connect_to_mysqli.php";

     $sqli = "SELECT * from cat  ";
			
		   $sqli2 = mysqli_query($con,$sqli);
			  
			   while($row = mysqli_fetch_array($sqli2))
				    
					{
					
					  
					  
					   $id = $row["id"];   					
					  $name = $row['item'];
					  $user= $row['first'];
					  $code = $row['code'];
					   $all = $row['tot'];
					    












$dod=$id;



					
			
					echo"
              <td><span id='packcountt_$code'>".$user."</span> </td>
              <td><span id='packcount_$code'>".$name."</span> </td>
              <td>".$all." </td>
              
              <td>

                    <input type='hidden'  name='zod' id='zod' value= ".$code."  class='form-control' >
      <button class='btn btn-sm btn-outline-secondary'  data-bs-toggle='modal' data-bs-target='#$code''><i class='bi bi-pencil'></i></button>
     


<div class='modal fade' id='$code' tabindex='-1'>
    <div class='modal-dialog'>
      <div class='modal-content p-3'>
        <div class='modal-header border-0'>
          <h4 class='modal-title fw-bold'>Edit category</h4>
          <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
        </div>
       <form class='sam_for' method='POST'>
         <div class='mb-3'>
               <input type='hidden' name='sod' value= ".$code."  >
          </div>
        
   <div class='mb-3'>
               <input type='hidden' name='sok' value= ".$codd."  >
          </div>
            <div class='mb-3'>
           
            
            <input type='text' name='kod'  class='form-control' value= ".$name." >
         
          </div>
  <div class='mb-3 modal-footer border-0'>
            <button type='submit' class='btn btn-create'>Submit</button>
          </div>
      
</form>
  
      </div>
    </div>
  </div>
       














    
                <button class='btn btn-sm btn-outline-danger '   data-bs-toggle='modal' data-bs-target='#$dod' ><i class='bi bi-trash'></i></button>

 <div class='modal fade' id='$dod' tabindex='-1'>
    <div class='modal-dialog modal-dialog-centered'>
      <div class='modal-content p-3'>
        <div class='modal-header border-0'>
          <h5 class='modal-title fw-bold text-danger'><i class='bi bi-exclamation-triangle me-2'></i>Confirm Delete</h5>
          <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
        </div>
        <div class='modal-body text-center'>
          <p>Are you sure you want to delete this item?</p>
        </div>
        <div class='modal-footer border-0 justify-content-center'>
          <button type='button' class='btn btn-light' data-bs-dismiss='modal'>Cancel</button>
          <form class='sam_form'>
             <input type='hidden' name='fad' value= ".$code."  >
             <input type='hidden' name='zad' value= ".$codd."  >
          <button type='submit' class='btn btn-danger' >Yes, Delete</button>
          </form>
        </div>
      </div>
    </div>
  </div>


              </td>
            </tr>

	
          
       








            "; 
					 
					 
     
					 
					  }
					  
					
					  
					
					 
	?>	
          </tbody>
        </table>
      </div>
    </section>

    <div class="site-footer">
      2025 © Crunchies. A product of <strong>Crunchies</strong>
    </div>
  </main>

  <!-- Toasts -->
  <div class="success-toast" id="successToast">
    <i class="bi bi-check-circle me-2"></i> Categories added successfully!
  </div>

  <div class="success-toast" id="deleteToast" style="background:#dc3545;">
    <i class="bi bi-check-circle me-2"></i> Deleted successfully!
  </div>

  <?php
include "connect_to_mysqli.php";

$code = $_SESSION['ider'];

?>
  <div class="modal fade" id="createMenuModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content p-3">
        <div class="modal-header border-0">
          <h4 class="modal-title fw-bold">Create category</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form action='cat.php' method="post">
             <div class="mb-3">
            <input type="hidden" required name="sox"  value="<?php echo $codd; ?>" class="form-control" >
          </div>
          <div class="mb-3">
            <input type="text" required name="kod" class="form-control" placeholder="E.g., Main dishes, Meat and Fish, Drinks, Snacks">
          </div>
          <div class="mb-3 modal-footer border-0">
            <button type="submit" class="btn btn-create">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  

			           

          
       
 
 


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(function () {
  $(document).on('submit', '.sam_forr', function (e) {
   


 const $form = $(this);
    const $card = $form.closest('.menu-card');


   $.ajax({
      url: 'cat.php',
      type: 'POST',
      data: $form.serialize(),
      dataType: 'json',
      success: function (res) {
        if (res.success) {
         
            alert( res.message );
     $('#packcount_' + res.code).text(res.name);
  $('#packcountt_' + res.code).text(res.nam);
  console.log( res.code);
  console.log( res.name);
  console.log( res.nam);
     $form.closest('.modal').modal('hide');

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
$(function () {
  $(document).on('submit', '.sam_for', function (e) {
    e.preventDefault();


     var $form = $(this);

   $.ajax({
      url: 'edi.php',
      type: 'POST',
      data: $form.serialize(),
      dataType: 'json',
      success: function (res) {
        if (res.success) {
         
           alert( res.message );
     $('#packcount_' + res.code).text(res.name);
  $('#packcountt_' + res.code).text(res.nam);
     $form.closest('.modal').modal('hide'); 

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
$(function () {
  $(document).on('submit', '.sam_form', function (e) {
  


     var $form = $(this);

   $.ajax({
      url: 'del3.php',
      type: 'POST',
      data: $form.serialize(),
      dataType: 'json',
      success: function (res) {
        if (res.success) {
         


     $form.closest('.modal').modal('hide'); 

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
document.addEventListener("DOMContentLoaded", function () {
  const body = document.body;
  const sidebar = document.getElementById("sidebar");
  const mainWrap = document.getElementById("mainWrap");
  const btnToggle = document.getElementById("btnToggle");
  const themeToggle = document.getElementById("themeToggle");
  const themeIcon = themeToggle.querySelector("i");


  const savedTheme = localStorage.getItem("theme") || "light";
  body.setAttribute("data-theme", savedTheme);
  updateThemeIcon(savedTheme);

  btnToggle.addEventListener("click", function () {
    if (window.innerWidth <= 991) {
  
      sidebar.classList.toggle("active");
    } else {
 
      sidebar.classList.toggle("collapsed");
      mainWrap.classList.toggle("expanded");
    }
  });


  themeToggle.addEventListener("click", function () {
    const current = body.getAttribute("data-theme");
    const newTheme = current === "light" ? "dark" : "light";
    body.setAttribute("data-theme", newTheme);
    localStorage.setItem("theme", newTheme);
    updateThemeIcon(newTheme);
  });

  function updateThemeIcon(theme) {
    if (theme === "dark") {
      themeIcon.classList.remove("bi-moon-stars");
      themeIcon.classList.add("bi-sun");
    } else {
      themeIcon.classList.remove("bi-sun");
      themeIcon.classList.add("bi-moon-stars");
    }
  }


  document.addEventListener("click", function (e) {
    if (window.innerWidth <= 991 && sidebar.classList.contains("active")) {
      if (!sidebar.contains(e.target) && !btnToggle.contains(e.target)) {
        sidebar.classList.remove("active");
      }
    }
  });
});
</script>

<script>
var table = $('#orderTable').DataTable();

$('#customSearch').on('keyup', function () {
  table.search(this.value).draw();
});

</script>

</script>
</body>
</html>