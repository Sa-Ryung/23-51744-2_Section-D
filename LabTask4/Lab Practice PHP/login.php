<?php

session_start();

require_once __DIR__ . "/db/db.php";

$username = isset($_COOKIE["lab_username"]) ? $_COOKIE["lab_username"] : "";
$remember = ($username != "");
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $remember = isset($_POST["remember"]);

    $query = mysqli_prepare($conn, "SELECT * FROM users WHERE username=?");
    mysqli_stmt_bind_param($query, "s", $username);
    mysqli_stmt_execute($query);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($query));

    if($row && password_verify($password, $row["password"]))
    {
        $_SESSION["id"] = $row["id"];
        $_SESSION["username"] = $row["username"];

        if($remember)
        {
            setcookie("lab_username", $row["username"], time() + 60 * 60 * 24 * 30, "/");
        }
        else
        {
            setcookie("lab_username", "", time() - 3600, "/");
        }

        header("Location: welcome.php");
        exit();
    }

    $error = "Wrong username or password.";
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div id="box">

        <form method="post">

            <h2>Welcome Back</h2>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>">
            <br><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
            <br><br>

            <label>
                <input type="checkbox" name="remember"<?php if($remember) { echo " checked"; } ?>>
                Remember me
            </label>
            <br><br>

            <button type="submit">Login</button>

            <div class="error"><?php echo $error; ?></div>

            <p>New here? <a href="register.php">Create an account</a></p>

        </form>

    </div>

</body>

</html>
