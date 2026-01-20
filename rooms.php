<?php
    include("db_connect.php");
?>
<?php include("header.php"); ?>
<div class="page-content">
    </div>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Rental System - List of Rooms</title>
    <style>


        body {
            
            font-family: Arial, sans-serif;
            background: url("https://png.pngtree.com/background/20230527/original/pngtree-contemporary-living-room-picture-image_2763138.jpg") no-repeat center center fixed;
            background-size: cover;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:24px;
        }

    

        header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        h1 {
            margin: 0;
            font-size: 28px;
        }
        .container {
            width: 40%;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 3px 6px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #153bad;
            color: white;
            text-transform: uppercase;
            font-size: 14px;
        }
        tr:hover {
            background: GREY;
        }
        .status-yes {
            color: green;
            font-weight: bold;
        }
        .status-no {
            color: red;
            font-weight: bold;
        }
       
        
    </style>
</head>
<body>
    

    <div class="container">
        <h2>List of Rooms</h2>
        <table>
            <tr>
                <th>Rental Amount</th>
                <th>Status</th>
                <th>Room Type</th>
                <th>Room Description</th>
            </tr>
            <?php 
                $sql = "SELECT * FROM rooms";
                $query = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($query)) {
                    echo "<tr>";
                    echo "<td>₱" . number_format($row['rental_amount'], 2) ."</td>";
                    
                    // Color yes/no without changing text
                    $statusClass = strtolower($row['status']) == "yes" ? "status-yes" : "status-no";
                    echo "<td class='$statusClass'>" . $row['status'] . "</td>";

                    echo "<td>" . ucfirst($row['room_type']) ."</td>";
                    echo "<td>" . $row['room_description'] ."</td>";
                    echo "</tr>";
                }
            ?>
        </table>
    </div>
</body>
</html>
