<?php
    include("db_connect.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include("header.php"); ?>
<div class="page-content">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenants</title>
    <style>
         *{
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
    </style>
    

    <div class="container">
    <h1> Landlords</h1>
    <table>
        <tr>
             <th>Landlords_id</th>
            <th>Full Name</th>
            <th>Contact Info</th>
            <th>User_id</th>
        </tr>
        <?php 
            $sql = "SELECT * FROM landlord";
           $query = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>" . $row['landlords_id'] ."</td>";
                echo "<td>" . $row['full_name'] ."</td>";
                echo "<td>" . $row['contact_info'] ."</td>";
                echo "<td>" . $row['user_id'] ."</td>";
              }
            ?>
        </table>
    </div>

</body>
</html>

               