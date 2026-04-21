<?php
include("database.php");

$query = "SELECT * FROM file_movements ORDER BY movement_id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>File Movements</title>
</head>

<body>

<h2>File Movement History</h2>

<table border="1" cellpadding="10">

<tr>
    <th>File ID</th>
    <th>From</th>
    <th>To</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['file_id']; ?></td>
    <td><?php echo $row['from_user']; ?></td>
    <td><?php echo $row['to_user']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td><?php echo $row['date_sent']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>