<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../Design/style.css">
</head>

<body>

<div class="topbar">
    <div class="logo">HostelBooking</div>
</div>

<div class="auth-container">
    <h2>Sign in to your account</h2>

    <!-- ✅ FIXED FORM ACTION -->
    <form action="http://localhost/Hostel-management/Backend/login_action.php" method="POST">

        <input type="email" name="email" placeholder="Enter your email" required>

        <input type="password" name="password" placeholder="Enter password" required>

        <button type="submit">Login</button>

    </form>
</div>

</body>
</html>