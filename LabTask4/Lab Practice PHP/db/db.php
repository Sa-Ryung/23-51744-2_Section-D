<?php

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect("localhost","root","","lab_practice");

if(!$conn)
{
    die("Connection Failed");
}

mysqli_set_charset($conn, "utf8mb4");

?>
