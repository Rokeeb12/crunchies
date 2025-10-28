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
            background-color: #f5f5f5; /* Light gray background */
            overflow-x: hidden;
            margin: 0;
            padding-top: 60px;
            transition: background-color 0.3s ease;
        }
        body.dark-theme {
            background-color: #1e1e2f; /* Dark theme background */
            color: #fff;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background-color: #1e1e2f;
            color: white;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            padding-top: 1rem;
            transition: all 0.3s ease;
            z-index: 1050;
        }
        .sidebar.hide {
            left: -240px;
        }
        .sidebar.show {
            left: 0;
        }
        .sidebar h2 {
            text-align: center;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .sidebar ul {
            list-style: none;
            padding-left: 0;
        }
        .sidebar ul li {
            padding: 12px 20px;
            color: #ccc;
            transition: all 0.3s;
        }
        .sidebar ul li:hover,
        .sidebar ul li.active {
            background-color: #34344e;
            color: #fff;
            cursor: pointer;
        }
        .sidebar ul li i {
            margin-right: 10px;
        }

        /* Main Content */
        .main-content {
            margin-left: 240px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }
        .main-content.full {
            margin-left: 0;
        }

        /* Topbar */
        .topbar {
            position: fixed;
            top: 0;
            left: 240px;
            right: 0;
            background-color: #ff9800; /* Orange header color */
            padding: 10px 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar.dark-theme {
            background-color: #f57c00; /* Darker orange for dark theme */
            color: #fff;
        }
        .topbar .navbar-text {
            color: #fff; /* White text for contrast on orange */
            font-weight: 500;
            font-size: 1.1rem;
        }
        .topbar.dark-theme .navbar-text {
            color: #fff; /* Ensure contrast in dark theme */
        }
        .topbar .search-input {
            border-radius: 20px;
            border: 1px solid #fff; /* White border for contrast */
            padding: 6px 15px;
            width: 250px;
            background-color: #fff;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
            color: #333;
        }
        .topbar.dark-theme .search-input {
            border-color: #fff;
            background-color: #333;
            color: #fff;
        }
        .topbar-icons i {
            font-size: 1.3rem;
            margin-left: 15px;
            color: #fff; /* White icons for contrast */
            cursor: pointer;
            position: relative;
        }
        .topbar.dark-theme .topbar-icons i {
            color: #fff; /* White icons in dark theme */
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

        /* Welcome Banner */
        .welcome-banner {
            background: url('https://via.placeholder.com/1200x200.png?text=Orange+Pattern') no-repeat center;
            background-size: cover;
            height: 200px;
            margin-top: 60px;
            position: relative;
            border-bottom: 1px solid #e9ecef;
        }

        /* Profile Section */
        .profile-section {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin: -60px 20px 20px 20px;
            position: relative;
            z-index: 1;
        }
        .profile-section.dark-theme {
            background-color: #2d2d3d;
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
        .profile-section.dark-theme .profile-img {
            background-color: #2d2d3d;
            border-color: #2d2d3d;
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
        .profile-section.dark-theme .profile-details h5 {
            color: #ced4da;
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
        .profile-section.dark-theme .profile-details p {
            color: #adb5bd;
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
        .profile-section.dark-theme .location-contact span {
            color: #adb5bd;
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
        .profile-section.dark-theme .website-link {
            color: #adb5bd;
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

        /* Footer */
        .footer {
            background-color: #f1f1f1;
            padding: 10px 20px;
            text-align: center;
            color: #6c757d;
            font-size: 0.9rem;
            margin-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        .footer.dark-theme {
            background-color: #2d2d3d;
            color: #ced4da;
            border-top-color: #444;
        }

        /* Overlay for mobile sidebar */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.4);
            display: none;
            z-index: 1040;
        }
        .overlay.show {
            display: block;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .topbar {
                left: 0;
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar {
                left: -240px;
            }
            .sidebar.show {
                left: 0;
            }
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
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h2><i class='fas fa-coffee'></i> CTtaste</h2>
        <ul>
            <li class="active"><i class='fas fa-tachometer-alt'></i> Dashboard</li>
            <li><i class='fas fa-user'></i> Profile</li>
            <li><i class='fas fa-utensils'></i> Food Categories</li>
            <li><i class='fas fa-list'></i> Menu List</li>
            <li><i class='fas fa-shopping-cart'></i> Orders</li>
            <li><i class='fas fa-chart-line'></i> Analysis</li>
            <li><i class='fas fa-clock'></i> Working Hours</li>
            <li><i class='fas fa-bullhorn'></i> Brand Promotion</li>
            <li><i class='fas fa-wallet'></i> Transactions</li>
            <li><i class='fas fa-star'></i> Reviews</li>
            <li><i class='fas fa-calendar-alt'></i> Catering Events</li>
        </ul>
    </div>

    <!-- Overlay (for mobile) -->
    <div class="overlay" id="overlay"></div>

    <!-- Main Content -->
    <div class="main-content" id="main">
        <!-- Topbar -->
        <nav class="topbar">
            <div class="d-flex align-items-center">
                <i class='fas fa-bars toggle-btn me-3' id="toggleBtn"></i>
                <span class="navbar-text">WELCOME!</span>
            </div>
            <div class="d-flex align-items-center">
                <i class="fas fa-moon" id="themeToggle"></i>
                <i class="fas fa-bell" style="position: relative;">
                    <span class="badge">1</span>
                </i>
                <input type="text" class="search-input ms-3" placeholder="Search...">
            </div>
        </nav>

        <!-- Welcome Banner -->
        <div class="welcome-banner"></div>

        <!-- Profile Section -->
        <div class="profile-section">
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const main = document.getElementById('main');
        const toggleBtn = document.getElementById('toggleBtn');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });

        // Theme Toggle (using moon icon)
        const themeToggle = document.getElementById('themeToggle');
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-theme');
            document.querySelector('.topbar').classList.toggle('dark-theme');
            document.querySelector('.profile-section').classList.toggle('dark-theme');
            document.querySelector('.footer').classList.toggle('dark-theme');
        });

        // Adjust layout on window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth <= 992) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                main.classList.add('full');
            } else {
                sidebar.classList.remove('hide');
                main.classList.remove('full');
            }
        });
    </script>
</body>
</html>