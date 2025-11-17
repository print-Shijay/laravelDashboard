@extends ('layout.app')

@section('side')
<h1 class="fw-bold text-center" style="font-variant: small-caps;">Add Product</h1>
@endsection

@section('content')
<form action="{{ route('add-product') }}" method="POST">
     @csrf

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="name">Product Name</label>
            <input type="text" id="name" name="name" class="form-control">
            @error('name')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="category">Product Category</label>
            <input type="text" id="category" name="category" class="form-control">
            @error('category')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="description">Product Description</label>
        <textarea id="description" name="description" class="form-control"></textarea>
         @error('description')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
    </div>

    <div class="row mb-3">
        <div class="col-md-3">
            <label for="price">Product Price</label>
            <input type="number" id="price" name="price" class="form-control" step="0.01" min="0">
            @error('price')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label for="quantity">Product Quantity</label>
            <input type="number" id="quantity" name="quantity" class="form-control">
            @error('quantity')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label for="manufacturer">Product Manufacturer</label>
            <input type="text" id="manufacturer" name="manufacturer" class="form-control">
            @error('manufacturer')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label for="rating">Product Rating</label>
            <input type="number" id="rating" name="rating" class="form-control" step="0.1" min="0" max="5">
            @error('rating')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="active" name="active" value="1">
        <label class="form-check-label" for="active">Product Active</label>
    </div>

    <button type="submit" class="btn btn-primary">Add Product</button>
</form>
@endsection
