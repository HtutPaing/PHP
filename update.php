<?php
include('database.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>
    <?php include('header.php') ?>



    <?php

    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        $products = $conn->query("SELECT * FROM product WHERE id=$id");
        $product = $products->fetch_assoc();
    }



    ?>




    <?php
    $media = 'uploads/';
    if (!is_dir($media)) mkdir($media);

    if (isset($_POST['submit'])) {
        $id = $_POST["id"];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $image = time() . "_" . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $media . $image);
        }

        $conn->query("UPDATE product SET title='$title', description='$description', price='$price', image='$image' WHERE id=$id ");
        header("location: courses.php");
    }
    ?>

    <div class="container" style="width: 400px; height: 500px; background: rgba(255, 255, 255, 0.2);  backdrop-filter: blur(10px); justify-content: center; border-radius: 20px; display:flex; margin-top: 120px;">
        <div class="mt-3">
            <a href="courses.php"><i class="fa-solid fa-arrow-left" style="color: black;"></i></a>
        </div>
        <form action="" method="post" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?php echo $product['id'] ?>">

            <div class="form-element my-4 mt-5">
                <input type="text" class="input-group-text" style="width: 100%; display:flex; background: rgba(255, 255, 255, 0.2); color: black; " name="title" value="<?php echo $product['title'] ?>">
            </div>

            <div class="form-element my-4">
                <input type="text" class="input-group-text" style="width: 100%; display:flex; background: rgba(255, 255, 255, 0.2); color: black; " name="description" value="<?php echo $product['description'] ?>">
            </div>

            <div class="form-element my-4">
                <input type="text" class="input-group-text" style="width: 100%; display:flex; background: rgba(255, 255, 255, 0.2); color: black; " name="price" value="<?php echo $product['price'] ?>">
            </div>
            <div class="form-element my-4">
                <?php if (!empty($product['image'])): ?>
                    <div class="text-center mb-3">
                        <img src="uploads/<?php echo $product['image']; ?>"
                            style="width:30%; max-height:100px; object-fit:cover; border-radius:12px;">
                    </div>
                <?php endif; ?>
                <input type="file" class="input-group-text" name="image">

            </div>

            <div class="form-element">
                <input type="submit" class="btn btn-outline-danger" style="width: 100%; display:flex; background: rgba(255, 255, 255, 0.2); color: black; " name="submit" value="Update">
            </div>
        </form>
    </div>

</body>

</html>