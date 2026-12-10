<?php

$inmatat_lösenord = $_GET["password"];
$rätt_lösenord = "ABC123_";
if(isset()$_GET["password"])
{
    if($inmatat_lösenord == $rätt_lösenord) {
    echo "Du har loggat in.";
    } else {
    echo "Fel lösenord.";
    }
} else {
    echo "Vänligen skriv ditt lösenord";
}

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
    <h1>Välkomen <?php echo $name;?>.</h1>
</body>

</html>



