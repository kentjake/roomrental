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
            <th> Applicationid </th>
            <th> tenant_id </th>
            <th> status </th>
            <th> landlords_id </th>
            <th> lease_start </th>
            <th> lease_end </th>
            <th> room_id </th>
            <th> duration </th>
        </tr>
        <?php 
            $sql = "SELECT * FROM rental_application";
           $query = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>" . $row['application_id'] ."</td>";
                echo "<td>" . $row['tenant_id'] ."</td>";
                echo "<td>" . $row['status'] ."</td>";
                echo "<td>" . $row['landlords_id'] ."</td>";
                echo "<td>" . $row['lease_start'] ."</td>";
                echo "<td>" . $row['lease_end'] ."</td>";
                echo "<td>" . $row['room_id'] ."</td>";
                echo "<td>" . $row['duration'] ."</td>";

                  
              }
            ?>
        </table>
    </div>

</body>
</html>