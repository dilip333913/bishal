<!doctype html>
<html lang="en">
<body>
<h1>List of ALL my games!!!</h1>
<?php
// Connect to database
$mysqli = new mysqli("localhost","2407414","Bandhana@123456","db2407414");
if ($mysqli -> connect_errno) {
echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
exit();
}
// Run SQL query
$sql = "SELECT * FROM games ORDER BY rating";
$results = mysqli_query($mysqli, $sql);
?>
<table>
<?php while($a_row = mysqli_fetch_assoc($results)):?>
<tr>
<td><?=$a_row['game-name']?></td>
<td><?=$a_row['game-description']?></td>
<td><?=$a_row['released-date']?></td>
<td><?=$a_row['rating']?></td>
</tr>
<?php endwhile;?>
</table>
</body>
</html>