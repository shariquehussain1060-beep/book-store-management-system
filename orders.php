<?php
include "../includes/db.php";

$result = mysqli_query($conn,"
SELECT orders.*, users.fullname
FROM orders
JOIN users
ON orders.user_id = users.id
ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Orders</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container-table">

<h2>Customer Orders</h2>

<table>

<tr>

<th>Order ID</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
<th>Date</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['fullname']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td><?php echo $row['status']; ?></td>

<td><?php echo $row['order_date']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>