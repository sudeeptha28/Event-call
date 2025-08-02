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
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background-color: #f4f4f9;
            }
            h1 {
                color: #333;
                font-size: 2.5em;
                margin-bottom: 20px;
                text-align: left;
            }
            .table-container {
                display: flex;
                justify-content: flex-start;
            }
            .table {
                width: 100%;
                max-width: 1000px;
                border-collapse: separate;
                border-spacing: 0;
                margin-left: 0;
                background-color: white;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
            .table th:first-child, .table td:first-child {
                border-top-left-radius: 10px;
                border-bottom-left-radius: 10px;
            }
            .table th:last-child, .table td:last-child {
                border-top-right-radius: 10px;
                border-bottom-right-radius: 10px;
            }
        </style>

        <title>Guest List</title>
    </head>
    <body>
        <h1>Guest List</h1>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Contact Number</th>
                        <th scope="col">Address</th>
                        <th scope="col">Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $connection = new mysqli('localhost', 'root', '', 'newproject');

                        if ($connection->connect_error) {
                            die("Connection failed: " . $connection->connect_error);
                        }

                        $sql = "SELECT * FROM guestlist";
                        $result = $connection->query($sql);
                        if ($result->num_rows == 0) {
                            echo '<script>
                                    window.location.href = "menu.php";
                                    alert("No Records found!!!");
                                  </script>';
                        } else {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>" . $row["name"] . "</td>
                                        <td>" . $row["phoneno"] . "</td>
                                        <td>" . $row["address"] . "</td>
                                        <td>" . $row["email"] . "</td>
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
