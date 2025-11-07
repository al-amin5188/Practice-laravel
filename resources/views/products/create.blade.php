<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="css/new.css">
</head>
<body>
    <h1>Add Product</h1>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf 
        <input type="text" name="name" placeholder="Name"><br><br>
        <textarea name="description" placeholder="Description"></textarea><br><br>
        <input type="text" name="price" placeholder="Price"><br><br>
        <button type="submit">Save</button>
    </form>
    <a href="{{ route('products.index') }}">Back</a>
</body>
</html>