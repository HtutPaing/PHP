<?php
include('database.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Contact Us - Myanmar University</title>
    <style>
        .contact-container {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            margin-top: 120px;
            margin-bottom: 50px;
        }
        
        .contact-form {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
        
        .btn-send {
            background: #dc3545;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            border: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-send:hover {
            background: #bb2d3b;
            transform: translateY(-2px);
            color: white;
        }
        
        @media (max-width: 768px) {
            .contact-container {
                margin-top: 100px;
                padding: 20px;
            }
            
            .contact-form {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <?php include('header.php') ?>
    
    <div class="container">
        <div class="contact-container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-form">
                        <h3 class="text-center mb-4">Send Us a Message</h3>
                        <form action="" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Your Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="col-md-12">
                                    <label for="subject" class="form-label">Subject *</label>
                                    <input type="text" class="form-control" id="subject" name="subject" required>
                                </div>
                                <div class="col-md-12">
                                    <label for="message" class="form-label">Your Message *</label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn-send w-100">
                                        <i class="fas fa-paper-plane me-2"></i> Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        <?php
                        
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $name = mysqli_real_escape_string($conn, $_POST['name']);
                            $email = mysqli_real_escape_string($conn, $_POST['email']);
                            $subject = mysqli_real_escape_string($conn, $_POST['subject']);
                            $message = mysqli_real_escape_string($conn, $_POST['message']);
                            
                            $insert_query = "INSERT INTO contacts (name, email, subject, message, created_at) VALUES ('$name', '$email', '$subject', '$message', NOW())";
                            
                            if (mysqli_query($conn, $insert_query)) {
                                echo '<div class="alert alert-success mt-3">✓ Message sent successfully! We will get back to you soon.</div>';
                            } else {
                                echo '<div class="alert alert-danger mt-3">✗ Error sending message. Please try again.</div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include('footer.php') ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>