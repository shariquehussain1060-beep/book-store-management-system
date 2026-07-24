<?php
include "includes/db.php";
include "includes/header.php";

$result = mysqli_query($conn,"
SELECT books.*, categories.category_name
FROM books
LEFT JOIN categories
ON books.category_id = categories.id
ORDER BY books.id DESC
");
?>

<div class="book-container">

<?php while($book = mysqli_fetch_assoc($result)){ ?>

<div class="book-card">

<h3><?php echo $book['title']; ?></h3>

<p><strong>Author:</strong> <?php echo $book['author']; ?></p>

<p><strong>Category:</strong> <?php echo $book['category_name']; ?></p>

<p><?php echo substr($book['description'],0,100); ?>...</p>

<h2>₹<?php echo $book['price']; ?></h2>

<a class="btn-view"
href="book_details.php?id=<?php echo $book['id']; ?>">
View Details
</a>

</div>

<?php } ?>

</div>

<?php
include "includes/footer.php";
?>