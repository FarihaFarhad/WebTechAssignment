<?php
include "../Controller/attendanceController.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Form</title>
    <script src="../Controller/JS/ajax.js"></script>
</head>
<body>
    <h1>Employee Attendance Form</h1>
    <h2>Add Attendance Record</h2>

    <p id="successMessage" style="color: green;"></p>
    <p id="errorMessage" style="color: red;"></p>
 
        <form id="attendanceForm">
            <table>
                <tr>
                    <td><label for="emp_name">Employee Name:</label></td>
                    <td><input type="text" id="emp_name" name="emp_name"></td>
                    <td><span id="err_emp_name" style="color: red;"></span></td>
                </tr>
                <tr>
                    <td><label for="emp_id">Employee ID:</label></td>
                    <td><input type="text" id="emp_id" name="emp_id" placeholder="e.g. EMP-101"></td>
                    <td><span id="err_emp_id" style="color: red;"></span></td>
                </tr>
                <tr>
                    <td><label for="att_date">Attendance Date:</label></td>
                    <td><input type="date" id="att_date" name="att_date"></td>
                    <td><span id="err_att_date" style="color: red;"></span></td>
                </tr>
                <tr>
                    <td><label for="att_status">Status:</label></td>
                    <td>
                        <select id="att_status" name="att_status">
                            <option value="">-- Select Status --</option>
                            <option value="Present">Present</option>
                            <option value="Absent">Absent</option>
                            <option value="Leave">Leave</option>
                        </select>
                    </td>
                    <td><span id="err_att_status" style="color: red;"></span></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="button" value="Add Record" onclick="submitForm()"></td>
                </tr>
            </table>
        </form>
 
        <h2>All Attendance Records</h2>
 
        <table id="attendanceTable" border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Employee Name</th>
                    <th>Employee ID</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="attendanceBody">
                <?php
                $allRecords = getAllAttendance($connection);
                while ($row = $allRecords->fetch_assoc()) {
                    echo "<tr>
                        <td>".$row["id"]."</td>
                        <td>".$row["emp_name"]."</td>
                        <td>".$row["emp_id"]."</td>
                        <td>".$row["att_date"]."</td>
                        <td>".$row["att_status"]."</td>
                        <td><button onclick='deleteRecord(" . $row["id"] . ")'>Delete</button></td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
 
    </body>
</html>