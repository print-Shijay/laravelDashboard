@extends ('layout.app')

@section('side')
<h1 class="fw-bold text-center" style="font-variant: small-caps;">Product</h1>
<hr class="my-1">
<a href="{{ route('add-product-form') }}" class="nav-link mt-5 text-center border border-dark  p-3 bg-light">Add Product</a>
<div class="input-group mt-3">
    <input type="text" id="search" class="form-control" placeholder="Search product...">
    <button class="btn btn-outline-secondary" type="button">Search</button>
</div>
<hr class="my-3">

<div class="input-group mt-3">
    <input type="number" id="min-price" class="form-control" placeholder="Min price">
    <input type="number" id="max-price" class="form-control" placeholder="Max price">
</div>

<div class="input-group mt-3">
    <select id="category-filter" class="form-select">
        <option value="">All Categories</option>
        @foreach($category as $ct)
            <option value="{{ $ct }}">{{ $ct }}</option>
        @endforeach
    </select>
</div>


@endsection


@section('content')


<div id="products-table">
    @include('products-table')
</div>

@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
   function fetchProducts() {
        let query = $('#search').val();
        let minPrice = $('#min-price').val();
        let maxPrice = $('#max-price').val();
        let category = $('#category-filter').val();

        $.ajax({
            url: "{{ route('search') }}",
            type: "GET",
            data: {
                search: query,
                min_price: minPrice,
                max_price: maxPrice,
                category: category
            },
            success: function(data) {
                $('#products-table').html(data);
            }
        });
    }

    // Trigger when search input changes
    $('#search').on('input', fetchProducts);

    // Trigger when min/max price changes
    $('#min-price, #max-price').on('input', fetchProducts);

    // Trigger when category dropdown changes
    $('#category-filter').on('change', fetchProducts);
});
</script>
