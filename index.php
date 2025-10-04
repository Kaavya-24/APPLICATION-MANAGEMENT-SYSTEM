<?php include "connect.php"; ?>
<!DOCTYPE html>
<html>
<head>
<style>
body
{background:linear-gradient(to right,cyan,pink);}
</style>
<body>

<table cellpadding="10" border="1">
<tr>
<th>ID</th>
<th>NAME</th>
<th>JOBTITLE</th>
<th>EMAIL</th>
<th>STATUS</th>
<th>ACTIONS</th>
</tr>
<?php
$result=$conn->query("SELECT * FROM applications");
while($r = $result->fetch_assoc())
{
echo "<tr>
<td>{$r['id']}</td>
<td>{$r['name']}</td>
<td>{$r['title']}</td>
<td>{$r['email']}</td>
<td>{$r['status']}</td>
<td>
<a href='update.php?id={$r['id']}'> EDIT </a>
<a href='delete.php?id={$r['id']}' onclick='return confirm(\"ARE YOU SURE?\")'> DELETE </a>
</td>
</tr>";
}
?>
</table>

<a href='insert.php'>ADD </a>
<br><br>
<a href='search.php'>SEARCH</a>
</body>
</html>

