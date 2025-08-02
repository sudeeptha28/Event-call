<?php
$name = $_POST['name'];
$phoneno = $_POST['phoneno'];
$address = $_POST['address'];
$email = $_POST['email'];

$conn = new mysqli('localhost', 'root', '', 'newproject');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

    $user_check_query = "SELECT * FROM guestlist WHERE name='$name' AND phoneno='$phoneno' LIMIT 1";
    $result = mysqli_query($conn, $user_check_query);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        if ($user['name'] === $name && $user['phoneno'] === $phoneno) {
            echo '<script> window.location.href="add.php";
            alert("You have already Registered!!!");
            </script>';
        }
    }





else {
    $sql = "INSERT INTO guestlist (name,phoneno,address,email) VALUES ('$name','$phoneno','$address','$email')";

    if ($conn->query($sql) === TRUE) {
        echo  '<script> window.location.href="add.php";
        confirm("Registration successful Your information will be stored and dispalyed to the Requestor");
        </script>';
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    
    
    $smt ->close();
    $conn->close();
    }
    ?>


