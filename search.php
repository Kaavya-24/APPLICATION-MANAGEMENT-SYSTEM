<?php include "connect.php"; ?>
<!DOCTYPE html>
<html>
<head>
<style>
body
{background:cyan;}
</style>
</head>
<body>
<form method="post">
name:
<input type="text" name="name">
<input type="submit" name="submit">
</form>
<center>
<table cellpadding="10" border="1">
<tr>
<th>ID</th>
<th>NAME</th>
<th>JOBTITLE</th>
<th>EMAIL</th>
<th>STATUS</th>

</tr>
<?php
if($_SERVER["REQUEST_METHOD"]=="POST")
{
$n=TRIM($_POST['name']);

$result=$conn->query("SELECT * FROM  applications WHERE name LIKE'%$n%' ");

while($r = $result->fetch_assoc())
{
echo "<tr>
<td>{$r['id']}</td>
<td>{$r['name']}</td>
<td>{$r['title']}</td>
<td>{$r['email']}</td>
<td>{$r['status']}</td>

</tr>";
}
}
?>
</table>
<a href='index.php'>back</a>
</center>
</body>
</html>
