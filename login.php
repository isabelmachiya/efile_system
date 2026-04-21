<?php
include("database.php");
session_start();

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM User WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 1){

    $user = mysqli_fetch_assoc($result);

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];

    header("Location: dashboard.php");
    exit();
}else{
    echo "Invalid email or password!";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>eFILE Login</title>

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4; /* light background */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

/* Main container */
.container {
    display: flex;
    width: 850px;
    height: 500px;
    box-shadow: 0 0 20px rgba(0,0,0,0.15);
    border-radius: 12px;
    overflow: hidden;
    background: white;
}

/* Left welcome side */
.welcome-side {
    width: 40%;
    background:  #2e7d32; /* green */
     color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 30px;
}

.welcome-side h1 {
    font-size: 30px;
    line-height: 1.4;
}

/* Right login side */
.login-box {
    width: 60%;
    padding: 40px;
    text-align: center;
    background: white;
}

img {
    width: 90px;
    margin-bottom: 10px;
}

h2 {
    margin-bottom: 5px;
}

p {
    color: #2e7d32;
    margin-bottom: 20px;
}

input {
    width: 90%;
    padding: 12px;
    margin: 12px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button {
    padding: 12px;
    width: 95%;
    background-color: red;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 18px;
    cursor: pointer;
}

button:hover {
    background-color: darkred;
}
</style>

</head>

<body>

<div class="container">

    <div class="welcome-side">
        <h1>Welcome to <br> MCDSS eFILE System</h1>
    </div>

    <div class="login-box">
        <img src="coat_of_arms.png" alt="Zambia Coat of Arms">

        <h2>Republic of Zambia</h2>
        <p>Ministry eFILE System</p>

        <form method="POST">
            <input type="text" name="email" placeholder="Enter Email"><br>
            <input type="password" name="password" placeholder="Enter Password"><br>
            <button type="submit" name="login">Login</button>
        </form>
    </div>

</div>

</body>
</html>