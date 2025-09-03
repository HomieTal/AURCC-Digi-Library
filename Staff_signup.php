<?php
ob_start();

$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "aurcc_library_db";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$popupMessage = "";  // To store the popup message if the user already exists

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $staff_id   = trim($_POST['staff_id']);
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $password   = $_POST['password'];
    $cpassword  = $_POST['confirm_password'];
    $department = strtolower(trim($_POST['department']));

    // Check if any field is empty
    if (empty($staff_id) || empty($username) || empty($email) || empty($password) || empty($cpassword) || empty($department)) {
        $popupMessage = "Please fill in all fields.";
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $popupMessage = "Invalid email format.";
    }

    // Check passwords match
    if ($password !== $cpassword) {
        $popupMessage = "Password does not match.";
    }

    // Check for existing staff_id or email
    if (empty($popupMessage)) {
        $stmt = $conn->prepare("SELECT id FROM staffs WHERE staff_id = ? OR email = ?");
        $stmt->bind_param("ss", $staff_id, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // Set the popup message
            $popupMessage = "Staff ID or Email already exists.";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert into unified staffs table
            $stmt = $conn->prepare("INSERT INTO staffs (staff_id, name, email, password, department) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $staff_id, $username, $email, $hashed_password, $department);

            if ($stmt->execute()) {
                header("Location: Staff_login.html");
                exit();
            } else {
                $popupMessage = "Registration failed: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

$conn->close();
ob_end_flush();
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Staff Signup</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

		<style>
			@font-face {
  font-family: "Muli-Regular";
  src: url("../fonts/muli/Muli-Regular.ttf"); }
@font-face {
  font-family: "Muli-SemiBold";
  src: url("../fonts/muli/Muli-SemiBold.ttf"); }
* {
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box; }
  .form-holder {
  position: relative;
}

.form-holder .icon {
  position: absolute;
  top: 50%;
  left: 10px;
  transform: translateY(-50%);
  color: #666;
  font-size: 16px;
}

.form-holder .form-control {
  padding-left: 40px; /* space for the icon */
}


body {
  font-family: "Muli-Regular";
  font-size: 14px;
  margin: 0;
  color: #999; }

input, textarea, select, button {
  font-family: "Muli-Regular"; }

p, h1, h2, h3, h4, h5, h6, ul {
  margin: 0; }

img {
  max-width: 100%; }

ul {
  padding-left: 0;
  margin-bottom: 0; }

a {
  text-decoration: none; }

:focus {
  outline: none; }

.wrapper {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #accffe; }

.inner {
  position: relative;
  width: 435px; }

.image-1 {
  position: absolute;
  bottom: -12px;
  left: -191px;
  z-index: 99; }

.image-2 {
  position: absolute;
  bottom: 0;
  right: -129px; }

form {
  width: 100%;
  position: relative;
  z-index: 9;
  padding: 77px 61px 66px;
  background: #fff;
  box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.2);
  -webkit-box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.2);
  -moz-box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.2);
  -ms-box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.2);
  -o-box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.2); }

h3 {
  text-transform: uppercase;
  font-size: 25px;
  font-family: "Muli-SemiBold";
  color: #333;
  letter-spacing: 3px;
  text-align: center;
  margin-bottom: 33px; }

.form-holder {
  position: relative;
  margin-bottom: 21px; }
  .form-holder span {
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    font-size: 15px;
    color: #333; }
    .form-holder span.lnr-lock {
      left: 2px; }

.form-control {
  border: none;
  border-bottom: 1px solid #e6e6e6;
  display: block;
  width: 100%;
  height: 38px;
  background: none;
  padding: 3px 42px 0px;
  color: #666;
  font-family: "Muli-SemiBold";
  font-size: 16px; }
  .form-control::-webkit-input-placeholder {
    font-size: 14px;
    font-family: "Muli-Regular";
    color: #999;
    transform: translateY(1px); }
  .form-control::-moz-placeholder {
    font-size: 14px;
    font-family: "Muli-Regular";
    color: #999;
    transform: translateY(1px); }
  .form-control:-ms-input-placeholder {
    font-size: 14px;
    font-family: "Muli-Regular";
    color: #999;
    transform: translateY(1px); }
  .form-control:-moz-placeholder {
    font-size: 14px;
    font-family: "Muli-Regular";
    color: #999;
    transform: translateY(1px); }
  .form-control:focus {
    border-bottom: 1px solid #accffe; }

button {
  border: none;
  width: 100%;
  height: 49px;
  margin-top: 50px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0;
  background: #99ccff;
  color: #fff;
  text-transform: uppercase;
  font-family: "Muli-SemiBold";
  font-size: 15px;
  letter-spacing: 2px;
  transition: all 0.5s;
  position: relative;
  overflow: hidden; }
  button span {
    position: relative;
    z-index: 2; }
  button:before, button:after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
    background-color: rgba(52, 152, 253, 0.25);
    -webkit-transition: all 0.3s;
    -moz-transition: all 0.3s;
    -o-transition: all 0.3s;
    transition: all 0.3s;
    -webkit-transform: translate(-100%, 0);
    transform: translate(-100%, 0);
    -webkit-transition-timing-function: cubic-bezier(0.75, 0, 0.125, 1);
    transition-timing-function: cubic-bezier(0.75, 0, 0.125, 1); }
  button:after {
    -webkit-transition-delay: 0.2s;
    transition-delay: 0.2s; }
  button:hover:before, button:hover:after {
    -webkit-transform: translate(0, 0);
    transform: translate(0, 0); }

@media (max-width: 991px) {
  .inner {
    width: 400px;
    left: 4%; } }
@media (max-width: 767px) {
  .inner {
    width: 100%;
    left: 0; }

  .image-1, .image-2 {
    display: none; }

  form {
    padding: 35px;
    box-shadow: none;
    -webkit-box-shadow: none;
    -moz-box-shadow: none;
    -ms-box-shadow: none;
    -o-box-shadow: none; }

  .wrapper {
    background: none; } }

    		/* Navigation Styles */
		.nav-container {
				background:  #2a3a4b;
				padding: 15px 0;
				position: relative;
				box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
			}

			nav {
				max-width: 1200px;
				margin: 0 auto;
				display: flex;
				justify-content: space-between;
				align-items: center;
				padding: 0 20px;
			}

			.nav-logo {
				color: #f0e1ce;
				font-size: 1.5em;
				font-weight: bold;
				text-decoration: none;
				letter-spacing: 1px;
				z-index: 100;
			}

			.nav-links {
				display: flex;
				gap: 30px;
			}

			.nav-links a {
				color: #f0e1ce;
				text-decoration: none;
				font-size: 1.1em;
				padding: 5px 10px;
				transition: all 0.3s ease;
				border-bottom: 2px solid transparent;
			}

			.nav-links a:hover {
				color: #c9d6df;
				border-bottom: 2px solid  #c9d6df;
			}

		
		/* Main content */
		.main-content {
		margin-top: 0px;
		padding: 0px;
		
		}

		/* Overlay for mobile */
		.overlay {
		display: none;
		position: fixed;
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
		background-color: rgba(0, 0, 0, 0.5);
		z-index: 998;
		opacity: 0;
		transition: opacity 0.3s ease-in-out;
		}

		.overlay.active {
		display: block;
		opacity: 1;
		}
		.hamburger {
    display: none;
    flex-direction: column;
    cursor: pointer;
    z-index: 101;
}

.hamburger span {
    height: 3px;
    width: 25px;
    background: #f0e1ce;
    margin: 4px 0;
    transition: 0.4s;
}


		/* Mobile Navigation Styles */
		@media (max-width: 768px) {
				.hamburger {
					display: flex;
				}

				.nav-links {
					position: fixed;
					top: 0;
					right: -100%;
					width: 70%;
					height: 100vh;
					background:#2a3a4b;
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

				.nav-links a {
					font-size: 1.2em;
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
				.footer {
				padding: 10px;
				font-size: 2em;
			}
			.container {
		min-height: calc(100vh - 150px); /* Adjust for mobile header/footer */
		padding: 0.5rem;
	}
			}
			/* Footer Styles */
.footer {
  padding: 1rem; /* Padding around the footer */
  width: 100%; /* Full width */
  background:#2a3a4b; /* Gradient background */
  color: white;
  text-align: center; /* Center the text */
  position: relative; /* Position relative to allow absolute positioning if needed */
  margin-top: auto;
  box-shadow: 0 -4px 6px rgba(0, 0, 0, 0.1); /* Optional shadow for depth */
}

/* Footer Content */
.footer-content p {
  margin: 0; /* Remove default margin */
  font-size: 1rem; /* Font size */
 color: white; /* Text color */
}
.copyright {
            text-align: center;
            margin-top: 20px;
            padding: 15px 10px;
            background-color: #f9f9f9;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 0.8em;
            margin-top: auto;
        }

		</style>
	</head>

	<body>
            <!-- Top Bar -->
				<div class="nav-container">
					<nav>
						<a href="#" class="nav-logo"></a>
						<div class="hamburger">
							<span></span>
							<span></span>
							<span></span>
						</div>
						<div class="nav-links">
							<a href="home.html">Home</a>
							<a href="StudentLS.html">Student Login</a>
              <a href="feedback.html">Feedback</a>
							<a href="Contact.html">Contact</a>
						</div>
					</nav>
				</div>
				<div class="overlay"></div>
                <div class="wrapper">
                    <div class="inner">
                        <img src="images/image-1.png" alt="" class="image-1">
                        <form action="staff_register.php" method="POST">
                          <h3>Staff SignUp Form</h3>
                            <h3>New Account?</h3>
                            
                            <!-- Staff ID field -->
                            <div class="form-holder">
                                <span class="fas fa-id-badge icon"></span>
                                <input type="text" class="form-control" required placeholder="Staff ID" name="staff_id">
                            </div>
                            
                            <!-- Username field -->
                            <div class="form-holder">
                                <span class="fas fa-user icon"></span>
                                <input type="text" class="form-control" required placeholder="Username" name="username">
                            </div>
                
                            <!-- Department field -->
                            <div class="form-holder">
                                <span class="fas fa-building icon"></span>
                                <select class="form-control" name="department" required>
                                    <option value="" disabled selected>Select Department</option>
                                    <option value="GEN">General</option>
                                    <option value="CSE">CSE</option>
                                    <option value="IT">AI&DS</option>
                                    <option value="ECE">ECE</option>
                                    <option value="EEE">EEE</option>
                                    <option value="MECH">MECH</option>
                                    <option value="VLSI">VLSI</option>
                                    <option value="MBA">MBA</option>
                                </select>
                            </div>
                
                            <!-- Email field -->
                            <div class="form-holder">
                                <span class="fas fa-envelope icon"></span>
                                <input type="text" class="form-control" required placeholder="Mail" name="email">
                            </div>
                
                            <!-- Password field -->
                            <div class="form-holder">
                                <span class="fas fa-lock icon"></span>
                                <input type="password" class="form-control" required placeholder="Password" name="password">
                            </div>
                
                            <!-- Confirm Password field -->
                            <div class="form-holder">
                                <span class="fas fa-lock icon"></span>
                                <input type="password" class="form-control" required placeholder="Confirm Password" name="confirm_password"> 
                            </div>
                            
                            <button>
                                <span>Register</span>
                            </button>
                        </form>
                        <img src="images/image-2.png" alt="" class="image-2">
                    </div>
                </div>
                <script>
                  const hamburger = document.querySelector('.hamburger');
                  const navLinks = document.querySelector('.nav-links');
                  const overlay = document.querySelector('.overlay');
                
                  hamburger.addEventListener('click', () => {
                    hamburger.classList.toggle('active');
                    navLinks.classList.toggle('active');
                    overlay.classList.toggle('active');
                  });
                
                  overlay.addEventListener('click', () => {
                    hamburger.classList.remove('active');
                    navLinks.classList.remove('active');
                    overlay.classList.remove('active');
                  });
                  document.addEventListener("DOMContentLoaded", function () {
        // Handle form submission to trigger modal display
        const successModal = document.getElementById("successModal");
        const errorModal = document.getElementById("errorModal");

        // Close modals when close button is clicked
        const closeButtons = document.querySelectorAll('.close');
        closeButtons.forEach(button => {
            button.onclick = () => {
                button.closest('.modal').style.display = "none";
            };
        });

        // Close modals if the user clicks outside of the modal
        window.onclick = function (event) {
            if (event.target === successModal || event.target === errorModal) {
                successModal.style.display = "none";
                errorModal.style.display = "none";
            }
        };
    });

    // Show modal on page load based on PHP flags
    window.onload = function () {
        <?php if ($showSuccessModal): ?>
            document.getElementById("successModal").style.display = "block";
        <?php elseif ($showErrorModal): ?>
            document.getElementById("errorModal").style.display = "block";
        <?php endif; ?>
    };
                </script>
                
                <div class="copyright">
                  <p>© 2025 AURCC Digital Library. All Rights Reserved.</p>
              </div>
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
