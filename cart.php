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
SELECT cart.*, books.title, books.price
FROM cart
JOIN books ON cart.book_id = books.id
WHERE cart.user_id='$user_id'
");
?>

<div class="container-table">

<h2>My Cart</h2>

<table>

<tr>
    <th>Book</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
</tr>

<?php

$grand_total = 0;

while($row = mysqli_fetch_assoc($result))
{
    $total = $row['price'] * $row['quantity'];
    $grand_total += $total;
?>

<tr>

<td><?php echo $row['title']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>₹<?php echo $total; ?></td>

</tr>

<?php } ?>

<tr>

<th colspan="3">Grand Total</th>

<th>₹<?php echo $grand_total; ?></th>

</tr>

</table>

<br>

<a href="checkout.php" class="btn-add">Proceed to Checkout</a>

</div>

<?php
include "includes/footer.php";
?>