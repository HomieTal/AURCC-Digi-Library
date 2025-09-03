<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Popup Message Example</title>
    <style>
        /* Style the popup message */
        .popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>



    <!-- Popup message -->
    <div id="popupMessage1" class="popup">
        <p>Password does not match</p>
        <a href ="Staff_signup.html"><button onclick="closePopup()">ok</button></a>
    </div>

    <script>
        // Function to show the popup

            document.getElementById("popupMessage1").style.display = "block";
        

        // Function to close the popup
        function closePopup() {
            document.getElementById("popupMessage1").style.display = "none";
        }
    </script>

</body>
</html>

