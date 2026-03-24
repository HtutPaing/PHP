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
    <title>Products</title>
</head>

<style>
    .glass {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(12px);
    }

    .table tbody tr {
    transition: 0.3s;
    }

    .table tbody tr:hover {
    background-color: rgba(255, 255, 255, 0.3);
    transform: scale(1.01);
    }

    .btn-warning:hover {
    background-color: #ffca2c;
    }

    .btn-danger:hover {
    background-color: #c82333;
    }

    img:hover {
    transform: scale(1.1);
    transition: 0.3s;
    }

</style>

<body>
    <?php include('header.php') ?>
    

    <?php
    $counter = 1;
    $products = $conn->query("SELECT * FROM product");

    ?>

     
    <div class="container pt-5 mt-5">
            <div class="card shadow-lg border-0 rounded-4 p-3 glass mt-3">
                 <h4 class="mb-3 text-center">📚 Course List</h4>

                 <div class="table-responsive">
                <table class="table table-hover algin-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">title</th>
                            <th scope="col">description</th>
                            <th scope="col">price</th>
                            <th scope="col">image</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        while ($product = $products->fetch_assoc()):
                        ?>

                            <tr>
                                <th scope="row"><?php echo $counter ?></th>
                                <td class="fw-bold"><?php echo $product['title'] ?></td>
                                <td class="text-muted"><?php echo $product['description'] ?></td>
                                <td class="text-danger fw-bold">$<?php echo $product['price'] ?></td>
                                <td><img src="uploads/<?= $product['image']; ?>" style="width: 70px; height: 70px; object-fit: cover;"></td>

                                <td>
                                    <a href="update.php?id=<?php echo $product['id'] ?>" class="btn btn-warning btn-sm me-2"><i class="fa fa-edit"></i></a>
                                    <a href="delete.php?id=<?php echo $product['id'] ?>" class="btn btn-danger btn-sm"> <i class="fa fa-trash"></i></a>
                                </td>
                            </tr>

                            <?php $counter++ ?>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>



        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>