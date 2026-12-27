<?php

session_start();

if(!isset($_SESSION["id"]))
{
    header("Location: register.php");
    exit();
}

require_once __DIR__ . "/db.php";

$query = $conn->prepare("SELECT * FROM comprehensive_users WHERE id=?");
$query->execute(array($_SESSION["id"]));
$row = $query->fetch(PDO::FETCH_ASSOC);

if(!$row)
{
    header("Location: logout.php");
    exit();
}

$details = array(
    "Full Name"  => $row["full_name"],
    "Email"      => $row["email"],
    "Username"   => $row["username"],
    "Gender"     => $row["gender"],
    "Department" => $row["department"],
    "Skills"     => $row["skills"],
    "Address"    => $row["address"]
);

?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div id="box">

        <form>

            <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></h2>

            <img src="<?php echo htmlspecialchars($row["picture"]); ?>" alt="Profile Picture">

            <table>

<?php foreach($details as $label => $value) { ?>

                <tr>
                    <th><?php echo $label; ?></th>
                    <td><?php echo htmlspecialchars($value); ?></td>
                </tr>

<?php } ?>

            </table>

            <p><a href="logout.php">Logout</a></p>

        </form>

    </div>

</body>

</html>
