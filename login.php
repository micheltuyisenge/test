
<?php

$correct_username = "admin";
$correct_password = "1234";


$username = $_POST['username'];
$password = $_POST['password'];


if ($username == $correct_username && $password == $correct_password) {
    echo "<h3>Login Successful 🎉</h3>";
    echo "Welcome, " . $username;
} else {
    echo "<h3>Login Failed ❌</h3>";
    echo "Invalid username or password.";
}

?>
