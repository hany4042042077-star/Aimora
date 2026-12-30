<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit;
}

$email = trim($_POST["email"]);
$password = $_POST["password"];

$sql = "SELECT id, full_name, email, password FROM users WHERE email = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user["password"])) {
        session_start();
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["full_name"] = $user["full_name"];

        echo '
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="refresh" content="2;url=dashboard.php">
<title>Welcome to AIMORA</title>
<style>
* { box-sizing: border-box; }
body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f6f1e7;
    font-family: Georgia, serif;
}
.card {
    width: 90%;
    max-width: 430px;
    padding: 48px 30px;
    text-align: center;
    background: white;
    border-radius: 24px;
    box-shadow: 0 12px 40px rgba(20,70,65,.12);
}
.symbol {
    color: #c49a45;
    font-size: 48px;
}
h1 { color: #17665f; }
p {
    color: #777;
    line-height: 1.8;
}
</style>
</head>
<body>
<div class="card">
    <div class="symbol">✦</div>
    <h1>Welcome Back!</h1>
    <p>Your journey continues with AIMORA.</p>
    <p>Taking you to your dashboard...</p>
</div>
</body>
</html>';

exit;
    }
}

echo '
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Error | AIMORA</title>
<style>
* {
    box-sizing: border-box;
}
body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f6f1e7;
    font-family: Georgia, serif;
}
.card {
    width: 90%;
    max-width: 430px;
    padding: 45px 30px;
    text-align: center;
    background: #ffffff;
    border-radius: 24px;
    box-shadow: 0 12px 40px rgba(20,70,65,0.12);
}
.symbol {
    color: #c49a45;
    font-size: 46px;
}
h1 {
    color: #17665f;
    font-size: 28px;
}
p {
    color: #777;
    line-height: 1.8;
}
a {
    display: inline-block;
    margin-top: 15px;
    padding: 13px 30px;
    background: #17665f;
    color: white;
    text-decoration: none;
    border-radius: 10px;
}
</style>
</head>
<body>
<div class="card">
    <div class="symbol">!</div>
    <h1>Login Unsuccessful</h1>
    <p>The email or password you entered is incorrect. Please try again.</p>
    <a href="login.html">Try Again</a>
</div>
</body>
</html>';
$stmt->close();
$conn->close();
?>