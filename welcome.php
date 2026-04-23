<?php
if (isset($_COOKIE['user'])) {
    $user = $_COOKIE['user'];
} else {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome - Hotel RamaKrishna</title>
    <style>
        body { font-family: Arial; background: linear-gradient(to right, #667eea, #764ba2); text-align: center; }
        .welcome-box { width: 400px; padding: 30px; background: #fff; margin: 120px auto; border-radius: 12px; box-shadow: 0px 0px 15px rgba(0,0,0,0.2); }
        .btn { display: inline-block; margin: 10px; padding: 10px 20px; color: white; text-decoration: none; border-radius: 5px; }
        .btn-home { background: #1a237e; }
        .btn-logout { background: #ff4b5c; }
    </style>
</head>
<body>
<div class="welcome-box">
    <h2>Welcome, <span style="color:#007bff;"><?php echo $user; ?></span></h2>
    <p>You have successfully logged in to Hotel RamaKrishna.</p>
    
    <a href="Home.html" class="btn btn-home">Go to Home</a>
    
    <a href="logout.php" class="btn btn-logout">Logout</a>
</div>
</body>
</html>