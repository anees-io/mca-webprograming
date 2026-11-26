
<?php
// Connect to MySQL
$servername = "localhost";
$username = "root";
$password = "";
$database = "anees";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$message_color = "green";

// When form is submitted
if (isset($_POST['submit'])) {

    $emp_id = $_POST['emp_id'];
    $emp_name = $_POST['emp_name'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];

    // Check whether Employee ID already exists
    $check = $conn->prepare(
        "SELECT Emp_id FROM employee_details WHERE Emp_id = ?"
    );

    $check->bind_param("i", $emp_id);
    $check->execute();

    $result = $check->get_result();

    if ($result->num_rows > 0) {

        $message = "❌ Employee ID already exists!";
        $message_color = "red";

    } else {

        // Insert employee details
        $stmt = $conn->prepare(
            "INSERT INTO employee_details
            (Emp_id, Emp_name, Designation, Salary)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "issd",
            $emp_id,
            $emp_name,
            $designation,
            $salary
        );

        if ($stmt->execute()) {
            $message = "✅ Employee added successfully! Employee ID: " .
                       htmlspecialchars($emp_id);
            $message_color = "green";
        } else {
            $message = "❌ Error: " . htmlspecialchars($stmt->error);
            $message_color = "red";
        }

        $stmt->close();
    }

    $check->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Information</title>
</head>
<body>

<h2 align="center">EMPLOYEE INFORMATION</h2>

<?php
if ($message != "") {
    echo "<p style='color:$message_color; text-align:center;'>
          <b>$message</b></p>";
}
?>

<form method="post" action="">
<table border="1" align="center" cellpadding="5" cellspacing="0">

    <tr>
        <td>Employee ID:</td>
        <td><input type="number" name="emp_id" required></td>
    </tr>

    <tr>
        <td>Employee Name:</td>
        <td><input type="text" name="emp_name" required></td>
    </tr>

    <tr>
        <td>Designation:</td>
        <td><input type="text" name="designation" required></td>
    </tr>

    <tr>
        <td>Salary:</td>
        <td><input type="number" step="0.01" name="salary" required></td>
    </tr>

    <tr>
        <td colspan="2" align="center">
            <input type="submit" name="submit"
                   value="Add Employee">
        </td>
    </tr>

</table>
</form>

<br><hr><br>

<h3 align="center">All Employee Details</h3>

<table border="1" align="center" cellpadding="5" cellspacing="0">

<tr style="background-color:lightgray;">
    <th>Employee ID</th>
    <th>Name</th>
    <th>Designation</th>
    <th>Salary</th>
</tr>

<?php

$result = $conn->query(
    "SELECT * FROM employee_details ORDER BY Emp_id"
);

if ($result && $result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        echo "<tr>
            <td>" . htmlspecialchars($row['Emp_id']) . "</td>
            <td>" . htmlspecialchars($row['Emp_name']) . "</td>
            <td>" . htmlspecialchars($row['Designation']) . "</td>
            <td>" . htmlspecialchars($row['Salary']) . "</td>
        </tr>";
    }

} else {

    echo "<tr>
        <td colspan='4' align='center'>
        No employees found
        </td>
    </tr>";
}

$conn->close();

?>

</table>

</body>
</html>

