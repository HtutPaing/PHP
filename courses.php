<?php
include('database.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Courses</title>
</head>
    <style>
    .card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    }

    .card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    </style>
<body>
    <?php include('header.php') ?>
    

    <?php
    if(isset($_GET['search'])&&$_GET['search']!=''){
        $search = $_GET['search'];
        $query = "SELECT * FROM product WHERE CONCAT (title,description,price,image) LIKE '%$search%'";
    }else{
        $query = "SELECT * FROM product";
    }
    $products = mysqli_query($conn,$query);

    ?>
    <form action="" method="GET">
    <div class="container pb-5 pt-5 mb-5" style=" background: rgba(255, 255, 255, 0.2);  backdrop-filter: blur(10px); border-radius: 20px; margin-top:120px; " >
        <div class="offset-md-3 col-md-6" style="display: flex;">
            <input type="search" class="form-control" placeholder="searching" name="search" required value="<?php if(isset($_GET['search'])){echo $_GET['search'];}?>" >
            <button class="btn btn-outline-danger" style="margin-left: 5px;" type="submit"><i class="fa-brands fa-searchengin"></i></button>
            </form>
            <a href="addcourse.php" class="btn btn-outline-danger" style="width: 250px; margin-left: 5px; height:40px;">Add new</a>
        </div>

        
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-5" style="display: flex; margin-top: -20px;">
            
            
                <?php
                   if (mysqli_num_rows($products)>0):
                ?>

                <?php while($product=mysqli_fetch_assoc($products)): ?>
           
                <div class="col">
                    <div class="card h-100 shadow-lg border-0">

                      <img src="uploads/<?php echo $product['image'] ?>" class="card-img-top" style="height:300px; object-fit: cover;">
                        
                      <div class="card-body">
                            <h5 class="card-title" style="color: white;"><?php echo $product['title'] ?></h5>
                            <p class="card-text" style="color: white;"><?php echo $product['description'] ?></p>
                            <div class="cost" style="display: flex; justify-content: space-between; align-items:center;">
                            <span class="fw-bold text-danger">
                                $<?php echo $product['price'];?>
                            </span>

                                <a href="#" class="btn btn-danger"> <i class="fa fa-shopping-cart"></i> Add</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

             <?php else: ?>
                <div class="col-12 text-center">
                    <h4 class="text-white mt-5">No course found 😢</h4>
                </div>
            <?php endif; ?>
        </div>

    </div>


    <?php include('footer.php') ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>