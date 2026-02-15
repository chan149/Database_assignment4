<?php include "../db.php";
$result = $conn->query("SELECT name, TIMESTAMP(hire_date) AS ts FROM employees");
echo "<h3>TIMESTAMP() - Returns a datetime value from a date or datetime</h3>";
echo "<table border='1'><tr><th>Name</th><th>Timestamp</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['name']}</td><td>{$row['ts']}</td></tr>";
}
echo "</table>";
?>
