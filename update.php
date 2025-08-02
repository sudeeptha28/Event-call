<?php
$conn = new mysqli('localhost', 'root', '', 'newproject');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];
$sql="Select * from guestlist where id=$id  ";
$result = mysqli_query($conn, $sql);
$row=mysqli_fetch_assoc($result);
$name = $row['name'];
$phoneno = $row['phoneno'];
$address = $row['address'];
$email = $row['email'];

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $phoneno = $_POST['phoneno'];
    $address = $_POST['address'];
    $email = $_POST['email'];

    $sql = "UPDATE guestlist SET name='$name', phoneno='$phoneno', address='$address', email='$email' WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo '<script> window.location.href="editpage.php";
        confirm("Updated Successfully");
        </script>';
    } else {
        die(mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
    <link rel="stylesheet" href="update.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'  rel='stylesheet'>
</head>
<body>
    
<div class="wrapper">
    <form method="post" action="">
        <h2>Update Guest</h2>
        <div class="input-box">
            <b>Name:</b>
            <input type="text"  name="name"  value=<?php echo $name;?>  required>
        </div> 
        <div class="input-box">
            <b>Phone No:</b>
            <input type="tel"  name="phoneno" value=<?php echo $phoneno;?> required>
        </div>
        <div class="input-box">
            <b>Address</b>
            <input type="text"  name="address" value=<?php echo $address;?> required>
        </div>
        <div class="input-box">
            <b>Email</b>
            <input type="email"  name="email" value=<?php echo $email;?> required>
        </div>
        
        <button type="submit" class="btn" name="submit">Update</button>
        
    </form>
</div>
</body>
</html>
