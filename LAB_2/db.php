<?php
$hostname = "127.0.0.1:3306";
$database = "customer_db";
$username = "root";
$password = "password";


$conn = mysqli_connect(hostname: $hostname,
                        username: $username,
                        password: $password,
                        database: $database);


if (mysqli_connect_errno()){
    die("Connection Error". mysqli_connect_errno());
}
else {
    echo "<script> console.log('Connection Successful') </script>";
}
?>