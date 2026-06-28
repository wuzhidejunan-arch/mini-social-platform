<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In & Register</title>
    <link rel="stylesheet" href="../css/model.css">
    <link rel="stylesheet" href="../css/index.css">
</head>
<body>
    <h1>Sign In & Register</h1>

    <div class="signin-section">
        <h2>Sign In</h2>
        <form class="signin-form">
            <label>
                Email :
                <input type="email" name="email" required>
            </label>
            <label>
                Password :
                <input type="password" name="password" required>
            </label>
            <button type="submit">Sign In</button>
        </form>
        <button type="button" class="register-btn">Change to Register Form</button>
    </div>

    <div class="register-section">
        <h2>Register</h2>
        <form class="register-form">
            <label>
                Email :
                <input type="email" name="email" required>
            </label>
            <label>
                Username :
                <input type="text" name="username" required>
            </label>
            <label>
                Password :
                <input type="password" name="password" required>
            </label>
            <label>
                Confirm Password :
                <input type="password" name="confirm_password" required>
            </label>
            <button type="submit">Register</button>
        </form>
        <button type="button" class="signin-btn">Change to Sign In Form</button>
    </div>

    <script src="../js/model.js"></script>
    <script src="../js/auth.js"></script>
</body>
</html>