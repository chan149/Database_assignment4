<?php include "../db.php";
$result = $conn->query("SELECT name, hire_date, YEARWEEK(hire_date) AS yw FROM employees");
echo "<h3>YEARWEEK() - Returns year and week number for a date</h3>";
echo "<table border='1'><tr><th>Name</th><th>Hire Date</th><th>YearWeek</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['name']}</td><td>{$row['hire_date']}</td><td>{$row['yw']}</td></tr>";
}
echo "</table>";
?>
