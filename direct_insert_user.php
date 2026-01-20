<?php
    include("db_connect.php");

    $username = "nabunturan";
    $password = "pass111";
    $role = 2;

    $sql = "INSERT INTO users ( username, password, role ) VALUES ( '$username', '$password', '$role')";

    if(mysqli_query($conn, $sql)) {
        echo "user inserted to the database.";
    } else {
        echo "Failed to insert user" . mysqli_error($conn);
    }
?>