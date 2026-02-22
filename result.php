<?php
session_start();
include "db.php";

$score = 0;
$total = count($_SESSION["quiz_questions"]);

foreach($_SESSION["quiz_questions"] as $qid) {

$result = $conn->query("SELECT correct_option FROM questions WHERE id=$qid");
$row = $result->fetch_assoc();

if (isset($_POST["q$qid"])) {
if ($_POST["q$qid"] == $row["correct_option"]) {
$score++;
}
}
}

echo "<link rel='stylesheet' href='style.css'>";
echo "<div class='container'>";
echo "<h2>Your Score: $score / $total</h2>";

if ($score == 7) {
echo "Excellent! 🌟";
} elseif ($score >= 4) {
echo "Good Job! 👍";
} else {
echo "Keep Practicing! 💪";
}

echo "<br><br>";
echo "<a href='quiz.php'><button>Play Again</button></a> ";
echo "<a href='logout.php'><button>Logout</button></a>";
echo "</div>";

unset($_SESSION["quiz_questions"]);
?>