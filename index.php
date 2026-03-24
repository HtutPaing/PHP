<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Home Page</title>
</head>

<style>
    .glass {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(12px);
    display: flex;
    margin-top: 10px;
    }


    h1, h2 {
    color: white;
    }

    p {
    color: #ddd;
    }

    .mission-list li {
    margin-bottom: 10px;
    color: white;
    }

    img {
    transition: 0.4s;
    }

    img:hover {
    transform: scale(1.05);
    }   

    .btn-info:hover {
    background-color: #0dcaf0;
    }

    .fade-in {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 1s ease forwards;
    }

    .fade-in:nth-child(1) { animation-delay: 0.2s; }
    .fade-in:nth-child(2) { animation-delay: 0.4s; }
    .fade-in:nth-child(3) { animation-delay: 0.6s; }

    @keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
    }

   
    @media (max-width: 768px) {
        .glass {
            text-align: center;
        }
    }

    
</style>

<body>
    <?php include('header.php') ?>
    <section class="background-section">
        <div class="container py-5 mt-5">
            <div class="row align-items-center glass p-4 rounded-4 mb-5 fade-in">


                <div class="col-md-6">
                    <h1 class="fw-bold">Welcome to Our University 🎓</h1>
                    <p class="text-muted mt-3">
                        Myanmar Future University is a modern institution focused on academic excellence,
                        innovation, and student success. We prepare students for global careers with practical skills.
                    </p>

                    <a href="courses.php" class="btn btn-danger mt-3 px-4">Explore Courses</a>
                </div>

                <div class="col-md-6 text-center">
                    <img src="image/uni2.jpg" class="img-fluid rounded-4 shadow">
                </div>
            </div>

            <div class="text-center mb-5 fade-in">
                <h2 class="fx-bold text-white">🎥 University Introduction</h2>

                <div class="ratio ratio-16x9 mt-3">
                    <iframe style="border-radius: 20px;" src="https://www.youtube.com/embed/LlCwHnp3kL4" allowfullscreen></iframe>
                </div>
            </div>

            <div class="row align-items-center glass p-4 rounded-4 fade-in">
                <div class="col-md-6 text-center">
                    <img src="image/uni4.jpg" class="img-fluid rounded-4 shadow">
                </div>

                <div class="col-md-6">
                    <h1 class="fw-bold">Our Mission</h1>
                    <ul class="mt-3 mission-list">
                        <li>Provide high-quality education</li>
                        <li>Encourage creativity and innovation</li>
                        <li>Prepare students for global careers</li>
                        <li>Support research and development</li>
                        <li>Create a positive learning environment</li>
                    </ul>

                    <button type="button" class="btn btn-info mt-3 px-4">Join Us Now</button>
                </div>
            </div>
        </div>

    </section>
    <?php include('footer.php') ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>