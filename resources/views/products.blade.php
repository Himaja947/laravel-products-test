<!DOCTYPE html>
<html>
<head>
    <title>Product Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="p-4">

<div class="container">
    <h2 class="mb-4 text-center">Product Entry Form</h2>

    <form id="productForm">
        @csrf
        <div class="row mb-3">
            <div class="col-md-4">
                <input type="text" name="product_name" class="form-control" placeholder="Product Name" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="quantity" class="form-control" placeholder="Quantity" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="price" class="form-control" placeholder="Price" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Add</button>
            </div>
        </div>
    </form>

    <table class="table table-bordered mt-4">
        <thead>
        <tr>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Price per Item</th>
            <th>Date Time</th>
            <th>Total Value</th>
            <th>Edit</th>
        </tr>
        </thead>
        <tbody id="productTable">
        @foreach($products as $index => $product)
            <tr data-index="{{ $index }}">
                <td>{{ $product['product_name'] }}</td>
                <td>{{ $product['quantity'] }}</td>
                <td>{{ $product['price'] }}</td>
                <td>{{ $product['datetime'] }}</td>
                <td>{{ $product['total_value'] }}</td>
                <td><button class="btn btn-sm btn-warning editBtn">Edit</button></td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <td colspan="4" class="text-end"><strong>Total:</strong></td>
            <td colspan="2"><strong id="totalValue">{{ $total }}</strong></td>
        </tr>
        </tfoot>
    </table>
</div>

<script>
$(function () {
    $('#productForm').submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('products.store') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function (res) {
                if (res.success) {
                    location.reload();
                }
            }
        });
    });

    $('.editBtn').click(function () {
        let row = $(this).closest('tr');
        let index = row.data('index');
        let name = row.find('td:eq(0)').text();
        let qty = row.find('td:eq(1)').text();
        let price = row.find('td:eq(2)').text();

        let newName = prompt('Edit Product Name', name);
        let newQty = prompt('Edit Quantity', qty);
        let newPrice = prompt('Edit Price', price);

        if (newName && newQty && newPrice) {
            $.ajax({
                url: "{{ route('products.update') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    index: index,
                    product_name: newName,
                    quantity: newQty,
                    price: newPrice
                },
                success: function (res) {
                    if (res.success) {
                        location.reload();
                    }
                }
            });
        }
    });
});
</script>

</body>
</html>
