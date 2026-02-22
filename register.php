<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    if (!empty($name) && !empty($email) && !empty($_POST["password"])) {

        $sql = "INSERT INTO users (name, email, password)
                VALUES ('$name', '$email', '$password')";

        if ($conn->query($sql) === TRUE) {
            header("Location: login.php");
        } else {
            echo "Error!";
        }
    } else {
        echo "Fill all fields!";
    }
}
?>

<link rel="stylesheet" href="style.css">
<div class="container">
<h2>Register</h2>
<form method="POST">
<input type="text" name="name" placeholder="Enter Name"><br>
<input type="email" name="email" placeholder="Enter Email"><br>
<input type="password" name="password" placeholder="Enter Password"><br>
<button type="submit">Register</button>
</form>
</div>