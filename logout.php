<?php
setcookie("user", "", time() - 3600, "/");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Logout Successful</title>
    <style>
        body { font-family: Arial; background: linear-gradient(to right, #ff758c, #ff7eb3); text-align: center; }
        .logout-box { width: 400px; padding: 30px; background: #fff; margin: 120px auto; border-radius: 12px; }
        .btn-home { display: inline-block; padding: 10px 20px; background: #1a237e; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="logout-box">
    <h2>Logged Out</h2>
    <p style="color: green;">You have been logged out successfully.</p>
    
    <a href="login.php" class="btn-home">Login Again</a>
</div>
</body>
</html>