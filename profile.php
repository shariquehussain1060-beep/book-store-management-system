<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include "includes/header.php";
?>

<div class="container">

<h2>Welcome, <?php echo $_SESSION['fullname']; ?> 🎉</h2>

<p>You have successfully logged in.</p>

<p>Your Role: <strong><?php echo ucfirst($_SESSION['role']); ?></strong></p>

<a href="logout.php">
    <input type="button" value="Logout">
</a>

</div>

<?php
include "includes/footer.php";
?>