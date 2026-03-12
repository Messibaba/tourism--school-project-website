
<?php
include __DIR__ . "/db_connect.php";

$sql = "SELECT * FROM messages ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Messages</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Contact Messages</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Message</th>
<th>Date</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
echo "<tr>";
echo "<td>".$row["id"]."</td>";
echo "<td>".$row["name"]."</td>";
echo "<td>".$row["email"]."</td>";
echo "<td>".$row["message"]."</td>";
echo "<td>".$row["date_sent"]."</td>";
echo "</tr>";
}
?>

</table>

</body>
</html>