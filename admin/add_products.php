if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/".$image);

    mysqli_query($conn,"INSERT INTO products(name,price,category,image)
    VALUES('$name','$price','$category','$image')");

    echo "Product Added Successfully!";
}
<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Food Name"><br>

<input type="text" name="price" placeholder="Price"><br>

<input type="text" name="category" placeholder="Category"><br>

<input type="file" name="image"><br>

<button name="add">Add Product</button>

</form>