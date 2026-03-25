<?php
include "config.php";
session_start();

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(empty($username) || empty($password)){
        $error = "All fields required!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users(username,password) VALUES(?,?)");
        $stmt->bind_param("ss", $username, $hashed);
        if($stmt->execute()){
            $_SESSION['user'] = $username;
            header("Location: index.php");
        } else {
            $error = "Username may already exist!";
        }
    }
}
?>

<h2>Register</h2>
<form method="POST">
    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button name="register">Register</button>
</form>
<?php if(isset($error)) echo "<p>$error</p>"; ?>