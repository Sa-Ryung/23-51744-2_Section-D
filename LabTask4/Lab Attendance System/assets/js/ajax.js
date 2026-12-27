function sendRequest(data) {

    let request = new XMLHttpRequest();
    request.open("POST", "../controllers/attendanceController.php", true);

    request.onload = function () {

        let response;

        try {

            response = JSON.parse(request.responseText);

        }
        catch (e) {

            document.getElementById("generalError").innerHTML = request.responseText;

            return;

        }

        showErrors(response.errors);
        showRecords(response.records);

        document.getElementById("message").innerHTML = response.message;

        if (data.get("action") == "add" && response.message != "") {

            document.getElementById("attendanceForm").reset();

        }

    };

    request.send(data);

}



function addRecord() {

    let data = new URLSearchParams(new FormData(document.getElementById("attendanceForm")));

    data.append("action", "add");

    sendRequest(data);

}



function deleteRecord(id) {

    if (confirm("Delete this record?") == false) {

        return;

    }

    sendRequest(new URLSearchParams({ action: "delete", id: id }));

}



function showErrors(errors) {

    let fields = ["name", "employeeId", "date", "status", "general"];

    for (let i = 0; i < fields.length; i++) {

        let text = errors[fields[i]];

        document.getElementById(fields[i] + "Error").innerHTML = text ? text : "";

    }

}



function showRecords(records) {

    let result = "<tr><th>Name</th><th>ID</th><th>Date</th><th>Status</th><th>Action</th></tr>";

    if (records.length == 0) {

        result += "<tr><td colspan='5'>No records yet.</td></tr>";

    }

    for (let i = 0; i < records.length; i++) {

        result += "<tr>";
        result += "<td>" + records[i].employee_name + "</td>";
        result += "<td>" + records[i].employee_id + "</td>";
        result += "<td>" + records[i].attendance_date + "</td>";
        result += "<td>" + records[i].status + "</td>";
        result += "<td><button type='button' onclick='deleteRecord(" + records[i].id + ")'>Delete</button></td>";
        result += "</tr>";

    }

    document.getElementById("attendanceTable").innerHTML = result;

}



sendRequest(new URLSearchParams({ action: "list" }));

