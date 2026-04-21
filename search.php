<?php
include("database.php");

$result = null;

if(isset($_POST['search'])){
    $tracking = $_POST['tracking'];

    $query = "SELECT * FROM files WHERE tracking_number='$tracking'";
    $result = mysqli_query($conn, $query);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Search File</title>
</head>

<body>

<h2>Search File</h2>

<form method="POST">
    Enter Tracking Number:<br>
    <input type="text" name="tracking"><br><br>
    <input type="submit" name="search" value="Search">
</form>

<br>

<?php if($result){ ?>
<table border="1" cellpadding="10">
<tr>
<th>Tracking</th>
<th>Title</th>
<th>Status</th>
<th>Current Holder</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['tracking_number']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo "Active"; ?></td>
<td><?php echo $row['current_holder']; ?></td>
</tr>
<?php } ?>
</table>
<?php } ?>

</body>
</html>