<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<style>
     body {
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .container1 {
        width: 100%;
        max-width: 420px;
        padding: 40px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        color: #fff;
        text-align: center;
    }

     .container1 h1 {
        margin-bottom: 25px;
        font-weight: bold;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .input-group-text {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        border: none;
        outline: none;
        font-size: 15px;
        transition: 0.3s;
    }

    .input-group-text:focus {
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.6);
    }

     .login-button {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 12px;
        background: #00c6ff;
        color: white;
        font-weight: bold;
        transition: 0.3s;
        cursor: pointer;
    }

    .login-button:hover {
        background: #0072ff;
        transform: scale(1.03);
    }

    a {
        color: #fff;
        font-weight: bold;
        text-decoration: underline;
    }

    a:hover {
        color: #00c6ff;
    }

    .alert {
        font-size: 14px;
        margin-bottom: 10px;
    }
</style>
<body>
    <div class="container1 text-center">
        <h1>Registration</h1>
        <?php
            if(isset($_POST["submit"])){
            $fullName = $_POST["fullname"];
            $email = $_POST["email"];
            $password = $_POST["password"];
            $passwordRepeat = $_POST["repeat_password"];

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $errors = array();

            if(empty($fullName) OR empty($email) OR empty($password) OR empty($passwordRepeat)){
                array_push($errors, "All fields are required");
            }

            if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                array_push($errors, "Email is not valid");
            }

            if(strlen($password)<8){
                array_push($errors, "Password must be at least 8 characters long");
            }

            if($password!==$passwordRepeat){
                array_push($errors, "Password does not match");
            }

            require_once "database.php";
            $sql = "SELECT * FROM user WHERE email ='$email'";
            $result = mysqli_query($conn, $sql);
            $rowCount = mysqli_num_rows($result);
            if($rowCount>0){
                array_push($errors, "Email already exists!");
            }

            if(count($errors)>0){
                foreach($errors as $error){
                    echo "<div class='alert alert-danger'>$error</div>";
                }
            }

            else {
                $sql = "INSERT INTO user (full_name,email,password) VALUES (?,?,?)";
                $stmt = mysqli_stmt_init($conn);
                $prepareStmt = mysqli_stmt_prepare($stmt,$sql);
                if ($prepareStmt){
                    mysqli_stmt_bind_param($stmt,"sss",$fullName,$email,$passwordHash);
                    mysqli_stmt_execute($stmt);
                    echo "<div class='alert alert-success'>You are registered successfully. </div>";
                } else {
                    die("Something  went wrong");
                }
            }

            header("Location: login.php");
            }
        ?>
         <form action="registration.php" method="post">
        <div class="form-group">
            <input type="text" class="input-group-text" name="fullname" placeholder="Full name" required>
        </div>

         <div class="form-group">
            <input type="email" class="input-group-text" name="email" placeholder="Email">
        </div>
        
         <div class="form-group">
            <input type="password"  class="input-group-text" name="password" placeholder="Password">
        </div>

        <div class="form-group">
            <input type="text"  class="input-group-text" name="repeat_password" placeholder="Repeat Password">
        </div>

         <div class="form-group">
            <input type="submit" class="login-button" value="Register" name="submit">
        </div>
    </form>
     <div><p>Already Registered <a href="login.php">Login Here</a></p></div>

    </div>
</body>
</html>