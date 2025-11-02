<?php
    include_once("db.php");
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "INSERT INTO customer_info (lastname, middlename, firstname, age, gender, contact_no, address)
VALUES (?, ?, ?, ?, ?, ?, ?)"; //Saving data to database

    $stmt = mysqli_stmt_init(mysql: $conn);
    if (! mysqli_stmt_prepare(statement: $stmt, query: $sql)) {
        die(mysqli_error(mysql: $conn));
    }

    $stmt->bind_param(
        "sssisss",
        $_POST["lastname"],
        $_POST["middlename"],
        $_POST["firstname"],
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
    <title>Document</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            display: flex;
            flex-wrap: nowrap;
            justify-content: center;
            height: 100vh;
        }

        form {
            display: flex;
            flex-wrap: nowrap;
            flex-direction: column;
            gap: 10px;
            width: 90%;
            max-width: 500px;
            /* background-color: red; */
        }

        .user-fields {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .user-fields input {
            font-size: 1rem;
            padding: 5px;
            border-top: 2px solid black;
            border-bottom: 2px solid gray;
            border-left: 2px solid gray;
        }

        .user-fields textarea {
            resize: none;
            height: 200px;
        }

        button,
        select {
            font-size: 1rem;
            padding: 5px;
        }
    </style>
</head>

<body>
    <FORM action="registration.php" method="post">
        <H1>CUSTOMER INFO</H1>
        <div class="user-fields">
            <label for="lastname">Last Name:</label>
            <input type="text" id="lastname" name="lastname" placeholder="Your last name" required>
        </div>
        <div class="user-fields">
            <label for="middlename">Middle Name:</label>
            <input type="text" id="middlename" name="middlename" placeholder="Your middle name" required>
        </div>
        <div class="user-fields">
            <label for="firstname">First Name:</label>
            <input type="text" id="firstname" name="firstname" placeholder="Your first name" required>
        </div>
        <div class="user-fields">
            <label for="age">Age:</label>
            <input type="number" id="age" name="age" placeholder="00" min="0" max="150" required>
        </div>
        <label for="gender">Gender:</label>
        <select id="Gender" name="gender">
            <option value=""></option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <div class=" user-fields">
            <label for="contactno">Contact No:</label>
            <input type="text" id="contactno" name="contact_no" placeholder="Your contact number" required>
        </div>
        </div>
        <div class="user-fields">
            <label for="address">Address:</label>
            <textarea name="address" id="address" placeholder="Your address..." cols="47"></textarea>
        </div>
        <button type="submit">Submit</button>
    </FORM>
</body>

</html>