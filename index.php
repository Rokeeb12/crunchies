<?php include "tim.php"; ?>


<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crunchies</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        background: #f5f5f5;
        font-family: 'Segoe UI', sans-serif;
    }

    .navbar {
        background: #FF6A00;
    }

    .navbar-brand {
        font-weight: 700;
        letter-spacing: 0.5px;
        font-size: 1.3rem;
    }

    .hero {
        background: #ffffff;
        padding: 60px 20px;
        text-align: center;
    }

    .hero-title {
        font-size: 2.2rem;
        font-weight: 700;
        color: #222;
    }

    .hero-sub {
        font-size: 1rem;
        color: #555;
        margin-top: 10px;
    }

    /* RESTAURANT CARD */
    .vendor-card {
        border: none;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
        transition: 0.25s ease;
        cursor: pointer;
        margin-bottom: 20px;
    }

    .vendor-card:hover {
        transform: translateY(-5px);
    }

    .vendor-img {
        height: 200px;
        width: 100%;
        object-fit: cover;
    }

    .btn-order {
        background: #FF6A00;
        border: none;
        font-weight: 600;
    }

    .btn-order:hover {
        background: #e55f00;
    }

    .status-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #fff;
    }

    .bg-open {
        background-color: #28a745;
    }

    .bg-closed {
        background-color: #dc3545;
    }

    .footer {
        background: #111;
        padding: 35px 0;
        color: #ccc;
        margin-top: 60px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 1.8rem;
        }
        .hero-sub {
            font-size: 0.95rem;
        }
    }

    @media (max-width: 576px) {
        .vendor-img {
            height: 180px;
        }
        .hero {
            padding: 40px 15px;
        }
    }
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark px-3">
    <a class="navbar-brand" href="#">Crunchies</a>
</nav>

<!-- HERO -->
<section class="hero">
    <h1 class="hero-title">Order Food From The Best Restaurant</h1>
    <p class="hero-sub">Fast delivery • Secure payment • Real-time order tracking</p>
</section>

<!-- SINGLE RESTAURANT -->
<div class="container  my-4 ">
  

    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-6">
            <div class="card vendor-card position-relative shadow-sm">
<?php 




include "connect_to_mysqli.php";

     $sqli = "SELECT * from regg   ";
			
		   $sqli2 = mysqli_query($con,$sqli);
			  
			   while($row = mysqli_fetch_array($sqli2))
				    
					{
					
					  
					  
									
					  $madd = $row['store'];
 }
          ?>
                <span class="status-badge bg-open"><?php echo $madd; ?></span>

                <img src="item7.jpeg" class="vendor-img" alt="Restaurant Image">

                <div class="card-body">
                    <h5 class="vendor-name mb-1">Burger Hub</h5>
                    <p class="text-muted small mb-3">Burgers • Fries • Drinks</p>

                    <?php 




include "connect_to_mysqli.php";

     $sqli = "SELECT * from regg   ";
			
		   $sqli2 = mysqli_query($con,$sqli);
			  
			   while($row = mysqli_fetch_array($sqli2))
				    
					{
					
					  
					  
									
					  $madd = $row['store'];


            if($madd=='OPEN'){
            echo"
<form action='faad.php' method=''>
                    <button class='btn btn-order w-100'>Order Now</button>

  </form>
  ";
            }
            else{

              echo
              "
              <a class='btn btn-secondary w-100' disabled>Store Closed</a>

              ";
            }
          }
          ?>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer text-center">
    <p class="mb-0">&copy; 2025 Crunchies. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>