<!DOCTYPE html>
<html>
<head>
    <title>Products Table</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>

    <h1>Products Table</h1>

    <table id="products-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price ($)</th>
            </tr>
        </thead>
        <tbody>
            <!-- Data will be inserted here -->
        </tbody>
    </table>

    <script>
        axios.get('/product')
            .then(response => {
                const products = response.data;
                const tbody = document.querySelector('#products-table tbody');

                products.forEach(product => {
                    const tr = document.createElement('tr');

                    tr.innerHTML = `
                        <td>${product.id}</td>
                        <td>${product.name}</td>
                        <td>${product.description || '-'}</td>
                        <td>${product.price}</td>
                    `;

                    tbody.appendChild(tr);
                });
            })
            .catch(error => {
                console.error('API Error:', error);
                alert('Failed to load products!');
            });
    </script>

</body>
</html>
