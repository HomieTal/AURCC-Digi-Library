

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Material - AURCC Digital Library</title>
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Playfair Display', Georgia, serif;
        }

        body {
            background: linear-gradient(to right, #f5e6e0, #ebe7e4);
            color: #3c2a21;
            line-height: 1.6;
        }

        /* Navigation Styles */
        .nav-container {
            background: #1a120b;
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
            color: #e5b299;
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
            color: #e5b299;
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

        /* Header Styles */
        header {
            text-align: center;
            padding: 40px 0;
            background: linear-gradient(135deg, #3c2a21, #1a120b);
            color: #e5b299;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            border-bottom: 3px solid #d5cea3;
        }

        header h1 {
            font-size: 2.5em;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            color: #e5b299;
        }

        /* Upload Section Styles */
        .upload-section {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            animation: fadeIn 0.8s ease-out;
            border: 1px solid #d5cea3;
        }

        .upload-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, #3c2a21, #d5cea3, #3c2a21);
        }

        .upload-section h2 {
            color: #3c2a21;
            margin-bottom: 20px;
            font-size: 1.8em;
            border-bottom: 2px solid #d5cea3;
            padding-bottom: 10px;
        }

        .upload-section p {
            color: #5c4033;
            margin-bottom: 30px;
            font-style: italic;
        }

        /* Form Styles */
        form {
            display: grid;
            gap: 20px;
        }

        label {
            font-weight: bold;
            color: #3c2a21;
            margin-bottom: 5px;
            display: block;
        }

        input[type="text"],
        input[type="email"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #d5cea3;
            border-radius: 6px;
            font-size: 1em;
            transition: all 0.3s ease;
            background-color: #fcfaf9;
            color: #3c2a21;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus,
        select:focus {
            border-color: #3c2a21;
            box-shadow: 0 0 5px rgba(60, 42, 33, 0.2);
            outline: none;
        }

        input[type="file"] {
            background: #fcfaf9;
            padding: 20px;
            border: 2px dashed #d5cea3;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #3c2a21;
        }

        input[type="file"]:hover {
            border-color: #3c2a21;
            background: #f7f4f1;
        }

        button[type="submit"] {
            background: linear-gradient(135deg, #3c2a21, #5c4033);
            color: #e5b299;
            padding: 15px 30px;
            border: none;
            border-radius: 6px;
            font-size: 1.1em;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: bold;
            margin-top: 20px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(60, 42, 33, 0.3);
            background: linear-gradient(135deg, #5c4033, #3c2a21);
        }

        /* Footer Styles */
        footer {
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            color: #5c4033;
            font-size: 0.9em;
            background: #1a120b;
            color: #e5b299;
        }

        /* Animation Effects */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Custom Select Style */
        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='6'%3E%3Cpath d='M0 0l6 6 6-6z' fill='%233c2a21'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 2.5rem;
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
                background: #1a120b;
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

            /* Overlay */
            .overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
                z-index: 80;
            }

            .overlay.active {
                opacity: 1;
                visibility: visible;
            }

            /* Additional Mobile Responsive Adjustments */
            .upload-section {
                padding: 20px;
                margin: 20px;
            }
            
            header h1 {
                font-size: 1.8em;
            }
            
            form {
                gap: 15px;
            }
            
            input[type="file"] {
                padding: 15px;
            }
            
            button[type="submit"] {
                padding: 12px 25px;
                font-size: 1em;
            }
        }

        /* Popup Message Styles */
        #popupMessage {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 100;
        }

        #popupContent {
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            text-align: center;
            max-width: 400px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        #popupContent h3 {
            color: #3c2a21;
            margin-bottom: 15px;
        }

        #popupContent p {
            color: #5c4033;
            margin-bottom: 20px;
        }

        #closePopup {
            background: #3c2a21;
            color: #e5b299;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }

        #closePopup:hover {
            background: #5c4033;
        }
    </style>
</head>
<body>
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
                <a href=".html">Admin Login</a>
                <a href="feedback.html">Feedback</a>
                <a href="Contact.html">Contact</a>
            </div>
        </nav>
    </div>
    <div class="overlay"></div>

    <header>
        <h1>Upload Your Material</h1>
    </header>

    <section class="upload-section">
        <h2>Submit Your Research or Article</h2>
        <p>Please fill in the details below to upload your material. Ensure the department and semester details are correct for proper classification.</p>

        <form action="upload_handler.php" method="POST" enctype="multipart/form-data">
            <label for="name">Your Full Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Your Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="title">Title of Material:</label>
            <input type="text" id="title" name="title" required>

            <label for="description">Short Description:</label>
            <textarea id="description" name="description" rows="4" required></textarea>

            <label for="department">Select Department:</label>
            <select id="department" name="department" onchange="loadSubjects()" required>
                <option value="">--Select Department--</option>
                <option value="cs_department">Computer Science</option>
                <option value="eee_department">Electrical Engineering</option>
                <option value="mech_department">Mechanical Engineering</option>
                <option value="ece_department">Electronics and Communication Engineering</option>
                <option value="mba_department">MBA</option>
                <option value="ai_ds_department">Artificial Intelligence and Data Science</option>
            </select>

            <label for="semester">Select Semester:</label>
            <select id="semester" name="semester" onchange="loadSubjects()" required>
                <option value="">--Select Semester--</option>
                <option value="1">Semester 1</option>
                <option value="2">Semester 2</option>
                <option value="3">Semester 3</option>
                <option value="4">Semester 4</option>
                <option value="5">Semester 5</option>
                <option value="6">Semester 6</option>
                <option value="7">Semester 7</option>
                <option value="8">Semester 8</option>
            </select>

            <label for="subject">Select Subject:</label>
            <select id="subject" name="subject" required>
                <option value="">--Select Subject--</option>
            </select>

            <label for="file">Upload File (PDF only):</label>
            <input type="file" id="file" name="file" accept=".pdf,.dox,.txt,.ppt,.xlsx" required multiple>

            <button type="submit">Submit</button>
        </form>
    </section>

    <div id="popupMessage">
        <div id="popupContent">
            <h3>Submission Status</h3>
            <p id="popupText"></p>
            <button id="closePopup" onclick="closePopup()">Close</button>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 AURCC Digital Library</p>
    </footer>

    <script>
        // Hamburger Menu Functionality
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

        // Close menu when clicking a link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
                overlay.classList.remove('active');
            });
        });

        // Subject Loading Functionality
        function loadSubjects() {
            var department = document.getElementById("department").value;
            var semester = document.getElementById("semester").value;

            if (department && semester) {
                var xhr = new XMLHttpRequest();
                xhr.open("GET", "fetch_subjects.php?department=" + department + "&semester=" + semester, true);
                xhr.onreadystatechange = function () {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        document.getElementById("subject").innerHTML = xhr.responseText;
                    }
                };
                xhr.send();
            } else {
                document.getElementById("subject").innerHTML = "<option value=''>--Select Subject--</option>";
            }
        }

        // Submit form with popup message
        document.querySelector("form").addEventListener("submit", function(event) {
            event.preventDefault(); // Prevent default form submission

            var formData = new FormData(this);

            fetch("upload_handler.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById("popupText").textContent = data.message;
                } else {
                    document.getElementById("popupText").textContent = "Error: " + data.message;
                }
                document.getElementById("popupMessage").style.display = "flex";
            })
            .catch(error => {
                document.getElementById("popupText").textContent = "Error: " + error.message;
                document.getElementById("popupMessage").style.display = "flex";
            });
        });

        // Close popup function
        function closePopup() {
            document.getElementById("popupMessage").style.display = "none";
        }
    </script>

</body>
</html>