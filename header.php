<style>
    
.navbar{
    position: fixed;
    top:0;
    left:0;
    width:100%;
    background:#2c3e50;
    padding:12px 0;
    z-index:999;
}
.navbar ul{
    list-style:none;
    margin:0;
    padding:0;
    display:flex;
    justify-content:center;
    gap:20px;
}
.navbar ul li a{
    color:white;
    text-decoration:none;
    font-weight:600;
    padding:8px 12px;
    border-radius:6px;
}
.navbar ul li a:hover{
    background:#34495e;
}
.page-content{
    margin-top:80px;
}
</style>

<div class="navbar">
    <ul>
        <li><a href="rooms.php">Rooms</a></li>
        <li><a href="insert_rooms_form.php">Add Room</a></li>
        <li><a href="users.php">Users</a></li>
        <li><a href="insert_users_form.php">Add User</a></li>
        <li><a href="tenants.php">Tenants</a></li>
        <li><a href="landlord.php">Landlords</a></li>
        <li><a href="payments.php">Payments</a></li>
        <li><a href="rental_application.php">Applications</a></li>
    </ul>
</div>
