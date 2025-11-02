<?php
    include_once("db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CUSTOMER INFO</title>
    <style>
        table {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        td, th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        tr:nth-child(even){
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
    </style>
</head>

<body>
    <h1>LIST OF CUSTOMER REGISTERED</h1>
    <h2><a href="index.html">HOME</a></h2>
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
                        <th>AGE</th>
                        <th>GENDER</th>
                        <th>CONTACT NUMBER</th>
                        <th>ADDRESS</th>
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
                            <td><?php echo $row['age']; ?></td>
                            <td><?php echo $row['gender']; ?></td>
                            <td><?php echo $row['contact_no']; ?></td>
                            <td><?php echo $row['address']; ?></td>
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