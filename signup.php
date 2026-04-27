<?php
session_start();
include 'db_connect.php';


if (isset($_GET['error']) && $_GET['error'] == "exists") {
    echo "<p style='color:red;'>Username or email already taken.</p>";
}

if (isset($_POST['signup'])) {

    $first_name = $_POST['first_name'];
    $surname = $_POST['surname'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  
    try {
        $sql = "INSERT INTO users (first_name, surname, phone, email, username, password)
                VALUES ('$first_name', '$surname', '$phone', '$email', '$username', '$hashed_password')";
        if ($conn->query($sql) === TRUE) {
            echo "Account Created";
            
        } else {
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        header("Location: login.php");
        exit();
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            header("Location: signup.php?error=exists");
            exit();
        
    } else {
        // other errors (for debugging)
        echo "Error: " . $e->getMessage();
    }

    }
}
    

include 'includes/scripts/header.php';
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/Task2/Day 6/includes/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Winky+Rough:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=account_circle,shopping_cart" />
    
</head>
<body>
    <div class = "login-page">
        <div class="login-container">
            <h1>Sign Up</h1>
            <form action="signup.php" method="POST">
                <input type="text" name="first_name" placeholder="First Name" required>
                <input type="text" name="surname" placeholder="Surname" required>
                <input type="text" name="phone" placeholder="Phone Nummber" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name = "signup">Create Account</button>
            </form>
        </div>
    </div>
    
</body>


<?php
include 'includes/scripts/footer.php';
?>