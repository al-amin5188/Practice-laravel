<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="css/new.css">
</head>
<body>
    <h1>Edit Product</h1>
    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf 
        @method('PUT')
        <input type="text" name="name" value="{{ $product->name }}"><br><br>
        <textarea name="description" >{{ $product->description }}</textarea><br><br>
        <input type="text" name="price" value="{{ $product->price }}"><br><br>
        <button type="submit">Update</button>
    </form>
    <a href="{{ route('products.index') }}">Back</a>
</body>
</html>