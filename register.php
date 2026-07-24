<?php
include "includes/db.php";

$message = "";

if(isset($_POST['register']))
{
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password)
    {
        $message = "Passwords do not match!";
    }
    else
    {
        $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0)
        {
            $message = "Email already exists!";
        }
        else
        {
            $hashed_password = password_hash($password,PASSWORD_DEFAULT);

            $insert = mysqli_query($conn,"INSERT INTO users(fullname,email,password)
            VALUES('$fullname','$email','$hashed_password')");

            if($insert)
            {
                $message = "Registration Successful!";
            }
            else
            {
                $message = "Something went wrong!";
            }
        }
    }
}

include "includes/header.php";
?>

<div class="container">

<h2>Create Account</h2>

<p style="color:red;"><?php echo $message; ?></p>

<form method="POST">

<label>Full Name</label>

<input type="text" name="fullname" required>

<label>Email</label>

<input type="email" name="email" required>

<label>Password</label>

<input type="password" name="password" required>

<label>Confirm Password</label>

<input type="password" name="confirm_password" required>

<input type="submit" name="register" value="Register">

</form>

</div>

<?php
include "includes/footer.php";
?>