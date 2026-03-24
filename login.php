<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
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
        <h1>Login Form</h1>
        <?php
            if(isset($_POST["login"])){
                $email = $_POST["email"];
                $password = $_POST["password"];
                require_once "database.php";
                $sql = "SELECT * FROM user WHERE email='$email'";
                $result = mysqli_query($conn,$sql);
                $user = mysqli_fetch_array($result,MYSQLI_ASSOC);

                if($user){
                    if(password_verify($password,$user["password"])){
                        session_start();
                        $_SESSION["user"] = " ";
                        header("location: index.php");
                        die();
                    }else{
                        echo "<div class='alert alert-danger'>Password does not match</div>";
                    }

                }else{
                    echo "<div class='alert alert-danger'>Email does not match</div>";
                }
            }
        ?>
        <form action="" method="post">
            <div class="form-group">
                <input type="email" placeholder="Enter Eamil: " name="email" class="input-group-text">
            </div>

            <div class="form-group">
                <input type="password" placeholder="Enter Password: " name="password" class="input-group-text">
            </div>

            <div class="form-btn">
                <input type="submit" value="Login" name="login" class="login-button">
            </div>
        </form>

        <div>
            <p>Not registered yet<a href="registration.php">Register Here</a></p>
        </div>
    </div>
</body>

</html>