<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.0/css/all.min.css"
    />
    <style>
      body {
        font-family: Arial, sans-serif;
        background-image: url(bg2.avif);
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: flex-end;
         height: 100vh; 
        background-size:cover; 
      }

      .button-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
        align-items: flex-end;
        margin-right: 20px; 
      }

      .large-button {
        background-color: #faebd7;
        color: black;
        font-size: 24px;
        padding: 20px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
      }

      .large-button img {
        max-width: 100px;
        max-height: 100px;
      }
      .large-button:hover {
        background: #555;
      }
      .back-button {
        position: absolute;
        top: 20px; 
        left: 20px; 
        background-color: #333;
        color: #fff;
        font-size: 18px;
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
      }

      .back-button i {
        margin-right: 5px;
      }

      .back-button:hover {
        background-color: #555;
      }

      /* New styles for the logout button */
      .logout-button {
        position: absolute;
        bottom: 20px;
        left: 20px;
        background-color: #333;
        color: #fff;
        font-size: 18px;
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
      }

      .logout-button i {
        margin-right: 5px;
      }

      .logout-button:hover {
        background-color: #555;
      }
    </style>
    <title>Guest Menu</title>
  </head>
  <body>
    <div class="button-container">
    <button class="large-button" onclick="toggleButtons()">
    <img src="Guest list icon.webp" alt="View Stocks Image" />
    View Guest data
</button>

<div id="additionalButtons" style="display: none;">
    <button onclick="editGuestList()">View guest list</button>
    <button onclick="deleteGuestList()">View guest attendance</button>
</div>
<script>
        function toggleButtons() {
            var additionalButtons = document.getElementById("additionalButtons");
            if (additionalButtons.style.display === "none") {
                additionalButtons.style.display = "block";
            } else {
                additionalButtons.style.display = "none";
            }
        }

        function editGuestList() {
            // Implement edit functionality here
            window.location.href = 'displaypage.php';
        }

        function deleteGuestList() {
            // Implement delete functionality here
            window.location.href = 'displayattendence.php';
        }
    </script>


      <button class="large-button" onclick="add()">
        <img src="add guest icon.png" alt="View Stocks Image" />
        Add Guest
      </button>
      <button class="large-button" onclick="update()">
        <img src="Edit guest details icon.png" alt="Add Stocks Image" />
        Edit Guest
      </button>
      <button class="large-button" onclick="del()" >
        <img src="Delete guest.webp" alt="Delete Stock Image" />
        Delete Guest
      </button>
    </div>

    <button class="back-button" onclick="goback()"><i class="fas fa-arrow-left"></i> Back</button>

    <!-- New logout button -->
    <button class="logout-button" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Logout</button>
    </body>

   
   
   <script>
      function goback() {
        window.location.href = "home.php";
      }

      function logout() {
        window.location.href="welcomepagepage.php";
                confirm("Are you sure to logout");
      }

      function view() {
        window.location.href = "displaypage.php";
      }

      function add() {
        window.location.href = "add.php";
      }

      function update() {
        window.location.href = "editpage.php";
      }

      function del() {
        window.location.href = "deletepage.php";
      }
    </script>
  
</html>
