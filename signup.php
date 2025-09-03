<?php
require_once 'db.php'; // Your DB connection using PDO

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $register_number = $_POST['register_number'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $department = $_POST['department'];
    $batch_number = $_POST['batch_number']; // New field

        $showSuccessModal = false;
        $showErrorModal = false;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // ... your code ...
            try {
                $stmt = $pdo->prepare("INSERT INTO student (name, email, register_number, password, department, batch_number) 
                                       VALUES (:name, :email, :register_number, :password, :department, :batch_number)");
                $stmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':register_number' => $register_number,
                    ':password' => $password,
                    ':department' => $department,
                    ':batch_number' => $batch_number
                ]);
                $showSuccessModal = true;
            } catch (PDOException $e) {
                $showErrorModal = true;
            }
        }
    }
        ?>
        


<!DOCTYPE html>
<html lang="en">
<style>
    /* Body and General Styles */
    body {
        font-family: 'Roboto', sans-serif;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        background-color: #f5f5f5;
        display: flex;
        flex-direction: column;
        min-height: 100vh; /* Ensure full height to push footer to the bottom */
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
        justify-content: flex-end;  /* Align the nav items to the right */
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

    /* Container for Form and Image */
    .form-container {
        max-width: 1000px;
        width: 100%;
        margin: 10px auto;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;  /* Reduced gap */
        background-color: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }

    .form-container img {
        max-width: 400px;
        width: 100%;
        height: auto;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    /* Form Section */
    .form-section {
        max-width: 500px;
        width: 100%;
        text-align: left;
    }

    .form-section h2 {
        color: #333;
        margin-bottom: 20px;
        font-size: 1.5em;
        text-align: center;
    }

    .form-group {
        position: relative;
        margin-bottom: 15px;
    }

    /* Input fields with icons */
    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px 12px 12px 45px;  /* Increased left padding to create space between icon and text */
        border: 1px solid #ddd;
        border-radius: 8px;
        outline: none;
        transition: all 0.3s ease;
        font-size: 0.9em;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #4CAF50;
        box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
    }

    /* Icon styling */
    .form-group i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #4CAF50; /* Change icon color to a green shade */
    }

    button[type="submit"] {
        background: linear-gradient(45deg, #4CAF50, #81C784);
        color: #fff;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: bold;
        font-size: 1em;
        width: 100%;
        margin-top: 20px;
    }

    button[type="submit"]:hover {
        background: linear-gradient(45deg, #388E3C, #66BB6A);
    }

    /* Options (Sign Up, Forgot Password) Links */
    .options {
        font-size: 0.9em;
        text-align: center;
    }

    .options a {
        display: inline-block;
        margin-top: 10px;
        padding: 10px;
        font-size: 1em;
        color: #4CAF50;
        border: 2px solid #4CAF50;
        border-radius: 8px;
        transition: all 0.3s;
    }

    .options a:hover {
        background-color: #4CAF50;
        color: white;
        text-decoration: none;
    }
    /* Modal Styles */
.modal {
    display: none; /* Hidden by default */
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.5);
    padding-top: 60px;
    text-align: center;
}

.modal-content {
    background-color: #fff;
    margin: 5% auto;
    padding: 20px;
    border-radius: 10px;
    width: 80%;
    max-width: 400px;
}

.close {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    float: right;
}

.close:hover,
.close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}

.btn {
    background-color: #4CAF50;
    padding: 12px 20px;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
}

.btn:hover {
    background-color: #388E3C;
}


    /* Media Queries for Mobile View (below 768px) */
    @media (max-width: 767px) {
      nav ul {
        justify-content: space-between;
        padding: 0;
        margin: 0;
        width: 100%;
      }

      nav {
        padding: 10px;
      }

      .form-container {
        flex-direction: column;
        padding: 10px;
        margin: 0;
      }

      .form-container .image-container {
        order: -1;
        width: 100%;
        margin-bottom: 20px;
      }

      .form-container img {
        max-width: 100%;
        height: auto;
      }

      .form-container .form-section {
        width: 100%;
      }

      button[type="submit"] {
        width: auto;
        margin-top: 20px;
      }

      .options a {
        font-size: 0.9em;
      }
    }

    /* Footer Styles */
    .copyright {
        text-align: center;
        margin-top: 20px;
        padding: 15px 10px;
        background-color: #f9f9f9;
        border-top: 1px solid #ddd;
        color: #666;
        font-size: 0.8em;
        margin-top: auto; /* Push footer to the bottom of the page */
    }

    /* Modal Popup for Forgot Password */
    .modal {
        display: none; /* Hidden by default */
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
        padding-top: 60px;
    }

    .modal-content {
        background-color: #fff;
        margin: 5% auto;
        padding: 20px;
        border-radius: 10px;
        width: 80%;
        max-width: 400px;
    }

    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
    /* Styling for select input (already defined, but included for reference) */
.form-group select {
width: 100%;
padding: 12px 12px 12px 45px;  /* Adjust left padding for spacing */
border: 1px solid #ddd;
border-radius: 8px;
outline: none;
transition: all 0.3s ease;
font-size: 0.9em;
box-sizing: border-box;
}

