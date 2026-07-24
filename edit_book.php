<?php
include "../includes/db.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM books WHERE id='$id'");
$book = mysqli_fetch_assoc($result);

$message = "";

if(isset($_POST['update_book']))
{
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $price = $_POST['price'];
    $description = trim($_POST['description']);
    $category_id = $_POST['category_id'];
    $stock = $_POST['stock'];

    $sql = "UPDATE books SET
            title='$title',
            author='$author',
            price='$price',
            description='$description',
            category_id='$category_id',
            stock='$stock'
            WHERE id='$id'";

    if(mysqli_query($conn, $sql))
    {
        header("Location: books.php");
        exit();
    }
    else
    {
        $message = "Error updating book!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

<h2>Edit Book</h2>

<p style="color:red;"><?php echo $message; ?></p>

<form method="POST">

<label>Book Title</label>
<input type="text" name="title" value="<?php echo $book['title']; ?>" required>

<label>Author</label>
<input type="text" name="author" value="<?php echo $book['author']; ?>" required>

<label>Price</label>
<input type="number" step="0.01" name="price" value="<?php echo $book['price']; ?>" required>

<label>Description</label>
<textarea name="description" rows="4"><?php echo $book['description']; ?></textarea>

<label>Category</label>

<select name="category_id">

<?php
$categories = mysqli_query($conn, "SELECT * FROM categories");

while($cat = mysqli_fetch_assoc($categories))
{
    $selected = ($cat['id'] == $book['category_id']) ? "selected" : "";

    echo "<option value='".$cat['id']."' $selected>".$cat['category_name']."</option>";
}
?>

</select>

<label>Stock</label>
<input type="number" name="stock" value="<?php echo $book['stock']; ?>" required>

<input type="submit" name="update_book" value="Update Book">

</form>

</div>

</body>
</html>