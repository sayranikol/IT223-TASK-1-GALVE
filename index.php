<?php
include "database.php";

$sql = "SELECT * FROM usertbl ORDER BY Id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    th, td {
    border: 1px solid black;
    border-radius: 10px;
    padding: 10px;
    text-align: center  
    }
</style>
<body>
    <table class="">
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Contact</th>
            <th>Gender</th>
        </tr>   
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?=($row["ID"]) ?></td>
                <td><?=($row["Name"]) ?></td>
                <td><?=($row["Email"]) ?></td>
                <td><?=($row["Password"]) ?></td>
                <td><?=($row["Contact"]) ?></td>
                <td><?=($row["Gender"]) ?></td>
            </tr>
            <?php endwhile; ?>
    </table>
</body>
</html>
<?php
$conn->close();
?>
