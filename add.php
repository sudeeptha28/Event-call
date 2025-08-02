
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Guest</title>
    <link rel="stylesheet" href="add.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'  rel='stylesheet'>
</head>
<body>
    
<div class="wrapper">
    <form method="post" action="addguest.php">
                <h2>ADD GUEST</h2>
        <div class="input-box"> <b>Name:</b>
            <input type="text" placeholder=" Enter Guest name" name="name" required>
            
        </div> 
            <div class="input-box"><b>Phone No:</b>
                <input type="tel" placeholder="Enter Guest Phone Number" name="phoneno" pattern="[0-9]{10}" required>
                
        </div>
        <div class="input-box"><b>Address</b>
                <input type="text" placeholder="Enter Guest Adress" name="address" required>
                
        </div>
        <div class="input-box"><b>Email</b>
                <input type="email" placeholder="Enter Guest Email" name="email" required>
                
        </div>

        
        <button type="submit" class="btn"name="login_user">Submit</button>
        
        </form>
        </div>
</body>
</html>



