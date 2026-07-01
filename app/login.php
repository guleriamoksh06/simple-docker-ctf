<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["admin"];
    $password = $_POST["cyber123"];

    if ($username == "admin" && $password == "cyber123") {

        $_SESSION["loggedin"] = true;

        header("Location: index.php");
        exit();

    } else {
        $error = "Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Docker CTF</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Simple Docker CTF</h1>

    <?php if(isset($error)) echo "<p>$error</p>"; ?>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button type="submit">
            Login
        </button>

    </form>

</div>

</body>
</html>