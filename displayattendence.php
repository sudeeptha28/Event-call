<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

        <style>
            body {
                margin: 50px;
                font-family: Arial, sans-serif;
                background-color: #f4f4f9;
            }
            h1 {
                color: #333;
                font-size: 2.5em;
                margin-bottom: 20px;
            }
            .table-container {
                display: flex;
                justify-content: flex-start; /* Align to the left */
            }
            .table {
                border: 1px solid #ddd;
                border-radius: 10px;
                overflow: hidden;
                background-color: white;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }
            .table th, .table td {
                text-align: left;
                padding: 15px;
                border-bottom: 1px solid #ddd;
            }
            .table thead th {
                background-color: #ffcccb; /* Light pink background */
                color: #333;
                font-weight: bold;
                border-top: 1px solid #ddd;
                border-bottom: 2px solid #ddd;
            }
            .table tbody tr:nth-child(odd) {
                background-color: #f9f9f9;
            }
            .table tbody tr:hover {
                background-color: #f1f1f1;
            }
            .table td {
                vertical-align: middle;
            }
        </style>

        <title>Display</title>
    </head>
    <body>
        <h1>Guest Attendance</h1>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Phone No</th>
                        <th scope="col">Attendance (yes/no)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $connection = new mysqli('localhost', 'root', '', 'newproject');

                        if ($connection->connect_error) {
                            die("Connection failed: " . $connection->connect_error);
                        }

                        $sql = "SELECT * FROM attendance";
                        $result = $connection->query($sql);
                        if ($result->num_rows == 0) {
                            echo '<script>
                                    window.location.href = "menu.php";
                                    alert("No Records found!!!");
                                  </script>';
                        } else {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>" . $row["username"] . "</td>
                                        <td>" . $row["phoneno"] . "</td>
                                        <td>" . $row["attend"] . "</td>
                                      </tr>";
                            }
                        }

                        $connection->close();
                    ?>        
                </tbody>
            </table>
        </div>
    </body>
</html>
