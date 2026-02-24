@extends('layouts.admin.master')
@section('content')
<div class="page-wrapper">
   <div class="page-content m-2">
      <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
         <div class="breadcrumb-title pe-3">Product Details</div>
      </div>

      <hr>
      <div class="card">
         <div class="card-body">
            <div class="row">
                <!-- Product Images -->
                <div class="col-md-5">
                    <h5 class="mb-3">Product Images</h5>
                    <div class="d-flex flex-wrap">
                        @forelse ($product->images as $image)
                            <img src="{{ asset('storage/' . $image->image) }}" alt="Product Image" class="me-2 mb-2" width="100" height="100" style="object-fit: cover; border: 1px solid #ddd; border-radius: 5px;">
                        @empty
                            <p>No images available</p>
                        @endforelse
                    </div>
                </div>

                <!-- Product Details -->
                <div class="col-md-7">
                    <h5 class="mb-3">Product Information</h5>
                    <ul class="list-group">
                        <li class="list-group-item"><strong>Name:</strong> {{ $product->name }}</li>
                        <li class="list-group-item"><strong>Warehouse:</strong> {{ $product->warehouse->name }}</li>
                        <li class="list-group-item"><strong>Supplier:</strong> {{ $product->supplier->name }}</li>
                        <li class="list-group-item"><strong>Category:</strong> {{ $product->category->name ?? 'N/A' }}</li>
                        <li class="list-group-item"><strong>Brand:</strong> {{ $product->brand->name ?? 'N/A' }}</li>
                        <li class="list-group-item"><strong>Price:</strong> ${{ $product->price }} | <strong>Code:</strong> {{ $product->code }}</li>
                        <li class="list-group-item"><strong>Stock Alert:</strong> {{ $product->stock_alert }} | <strong>Product qty:</strong> {{ $product->product_qty }}</li>
                        <li class="list-group-item"><strong>Status:</strong> {{ $product->status }}</li>
                        <li class="list-group-item"><strong>Created On:</strong> {{ \Carbon\Carbon::parse($product->created_at)->format('F Y') }}</li>
                        <li class="list-group-item"><strong>Note:</strong> {{ $product->note }}</li>
                    </ul>
                </div>
            </div>
         </div>
      </div>
      
      <div class="mt-3">
         <a href="{{ route('list_product') }}" class="btn btn-secondary">Back to Products</a>
      </div>
   </div>
</div>
@endsection
