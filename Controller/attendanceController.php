<?php
include "../Model/attendanceModel.php";

$errors = array();
$emp_name = "";
$emp_id = "";
$att_date = "";
$att_status = "";
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    $action = $_POST["action"] ?? "";
 
    if ($action == "add") {
 
        $emp_name= $_POST["emp_name"] ?? "";
        $emp_id= $_POST["emp_id"] ?? "";
        $att_date= $_POST["att_date"] ?? "";
        $att_status= $_POST["att_status"] ?? "";
 
        
        if (empty($emp_name)) {
            $errors["emp_name"] = "Employee name is required.";
        } elseif (!preg_match("/^[a-zA-Z ]+$/", $emp_name)) {
            $errors["emp_name"] = "Employee name must contain only letters and spaces.";
        }
 
        
        if (empty($emp_id)) {
            $errors["emp_id"] = "Employee ID is required.";
        } elseif (!preg_match("/^EMP-[0-9]+$/", $emp_id)) {
            $errors["emp_id"] = "Employee ID must be in the format EMP-101.";
        }
 
        
        if (empty($att_date)) 
        {
            $errors["att_date"] = "Attendance date is required.";
        } 
        
 
       
        $validStatuses = array("Present", "Absent", "Leave");
        if (empty($att_status)) {
            $errors["att_status"] = "Attendance status is required.";
        } elseif (!in_array($att_status, $validStatuses)) {
            $errors["att_status"] = "Status must be Present, Absent, or Leave.";
        }
 
        if (empty($errors)) {
            $result = addAttendance($connection, $emp_name, $emp_id, $att_date, $att_status);
            if ($result) {
                $response["success"] = "Attendance record added successfully.";
            } else {
                $response["error"] = "Failed to add attendance record.";
            }
        } else {
            $response["errors"] = $errors;
        }
    }
 
    if ($action == "delete") {
        $id = $_POST["id"] ?? "";
        if (!empty($id)) {
            $result = deleteAttendance($connection, $id);
            if ($result) {
                $response["success"] = "Attendance record deleted successfully.";
            } else {
                $response["error"] = "Failed to delete attendance record.";
            }
        } else {
            $response["error"] = "Invalid record ID.";
        }
    }
 
    $database = new db();
    $connection = $database->connection();
    $allRecords=getAllAttendance($connection);
    $rows=array();
    while($row = $allRecords->fetch_assoc()){ 
        $rows[] = $row;
    }
    $response["records"]=$rows;
 
    echo json_encode($response);
}
?>
 