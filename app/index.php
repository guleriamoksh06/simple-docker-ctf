<?php
session_start();

if (!isset($_SESSION["loggedin"])) {

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CTF Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Welcome to the CTF!</h1>

    <p>
        Congratulations, you logged in successfully.
    </p>

    <h2>
        FLAG{welcome_to_docker_ctf}
    </h2>

    <a href="logout.php">
        Logout
    </a>

</div>

</body>
</html>