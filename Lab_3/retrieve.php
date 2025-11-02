<?php
include_once("database.php");

if (isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];
    $query = mysqli_query($conn, "delete from customer_info where customer_id ='$id'");
    if ($query) {
        echo "<script>alert('Customer Info Deleted Successful!')</script>";
    } else {
        echo "<script>alert('Customer Info Deletion Failed!')</script>";
    }
}

if (isset($_GET['updateid'])) {
    $id = $_GET['updateid'];
    $lastname = $_POST["lastname"];
    $middlename = $_POST["middlename"];
    $firstname = $_POST["firstname"];
    $bday = $_POST["birthday"];
    $contact = $_POST["contact_no"];
    $age = $_POST["age"];
    $address = $_POST["address"];
    $gender = $_POST["gender"];

    //$password_hash = password_hash($_POST["pass"], PASSWORD_DEFAULT);
    if (isset($_GET['updateid'])) {
        $sql = mysqli_query($conn, "UPDATE customer_info SET lastname = '$lastname', middlename = '$middlename', 
                                         firstname = '$firstname', age = '$age', gender = '$gender',  contact_no = '$contact', 
                                         address = '$address', birthday = '$bday' where customer_id = '$id'");
        echo "<script>alert('Customer Info updated Successful!')</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CUSTOMER INFO</title>
    <style>
        body {
            display: flex;
            flex-direction: column;
            gap: 20px;
            align-items: center;
        }

        h1 {
            text-align: center;
        }

        nav {
            display: flex;
            width: 50%;
            justify-content: space-evenly;
        }

        nav a {
            text-align: center;
            font-size: 1.2rem;
            color: #f2f2f2;
            background-color: #04aa6d;
            border: 2px solid black;
            border-radius: 20px;
            padding: 5px;
            width: 180px;
        }

        a {
            text-decoration: none;
        }

        .info_container {
            display: flex;
            justify-content: center;
            padding: 0 20px;
        }

        table {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            border: 1px solid #ddd;
            padding: 5px;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            background-color: #04aa6d;
            color: white;
        }

        td a {
            padding: 8px;
            border-radius: 50px;
        }

        td:nth-child(10) a:first-child:hover {
            background-color: red;
        }

        td:nth-child(11) a:last-child:hover {
            background-color: dodgerblue;
        }

        a:hover {
            background-color: dodgerblue;
        }
    </style>
</head>

<body>
    <h1>LIST OF CUSTOMER REGISTERED</h1>
    <nav>
        <a href="index.html">Home</a>
        <a href="Registration.php">Register Customer</a>
    </nav>
    <div class="info_container">
        <div class="row">
            <h2>Customer Information</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>CUSTOMER ID</th>
                        <th>LAST NAME</th>
                        <th>MIDDLE NAME</th>
                        <th>FIRST NAME</th>
                        <th>BIRTHDAY</th>
                        <th>AGE</th>
                        <th>GENDER</th>
                        <th>CONTACT NUMBER</th>
                        <th>ADDRESS</th>
                        <th colspan="2" id="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM customer_info";
                    $run =  mysqli_query(mysql: $conn, query: $sql);
                    while ($row = mysqli_fetch_array(result: $run)) {
                    ?>
                        <tr>
                            <td><?php echo $row['customer_id']; ?></td>
                            <td><?php echo $row['lastname']; ?></td>
                            <td><?php echo $row['middlename']; ?></td>
                            <td><?php echo $row['firstname']; ?></td>
                            <td><?php echo $row['birthday']; ?></td>
                            <td><?php echo $row['age']; ?></td>
                            <td><?php echo $row['gender']; ?></td>
                            <td><?php echo $row['contact_no']; ?></td>
                            <td><?php echo $row['address']; ?></td>
                            <td header="actions"><a href="retrieve.php?deleteid=<?php echo $row['customer_id']; ?>">🗑️</a></td>
                            <td header="actions"><a href="update.php?updateid=<?php echo $row['customer_id']; ?>">🖋️</a></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>