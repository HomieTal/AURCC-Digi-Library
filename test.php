<?php
// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aurcc_library_db";

try {
    // Connect using PDO
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch staff data from cs_staff table
    $stmt = $pdo->query("SELECT * FROM cs_staff LIMIT 1");  // Fetch the first staff record, adjust as needed
    $staff = $stmt->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Staff Dashboard</title>
    <style>
        :root {
            --primary-color: #0a4d8c;
            --secondary-color: #0c6db3;
            --accent-color: #ffcc00;
            --light-bg: #f5f7fa;
            --dark-text: #333;
            --light-text: #fff;
            --border-radius: 8px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Roboto', 'Arial', sans-serif;
        }

        body {
            background-color: var(--light-bg);
            margin: 30px;
            padding: 20px;
            color: var(--dark-text);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 5%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--light-text);
        }

        .logo {
            font-weight: bold;
            font-size: 24px;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
        }

        .nav-links a {
            margin: 0 15px;
            text-decoration: none;
            color: var(--light-text);
            font-weight: 500;
            padding: 8px 0;
            position: relative;
            transition: var(--transition);
        }

        .nav-links a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--accent-color);
            transition: var(--transition);
        }

        .nav-links a:hover:after,
        .nav-links a.active:after {
            width: 100%;
        }

        .nav-links a.active {
            color: var(--accent-color);
        }

        .hero {
            height: 300px;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1200x400') no-repeat center center;
            background-size: cover;
            display: flex;
            align-items: center;
            position: relative;
        }

        .hero-content {
            padding: 0 5%;
            color: var(--light-text);
            max-width: 700px;
        }

        .hero-content h1 {
            font-size: 36px;
            margin-bottom: 15px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-content h2 {
            font-size: 24px;
            font-weight: 300;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: var(--accent-color);
            color: var(--dark-text);
            text-decoration: none;
            border-radius: var(--border-radius);
            transition: var(--transition);
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .btn:hover {
            background-color: #ffda44;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .dashboard-section {
            padding: 30px 5%;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        @media (max-width: 992px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        .welcome-card {
            background: linear-gradient(to right, #f0f8ff, #e6f2ff);
            border-left: 4px solid var(--primary-color);
            padding: 25px;
            border-radius: var(--border-radius);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            grid-column: 1 / -1;
        }

        .user-info h3 {
            color: var(--primary-color);
            margin-bottom: 8px;
            font-size: 22px;
        }

        .user-info p {
            color: #555;
            font-size: 16px;
        }

        .user-actions {
            display: flex;
            align-items: center;
        }

        .profile-pic {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #ddd;
            margin-right: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--primary-color);
        }

        .logout-btn {
            background-color: #e60000;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
        }

        .logout-btn:hover {
            background-color: #cc0000;
            transform: translateY(-2px);
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .action-button {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            transition: var(--transition);
            cursor: pointer;
            text-decoration: none;
            color: var(--dark-text);
            border: 1px solid #eaeaea;
            display: flex;
            flex-direction: column;
        }

        .action-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .action-icon {
            background-color: var(--primary-color);
            color: white;
            padding: 15px;
            font-size: 24px;
            text-align: center;
        }

        .action-content {
            padding: 15px;
        }

        .action-content h3 {
            color: var(--primary-color);
            margin-bottom: 8px;
            font-size: 16px;
        }

        .action-content p {
            color: #666;
            font-size: 13px;
        }

        .stat-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 15px;
            text-align: center;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border-top: 3px solid var(--primary-color);
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-card h4 {
            font-size: 15px;
            color: #555;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <div class="logo">AURCC Staff Dashboard</div>
            <div class="nav-links">
                <a href="#" class="active">Home</a>
                <a href="#">Library</a>
                <a href="#">Settings</a>
            </div>
        </nav>

        <section class="hero">
            <div class="hero-content">
                <h1>Welcome, Staff!</h1>
                <h2></h2>
                <a href="#" class="btn">Get Started</a>
            </div>
        </section>

        <section class="dashboard-section">
            <div class="dashboard-grid">
                <div class="welcome-card">
                    <div class="user-info">
                        <h3><?php echo htmlspecialchars($staff['name']); ?></h3> <!-- Display user name -->
                        <p>Library Admin | Department of CSE</p>
                    </div>
                    <div class="user-actions">
                        <div class="profile-pic">JD</div>
                        <button class="logout-btn">Logout</button>
                    </div>
                </div>

                <div class="quick-actions">
                    <a href="#" class="action-button">
                        <div class="action-icon">📁</div>
                        <div class="action-content">
                            <h3>Upload Material</h3>
                            <p>Share documents and resources with students.</p>
                        </div>
                    </a>
                    <a href="#" class="action-button">
                        <div class="action-icon">📊</div>
                        <div class="action-content">
                            <h3>View Reports</h3>
                            <p>Access usage statistics and activity logs.</p>
                        </div>
                    </a>
                </div>

                <div class="stat-card">
                    <h4>Total Uploads</h4>
                    <div class="stat-value">148</div>
                </div>
                <div class="stat-card">
                    <h4>Pending Requests</h4>
                    <div class="stat-value">5</div>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
