<?php
session_start();
include "includes/db.php";
include "includes/header.php";

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"
SELECT cart.*, books.price
FROM cart
JOIN books ON cart.book_id = books.id
WHERE cart.user_id='$user_id'
");

$total = 0;

while($row = mysqli_fetch_assoc($result))
{
    $total += $row['price'] * $row['quantity'];
}

if($total == 0)
{
    echo "<div class='container'><h2>Your cart is empty!</h2></div>";
    include "includes/footer.php";
    exit();
}

mysqli_query($conn,"
INSERT INTO orders(user_id,total_amount)
VALUES('$user_id','$total')
");

$order_id = mysqli_insert_id($conn);

$result = mysqli_query($conn,"
SELECT cart.*, books.price
FROM cart
JOIN books ON cart.book_id = books.id
WHERE cart.user_id='$user_id'
");

while($row = mysqli_fetch_assoc($result))
{
    mysqli_query($conn,"
    INSERT INTO order_items(order_id,book_id,quantity,price)
    VALUES('$order_id',
           '".$row['book_id']."',
           '".$row['quantity']."',
           '".$row['price']."')
    ");
}

mysqli_query($conn,"DELETE FROM cart WHERE user_id='$user_id'");
?>

<div class="container">

<h2>🎉 Order Placed Successfully!</h2>

<p>Your order has been placed successfully.</p>

<a href="my_orders.php">
<input type="button" value="View My Orders">
</a>

</div>

<?php
include "includes/footer.php";
?>