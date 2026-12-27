<?php

require_once __DIR__ . "/../models/attendanceModel.php";

header("Content-Type: application/json");

$action = isset($_POST["action"]) ? $_POST["action"] : "";

$errors = array();
$message = "";

if($action == "add")
{
    $name = trim($_POST["name"]);
    $employeeId = trim($_POST["employeeId"]);
    $date = $_POST["date"];
    $status = $_POST["status"];


    if(empty($name))
    {
        $errors["name"] = "Please enter the employee name.";
    }
    else if(!ctype_alpha(str_replace(" ", "", $name)))
    {
        $errors["name"] = "Name can have letters and spaces only.";
    }


    if(empty($employeeId))
    {
        $errors["employeeId"] = "Please enter the employee ID.";
    }
    else if(substr($employeeId, 0, 4) != "EMP-" || !ctype_digit(substr($employeeId, 4)))
    {
        $errors["employeeId"] = "Employee ID must look like EMP-101.";
    }


    $parts = explode("-", $date);

    if(empty($date))
    {
        $errors["date"] = "Please select a date.";
    }
    else if(count($parts) != 3 || !ctype_digit(implode("", $parts)) || !checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0]))
    {
        $errors["date"] = "This date is not valid.";
    }


    if($status != "Present" && $status != "Absent" && $status != "Leave")
    {
        $errors["status"] = "Please select a status.";
    }


    if(count($errors) == 0)
    {
        if(addAttendance($conn, $name, $employeeId, $date, $status))
        {
            $message = "Attendance added.";
        }
        else
        {
            $errors["general"] = "The record could not be saved.";
        }
    }
}
else if($action == "delete")
{
    if(deleteAttendance($conn, (int)$_POST["id"]))
    {
        $message = "Record deleted.";
    }
    else
    {
        $errors["general"] = "The record could not be deleted.";
    }
}

echo json_encode(array("errors" => $errors, "message" => $message, "records" => getAllAttendance($conn)));

?>
