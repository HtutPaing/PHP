<?php 
$conn =new mysqli('localhost', 'root', '', 'school');

if($conn->connect_error){
    die('Connection Error: '. $conn->connect_error);
}

?>