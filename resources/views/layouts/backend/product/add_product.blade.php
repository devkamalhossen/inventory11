@extends('layouts.admin.master')
@section('content')
<div class="content d-flex flex-column flex-column-fluid">
   <div class="d-flex flex-column-fluid">
      <div class="container-fluid my-4">
         <div class="d-md-flex align-items-center justify-content-between">
            <h3 class="mb-0">Create Product</h3>
            <div class="text-end mt-4 mt-md-0"><a class="btn btn-outline-primary" href="{{ route('list_product') }}">Back</a></div>
         </div>
         <div class="card">
            <div class="card-body">
               <form action="{{ route('store_product') }}" method="post" enctype="multipart/form-data">
                  @csrf
                  <div class="row">
                     <div class="col-xl-8">
                        <div class="card">
                           <div class="row">
                              <div class="col-md-6 mb-3">
                                 <label class="form-label">Name:  <span class="text-danger">*</span></label>
                                 <input type="text" name="name" placeholder="Enter Name" class="form-control">
                                 @error('name')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                              </div>
                              <div class="col-md-6 mb-3">
                                 <label class="form-label">Code: <span class="text-danger">*</span></label>
                                 <input type="text" name="code" class=" form-control" placeholder="Enter Code">
                                 @error('code')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                              </div>
                              <div class="col-md-6 mb-3">
                                 <div class="form-group w-100">
                                    <label class="form-label" for="formBasic">Product Category : <span class="text-danger">*</span></label>
                                    <select name="category_id" id="category_id" class="form-control form-select">
                                       <option value="">Select Category</option>
                                       @foreach ($categories as $item)
                                       <option value="{{ $item->id }}">{{ $item->name }}</option>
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
                                    <select name="brand_id" id="brand_id" class="form-control form-select">
                                       <option value="">Select Brand</option>
                                       @foreach ($brands as $item)
                                       <option value="{{ $item->id }}">{{ $item->name }}</option>
                                       @endforeach
                                    </select>
                                    @error('brand_id')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                 </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                 <label class="form-label">Product Price: </label>
                                 <input type="text" name="price" class="form-control" placeholder="Enter product price">
                                 @error('price')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                              </div>


                              <div class="col-md-6 mb-3">
                                 <label class="form-label">Stock Alert: <span class="text-danger">*</span></label>
                                 <input type="number" name="stock_alert" class="form-control" placeholder="Enter Stock Alert" min="0" required>
                                 @error('stock_alert')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                              </div>

                              <div class="col-md-12">
                                 <label class="form-label">Notes: </label>
                                 <textarea class="form-control" name="note" rows="3" placeholder="Enter Notes"></textarea>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-4">
                        <div class="card">
                           <label class="form-label">Multiple Image: <span class="text-danger">*</span></label>
                           <div class="mb-3">
                              <input name="image[]" accept=".png, .jpg, .jpeg" multiple="" type="file" id="multiImg" class="upload-input-file form-control">
                           </div>
                              @error('image')
                              <span class="text-danger">{{ $message }}</span>
                              @enderror
                           <div class="row" id="preview_img"></div>
                        </div>
                        <div>
                           <div class="col-md-12 mb-3">
                              <h4 class="text-center">Add Stock : </h4>
                           </div>
                           <div class="col-md-12 mb-3">
                              <div class="form-group w-100">
                                 <label class="form-label" for="formBasic">Warehouse : <span class="text-danger">*</span></label>
                                 <select name="warehouse_id" id="warehouse_id" class="form-control form-select">
                                    <option value="">Select Warehouse</option>
                                    @foreach ($warehouses as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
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
                                 <select name="supplier_id" id="supplier_id" class="form-control form-select">
                                    <option value="">Select Supplier</option>
                                    @foreach ($suppliers as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                 </select>
                                 @error('supplier_id')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                              </div>
                           </div>

                           <div class="col-md-12 mb-3">
                              <label class="form-label">Product Quantity: <span class="text-danger">*</span></label>
                              <input type="number" name="product_qty" class="form-control" placeholder="Enter Product Quantity" min="1" required>
                              @error('product_qty')
                              <span class="text-danger">{{ $message }}</span>
                              @enderror
                           </div>

                           <div class="col-md-12">
                              <div class="form-group w-100">
                                 <label class="form-label" for="formBasic">Status : <span class="text-danger">*</span></label>
                                 <select name="status" id="status" class="form-control form-select">
                                    <option value="">Received</option>
                                    <option value="Received">Received</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Ordered">Ordered</option>
                                 </select>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-12">
                        <div class="d-flex mt-5 justify-content-start">
                           <button class="btn btn-primary me-3" type="submit">Save</button>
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


<!-- <script>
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