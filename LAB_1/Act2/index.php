<?php
include("db.php");

$name = $_POST["name"];
$password = $_POST["password"];
$gender = $_POST["gender"];
$residentStatus = $_POST["residential-Status"];
echo htmlspecialchars($name) . "<br>";
echo htmlspecialchars($password). "<br>";
echo htmlspecialchars($gender). "<br>";
echo htmlspecialchars($residentStatus). "<br>";

$sql = "INSERT into users(name, password, gender, residentialStatus)
values($name, $password, $gender, $residentStatus)";


// mysqli_query($conn, $sql);
 
$stmt = $conn->prepare("INSERT into users(name, password, gender, residentStatus)
values(?, ?, ?, ?)");

$stmt -> bind_param("ssss", $name, $password, $gender, $residentStatus);

$stmt -> execute();

echo $_SERVER["REQUEST_URI"];
// $flyers = mysqli_query($conn, $sql2);
?>