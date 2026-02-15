<?php include "../db.php";
$result = $conn->query("SELECT name, hire_date, WEEKOFYEAR(hire_date) AS woy FROM employees");
echo "<h3>WEEKOFYEAR() - Returns the calendar week of the year (1-53)</h3>";
echo "<table border='1'><tr><th>Name</th><th>Hire Date</th><th>Week of Year</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['name']}</td><td>{$row['hire_date']}</td><td>{$row['woy']}</td></tr>";
}
echo "</table>";
?>
