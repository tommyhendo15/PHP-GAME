<?php require_once 'functions.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Elemental Descent - Login</title>
</head>
<body>
    <div class="login-box">
        <h1>Elemental Descent</h1>
        <form action="account/login.php" method="POST">
            <label>Enter Hero Name:</label>
            <input type="text" name="username" required>
            <button type="submit">Enter the Gauntlet</button>
        </form>
    </div>
</body>
</html>