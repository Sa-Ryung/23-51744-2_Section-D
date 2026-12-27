<?php

session_start();

require_once __DIR__ . "/db.php";

$departments = array("CSE", "EEE", "BBA", "English");
$skillList = array("Programming", "Design", "Networking", "Sports");

$fullName = "";
$email = "";
$username = "";
$gender = "";
$department = "";
$skills = array();
$address = "";
$remember = false;

$nameError = "";
$emailError = "";
$usernameError = "";
$passwordError = "";
$confirmError = "";
$genderError = "";
$departmentError = "";
$skillsError = "";
$addressError = "";
$pictureError = "";
$error = "";

$remembered = isset($_COOKIE["profile_username"]) ? $_COOKIE["profile_username"] : "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $fullName = isset($_POST["fullName"]) ? trim($_POST["fullName"]) : "";
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $confirmPassword = isset($_POST["confirmPassword"]) ? $_POST["confirmPassword"] : "";
    $gender = isset($_POST["gender"]) ? $_POST["gender"] : "";
    $department = isset($_POST["department"]) ? $_POST["department"] : "";
    $skills = isset($_POST["skills"]) ? array_intersect($skillList, (array)$_POST["skills"]) : array();
    $address = isset($_POST["address"]) ? trim($_POST["address"]) : "";
    $remember = isset($_POST["remember"]);

    $valid = true;
    $extension = "";


    if(empty($fullName))
    {
        $nameError = "Please enter your full name.";
        $valid = false;
    }


    if(empty($email))
    {
        $emailError = "Email cannot be left empty.";
        $valid = false;
    }
    else if(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $emailError = "This email does not look right.";
        $valid = false;
    }
    else
    {
        $query = $conn->prepare("SELECT id FROM comprehensive_users WHERE email=?");
        $query->execute(array($email));

        if($query->fetch())
        {
            $emailError = "This email is already used.";
            $valid = false;
        }
    }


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
        $query = $conn->prepare("SELECT id FROM comprehensive_users WHERE username=?");
        $query->execute(array($username));

        if($query->fetch())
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


    if($gender != "Male" && $gender != "Female" && $gender != "Other")
    {
        $genderError = "Please select a gender.";
        $valid = false;
    }


    if(!in_array($department, $departments))
    {
        $departmentError = "Please select a department.";
        $valid = false;
    }


    if(count($skills) == 0)
    {
        $skillsError = "Please select at least one skill.";
        $valid = false;
    }


    if(empty($address))
    {
        $addressError = "Please enter your address.";
        $valid = false;
    }


    if(!isset($_FILES["picture"]) || $_FILES["picture"]["error"] != 0)
    {
        $pictureError = "Please upload a profile picture.";
        $valid = false;
    }
    else if($_FILES["picture"]["size"] > 2 * 1024 * 1024)
    {
        $pictureError = "Picture must be smaller than 2 MB.";
        $valid = false;
    }
    else
    {
        $types = array("image/jpeg" => "jpg", "image/png" => "png");
        $type = mime_content_type($_FILES["picture"]["tmp_name"]);

        if(isset($types[$type]))
        {
            $extension = $types[$type];
        }
        else
        {
            $pictureError = "Only JPG or PNG pictures are allowed.";
            $valid = false;
        }
    }


    if($valid)
    {
        $path = "uploads/" . uniqid("pic_", true) . "." . $extension;

        if(move_uploaded_file($_FILES["picture"]["tmp_name"], __DIR__ . "/" . $path))
        {
            try
            {
                $query = $conn->prepare("INSERT INTO comprehensive_users (full_name, email, username, password, gender, department, skills, address, picture)
                                         VALUES (?,?,?,?,?,?,?,?,?)");

                $query->execute(array($fullName, $email, $username, password_hash($password, PASSWORD_DEFAULT),
                                      $gender, $department, implode(", ", $skills), $address, $path));

                $_SESSION["id"] = $conn->lastInsertId();
                $_SESSION["username"] = $username;

                if($remember)
                {
                    setcookie("profile_username", $username, time() + 60 * 60 * 24 * 14, "/");
                }
                else
                {
                    setcookie("profile_username", "", time() - 3600, "/");
                }

                header("Location: dashboard.php");
                exit();
            }
            catch(PDOException $e)
            {
                unlink(__DIR__ . "/" . $path);
                $error = "Could not save your profile. Please try again.";
            }
        }
        else
        {
            $pictureError = "The picture could not be uploaded.";
        }
    }
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Profile Registration</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div id="box">

        <form method="post" enctype="multipart/form-data">

            <h2>Create Profile</h2>

<?php if($remembered != "") { ?>

            <p class="success">Welcome back, <?php echo htmlspecialchars($remembered); ?>!</p>

<?php } ?>

            <label for="fullName">Full Name:</label>
            <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($fullName); ?>">
            <div class="error"><?php echo $nameError; ?></div>
            <br>

            <label for="email">Email:</label>
            <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <div class="error"><?php echo $emailError; ?></div>
            <br>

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

            <label>Gender:</label><br>

<?php foreach(array("Male", "Female", "Other") as $item) { ?>

            <label>
                <input type="radio" name="gender" value="<?php echo $item; ?>"<?php if($gender == $item) { echo " checked"; } ?>>
                <?php echo $item; ?>
            </label>

<?php } ?>

            <div class="error"><?php echo $genderError; ?></div>
            <br>

            <label for="department">Department:</label>
            <select id="department" name="department">
                <option value="">Select Department</option>

<?php foreach($departments as $item) { ?>

                <option value="<?php echo $item; ?>"<?php if($department == $item) { echo " selected"; } ?>><?php echo $item; ?></option>

<?php } ?>

            </select>
            <div class="error"><?php echo $departmentError; ?></div>
            <br>

            <label>Skills / Interests:</label><br>

<?php foreach($skillList as $item) { ?>

            <label>
                <input type="checkbox" name="skills[]" value="<?php echo $item; ?>"<?php if(in_array($item, $skills)) { echo " checked"; } ?>>
                <?php echo $item; ?>
            </label>

<?php } ?>

            <div class="error"><?php echo $skillsError; ?></div>
            <br>

            <label for="address">Residential Address:</label>
            <textarea id="address" name="address"><?php echo htmlspecialchars($address); ?></textarea>
            <div class="error"><?php echo $addressError; ?></div>
            <br>

            <label for="picture">Profile Picture (JPG or PNG):</label>
            <input type="file" id="picture" name="picture">
            <div class="error"><?php echo $pictureError; ?></div>
            <br>

            <label>
                <input type="checkbox" name="remember"<?php if($remember) { echo " checked"; } ?>>
                Remember me
            </label>
            <br><br>

            <button type="submit">Register</button>

            <div class="error"><?php echo $error; ?></div>

        </form>

    </div>

</body>

</html>
