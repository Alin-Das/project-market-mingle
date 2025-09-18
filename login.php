<!-- login.php -->
<?php include('includes/header.php'); ?>
<section id="login-form">
    <h2>Login</h2>
    <form action="authenticate.php" method="POST">
        <label>Email:</label>
        <input type="email" name="email" required>
        <label>Password:</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
</section>
<?php include('includes/footer.php'); ?>
