<?php

require_once __DIR__ . "/db.php";

function getAllAttendance($conn)
{
    $result = mysqli_query($conn, "SELECT * FROM attendance ORDER BY id DESC");
    $records = array();

    while($row = mysqli_fetch_assoc($result))
    {
        $records[] = $row;
    }

    return $records;
}

function addAttendance($conn, $name, $employeeId, $date, $status)
{
    $query = mysqli_prepare($conn, "INSERT INTO attendance (employee_name, employee_id, attendance_date, status) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($query, "ssss", $name, $employeeId, $date, $status);

    return mysqli_stmt_execute($query);
}

function deleteAttendance($conn, $id)
{
    $query = mysqli_prepare($conn, "DELETE FROM attendance WHERE id=?");
    mysqli_stmt_bind_param($query, "i", $id);

    return mysqli_stmt_execute($query);
}

?>
