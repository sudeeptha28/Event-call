
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>attendencet</title>
    <link rel="stylesheet" href="attendence.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'  rel='stylesheet'>
</head>
<body>
    
<div class="wrapper">
    <form method="post" action="attendenceguest.php">
                <h2>Attendence</h2>
        <div class="input-box"> <b>Name:</b>
            <input type="text" placeholder=" Enter Guest name" name="name" required>
            
        </div> 
            <div class="input-box"><b>Phone No:</b>
                <input type="tel" placeholder="Enter Guest Phone Number" pattern="[0-9]{10}" name="phoneno" required>
                
        </div>
        <div class="input-box"><b>Will you be Attending</b><br>
        <select name="yesno" id="yesno"  style="height: 50px; box-shadow: 0 3px 6px rgba(0,0,0,0.13); border:2px solid black;width:335px; ">
            <option value="*"></option>
            <option value="yes">Accept with pleasure</option>
            <option value="no">Decline with regret</option>
        </select>
</div>

        
        <button type="submit" class="btn"name="login_user">Submit</button>
        
        </form>
        </div>
</body>
</html>



