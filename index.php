<?php
$conn = new mysqli("localhost", "wissam", "ABC123", "store");

$username = $_POST["username"];
$password = $_POST["password"];

$sql = "INSERT INTO users (username, password)
VALUES ('$username', '$password')";

$conn->query($sql);

?>
    
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Random Colors</title>

    <link rel="stylesheet" href="style.css">
    <script src="Logic.js" defer></script>
</head>

<body>

    <button class="press-me-btn">PRESS ME</button>

</body>
   
<body>
    <form action="index.php" method="POST">
        <input type="text" name="username">
        <input type="password" name="password">
        <button>type="submit">REGISTER</button>
    </form>
</body>
</html>



