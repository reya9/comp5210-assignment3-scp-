<?php
include 'credentials.php';
$conn = new mysqli('localhost', $user, $pw, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$tableName = "scp";
$fields = $conn->query("DESCRIBE `$tableName`");

echo "<h2>Listing Fields in '$tableName' Table:</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";

while ($field = $fields->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $field['Field'] . "</td>";
    echo "<td>" . $field['Type'] . "</td>";
    echo "<td>" . $field['Null'] . "</td>";
    echo "<td>" . $field['Key'] . "</td>";
    echo "<td>" . ($field['Default'] ?? '') . "</td>";
    echo "<td>" . $field['Extra'] . "</td>";
    echo "</tr>";
}

echo "</table>";
$conn->close();
?>