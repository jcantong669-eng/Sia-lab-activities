<?php
include_once("database.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "INSERT INTO customer_info (lastname, middlename, firstname, birthday, age, gender, contact_no, address)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)"; //Saving data to database

    $stmt = mysqli_stmt_init(mysql: $conn);
    if (! mysqli_stmt_prepare(statement: $stmt, query: $sql)) {
        die(mysqli_error(mysql: $conn));
    }

    $stmt->bind_param(
        "ssssisss",
        $_POST["lastname"],
        $_POST["middlename"],
        $_POST["firstname"],
        $_POST["birthday"],
        $_POST["age"],
        $_POST["gender"],
        $_POST["contact_no"],
        $_POST["address"]
    );
    mysqli_stmt_execute(statement: $stmt);
    echo "<script>alert('Save Successful');</script>";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            display: flex;
            flex-wrap: nowrap;
            justify-content: center;
            height: 100vh;
            padding: 10px 0;
            background-color: #d9d9d9;
        }

        form {
            display: flex;
            flex-wrap: nowrap;
            flex-direction: column;
            gap: 10px;
            height: 740px;
            width: 90%;
            max-width: 500px;
            padding: 20px;
            background-color: #fff;
            border: 2px solid black;
        }

        .form-header {
            display: flex;
            align-items: center;
            justify-content: space-evenly;
        }

        .form-header a {
            text-decoration: none;
            padding: 5px 15px;
            color: #fff;
            background-color: #04aa6d;
            border: 1px solid black;
            border-radius: 10px;
        }

        input {
            font-size: 1rem;
            padding: 5px;
            border: 2px solid black;
            border-radius: 10px;
        }

        textarea {
            resize: none;
            height: 200px;
            padding: 5px;
            border: 2px solid black;
            border-radius: 10px;
        }

        button,
        select {
            font-size: 1rem;
            padding: 5px;
            border: 2px solid black;
            border-radius: 10px;
        }

        button {
            color: #fff;
            background-color: #04aa6d;
        }

        button:hover, a:hover{
            background-color: dodgerblue;
        }
    </style>
</head>

<body>
    <FORM action="registration.php" method="post">
        <div class="form-header">
            <h1>CUSTOMER INFO</h1>
            <a href="index.html">
                <div class="home" title="home">Home</div>
            </a>
        </div>
        <label for="lastname">Last Name:</label>
        <input type="text" id="lastname" name="lastname" placeholder="Your last name" required>
        <label for="middlename">Middle Name:</label>
        <input type="text" id="middlename" name="middlename" placeholder="Your middle name" required>
        <label for="firstname">First Name:</label>
        <input type="text" id="firstname" name="firstname" placeholder="Your first name" required>
        <label for="age">Age:</label>
        <input type="number" id="age" name="age" placeholder="00" min="0" max="150" required>
        <label for="birthday">Birthday:</label>
        <input type="date" id="birthday" name="birthday" placeholder="dd/mm/yyyy" required>
        <label for="gender">Gender:</label>
        <select id="Gender" name="gender">
            <option value=""></option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <label for="contactno">Contact No:</label>
        <input type="text" id="contactno" name="contact_no" placeholder="Your contact number" required>
        <label for="address">Address:</label>
        <textarea name="address" id="address" placeholder="Your address..." cols="47"></textarea>
        <button type="submit">Submit</button>
    </FORM>
</body>

</html>