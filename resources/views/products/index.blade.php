<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products Management</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
  <h1>Products Management</h1>

  <form action="{{ url('/products') }}" method="POST" class="product-form">
    @csrf
    
    <div class="form-group">
      <label for="name">Product Name:</label>
      <input type="text" id="name" name="name123" placeholder="Enter product name..." required>
    </div>
    
    <div class="form-group">
      <label for="price">Price:</label>
      <input type="text" id="price" name="price123" placeholder="Enter price..." required>
    </div>
    
    <button type="submit" class="btn btn-primary">Add Product</button>
  </form>

  <div class="table-responsive">
    <table class="product-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Price</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($items as $item)
        <tr>
          <td>{{ $item->id }}</td>
          <td style="font-weight: 500;">{{ $item->name }}</td>
          <td>{{ is_numeric($item->price) ? '$' . number_format((float)$item->price, 2) : $item->price }}</td>
          <td class="action-buttons">
            <a href="/products/{{ $item->id }}/edit" class="btn btn-edit">Edit</a>
            <form action="/products/{{ $item->id }}" method="POST" style="margin: 0;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-delete">Delete</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

</body>
</html>