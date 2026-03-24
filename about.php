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
    body {
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        min-height: 100vh;
    }

    .about-section {
        padding-top: 120px;
        padding-bottom: 50px;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        padding: 25px;
        color: white;
        transition: 0.4s;
    }

    .glass-card:hover {
        transform: translateY(-5px);
    }

    .about-img {
        width: 100%;
        border-radius: 20px;
        transition: 0.4s;
    }

    .about-img:hover {
        transform: scale(1.03);
    }

    .title {
        color: #00c6ff;
        font-weight: bold;
    }

    p {
        color: #ddd;
        line-height: 1.8;
    }

    .btn-custom {
        background: #00c6ff;
        color: white;
        border-radius: 25px;
        padding: 10px 25px;
        border: none;
        transition: 0.3s;
    }

    .btn-custom:hover {
        background: #0095c8;
    }

    .about-bottom {
        margin-top: 40px;
        text-align: center;
        color: white;
    }

    @media (max-width: 768px) {
        .about-section {
            text-align: center;
        }
    }

</style>

<body>
    <?php include('header.php') ?>
    <section class="about-section container">

        <div class="row align-items-center glass-card mb-5">
            <div class="col-md-6">
                <img src="image/uni3.jpg" class="about-img">
            </div>


            <div class="col-md-6 mt-3 mt-md-0">
                <h2 class="title">1. University History 📜</h2>
                <p>
                    Myanmar Future University was founded with the vision of providing
                    high-quality education and developing skilled graduates for the future.
                    Starting from a small institution, it has grown into a modern university
                    with advanced facilities, experienced teachers, and a wide range of programs.
                </p>
                <button class="btn custom">Explore Now</button>

                <ul class="nav nav-pills justify-content-center mb-3">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#mission">Mission</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#vision">Vision</button>
                    </li>
                </ul>

                <div class="tab-content text-white text-center">
                    <div class="tab-pane fade show active" id="mission">
                        To provide quality education and practical skills.
                    </div>

                    <div class="tab-pane fade" id="vision">
                        To become a leading university in Myanmar and Asia.
                    </div>
                </div>

            </div>
        </div>

        <div class="glass-card">
            <h3 class="text-center title">About Us</h3>

            <p class="mt-3 text-center">
                Our university is dedicated to providing quality education and helping students achieve their goals.
                We offer a variety of academic programs supported by experienced teachers and modern facilities.
                Our mission is to develop knowledgeable, creative, and responsible graduates who can contribute
                positively to society and succeed in their future careers.
            </p>
        </div>


        <div class="glass-card mt-3">
            <div class="row text-center text-white mt-5">

                <div class="col">
                    <h2>1000+</h2>
                    <p>Students</p>
                </div>

                <div class="col">
                    <h2>50+</h2>
                    <p>Courses</p>
                </div>

                <div class="col">
                    <h2>100+</h2>
                    <p>Teachers</p>
                </div>
                <div class="row text-center mt-5">

                    <div class="col-md-4">
                        <img src="image/teacher.jpg" class="rounded-circle" width="25%">
                        <h5 class="text-white mt-1">Dr. Gu Jone Phyo</h5>
                        <p>Computer Science</p>
                    </div>

                </div>
            </div>


            <div class="mt-5">
                <iframe
                    src="https://www.google.com/maps/embed?pb=..."
                    width="100%" height="300" style="border:0;" allowfullscreen>
                </iframe>
            </div>
        </div>

        <div id="testimonials" class="carousel slide" data-bs-ride="carousel">

            <div class="carousel-inner text-center text-white">

                <div class="carousel-item active">
                    <p>"Best university ever!"</p>
                    <h6>- Aung Aung</h6>
                </div>

                <div class="carousel-item">
                    <p>"Great teachers and environment."</p>
                    <h6>- Su Su</h6>
                </div>

            </div>
        </div>

        <div class="text-center mt-4">
            <a href="contact.php" class="btn btn-info px-4">Contact Us</a>
        </div>




    </section>
    <?php include('footer.php') ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>