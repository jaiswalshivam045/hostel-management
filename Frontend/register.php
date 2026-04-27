<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="../Design/style.css">
</head>

<body class="auth-body">

<div class="auth-wrapper">

    <div class="auth-card">

        <h2>Sign in or create an account</h2>
        <p class="sub-text">
            You can sign in using your account to access our services.
        </p>

        <form action="../Backend/register_ac.php" method="POST">

    <label>Name</label>
    <input type="text" name="name" placeholder="Enter your name" required>

    <label>Email address</label>
    <input type="email" name="email" placeholder="Enter your email" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter password" required>

    <button type="submit">Continue with email</button>

</form>
    </div>

</div>

</body>
</html>