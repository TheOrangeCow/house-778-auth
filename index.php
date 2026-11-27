<?php
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '.theorangecow.org', 
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();
include 'connect.php';

function generateUsername() {
    $randomNumber = rand(1000, 9999);
    return "Guest" . $randomNumber;
}

$error = "";
if (isset($_POST['signIn'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT user_id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    $ok = false;
    if ($row && $row['username'] === 'diabeto') {
        if (password_verify($password, $row['password'])) {
            $ok = true;
        } elseif (hash_equals($row['password'], base64_encode($password))) {
            $ok = true;
            $new = password_hash($password, PASSWORD_DEFAULT);
            $up = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $up->bind_param("si", $new, $row['user_id']);
            $up->execute();
        }
    }

    if ($ok) {
        session_regenerate_id(true);
        $_SESSION['username'] = $row['username'];
        $_SESSION['user_id']  = $row['user_id'];
        header("Location: https://house-778.theorangecow.org/home.php");
        exit;
    }
    $error = "Not Found, Incorrect Username or Password";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://house-778.theorangecow.org/image.ico" type="image/x-icon">
    <title>Sign In</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    <canvas class="back" id="canvas"></canvas>
    <div class="container">
        <h2>Sign In</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" id="loginForm">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" autocomplete="off">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" autocomplete="off">
            <input type="submit" name="signIn" id="submitBtn" value="Sign in as Guest"><br><br>
            <a href="signup.php">Don't have an account yet?</a><br>
            <a href="fogoten.php">Forgotten your password?</a>
        </form>

        <div class="cow-divider">or</div>

        <a href="cow_login.php" class="cow-btn">Login with Cow</a>
    </div>
    <script src="https://house-778.theorangecow.org/script.js"></script>
    <script src="popup.js"></script>
    <script>
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const submitBtn = document.getElementById('submitBtn');
    function updateButtonText() {
        if (usernameInput.value.trim() !== '' || passwordInput.value.trim() !== '') {
            submitBtn.value = 'Login';
        } else {
            submitBtn.value = 'Sign in as Guest';
        }
    }
    usernameInput.addEventListener('input', updateButtonText);
    passwordInput.addEventListener('input', updateButtonText);
    </script>
</body>
</html>
