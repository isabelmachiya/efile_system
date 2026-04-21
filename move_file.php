<?php
include("database.php");

session_start();

// Protect page
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$from_user = isset($_SESSION['role']) ? $_SESSION['role'] : "Unknown";

// Fetch files
$files = mysqli_query($conn, "SELECT * FROM files");

if(isset($_POST['send'])){

    $file_id = $_POST['file_id'];
    $to_user = $_POST['to_user'];
    $status = "Sent";

    $query = "INSERT INTO file_movements (file_id, from_user, to_user, status)
              VALUES ('$file_id', '$from_user', '$to_user', '$status')";

    if(mysqli_query($conn, $query)){

        // Update current holder
        mysqli_query($conn, "UPDATE files SET current_holder='$to_user' WHERE file_id='$file_id'");

        echo "File moved successfully!";
        
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
<title>Move File</title>
</head>

<body>

<h2>Move File</h2>

<form method="POST">

Select File:<br>
<select name="file_id">
<?php while($row = mysqli_fetch_assoc($files)){ ?>
    <option value="<?php echo $row['file_id']; ?>">
        <?php echo $row['tracking_number']; ?>
    </option>
<?php } ?>
</select><br><br>

Send To:<br>
<select name="to_user">
    <option>Permanent Secretary</option>
    <option>Director</option>
    <option>Finance</option>
    <option>Procurement</option>
</select><br><br>

<input type="submit" name="send" value="Send File">

</form>

</body>
</html>