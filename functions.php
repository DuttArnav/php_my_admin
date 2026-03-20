<?php

$calculateSimpleInterest = fn($principal, $rate, $time) => ($principal * $rate * $time) / 100;

$principal = 1000;
$rate = 5;
$time = 2;

$interest = $calculateSimpleInterest($principal, $rate, $time);
?>

<?php
$areaOfCircle = fn($radius) => pi() * $radius * $radius;

$circleRadius = 7;
$circleArea = $areaOfCircle($circleRadius);

$verdict = fn($area) => $area > 100 ? "Large circle" : "Small circle";

echo $verdict($circleArea);
?>

<form method="POST">
    <label>Principal: <input type="number" name="principal" required></label>
    <label>Rate: <input type="number" name="rate" step="0.01" required></label>
    <label>Time: <input type="number" name="time" required></label>
    <button type="submit">Calculate</button>
</form>

<?php
if ($_POST) {
    $p = $_POST['principal'];
    $r = $_POST['rate'];
    $t = $_POST['time'];
    $result = $calculateSimpleInterest($p, $r, $t);
    echo "Simple Interest: " . $result;
}
?>
    