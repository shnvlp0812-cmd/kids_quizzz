<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row["password"])) {
            $_SESSION["user"] = $row["name"];
            header("Location: quiz.php");
        } else {
            echo "Wrong Password!";
        }
    } else {
        echo "User not found!";
    }
}
?>

<link rel="stylesheet" href="style.css">
<div class="container">
<h2>Login</h2>
<form method="POST">
<input type="email" name="email" placeholder="Enter Email"><br>
<input type="password" name="password" placeholder="Enter Password"><br>
<button type="submit">Login</button>
</form>
</div>