<?php
session_start();
include "db.php";

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM questions ORDER BY RAND() LIMIT 7";
$result = $conn->query($query);

$_SESSION["quiz_questions"] = [];
?>

<link rel="stylesheet" href="style.css">
<div class="container">
<h2>Quiz Time 🧠</h2>

<form action="result.php" method="POST">

<?php
while($row = $result->fetch_assoc()) {

$_SESSION["quiz_questions"][] = $row["id"];
?>

<p><b><?php echo $row["question"]; ?></b></p>

<?php
for ($i=1; $i<=4; $i++) {

$img = $row["option{$i}_img"];
?>

<label class="option-box">
    <input type="radio" 
           name="q<?php echo $row['id']; ?>" 
           value="<?php echo $i; ?>" 
           required>

    <?php if (!empty($img)) { ?>
        <br>
        <img src="images/<?php echo $img; ?>">
        <br>
    <?php } ?>

    <?php echo $row["option$i"]; ?>
</label>

<?php } ?>

<br><br>

<?php } ?>

<button type="submit">Submit Quiz</button>
</form>
</div>