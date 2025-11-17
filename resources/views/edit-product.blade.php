@extends ('layout.app')

@section('side')
<h1 class="fw-bold text-center" style="font-variant: small-caps;">Edit Product</h1>
@endsection

@section('content')
<form action="{{ route('product-update') }}" method="POST">
     @csrf

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="name">Product Name</label>
            <input type="text" id="name" name="name" class="form-control" value={{$product[0]->name}}>
            @error('name')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="category">Product Category</label>
            <input type="text" id="category" name="category" class="form-control"  value={{$product[0]->category}}>
            @error('category')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="description">Product Description</label>
        <textarea id="description" name="description" class="form-control" >{{$product[0]->description}}</textarea>
         @error('description')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
    </div>

    <div class="row mb-3">
        <div class="col-md-3">
            <label for="price">Product Price</label>
            <input type="number" id="price" name="price" class="form-control" step="0.01" min="0"  value={{$product[0]->price}}>
            @error('price')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label for="quantity">Product Quantity</label>
            <input type="number" id="quantity" name="quantity" class="form-control"  value={{$product[0]->quantity}}>
            @error('quantity')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label for="manufacturer">Product Manufacturer</label>
            <input type="text" id="manufacturer" name="manufacturer" class="form-control"  value={{$product[0]->manufacturer}}>
            @error('manufacturer')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label for="rating">Product Rating</label>
            <input type="number" id="rating" name="rating" class="form-control" step="0.1" min="0" max="5"  value={{$product[0]->rating}}>
            @error('rating')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-check mb-3">

        @if ($product[0]->isActive)
            <input class="form-check-input" type="checkbox" id="active" name="active" value="1" checked>
            <label class="form-check-label" for="active">Product Active</label>
            @else
        <input class="form-check-input" type="checkbox" id="active" name="active" value="1">
        <label class="form-check-label" for="active">Product Active</label>
        @endif
    </div>

    <input type="hidden" value="{{ $product[0]->id }}" id="id" name="id">

    <button type="submit" class="btn btn-primary">Add Product</button>
</form>
@endsection
