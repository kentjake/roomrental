<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Room Rental — Add Room</title>
  <style>
     
    :root{
      --bg: #f4f7fb;
      --card: #ffffff;
      --muted: #6b7280;
      --accent: #2563eb;
      --accent-2: #7c3aed;
      --radius: 10px;
    }
    *{box-sizing:border-box}
        body{
            margin:0;
            font-family: Inter, Arial, sans-serif;
            background: url("https://png.pngtree.com/background/20230527/original/pngtree-contemporary-living-room-picture-image_2763138.jpg") no-repeat center center fixed;
            background-size: cover;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:24px;
        

    *{box-sizing:border-box}
    body{
      margin:0;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial;
      background: linear-gradient(180deg, #f7fbff 0%, var(--bg) 100%);
      color:#111827;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      padding:40px 16px;
      display:flex;
      justify-content:center;
    }

    form{
      display:block;
    }

    .card{
            width:100%;
            max-width:700px;
            background:var(--card);
            border-radius:var(--radius);
            box-shadow:0 10px 30px rgba(5, 73, 39, 0.06);
            padding:25px;
            font-weight:750;
        }

    input[type="text"], textarea, select {
      width:100%;
      padding:15px 12px;
      border-radius:8px;
      border:1px solid #222326;
      font-size:14px;
      margin-bottom:14px;
      outline:none;
      background: #fff;
    }

    input[type="submit"]{
      background:#34495e;
      color:BLACK;
      border:0;
      padding:10px 310px;
      border-radius:8px;
      cursor:pointer;
      font-weight:700;
      box-shadow: 0 6px 18px rgba(37,99,235,0.12);
    }
 
  </style>
</head>
<body>

<?php include("header.php"); ?>
<div class="page-content">

  <div class="wrap">


  
    </header>

    <div class="card">
      <div class="form-area">

        <form method="post" action="">
           <label class="field-label">Rental amount:</label>
           <input type="text" name="rental_amount" required required placeholder="Enter the rental amount">

           <label class="field-label">Status:</label>
           <input type="text" name="status" required placeholder="Enter your status">

           <label class="field-label">Room Type:</label>
           <input type="text" name="room_type" required placeholder="Enter the Roomtype">

           <label class="field-label">Room Description:</label>
           <input type="text" name="room_description" required placeholder="Enter the Room description">

           <input type="submit" name="submit" value="Save">
        </form>
           <center> <a class="back" href="rooms.php">← Back to rooms</a></center>

        <?php
        include("db_connect.php");

        if(isset($_POST['submit'])){
            $rental_amount       = $_POST['rental_amount'];
            $status              = $_POST['status'];
            $room_type           = $_POST['room_type'];
            $room_description    = $_POST['room_description'];


            $sql = "INSERT INTO rooms (rental_amount, status, room_type, room_description)
                    VALUES ('$rental_amount', '$status', '$room_type','$room_description')";

            if(mysqli_query($conn, $sql)){
                // $msg = "✅ Room added successfully!";

                echo "<script>alert('Room added successfully'); window.location='rooms.php';</script>";
            } else {
                $msg = "❌ Error: " . mysqli_error($conn);
            }
            
        }
        ?>


        <?php
        ?>
</div>
</body>
</html>

