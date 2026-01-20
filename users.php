<?php
    include("db_connect.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Room Rental System</title>
    <style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Inter, Arial, sans-serif;
    background: url("https://png.pngtree.com/background/20230527/original/pngtree-contemporary-living-room-picture-image_2763138.jpg")
        no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
}

/* space below header */
.page-content {
    padding-top: 90px;
}

/* main card */
.container {
    width: 40%;
    margin: 30px auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0px 3px 6px rgba(0,0,0,0.1);
}

h1 {
    text-align: center;
    color: #000000d2;
    margin-bottom: 25px;
    font-size: 30px;
    letter-spacing: 1px bold; 
}

table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 14px;
    text-align: center;
}

th {
    background: #153bad;
    color: white;
    font-size: 16px;
    text-transform: uppercase;
}

tr:nth-child(even) {
    background: #f9f9f9;
}

tr:nth-child(odd) {
    background: #ffffff;
}

tr:hover {
    background: GREY;
    transition: 0.3s;
}

td {
    color: #444;
    font-size: 15px;
}
/* Responsive for mobile */
@media (max-width: 600px) 
   


</style>

</head>
<body>

<?php include("header.php"); ?>

<div class="page-content">
    <div class="container">
        <h1>List of Users</h1>

        <table>
            <tr>
                <th>Username</th>
                <th>Password</th>
                <th>Role</th>
            </tr>

            <?php 
            $sql = "SELECT * FROM users";
            $query = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                echo "<td>*********</td>";
                echo "<td>" . htmlspecialchars($row['role']) . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</div>

</body>
