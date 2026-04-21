<?php
include("database.php");

$query = "SELECT * FROM files ORDER BY file_id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Files</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>All Files</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Tracking Number</th>
    <th>Title</th>
    <th>Description</th>
    <th>Date Created</th>
    <th>Current Holder</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['file_id']; ?></td>
    <td><?php echo $row['tracking_number']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td><?php echo $row['date_created']; ?></td>
    <td><?php echo $row['current_holder']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>