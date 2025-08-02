<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

        <title>display</title>
    </head>
    <body style="margin:50px;">
    <h1>Guest List </h1>
    <br>       
        <table class="table">
  <thead>
    <tr>
      <th scope="col">Name</th>
      <th scope="col">Contact number</th>
      <th scope="col">Adress</th>
      <th scope="col">Email</th>
      

    </tr>
  </thead>
  <tbody>

   <?php
  

   $connection=new mysqli('localhost', 'root', '', 'newproject');



   if ($connection->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql="Select * from guestlist  ";
$result=$connection->query($sql);
if(mysqli_num_rows($result) == 0){
  echo '<script> window.location.href="menu.php";
  alert("No Records found!!!");
  </script>';
}
while($row=$result->fetch_assoc()){
echo"<tr>
<td>" . $row["name"] . "</td>
<td>" . $row["phoneno"] . "</td>
<td>" . $row["address"] . "</td>
<td>" . $row["email"] . "</td>
<td>
    
    <a href='delete.php? id=" . $row["id"] . "'>Delete</a>
  </td>
</tr>";

}
  
 ?>        
  </tbody>
</table>
</body>
</html>
