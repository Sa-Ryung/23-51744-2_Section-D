<?php

session_start();

require_once __DIR__ . "/db/db.php";

$username = "";
$address = "";
$remember = false;

$usernameError = "";
$passwordError = "";
$confirmError = "";
$addressError = "";
$nidError = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $confirmPassword = isset($_POST["confirmPassword"]) ? $_POST["confirmPassword"] : "";
    $address = isset($_POST["address"]) ? trim($_POST["address"]) : "";
    $remember = isset($_POST["remember"]);

    $valid = true;
    $extension = "";


    if(empty($username))
    {
        $usernameError = "Please enter a username.";
        $valid = false;
    }
    else if(strlen($username) < 3)
    {
        $usernameError = "Username is too short (minimum 3 characters).";
        $valid = false;
    }
    else if(strpos($username, " ") !== false)
    {
        $usernameError = "Username cannot have spaces.";
        $valid = false;
    }
    else
    {
        $query = mysqli_prepare($conn, "SELECT id FROM users WHERE username=?");
        mysqli_stmt_bind_param($query, "s", $username);
        mysqli_stmt_execute($query);

        if(mysqli_num_rows(mysqli_stmt_get_result($query)) > 0)
        {
            $usernameError = "This username is not available.";
            $valid = false;
        }
    }


    if(empty($password))
    {
        $passwordError = "Please enter a password.";
        $valid = false;
    }
    else if(strlen($password) < 8)
    {
        $passwordError = "Use a password of 8 or more characters.";
        $valid = false;
    }


    if(empty($confirmPassword))
    {
        $confirmError = "Please confirm your password.";
        $valid = false;
    }
    else if($confirmPassword != $password)
    {
        $confirmError = "The two passwords are not the same.";
        $valid = false;
    }


    if(empty($address))
    {
        $addressError = "Please enter your address.";
        $valid = false;
    }


    if(!isset($_FILES["nid"]) || $_FILES["nid"]["error"] != 0)
    {
        $nidError = "Please upload your NID file.";
        $valid = false;
    }
    else if($_FILES["nid"]["size"] > 2 * 1024 * 1024)
    {
        $nidError = "File must be smaller than 2 MB.";
        $valid = false;
    }
    else
    {
        $types = array("image/jpeg" => "jpg", "image/png" => "png", "application/pdf" => "pdf");
        $type = mime_content_type($_FILES["nid"]["tmp_name"]);

        if(isset($types[$type]))
        {
            $extension = $types[$type];
        }
        else
        {
            $nidError = "Only JPG, PNG or PDF files are allowed.";
            $valid = false;
        }
    }


    if($valid)
    {
        $path = "uploads/" . uniqid("nid_", true) . "." . $extension;

        if(move_uploaded_file($_FILES["nid"]["tmp_name"], __DIR__ . "/" . $path))
        {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $query = mysqli_prepare($conn, "INSERT INTO users (username, password, address, nid_path) VALUES (?,?,?,?)");
            mysqli_stmt_bind_param($query, "ssss", $username, $hash, $address, $path);

            if(mysqli_stmt_execute($query))
            {
                $_SESSION["id"] = mysqli_insert_id($conn);
                $_SESSION["username"] = $username;

                if($remember)
                {
                    setcookie("lab_username", $username, time() + 60 * 60 * 24 * 30, "/");
                }
                else
                {
                    setcookie("lab_username", "", time() - 3600, "/");
                }

                header("Location: welcome.php");
                exit();
            }
            else
            {
                unlink(__DIR__ . "/" . $path);
                $error = "Could not save your account. Please try again.";
            }
        }
        else
        {
            $nidError = "The file could not be uploaded.";
        }
    }
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div id="box">

        <form method="post" enctype="multipart/form-data">

            <h2>Create Account</h2>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>">
            <div class="error"><?php echo $usernameError; ?></div>
            <br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
            <div class="error"><?php echo $passwordError; ?></div>
            <br>

            <label for="confirmPassword">Confirm Password:</label>
            <input type="password" id="confirmPassword" name="confirmPassword">
            <div class="error"><?php echo $confirmError; ?></div>
            <br>

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($address); ?>">
            <div class="error"><?php echo $addressError; ?></div>
            <br>

            <label for="nid">NID Document (JPG, PNG or PDF):</label>
            <input type="file" id="nid" name="nid">
            <div class="error"><?php echo $nidError; ?></div>
            <br>

            <label>
                <input type="checkbox" name="remember"<?php if($remember) { echo " checked"; } ?>>
                Remember me
            </label>
            <br><br>

            <button type="submit">Register</button>

            <div class="error"><?php echo $error; ?></div>

            <p>Already have an account? <a href="login.php">Login</a></p>

        </form>

    </div>

</body>

</html>
