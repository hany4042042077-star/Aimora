<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: signup.html");
    exit;
}

$fullName = trim($_POST["full_name"]);
$email = trim($_POST["email"]);
$password = $_POST["password"];
$confirmPassword = $_POST["confirm_password"];

if ($password !== $confirmPassword) {
    die("Passwords do not match. Please go back and try again.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (full_name, email, password)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("sss", $fullName, $email, $hashedPassword);

if ($stmt->execute()) {

    echo '
<div style="
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#f6f1e7;
    font-family:Georgia,serif;
">
    <div style="
        width:380px;
        padding:45px 35px;
        text-align:center;
        background:#ffffff;
        border-radius:22px;
        box-shadow:0 12px 40px rgba(20,70,65,0.12);
    ">
        <div style="font-size:48px;color:#c49a45;">✓</div>
        <h2 style="color:#17665f;">Welcome to AIMORA!</h2>
        <p style="color:#777;line-height:1.8;">
            Your account has been created successfully.
            Your journey starts here.
        </p>
        <a href="login.html" style="
            display:inline-block;
            margin-top:15px;
            padding:13px 30px;
            background:#17665f;
            color:white;
            text-decoration:none;
            border-radius:10px;
        ">Continue to Login</a>
    </div>
</div>';
} else {

    if ($stmt->errno === 1062) {

        echo '
        <div style="
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#f6f1e7;
            font-family:Georgia,serif;
        ">
            <div style="
                width:380px;
                padding:45px 35px;
                text-align:center;
                background:#ffffff;
                border-radius:22px;
                box-shadow:0 12px 40px rgba(20,70,65,0.12);
            ">
                <div style="font-size:42px;color:#c49a45;">✦</div>
                <h2 style="color:#17665f;">Already Registered</h2>
                <p style="color:#777;line-height:1.8;">
                    This email already has an AIMORA account.
                    Please log in to continue your journey.
                </p>
                <a href="login.html" style="
                    display:inline-block;
                    margin-top:15px;
                    padding:13px 30px;
                    background:#17665f;
                    color:white;
                    text-decoration:none;
                    border-radius:10px;
                ">Go to Login</a>
            </div>
        </div>';

    } else {
        echo '
        <div style="
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#f6f1e7;
            font-family:Georgia,serif;
            padding:20px;
            box-sizing:border-box;
        ">
            <div style="
                width:380px;
                max-width:100%;
                padding:45px 35px;
                text-align:center;
                background:#ffffff;
                border-radius:22px;
                box-shadow:0 12px 40px rgba(20,70,65,0.12);
            ">
                <div style="font-size:42px;color:#c49a45;">!</div>
                <h2 style="color:#17665f;">Registration Unsuccessful</h2>
                <p style="color:#777;line-height:1.8;">
                    We could not create your account.
                    Please check your information and try again.
                </p>
                <a href="signup.html" style="
                    display:inline-block;
                    margin-top:15px;
                    padding:13px 30px;
                    background:#17665f;
                    color:white;
                    text-decoration:none;
                    border-radius:10px;
                ">Try Again</a>
            </div>
        </div>';    }
}

$stmt->close();
$conn->close();
?>