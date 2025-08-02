<?php
session_start();



$conn=new mysqli('localhost', 'root', '', 'newproject');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password3']; 

    
    if (!ctype_digit($password)) {
        $error = "Password must be a number.";
    } else {
        
        $username = mysqli_real_escape_string($conn, $username);
        $password = (int)$password;

        
        $sql = "SELECT * FROM loginadmin WHERE username = '$username' AND password = $password";
        $result = mysqli_query($conn, $sql);

        
        if (mysqli_num_rows($result) > 0) {
            
            $_SESSION['username'] = $username;
            header("Location: home.php"); 
            exit();
        } else {
            
            $error = "Invalid username or password";
        }
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login2.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'  rel='stylesheet'>
</head>
<body>
<div class="wrapper">
    <form method="post" action="loginadmin.php">
        <h2>LOGIN</h2>
        <div class="input-box">
            <input type="text" placeholder="Username" name="username" required>
            <i class='bx bxs-user'></i>
        </div>
        <div class="input-box">
            <input type="password" placeholder="Password" name="password3" required>
            <i class='bx bxs-lock-alt'></i>
        </div>
        <?php if (!empty($error)): ?>
            <div class="error" style="color:red;"><?php echo $error; ?></div>
        <?php endif; ?>
        <button type="submit" class="btn" name="login_user">login</button>
    </form>
</div>
</body>
</html>
