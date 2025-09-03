<?php
$host = 'localhost';
$dbname = 'aurcc_library_db';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Set department to CSE directly
    $selectedDept = 'General';

    // Query for only CSE events
    $stmt = $conn->prepare("SELECT * FROM event WHERE department = ?");
    $stmt->execute([$selectedDept]);

    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library Home Page</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      height: fit-content;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }
    
    body {
      background-color: #f1f5f9;
      height: 100%;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      justify-content: space-between;
      padding-bottom: 50px;
    }

    .header {
      display: flex;
      align-items: center;
      padding: 40px 50px;
      background-color: white;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      width: 100%;
      justify-content: space-between;
      position: relative;
    }

    .logo {
      display: flex;
      align-items: center;
    }

    
.logo img {
  height: 100px;
  margin-right: 10px;
}
/* Centering the auto-typing text */
.auto-text {
  font-size: 26px;
  color: #333;
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
}

/* Department section styling */
.departments {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  margin: 40px 0;
}

.department {
  display: flex;
  align-items: center;
  margin: 10px;
  text-align: center;
}

.department svg {
  height: 40px;
  width: 40px;
  margin-bottom: 5px;
}

.sidebar {
position: absolute;
top: 5px; /* Adjusted to start below the header */
right: 5px;
width: 140px;
background-color: #fff;
box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
border-radius: 8px;
overflow: hidden;
z-index: 1000; /* Ensures it stays above other content */
}


.sidebar a {
  display: flex;
  align-items: center;
  padding: 8px 10px;
  color: #333;
  text-decoration: none;
  font-size: 12px;
  border-bottom: 1px solid #ddd;
  transition: background-color 0.3s;
}

.sidebar a:last-child {
  border-bottom: none;
}

.sidebar a:hover {
  background-color: #f1f1f1;
}

.sidebar a svg {
  height: 16px;
  width: 16px;
  
}

.footer {
  position: fixed;
bottom: 0;
    left: 0;
  text-align: center;
  padding: 10px;
  background-color: white;
  width: 100%;
  box-shadow: 0px -4px 8px rgba(0, 0, 0, 0.1);
}

