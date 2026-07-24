<?php
include "includes/db.php";
include "includes/header.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"
SELECT books.*, categories.category_name
FROM books
LEFT JOIN categories
ON books.category_id = categories.id
WHERE books.id='$id'
");

$book = mysqli_fetch_assoc($result);
?>

<div class="container">

<h2><?php echo $book['title']; ?></h2>

<p><strong>Author:</strong> <?php echo $book['author']; ?></p>

<p><strong>Category:</strong> <?php echo $book['category_name']; ?></p>

<p><strong>Description:</strong></p>

<p><?php echo $book['description']; ?></p>

<h2>Price: ₹<?php echo $book['price']; ?></h2>

<p><strong>Stock:</strong> <?php echo $book['stock']; ?></p>

<a href="add_to_cart.php?id=<?php echo $book['id']; ?>">
    <input type="button" value="Add To Cart">
</a>

<br><br>

<a href="books.php">
    <input type="button" value="Back to Books">
</a>

</div>

<?php
include "includes/footer.php";
?>