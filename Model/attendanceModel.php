<?php
include "../Model/db.php";

function getAllAttendance($connection)
{
    $sql = "SELECT * FROM attendance";
    $result = $connection->query($sql);
    return $result;
   
}

function addAttendance($connection, $emp_name, $emp_id, $att_date, $status)
{
    $sql = "INSERT INTO attendance (emp_name, emp_id, att_date, att_status) VALUES (?, ?, ?, ?)";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ssss", $emp_name, $emp_id, $att_date, $status);
    return$stmt->execute();
}

function deleteAttendance($connection, $id)
{
    $sql = "DELETE FROM attendance WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
