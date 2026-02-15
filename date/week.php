<?php include "../db.php";
$result = $conn->query("SELECT name, hire_date, WEEK(hire_date) AS week_num FROM employees");
echo "<h3>WEEK() - Returns the week number for a date (0-53)</h3>";
echo "<table border='1'><tr><th>Name</th><th>Hire Date</th><th>Week Number</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['name']}</td><td>{$row['hire_date']}</td><td>{$row['week_num']}</td></tr>";
}
echo "</table>";
?>
