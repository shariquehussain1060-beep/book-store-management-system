<?php
include "../includes/db.php";

$message = "";

if(isset($_POST['add_book']))
{
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $price = $_POST['price'];
    $description = trim($_POST['description']);
    $category_id = $_POST['category_id'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO books(title, author, price, description, category_id, stock)
            VALUES('$title','$author','$price','$description','$category_id','$stock')";

    if(mysqli_query($conn, $sql))
    {
        $message = "Book Added Successfully!";
    }
    else
    {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

<h2>Add New Book</h2>

<p style="color:green;"><?php echo $message; ?></p>

<form method="POST">

<label>Book Title</label>
<input type="text" name="title" required>

<label>Author</label>
<input type="text" name="author" required>

<label>Price</label>
<input type="number" step="0.01" name="price" required>

<label>Description</label>
<textarea name="description" rows="4" style="width:100%;padding:10px;"></textarea>

<label>Category</label>

<select name="category_id" style="width:100%;padding:10px;" required>

<?php
$result = mysqli_query($conn, "SELECT * FROM categories");

while($row = mysqli_fetch_assoc($result))
{
    echo "<option value='".$row['id']."'>".$row['category_name']."</option>";
}
?>

</select>

<label>Stock</label>
<input type="number" name="stock" required>

<input type="submit" name="add_book" value="Add Book">

</form>

</div>

</body>
</html>