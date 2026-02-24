@extends('layouts.admin.master')
@section('content')
<div class="content d-flex flex-column flex-column-fluid">
   <div class="d-flex flex-column-fluid">
      <div class="container-fluid my-4">
         <div class="d-md-flex align-items-center justify-content-between">
            <h3 class="mb-0">Update Product</h3>
            <div class="text-end mt-4 mt-md-0"><a class="btn btn-outline-primary" href="{{ route('list_product') }}">Back</a></div>
         </div>
         <div class="card">
            <div class="card-body">
               <form action="{{ route('update_product',$editData->id) }}" method="post" enctype="multipart/form-data">
                  @csrf
                  <div class="row">
                     <div class="col-xl-8">
                        <div class="card">
                           <div class="row">
                              <div class="col-md-6 mb-3">
                                 <label class="form-label">Name:  <span class="text-danger">*</span></label>
                                 <input type="text" name="name" placeholder="Enter Name" class="form-control" value="{{$editData->name}}">
                                 @error('name')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                              </div>
                              <div class="col-md-6 mb-3">
                                 <label class="form-label">Code: <span class="text-danger">*</span></label>
                                 <input type="text" name="code" class=" form-control" placeholder="Enter Code" value="{{$editData->code}}">
                                 @error('code')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                              </div>
                              <div class="col-md-6 mb-3">
                                 <div class="form-group w-100">
                                    <label class="form-label" for="formBasic">Product Category : <span class="text-danger">*</span></label>
                                    <select name="category_id" id="category_id" class="form-control">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ $category->id == $editData->category_id? 'selected' : ''}}>{{ $category->name }}</option>
                                    @endforeach
                                    </select>

                                    @error('category_id')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                 </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                 <div class="form-group w-100">
                                    <label class="form-label" for="formBasic">Brand : <span class="text-danger">*</span></label>
                                    <select class="form-select" id="brand_id" name="brand_id" value="{{$editData->brand_id}}">
                                    <option></option>
                                    @foreach($brands as $item)
                                    <option value="{{ $item->id }}" {{$item->id == $editData->brand_id? 'selected' : ''}}>{{ $item->name }}</option>
                                    @endforeach
                                    </select>

                                    @error('brand_id')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                 </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                 <label class="form-label">Product Price: </label>
                                 <input type="text" name="price" class="form-control" placeholder="Enter product price" value="{{$editData->price}}">
                                 @error('price')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                              </div>


                              <div class="col-md-6 mb-3">
                                 <label class="form-label">Stock Alert: <span class="text-danger">*</span></label>
                                 <input type="number" name="stock_alert" class="form-control" placeholder="Enter Stock Alert" min="0" required readonly value="{{$editData->stock_alert}}">
                                 <!-- <small class="text-danger" id="alert-msg">⚠️ Stock alert set to the same as the quantity.</small> -->
                                 @error('stock_alert')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                              </div>

                              <div class="col-md-12">
                                 <label class="form-label">Notes: </label>
                                 <textarea class="form-control" name="note" rows="3" placeholder="Enter Notes">
                                    {{ $editData->note }}
                                 </textarea>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-4">
                    
                    <div class="card">
                        <label class="form-label">Multiple Image: <span class="text-danger">*</span></label>
                        <div class="mb-3">
                              <input name="image[]" accept=".png, .jpg, .jpeg" multiple type="file" id="multiImg" class="upload-input-file form-control">
                        </div>
                        @error('image')
                              <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <div class="row" id="preview_img">
                              @if(isset($editData) && $editData->images->count() > 0)
                              @foreach($editData->images as $img)
                                    <div class="col-md-3 mb-2">
                                    <img src="{{ asset('storage/' . $img->image) }}" alt="Product Image" class="img-thumbnail">
                                    <!-- Optional: checkbox to remove this image -->
                                    <div class="form-check mt-1">
                                          <input class="form-check-input" type="checkbox" name="remove_images[]" value="{{ $img->id }}" id="remove_image_{{ $img->id }}">
                                          <label class="form-check-label" for="remove_image_{{ $img->id }}">Remove</label>
                                    </div>
                                    </div>
                              @endforeach
                              @endif
                        </div>
                        </div>


                        <div>
                           <div class="col-md-12 mb-3">
                              <h4 class="text-center">Add Stock : </h4>
                           </div>
                           <div class="col-md-12 mb-3">
                              <div class="form-group w-100">
                                 <label class="form-label" for="formBasic">Warehouse : <span class="text-danger">*</span></label>
                             

                                 <select class="form-select" id="warehouse_id" name="warehouse_id" value="{{$editData->warehouse_id}}">
                                    <option></option>
                                    @foreach($warehouses as $item)
                                    <option value="{{ $item->id }}" {{$item->id == $editData->warehouse_id? 'selected' : ''}}>{{ $item->name }}</option>
                                    @endforeach
                                 </select>
                              
                                 @error('warehouse_id')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                              </div>
                           </div>
                           <div class="col-md-12 mb-3">
                              <div class="form-group w-100">
                                 <label class="form-label" for="formBasic">Supplier : <span class="text-danger">*</span></label>
                              

                                 <select class="form-select" id="supplier_id" name="supplier_id" value="{{$editData->supplier_id}}">
                                    <option></option>
                                    @foreach($suppliers as $item)
                                    <option value="{{ $item->id }}" {{$item->id == $editData->supplier_id? 'selected' : ''}}>{{ $item->name }}</option>
                                    @endforeach
                                 </select>

                                 @error('supplier_id')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                              </div>
                        </div>

                        <div class="col-md-12 mb-3">
                        <label class="form-label">Product Quantity: <span class="text-danger">*</span></label>
                        <input type="number" name="product_qty" class="form-control" placeholder="Enter Product Quantity" min="1" value="{{ $editData->product_qty}}">
                        @error('product_qty')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                        </div>

                        <div class="col-md-12">
                        <div class="form-group w-100">
                              <label class="form-label" for="status">Status : <span class="text-danger">*</span></label>
                              <select name="status" id="status" class="form-control form-select" required>
                              <option value="">Select Status</option>
                              <option value="Received" {{ (isset($editData->status) && $editData->status == 'Received') ? 'selected' : '' }}>Received</option>
                              <option value="Pending" {{ (isset($editData->status) && $editData->status == 'Pending') ? 'selected' : '' }}>Pending</option>
                              <option value="Ordered" {{ (isset($editData->status) && $editData->status == 'Ordered') ? 'selected' : '' }}>Ordered</option>
                              </select>
                        </div>
                        </div>

                        </div>
                     </div>
                     <div class="col-xl-12">
                        <div class="d-flex mt-5 justify-content-start">
                           <button class="btn btn-primary me-3" type="submit">Update</button>
                           <a class="btn btn-secondary" href="{{ route('list_product') }}">Cancel</a>
                        </div>
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- 
<script>
document.addEventListener('DOMContentLoaded', function () {
    const productInput = document.querySelector('input[name="product_qty"]');
    const alertInput = document.querySelector('input[name="stock_alert"]');
    const alertMsg = document.getElementById('alert-msg');

    // Quantity input er value change hole automatic same value set hobe
    productInput.addEventListener('input', function () {
        let qty = parseInt(this.value);
        if (!isNaN(qty) && qty > 0) {
            alertInput.value = qty; // stock_alert = product_qty
            alertMsg.textContent = `✅ Stock alert set to ${qty}.`;
            alertMsg.classList.remove('text-danger');
            alertMsg.classList.add('text-success');
        } else {
            alertInput.value = '';
            alertMsg.textContent = '⚠️ Please enter a valid quantity.';
            alertMsg.classList.remove('text-success');
            alertMsg.classList.add('text-danger');
        }
    });
});
</script> -->



@endsection