.form-group select:focus {
border-color: #4CAF50;
box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
}
</style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

</head>
<body>
    <nav>
        <ul>
            <li><a href="home.html">Home</a></li>
            <li><a href="upload.html">Upload Docx</a></li>
            <li><a href="feedback.html">Feedback</a></li>
            <li><a href="Contact.html">Contact</a></li>
        </ul>
    </nav>

    <br>
    <div class="form-container">
        <div class="image-container">
            <img src="images/signup-image.jpg" alt="Sign Up Image">
        </div>
        <div class="form-section">
            <h2>Create Your Account</h2>
            <form action="signup.php" method="POST">
                <div class="form-group">
                    <i class="material-icons">person</i>
                    <input type="text" id="name" name="name" required placeholder="Full Name">
                </div>

                <div class="form-group">
                    <i class="material-icons">email</i>
                    <input type="email" id="email" name="email" required placeholder="Email">
                </div>
                <div class="form-group">
                    <i class="material-icons">calendar_today</i>
                    <input type="text" id="batch_number" name="batch_number" required 
                        placeholder="e.g. 2023-2027" 
                        pattern="\d{4}-\d{4}" 
                        title="Enter batch in format: 2023-2027">

                </div>

                <div class="form-group">
                    <i class="material-icons">card_membership</i>
                    <input type="text" id="register_number" name="register_number" required pattern="71002\d{7}" title="Please enter a 12-digit register number" placeholder="12-Digit Register Number">
                </div>
                <!-- Department Dropdown -->
                <div class="form-group">
                    <i class="material-icons">school</i>
                    <select id="department" name="department" required>
                        <option value="" disabled selected>Select Department</option>
                        <option value="cs_department">CSE</option>
                        <option value="ai_ds_department">AI&DS</option>
                        <option value="eee_department">EEE</option>
                        <option value="mech_department">ECE</option>
                        <option value="ece_department">MECH</option>
                        <option value="ece_department">VLSI</option>
                        <option value="mba_department">MBA</option>
                    </select>
                </div>
                <div class="form-group">
                    <i class="material-icons">lock</i>
                    <input type="password" id="password" name="password" required placeholder="Password">
                </div>

                <div class="form-group">
                    <i class="material-icons">lock</i>
                    <input type="password" id="confirm-password" name="confirm-password" required placeholder="Confirm Password">
                </div>
                <button type="submit">Sign Up</button>
            </form>
            <br>
            <div class="options">
                <a href="Student_login.html" id="signin-link">Already have an account? Sign In</a>
            </div>
        </div>
    </div>
    <br>
    <div class="copyright">
        <p>© 2024 AURCC Digital Library. All Rights Reserved.</p>
    </div>
    
    <script>
        // JavaScript to handle SignUp and Forgot Password popups
        document.getElementById("signup-link").addEventListener("click", function() {
            document.getElementById("login-section").style.display = "none";
            document.getElementById("signup-section").style.display = "block";
        });

        document.getElementById("signin-link").addEventListener("click", function() {
            document.getElementById("signup-section").style.display = "none";
            document.getElementById("login-section").style.display = "block";
        });
        // Close the Success Modal
document.getElementById("closeSuccess").addEventListener("click", function() {
    document.getElementById("successModal").style.display = "none";
});

// Close the Error Modal
document.getElementById("closeError").addEventListener("click", function() {
    document.getElementById("errorModal").style.display = "none";
});

// Close modals if the user clicks outside of the modal
window.onclick = function(event) {
    if (event.target == document.getElementById("successModal") || event.target == document.getElementById("errorModal")) {
        document.getElementById("successModal").style.display = "none";
        document.getElementById("errorModal").style.display = "none";
    }
}
<script>
document.addEventListener("DOMContentLoaded", function () {
    const modals = document.querySelectorAll('.modal');
    const closeButtons = document.querySelectorAll('.close');

    closeButtons.forEach(button => {
        button.onclick = () => {
            button.closest('.modal').style.display = "none";
        };
    });

    window.onclick = function (event) {
        modals.forEach(modal => {
            if (event.target === modal) {
                modal.style.display = "none";
            }
        });
    };
});
</script>


    </script>
    <script>
    window.onload = function () {
        <?php if ($showSuccessModal): ?>
            document.getElementById("successModal").style.display = "block";
        <?php elseif ($showErrorModal): ?>
            document.getElementById("errorModal").style.display = "block";
        <?php endif; ?>
    };
</script>
<!-- Success Modal -->
<div id="successModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="document.getElementById('successModal').style.display='none'">&times;</span>
        <h2>Success!</h2>
        <p>Your account has been created successfully.</p>
        <a href="Student_login.html" class="btn">Go to Login</a>
    </div>
</div>

<!-- Error Modal -->
<div id="errorModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="document.getElementById('errorModal').style.display='none'">&times;</span>
        <h2>Error</h2>
        <p>Something went wrong. Please try again.</p>
    </div>
</div>

    
</body>
</html>