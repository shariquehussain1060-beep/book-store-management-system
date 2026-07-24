<?php
session_start();
include "includes/db.php";
include "includes/header.php";

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"
SELECT *
FROM orders
WHERE user_id='$user_id'
ORDER BY id DESC
");
?>

<div class="container-table">

<h2>My Orders</h2>

<table>

<tr>

<th>Order ID</th>
<th>Total Amount</th>
<th>Status</th>
<th>Date</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>#<?php echo $row['id']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td><?php echo $row['status']; ?></td>

<td><?php echo $row['order_date']; ?></td>

</tr>

<?php } ?>

</table>

</div>

<?php
include "includes/footer.php";
?>