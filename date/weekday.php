<?php include "../db.php";
$result = $conn->query("SELECT name, hire_date, WEEKDAY(hire_date) AS weekday FROM employees");
echo "<h3>WEEKDAY() - Returns weekday index (0=Monday, 6=Sunday)</h3>";
echo "<table border='1'><tr><th>Name</th><th>Hire Date</th><th>Weekday Index</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['name']}</td><td>{$row['hire_date']}</td><td>{$row['weekday']}</td></tr>";
}
echo "</table>";
?>
