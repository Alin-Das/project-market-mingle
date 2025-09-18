<!-- register.php -->
<?php include('includes/header.php'); ?>
<section id="register-form">
    <h2>Register</h2>
    <form action="register_user.php" method="POST">
        <label>Full Name:</label>
        <input type="text" name="name" required>
        <label>Email:</label>
        <input type="email" name="email" required>
        <label>Password:</label>
        <input type="password" name="password" required>
        <button type="submit">Register</button>
    </form>
</section>
<?php include('includes/footer.php'); ?>
