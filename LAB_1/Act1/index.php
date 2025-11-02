<!-- Exercise 1 -->

<?php
// Write a program to print 5 php variables using single echo statement
$fruit = "apple";
$quantity = 20;
$price = 50.00;
$isAvailable = true;
$fruitFrstLtr = 'A';

echo "$fruit<br>$quantity<br>$price<br>$isAvailable<br>$fruitFrstLtr" ;

// Write a code using arithmitic operations calculating a total:
$shoe_quantity = 200;
$shoe_price = 50;
$total = $shoe_quantity * $shoe_price;

echo "<br>Total: ".$total;

echo '<br>';
// Write a php code using a condition statement using math operators.
$operator = "+";
if ($operator == "+") {
    echo 1 + 1;
} else if ($operator == "-") {
    echo 1 - 1;
} else if ($operator == "*") {
    echo 1 * 1;
} else if ($operator == "/") {
    echo 1 / 1;
}else if ($operator == "%") {
    echo 1 % 1;
} else {
    echo "Invalid operator";
}

?>