.student-login-icon { fill: #4caf50; }
.admin-login-icon { fill: #ff9800; }
.upload-docx-icon { fill: #2196f3; }
.feedback-icon { fill: #f44336; }
.contact-icon { fill: #9c27b0; }


.icon-grid {
    grid-template-columns: repeat(3, 1fr); 
    gap: 20px;
    max-width: 800px; 
    display: grid;text-align: center;
    margin: 0 auto; /* Center the grid */
  }
.icon-card {
  background-color: #ffffff;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s ease-in-out;
}
.icon-card:hover {
  transform: scale(1.05);
}
.icon-card svg {
  width: 80px;
  height: 80px;
  fill: #4a90e2;
  margin-bottom: 15px;
}
.icon-card h2 {
  font-size: 1.2em;
  color: #555;
}

/* Enhanced About Section Styling */
.about-section {
  max-width: 1200px;
  margin: 40px auto;
  padding: 40px;
  background-color: white;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.about-section h2 {
  color: #2c3e50;
  margin-bottom: 30px;
  text-align: center;
  font-size: 2.5em;
  position: relative;
}

.about-section h2::after {
  content: '';
  display: block;
  width: 60px;
  height: 4px;
  background: #4a90e2;
  margin: 15px auto;
  border-radius: 2px;
}

.about-content {
  display: flex;
  gap: 40px;
  align-items: flex-start;
}

.about-text {
  flex: 1;
  line-height: 1.8;
  color: #555;
  font-size: 1.1em;
}

.about-text p {
  margin-bottom: 20px;
}

.stats-container {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-top: 30px;
  padding-top: 30px;
  border-top: 1px solid #eee;
}

.stat-item {
  text-align: center;
  padding: 20px;
  background: #f8f9fa;
  border-radius: 8px;
}

.stat-number {
  font-size: 2em;
  color: #4a90e2;
  font-weight: bold;
  margin-bottom: 10px;
}

.stat-label {
  color: #666;
  font-size: 0.9em;
}

.fade {
  animation-name: fade;
  animation-duration: 1.5s;
}

@keyframes fade {
  from {opacity: .4} 
  to {opacity: 1}
}
/* Hover effect for stats container */
.stat-item:hover {
background: #e0f7fa; /* Light blue background on hover */
transform: scale(1.05); /* Slightly increase size on hover */
transition: transform 0.3s ease, background 0.3s ease; /* Smooth transition */
}
/* Adjust department layout */
.icon-grid {
display: grid;
grid-template-columns: repeat(minmax(100px, 3fr)); /* Use auto-fill for better distribution */
gap: 40px; /* Adjust gap as needed */
max-width: 1000px; /* Adjust max-width for better layout */
margin: 0 auto; /* Center the grid */
}
/*Image slider*/

.slider-container {
        position: relative;
        gap: 20px;
        width: 100%;
        max-width: 800px;
        margin: auto;
        overflow: hidden;
        height: 400px; /* Fixed height for all slides */
    }
    .slider {
        display: flex;
        transition: transform 0.5s ease;
    }
    .slide {
        min-width: 100%;
        height: 100%; /* Ensures each slide takes full height of the container */
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        background-color: #f4f4f4; /* Optional background for letterboxing */
    }
    .slide img {
        max-width: 100%;   /* Fit width within container */
        max-height: 100%;  /* Fit height within container */
        width: auto;       /* Preserve aspect ratio */
        height: auto;      /* Preserve aspect ratio */
    }
    .prev, .next {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(0, 0, 0, 0.5);
        color: #fff;
        padding: 10px;
        cursor: pointer;
        border: none;
    }
    .prev {
        left: 10px;
    }
    .next {
        right: 10px;
    }
            /* Navigation Styles for Mobile */
            .nav-container {
            display: none;
            background: #a17b59;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            padding: 0 20px;
            justify-content: space-between;
        }

        .nav-logo {
            color: #e5b299;
            font-size: 1.5em;
            font-weight: bold;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            color: #070707;
            text-decoration: none;
            font-size: 1.1em;
            padding: 5px 10px;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }

        .nav-links a:hover {
            color: #ffdbc5;
            border-bottom: 2px solid #ffdbc5;
        }

        /* Hamburger Menu Styles */
        .hamburger {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            width: 30px;
            height: 21px;
            cursor: pointer;
            z-index: 100;
        }

        .hamburger span {
            display: block;
            width: 100%;
            height: 3px;
            background-color: #e5b299;
            transition: all 0.3s ease;
        }

        /* Mobile Navigation Styles */
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .nav-container {
                display: block;
            }

            .hamburger {
                display: flex;
            }

            .nav-links {
                position: fixed;
                top: 0;
                right: -100%;
                width: 70%;
                height: 100vh;
                background: #f3b985;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 40px;
                transition: all 0.3s ease;
                z-index: 90;
            }

            .nav-links.active {
                right: 0;
            }

            /* Hamburger Animation */
            .hamburger.active span:nth-child(1) {
                transform: translateY(9px) rotate(45deg);
            }

            .hamburger.active span:nth-child(2) {
                opacity: 0;
            }

            .hamburger.active span:nth-child(3) {
                transform: translateY(-9px) rotate(-45deg);
            }
            img {
                height: 600px; /* Increase image height on mobile */
  }

  .stats-container {
    transition: transform 0.3s ease;  /* Smooth transition for stats container */
  }

  .stats-container:active {
    transform: scale(1.1);  /* Simulate hover effect on mobile */
  }
}
/* Mobile styles */
@media (max-width: 768px) {
  /* About section */
  .about-content {
    flex-direction: column;
  }

  .auto-text {
    font-size: 16px;
  }

  .about-section h2 {
    font-size: 1.5em;
  }

  .icon-card svg {
    width: 50px;
    height: 50px;
  }

  
  .slider-container{
        max-width: 100%;   /* Fit width within container */
        max-height: 100%;  /* Fit height within container */
        width: 100%;       /* Preserve aspect ratio */
        height: 100%;      /* Preserve aspect ratio */
    }
  /* Stats container */
  .stats-container {
    grid-template-columns: repeat(2, 1fr);
  }
  .icon-grid {
    grid-template-columns: repeat(2, 1fr); /* Display grid in pairs */
    gap: 60px;
    max-width: 100%; /* Full width for mobile view */
    display: grid;
    margin: 0 auto; /* Center the grid */
  }
  
  .slider {
        display: flex;
        transition: transform 0.5s ease;
        width: 100%; /* Ensure the slider takes up the full width */
    }

    .slide {
        min-width: 100%; /* Ensure each slide takes up the full width */
        height: 100%;
        display: flex;
        align-items: center;
        background-color: #f4f4f4; /* Optional background */
    }

    .slide img {
        width: 100%; /* Make sure the image takes the full width of the container */
        height: 100%; /* Maintain aspect ratio */
        object-fit: contain; /* Ensure the full image is visible, not stretched */
    }

  /* Slideshow */
  .slideshow-container {
    height: 500px;
  }
  .footer {
   position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background-color: white;
    box-shadow: 0px -4px 8px rgba(0, 0, 0, 0.1);
  }

  
}
/* Adjustments for mobile view */
@media (max-width: 768px) {
  /* Add top margin to the about-section to prevent overlap with the slider */
  .about-section {
    margin-top: 20px;
    padding: 20px; /* Adjust padding as needed */
    width: 90%; /* Slightly reduce width to fit mobile screen better */
  }
  
  /* Ensure the slider container displays correctly */
  .slider-container {
    height: 100%; /* Let the container height adjust to the content */
    margin-bottom: 20px; /* Space below the slider to avoid overlap */
  }
  
  .slide img {
    width: 100%; /* Ensure images fit within container */
    height: 100%; /* Maintain aspect ratio */
   
  }
  
  /* General adjustments for readability and layout on smaller screens */
  .about-text p {
    font-size: 1em; /* Adjust text size for readability */
    line-height: 1.5em;
  }

  .stats-container {
    grid-template-columns: 1fr; /* Single column for stats on mobile */
    gap: 10px;
  }
}


@media (max-width: 480px) {
  .stats-container {
    grid-template-columns: 1fr;
  }
  
}
/* Mobile Header Styles */
@media (max-width: 768px) {
    .header {
        display: flex;
        flex-direction: column;
        align-items: flex-end; /* Aligns items to the right */
        padding: 20px 5vw; /* Padding for separation */
        background-color: white;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        width: 100%;
    }

    .logo {
        display: flex;
        justify-content: flex-end; /* Align logo to the right */
        width: 100%;
        margin-bottom: 20px; /* Space between logo and title */
    }

    .logo img {
        height: auto;
        max-height: 70px;
        width: auto;
        max-width: 40%; /* Adjust width as needed */
    }

    .auto-text {
        font-size: 5vw;
        text-align: center;
       /* width: 100%;  Center text across full width */
        margin: 10px 0 0;
    }
    .icon-grid {
    grid-template-columns: repeat(2, 1fr); /* Display grid in pairs */
    gap: 20px; /* Adjust gap for better spacing */
    max-width: 100%; /* Full width for mobile view */
    display: grid;
    margin: 0 auto; /* Center the grid */
  }

  /* If you want to specifically target the "Mechanical" department */
  .icon-card:nth-child(4) {
    justify-self: center; /* Center the Mechanical department */
  }

  .slider-container {
    height: 180px; /* Adjust height for mobile */
  }

  /* Slideshow */
  .slideshow-container {
    height: 300px;
  }
}



  </style>
</head>
<body>
  <header class="header">
    <div class="logo">
      <img src="images/logo.png" alt="Library Logo" />
    </div>
    <h1 class="auto-text"></h1>
  </header>

  <div class="sidebar">
    <a href="Student_login.html">
      <svg class="student-login-icon" viewBox="0 0 24 24">
        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"></path>
      </svg>
      Student Login
    </a>
    <a href="Staff_login.html">
      <svg class="admin-login-icon" viewBox="0 0 24 24">
        <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"></path>
      </svg>
      Admin Login
    </a>
    <a href="upload.html">
      <svg class="upload-docx-icon" viewBox="0 0 24 24">
        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zm-8-3h2v-6h3l-4-4-4 4h3z"></path>
      </svg>
      Upload Docx
    </a>
    <a href="feedback.html">
      <svg class="feedback-icon" viewBox="0 0 24 24">
        <path d="M3 3v18l5-5h13V3H3zm2 2h14v11H7l-2 2V5z"></path>
      </svg>
      Feedback
    </a>
    <a href="Contact.html">
      <svg class="contact-icon" viewBox="0 0 24 24">
        <path d="M21 8V7l-3 2V6h-2v3L3 3v14l8-5 8 5 3-2v-1l-3 2-8-5-8 5V4l10 6.5 8-4.5z"></path>
      </svg>
      Contact
    </a>
  </div>
  <div class="nav-container">
  <nav>
      <div class="hamburger">
          <span></span>
          <span></span>
          <span></span>
      </div>
      <div class="nav-links">
          
          <a href="Student_login.html">Student Login</a>
          <a href="Staff_login.html">Admin Login</a>
          <a href="upload.php">Upload Docx</a>
          <a href="feedback.html">Feedback</a>
          <a href="Contact.html">Contact</a>
      </div>
  </nav>
</div>
  <div class="slider-container">
    <div class="slider" id="slider">
        
        <div class="slide"><img src="images/3.jpg" alt="Image 3"></div>
        <div class="slide"><img src="images/4.jpeg" alt="Image 4"></div>
        <div class="slide"><img src="images/5.jpeg" alt="Image 5"></div>
        <div class="slide"><img src="images/6.jpeg" alt="Image 6"></div>
        <div class="slide"><img src="images/7.jpeg" alt="Image 7"></div>
        <div class="slide"><img src="images/8.jpeg" alt="Image 8"></div>
    </div>
    <button class="prev" onclick="slide(-1)">&#10094;</button>
    <button class="next" onclick="slide(1)">&#10095;</button>
</div>

  <!-- Enhanced About Section -->
  <section class="about-section">
    <h2>About AURCC Digital Library</h2>
    <div class="about-content">
      <div class="about-text">
        <p>The Regional Campus Coimbatore of Anna University was established during 2012. It offers higher education in Engineering and Technology. Located in an Arcadian environment and away from the hustle and bustle crowd of the city. The Regional Campus Coimbatore is equipped with excellent infrastructure and highly qualified members of faculty, who facilitate hands on experience to students to master their skills in various disciplines.</p>
        <p>Our digital library houses an extensive collection of e-books, journals, research papers, and multimedia resources across various disciplines. With state-of-the-art digital infrastructure, we provide seamless access to academic resources, supporting the educational journey of our community.</p>
        
  <div class="wrapper">
    <div>
        <h4>Events</h4>
    </div>

    <?php if (count($events) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Event Name</th>
            <th>Message</th>
            <th>File</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($events as $event): ?>
            <tr>
              <td><?= htmlspecialchars($event['event_name']) ?></td>
              <td><?= htmlspecialchars($event['message']) ?></td>
              <td>
                <?php if (!empty($event['event_docx'])): ?>
                  <a href="<?= htmlspecialchars($event['event_docx']) ?>" target="_blank">View</a>
                <?php else: ?>
                  No File
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No events found for the CSE department.</p>
    <?php endif; ?>
  </div>
        <div class="stats-container">
          <div class="stat-item">
            <div class="stat-number">50,000+</div>
            <div class="stat-label">Digital Resources</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">5,000+</div>
            <div class="stat-label">Active Users</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">24/7</div>
            <div class="stat-label">Access Available</div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="icon-grid">
      
    <!-- Computer Science Icon -->
    <div class="icon-card">
      <a href="http://www.aurcc.ac.in/department/cse/index.php">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M4 3h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2h-5v2h3v2H8v-2h3v-2H4c-1.1 0-2-.9-2-2V5c0-1.1.9-2 2-2zm0 2v12h16V5H4z"/></svg>
      
      </a><h2>CSE</h2>
      
    </div>
    
    <!-- Artificial Intelligence and Data Science Icon -->
<div class="icon-card">
 <a href="http://www.aurcc.ac.in/department/cse/index.php">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">

    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zM15 7h-2v4h-2V7H9v6h6V7zM15 15H9v2h6v-2z"/>
  </svg></a>
<h2>AI&DS</h2>
</div>


    <!-- Electrical and Electronics Engineering Icon -->
    <div class="icon-card">
      <a href="http://www.aurcc.ac.in/department/eee/index.php">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M13 2v8h5v5h-5v8l-6-11h4V2z"/></svg></a>
      <h2>EEE</h2>
    </div>

    <!-- Electronics and Communication Engineering Icon -->
    <div class="icon-card">
      <a href="http://www.aurcc.ac.in/department/ece/index.php">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M11 2v20c-5-2.5-9-7-9-10s4-7.5 9-10zm2 0c5 2.5 9 7 9 10s-4 7.5-9 10V2z"/></svg></a>
      <h2>ECE</h2>
    </div>

    <!-- Mechanical Engineering Icon -->
    <div class="icon-card">
      <a href="http://www.aurcc.ac.in/department/mech/index.php">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19.43 12.98c.04-.32.07-.66.07-1s-.03-.68-.07-1l2.11-1.65c.19-.15.24-.42.12-.64l-2-3.46a.503.503 0 0 0-.61-.22l-2.49 1a7.07 7.07 0 0 0-1.69-.98l-.38-2.65a.5.5 0 0 0-.5-.42h-4a.5.5 0 0 0-.5.42l-.38 2.65c-.61.22-1.18.53-1.69.98l-2.49-1a.5.5 0 0 0-.61.22l-2 3.46c-.13.22-.07.49.12.64l2.11 1.65c-.05.33-.08.66-.08 1s.03.68.08 1L2.36 15.63a.488.488 0 0 0-.12.64l2 3.46c.13.22.39.3.61.22l2.49-1c.51.45 1.08.76 1.69.98l.38 2.65c.04.24.25.42.5.42h4c.25 0 .46-.18.5-.42l.38-2.65c.61-.22 1.18-.53 1.69-.98l2.49 1c.23.09.48 0 .61-.22l2-3.46c.12-.22.07-.49-.12-.64l-2.11-1.65zM12 15.5c-1.93 0-3.5-1.57-3.5-3.5s1.57-3.5 3.5-3.5 3.5 1.57 3.5 3.5-1.57 3.5-3.5 3.5z"/></svg></a>
      <h2>MECH</h2>
    </div>
    <div class="icon-card">
      <a href="http://www.aurcc.ac.in/department/mba/index.php">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M12 2L2 7v10l10 5 10-5V7l-10-5zm0 3.6l5 2.5v4.7l-5 2.5-5-2.5V8.1l5-2.5zm-1 6.8l3 1.5-3 1.5-3-1.5 3-1.5z"/>
        </svg>
      </a>
      <h2>MBA</h2>
    </div>
    

  </section>
<br>
  <br>
<br>
<br>
  <footer class="footer">
    <p>&copy; 2024 AURCC Digital Library. All rights reserved.</p><br>
    <hr><br>
    <p>Developed by CSE Department</p>
  </footer>
  

  <script>
    // Auto-typing text script
    const text = "Welcome to AURCC Digital Library";
    let index = 0;

    function autoType() {
      const autoTextElement = document.querySelector(".auto-text");
      if (index < text.length) {
        autoTextElement.innerHTML += text.charAt(index);
        index++;
        setTimeout(autoType, 100);
      }
    }
    
      autoType();
      // Hamburger Menu Functionality for Mobile View
      const hamburger = document.querySelector('.hamburger');
        const navLinks = document.querySelector('.nav-links');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('active');
        });

        // Close menu when clicking a link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
            });
        });
  </script>
  <script>
    // Variables to store the current slide and total number of slides
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const totalSlides = slides.length;
  
    // Function to show the next slide
    function slide(direction) {
      currentSlide += direction;
  
      // If current slide goes beyond the total slides, reset it to the first slide
      if (currentSlide >= totalSlides) {
        currentSlide = 0;
      } 
      // If current slide is less than 0, move to the last slide
      if (currentSlide < 0) {
        currentSlide = totalSlides - 1;
      }
  
      // Update the slide position
      updateSliderPosition();
    }
  
    // Function to update the slider's transform property to slide the images
    function updateSliderPosition() {
      const slider = document.getElementById('slider');
      const slideWidth = slides[0].clientWidth; // Get the width of a single slide
      slider.style.transform = `translateX(-${currentSlide * slideWidth}px)`; // Shift the slider
    }
  
    // Optional: Automatically move to the next slide every 5 seconds
    setInterval(() => {
      slide(1); // Move to the next slide every 5 seconds
    }, 5000);
  </script>
  
</body>
</html>
