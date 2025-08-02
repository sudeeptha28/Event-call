<?php
$name = $_POST['name'];
$phoneno = $_POST['phoneno'];
$attend=$_POST['yesno'];

$conn = new mysqli('localhost', 'root', '', 'newproject');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

    $user_check_query = "SELECT * FROM attendance WHERE username='$name' AND phoneno='$phoneno' LIMIT 1";
    $result = mysqli_query($conn, $user_check_query);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        if ($user['username'] === $name && $user['phoneno'] === $phoneno) {
            echo '<script> window.location.href="/newproject/wedding/index.html";
            alert("You have already Registered!!!");
            </script>';
        }
    }





else {
    $sql = "INSERT INTO attendance (username,phoneno,attend) VALUES ('$name','$phoneno','$attend')";

    if ($conn->query($sql) === TRUE) {
        echo  '<script> window.location.href="/newproject/wedding/index.html";
        confirm("Thank You for Registering");
        </script>';
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    
    
    $smt ->close();
    $conn->close();
    }
    ?>


