<?php
    include("db_connect.php");

    $rental_amount    = 400;
    $status           = "yes";
    $room_type        = "1bed";
    $room_description = "1room";

    $sql = "INSERT INTO rooms ( rental_amount, status, room_type, room_description) VALUES ( '$rental_amount', '$status','$room_type','$room_description')";

  if(mysqli_query($conn, $sql)) {
        echo "room inserted to the database.";
    } else {
        echo "Failed to insert room" . mysqli_error($conn);
    }
?>