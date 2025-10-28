<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CTtaste Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
            overflow-x: hidden;
            padding-top: 60px;
            margin: 0;
        }
        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color: #f8f9fa;
            padding: 10px 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e9ecef;
        }
        .topbar .navbar-text {
            color: #6c757d;
            font-weight: 500;
            font-size: 1.1rem;
        }
        .topbar .search-input {
            border-radius: 20px;
            border: 1px solid #ced4da;
            padding: 6px 15px;
            width: 250px;
            background-color: #fff;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        .topbar-icons i {
            font-size: 1.3rem;
            margin-left: 15px;
            color: #6c757d;
            cursor: pointer;
            position: relative;
        }
        .topbar-icons .badge {
            position: absolute;
            top: -5px;
            right: -10px;
            padding: 2px 6px;
            font-size: 0.7rem;
            background-color: #dc3545;
            color: #fff;
            border-radius: 50%;
        }
        .welcome-banner {
            background: url('https://via.placeholder.com/1200x200.png?text=Orange+Pattern') no-repeat center;
            background-size: cover;
            height: 200px;
            margin-top: 60px;
            position: relative;
            border-bottom: 1px solid #e9ecef;
        }
        .profile-section {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin: -60px 20px 20px 20px;
            position: relative;
            z-index: 1;
        }
        .profile-section .profile-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #fff;
            border: 4px solid #fff;
            position: absolute;
            top: -40px;
            left: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .profile-section .profile-details {
            margin-left: 110px;
            padding-top: 10px;
        }
        .profile-section .profile-details h5 {
            color: #495057;
            margin-bottom: 5px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
        }
        .profile-section .profile-details .badge {
            background-color: #28a745;
            color: #fff;
            font-size: 0.8rem;
            margin-left: 5px;
            padding: 2px 6px;
            border-radius: 5px;
        }
        .profile-section .profile-details p {
            color: #6c757d;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        .profile-section .location-contact {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }
        .profile-section .location-contact span {
            color: #6c757d;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }
        .profile-section .location-contact i {
            color: #ff9800;
            margin-right: 5px;
            font-size: 1rem;
        }
        .profile-section .website-link {
            color: #6c757d;
            text-decoration: none;
            font-size: 0.9rem;
            margin-top: 10px;
            display: block;
        }
        .profile-section .website-link:hover {
            color: #007bff;
        }
        .profile-section .edit-btn {
            background-color: #ff9800;
            color: #fff;
            border: none;
            padding: 6px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .profile-section .edit-btn:hover {
            background-color: #f57c00;
        }
        .footer {
            background-color: #f1f1f1;
            padding: 10px 20px;
            text-align: center;
            color: #6c757d;
            font-size: 0.9rem;
            margin-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        @media (max-width: 992px) {
            .topbar .search-input {
                width: 200px;
            }
            .welcome-banner {
                height: 150px;
            }
            .profile-section .profile-img {
                width: 70px;
                height: 70px;
                top: -35px;
            }
            .profile-section .profile-details {
                margin-left: 90px;
            }
            .profile-section .edit-btn {
                position: static;
                margin-top: 10px;
            }
        }
        @media (max-width: 768px) {
            .topbar {
                padding: 10px;
                flex-direction: column;
                gap: 10px;
            }
            .topbar .search-input {
                width: 100%;
            }
            .topbar-icons i {
                margin-left: 10px;
            }
            .welcome-banner {
                height: 120px;
            }
            .profile-section {
                margin: -50px 10px 20px 10px;
                padding: 15px;
            }
            .profile-section .profile-img {
                width: 60px;
                height: 60px;
                top: -30px;
            }
            .profile-section .profile-details {
                margin-left: 80px;
            }
        }
        @media (max-width: 576px) {
            .topbar .navbar-text {
                font-size: 1rem;
            }
            .topbar .search-input {
                width: 100%;
            }
            .topbar-icons i {
                margin-left: 5px;
            }
            .welcome-banner {
                height: 100px;
            }
            .profile-section .profile-img {
                width: 50px;
                height: 50px;
                top: -25px;
            }
            .profile-section .profile-details {
                margin-left: 70px;
            }
            .profile-section .location-contact {
                flex-direction: column;
                gap: 5px;
            }
            .profile-section .edit-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Topbar -->
    <nav class="topbar">
        <span class="navbar-text">WELCOME!</span>
        <div class="d-flex align-items-center">
            <i class="fas fa-moon"></i>
            <i class="fas fa-bell" style="position: relative;">
                <span class="badge">1</span>
            </i>
            <input type="text" class="search-input ms-3" placeholder="Search...">
        </div>
    </nav>

    <!-- Welcome Banner -->
    <div class="welcome-banner"></div>

    <!-- Profile Section -->
    <div class="container profile-section">
        <div class="profile-img"></div>
        <div class="profile-details">
            <h5>Crunchies <span class="badge">✓</span></h5>
            <p>tomiwadeij35@gmail.com</p>
            <div class="location-contact">
                <span><i class="fas fa-map-marker-alt"></i> FUNAAB</span>
                <span><i class="fas fa-phone"></i> 8105714690</span>
            </div>
            <a href="https://cttaste.com/Crunchies" class="website-link" target="_blank">https://cttaste.com/Crunchies</a>
            <button class="edit-btn">Edit</button>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>2025 © CTtaste. A product of CThostel</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>