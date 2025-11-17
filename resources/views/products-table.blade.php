<table class="table">
    <thead>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->description }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->quantity }}</td>
                <td>
                    <a href="{{ route('product-show', $product->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('product-edit', $product->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <a href="{{ route('product-delete', $product->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No products found</td>
            </tr>
        @endforelse
    </tbody>
</table>


@foreach ($products as $product)
    <div class="modal fade" id="productModal{{ $product->id }}" tabindex="-1" aria-labelledby="productModalLabel{{ $product->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productModalLabel{{ $product->id }}">{{ $product->name }} Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>ID:</strong> {{ $product->id }}</p>
                    <p><strong>Name:</strong> {{ $product->name }}</p>
                    <p><strong>Category:</strong> {{ $product->category }}</p>
                    <p><strong>Description:</strong> {{ $product->description }}</p>
                    <p><strong>Price:</strong> {{ $product->price }}</p>
                    <p><strong>Quantity:</strong> {{ $product->quantity }}</p>
                    <p><strong>Manufacturer:</strong> {{ $product->manufacturer }}</p>
                    <p><strong>Rating:</strong> {{ $product->rating }}</p>
                    <p><strong>Created At:</strong> {{ $product->created_at }}</p>
                    <p><strong>Updated At:</strong> {{ $product->updated_at }}</p>
                    <p><strong>Is Active:</strong> {{ $product->isActive ? 'Yes' : 'No' }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endforeach


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        // Intercept the click on the "View" button
        $('.btn-info').on('click', function(e) {
            e.preventDefault(); // Prevent default navigation

            // Extract the product ID from the href
            var productId = $(this).attr('href').split('/').pop();

            // Construct the modal ID
            var modalId = '#productModal' + productId;

            // Show the modal
            $(modalId).modal('show');
        });
    });
</script>
