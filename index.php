<?php

$Username = $_POST["Username"];
$Password = $_POST["Password"];

echo $Username;
echo $Password;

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
    <form method="POST">
        <input type="text" name="Username" placeholder?="Username">
        <input type="Password" name="Password" placeholder?="Password">
        <button type="Submit">Logga in</button>
    </form>
</body>

</html>


