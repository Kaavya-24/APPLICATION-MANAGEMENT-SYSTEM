<?php include "connect.php"; ?>
<!DOCTYPE html>
<html>
<head>
<style>
.error
{color:red;}
body
{background:cyan;}

</style>
<body>
<?php
$id=$_GET['id'];
$res=$conn->query("SELECT * FROM applications WHERE id=$id");
$data=$res->fetch_assoc();
$name=$data['name'];
$title=$data['title'];
$email=$data['email'];
$status=$data['status'];

$nameerr=$titleerr=$emailerr=$statuserr="";
if($_SERVER["REQUEST_METHOD"]=="POST")
{
$name=trim($_POST['name']);
$title=trim($_POST['title']);
$email=trim($_POST['email']);
$status=trim($_POST['status']);

if(empty($name))
{$nameerr="name req";}
elseif(!preg_match("/^[A-Za-z ]*$/",$name))
{$nameerr="name should have alpahbets only";}
if(strlen($name)<3)
{$nameerr="atleast 3 letters";}

if(empty($title))
{$titleerr="title req";}
elseif(!preg_match("/^[A-Za-z ]*$/",$title))
{$titleerr="title should have alpahbets only";}
if(strlen($title)<3)
{$titleerr="atleast 3 letters";}


if(empty($email))
{$emailerr="email req";}
elseif(!filter_var($email,FILTER_VALIDATE_EMAIL))
{$emailerr="email invalid";}


if(empty($status))
{$statuserr="statusreq";}

if($nameerr=="" && $titleerr=="" && $emailerr=="" && $statuserr=="")
{
$stmt=$conn->prepare("UPDATE applications SET name=?,title=?,email=?,status=?  WHERE id=?");
$stmt->bind_param("ssssi",$name,$title,$email,$status,$id);
$stmt->execute();
header("Location:index.php");
exit;
}
}
?>



<form method="post">
NAME:
<input type="text" name="name" value="<?php echo $name; ?>">
<span class="error">* <?php echo $nameerr; ?></span><br><br>
TITLE:
<input type="text" name="title" value="<?php echo $title; ?>">
<span class="error">* <?php echo $titleerr; ?></span><br><br>
EMAIL:
<input type="text" name="email" value="<?php echo $email; ?>">
<span class="error">* <?php echo $emailerr; ?></span><br><br>

STATUS:
<select name="status">
<option value="">select</option>
<option value="applied" <?php if($status=="applied") echo "selected";?>>APPLIED</option>
<option value="hired" <?php if($status=="hired") echo "selected";?>>HIRIED</option>
<option value="shortlisted" <?php if($status=="shortlisted") echo "selected";?>>SHORTLISTED</option>
<option value="rejected" <?php if($status=="rejected") echo "selected";?>>REJECTED</option>
</select>

<span class="error">* <?php echo $statuserr; ?></span><br><br>

<input type="submit" name="submit">
</form>
<a href='index.php'>back</a>
</body>
</html>


