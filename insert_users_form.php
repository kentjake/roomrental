<?php
include("db_connect.php");
if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);

    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    mysqli_query($conn, $sql);

    header("Location: users.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Room Rental — Add User</title>
    <style>
        
        :root{
            --bg:#f3f6f9;
            --card:#ffffff;
            --accent:#2b7cff;
            --muted:#6b7280;
            --radius:10px;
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
    
        }
            --bg:#f3f6f9;
            --card:#ffffff;
            --accent:#2b7cff;
            --muted:#6b7280;
            --radius:10px;
        
        *{box-sizing:border-box}
    

        .card{
            width:100%;
            min-width:700px;
            background:var(--card);
            border-radius:var(--radius);
            box-shadow:0 10px 30px rgba(5, 73, 39, 0.06);
            padding:25px;
            font-weight:750;
            

        }

        label{display:block; font-size:13px; color:black; margin-bottom:10px}
        input[type="text"], input[type="password"], select {
            width:100%;
            padding:15px ;
            border-radius:8px;
            border:1px solid #222326;
            background:#fbfdff;
            font-size:14px;
            margin-bottom:10px;
            outline:none;
            transition:box-shadow .15s, border-color .15s;

        }
        
        .row { display:flex; gap:8px; }
        .btn{
            width:100%;
            padding:11px 15px;
            background:#34495e;
            color:black;
            border:none;
            border-radius:8px;
            font-size:15px;
            cursor:pointer;
        }
        .back{
            display:block;
            text-align:center;
            margin-top:12px;
            font-size:13px;
            color:var(--muted);
            text-decoration:none;
        }

     
    </style>
</head>
<body>

<?php include("header.php"); ?>
<div class="page-content">

<div class="card">

    <div class="brand"></div>

    <form method="post" action="">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required placeholder="Enter your Username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="Enter your Password ">
         
      
        

        <label for="role">Role</label>
        <select id="role" name="role" required>
            <option value="">-- Select role --</option>
            <option value="1">Landlord</option>
            <option value="2">Tenant</option>
        </select>

        <button type="submit" name="submit" class="btn">Save</button>
    </form>

    <a class="back" href="users.php">← Back to users</a>
</div>
</body>
</html>
