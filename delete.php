<?php
    include ('database.php');
?>

<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
       
        $conn ->query("DELETE FROM product WHERE id=$id");
        header("Location: product.php");
    }
?>