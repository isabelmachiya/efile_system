<?php
include("database.php");

// Generate tracking number
function generateTrackingNumber($conn){
    $year = date("Y");

    $query = "SELECT COUNT(*) as total FROM files";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    $number = $row['total'] + 1;

    return "MCDSS-" . $year . "-" . str_pad($number, 4, "0", STR_PAD_LEFT);
}

if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
   session_start();
$created_by = $_SESSION['user_id'];
    $tracking_number = generateTrackingNumber($conn);

    $query = "INSERT INTO files (tracking_number, title, description, created_by, current_holder)
              VALUES ('$tracking_number', '$title', '$description', '$created_by', 'Registry')";

    if(mysqli_query($conn, $query)){
        echo "File created successfully! Tracking Number: " . $tracking_number;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create File</title>
</head>

<body>

<h2>Create New File</h2>

<form method="POST">

Title:<br>
<input type="text" name="title"><br><br>

Description:<br>
<textarea name="description"></textarea><br><br>

<input type="submit" name="submit" value="Create File">

</form>

</body>
</html>