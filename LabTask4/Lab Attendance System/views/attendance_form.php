<!DOCTYPE html>
<html>

<head>
    <title>Employee Attendance</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div id="box">

        <form id="attendanceForm" onsubmit="addRecord(); return false;">

            <h2>Add Attendance</h2>

            <label for="name">Employee Name:</label>
            <input type="text" id="name" name="name">
            <div class="error" id="nameError"></div>
            <br>

            <label for="employeeId">Employee ID:</label>
            <input type="text" id="employeeId" name="employeeId" placeholder="EMP-101">
            <div class="error" id="employeeIdError"></div>
            <br>

            <label for="date">Attendance Date:</label>
            <input type="date" id="date" name="date">
            <div class="error" id="dateError"></div>
            <br>

            <label for="status">Status:</label>
            <select id="status" name="status">
                <option value="">Select Status</option>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Leave">Leave</option>
            </select>
            <div class="error" id="statusError"></div>
            <br>

            <button type="submit">Add</button>

            <div class="success" id="message"></div>
            <div class="error" id="generalError"></div>

        </form>

    </div>

    <div id="listBox">

        <table id="attendanceTable"></table>

    </div>

    <script src="../assets/js/ajax.js"></script>

</body>

</html>
