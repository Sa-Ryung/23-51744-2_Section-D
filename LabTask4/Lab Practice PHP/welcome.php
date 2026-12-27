<?php

session_start();

if(isset($_GET["logout"]))
{
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION["id"]))
{
    header("Location: login.php");
    exit();
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Welcome</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div id="box">

        <form>

            <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></h2>

            <p>You are logged in.</p>

            <p><a href="welcome.php?logout=1">Logout</a></p>

        </form>

    </div>

</body>

</html>
