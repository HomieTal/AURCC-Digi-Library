<?php
// Database connection
$pdo = new PDO("mysql:host=localhost;dbname=aurcc_library_db", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch department names
$stmt = $pdo->query("SELECT subject_name FROM subjects");
$subject = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Material - AURCC Digital Library</title>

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
            <form method="POST" action="">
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
            </form>

            <label for="subject">Select Subject:</label>
<select id="subject" name="subject" required>
    <option value="" disabled selected>Select a subject</option>
    <?php foreach ($subject as $row): ?>
        <option value="<?= htmlspecialchars($row['subject_name']) ?>">
            <?= htmlspecialchars($row['subject_name']) ?>
        </option>
    <?php endforeach; ?>
</select>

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