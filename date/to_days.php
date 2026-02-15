<?php include "../db.php";
$result = $conn->query("SELECT name, hire_date, TO_DAYS(hire_date) AS days FROM employees");
echo "<h3>TO_DAYS() - Returns number of days since year 0 for a date</h3>";
echo "<table border='1'><tr><th>Name</th><th>Hire Date</th><th>Days Since Year 0</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['name']}</td><td>{$row['hire_date']}</td><td>{$row['days']}</td></tr>";
}
echo "</table>";
?>
