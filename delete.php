<?php
$conn = new mysqli('localhost', 'root', '', 'newproject');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if(isset($_GET['id'])){
    $id=$_GET['id'];

    $sql="delete from guestlist where id=$id";
    $result=mysqli_query($conn,$sql);
    if($result){
        echo'<script> window.location.href="deletepage.php";
        confirm("Record deleted Successfully");
        </script>';
    }
    else{
        die(mysqli_error($conn));
    }

}