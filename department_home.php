<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['register_number'])) {
    // Redirect to login page if session is not set
    header('Location: login.php');
    exit();
}

// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aurcc_library_db";

try {
    // Connect using PDO
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch logged-in student's data from unified table
    $stmt = $pdo->prepare("SELECT * FROM student WHERE register_number = :register_number LIMIT 1");
    $stmt->execute(['register_number' => $_SESSION['register_number']]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

 
    $student_name = $student['name'];
    $student_dept= $student['department'];


} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Student Dashboard</title>
    <style>
        :root {
            --primary-color:rgb(128, 131, 133);
            --secondary-color:rgb(167, 168, 168);
            --accent-color:rgb(231, 224, 197);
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
            background-image: url('images/background.png'); /* Replace with the path to your image */
            background-repeat: no-repeat; /* Ensures the image doesn't repeat */
            background-size: cover; /* Ensures the image covers the entire screen */
            background-position: center; /* Centers the image */
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: rgba(255, 255, 255, 0.7); /* Light cream with opacity */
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
            background: linear-gradient(rgba(231, 222, 222, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1200x400') no-repeat center center;
            background-size: cover;
            display: flex;
            align-items: center;
            position: relative;
        }


.hero {
    height: 200px;
    background: linear-gradient(rgba(231, 222, 222, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1200x400') no-repeat center center;
    background-size: cover;
    display: flex;
    justify-content: center; /* Center content horizontally */
    align-items: center;     /* Center content vertically */
    position: relative;
}

.hero-content {
    padding: 0 5%;
    color: var(--light-text);
    display: flex;
    justify-content: space-between; /* Space out the logo and department name */
    width: 100%; /* Ensure it takes full width */
    align-items: center; /* Align items vertically */
}

.hero-content .logo-container {
    display: flex;
    align-items: center;
    gap: 20px; /* Add space between logo and department name */
}

.hero-content h1 {
    font-size: 36px;
    margin: 0; /* Remove any default margin */
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    text-align: left; /* Align text to the left */
    margin-left: auto; /* Push the department name to the center */
}


        .hero-content h2 {
            font-size: 24px;
            font-weight: 300;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            text-align: center;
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
            background: rgba(240, 248, 255, 0.8); /* Light cream with opacity */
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
        nav {
      background-color: #4CAF50;
      padding: 15px;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    nav ul {
      list-style: none;
      display: flex;
      justify-content: flex-end;
      margin: 0;
      padding: 0;
      flex-wrap: wrap;
    }

    nav ul li {
      margin: 5px 15px;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      transition: color 0.3s;
      font-size: 0.9em;
    }

    nav a:hover {
      color: #dfffd6;
    }


    </style>
</head>
<body>
    <div class="container">
    <nav>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="Notes.html">Docx</a></li>
            <li><a href="feedback.html">Feedback</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="#">Settings</a></li>
        </ul>
    </nav>

        <section class="hero">
    <div class="hero-content">
        <div class="logo-container">
            <img src="images/logo.png" alt="University Logo" style="width: 80px;">
            <h1><?php 
                $department=["cs_department"=>"Computer Science and Engineering",
                "ai_ds_department"=>"Artificial Intelligence and Data Science",
                "ece_department" => "Electrical and Communication Engineering",
                "eee_department" => "Electrical and Electronic Engineering",
                "mech_department" => "Mechanical Engineering",
                "vlsi_department" => "VLSI Design",
                "mba_department" => "Master of Business Administration"];
                echo htmlspecialchars($department[$student_dept]);
            ?></h1>
        </div>
    </div>
</section>


        <section class="dashboard-section">
            <div class="dashboard-grid">
                <div class="welcome-card">
                    <div class="user-info">
                        <h3>Welcome ! <?php echo htmlspecialchars($student_name); ?></h3> <!-- Display user name -->
                        <p>Department of <?php echo htmlspecialchars($student_dept); ?></p>
                    </div>
                    <div class="user-actions">
                        <div class="profile-pic"><?php echo htmlspecialchars(substr($student_name,0,1)); ?></div>
                        <a href="Student_login.html" ><button class="logout-btn">Logout</button></a>
                    </div>
                </div>

                <div class="quick-actions">
                    <a href="upload.php" class="action-button">
                        <div class="action-icon">📁</div>
                        <div class="action-content">
                            <h3>Upload Material</h3>
                            <p>Share documents and resources with students.</p>
                        </div>
                    </a>
                    <a href="student_event.php" class="action-button">
                        <div class="action-icon">📊</div>
                        <div class="action-content">
                            <h3>Upload Events</h3>
                            <p>Access usage statistics and activity logs.</p>
                        </div>
                    </a>
                </div>

                <div class="stat-card">
                    <h4>Events</h4>
                    
                </div>
                <div class="stat-card">
                    <h4>Notes</h4>
                    <div class="stat-value">5</div>
                </div>
            </div>
        </section>
    </div>
</body> 
</html>