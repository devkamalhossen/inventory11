@extends('layouts.admin.master')
@section('content')
<div class="container-xxl">
   <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
      <div class="flex-grow-1">
         <h4 class="fs-18 fw-semibold m-0">Dashboard</h4>
      </div>
   </div>
   <!-- start row -->
   <div class="container">
      <div class="row">
         <div class="col-md-6 col-lg-4">
            <div class="card mb-3" style="max-width: 300px;">
               <div class="row g-0">
                  <div class="col-md-4 d-flex align-items-center justify-content-center" style="height: 100px;">
                     <i data-feather="shopping-cart" class="img-fluid"></i>
                  </div>
                  <div class="col-md-8">
                     <div class="card-body">
                        <h5 class="card-title">Purchases</h5>
                        <p class="card-text"><strong class="text-muted">{{ \App\Models\Purchase::count() }}</strong></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-md-6 col-lg-4">
            <div class="card mb-3" style="max-width: 300px;">
               <div class="row g-0">
                  <div class="col-md-4 d-flex align-items-center justify-content-center" style="height: 100px;">
                     <i data-feather="corner-up-left" class="img-fluid"></i>
                  </div>
                  <div class="col-md-8">
                     <div class="card-body">
                        <h5 class="card-title">Purchases Return</h5>
                        <p class="card-text"><strong class="text-muted">{{ \App\Models\PurchaseReturn::count() }}</strong></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-md-6 col-lg-4">
            <div class="card mb-3" style="max-width: 300px;">
               <div class="row g-0">
                  <div class="col-md-4 d-flex align-items-center justify-content-center" style="height: 100px;">
                     <i data-feather="box" class="img-fluid"></i>
                  </div>
                  <div class="col-md-8">
                     <div class="card-body">
                        <h5 class="card-title">Stock</h5>
                        <p class="card-text"><strong class="text-muted">{{ \App\Models\Product::count() }}</strong></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-md-6 col-lg-4">
            <div class="card mb-3" style="max-width: 300px;">
               <div class="row g-0">
                  <div class="col-md-4 d-flex align-items-center justify-content-center" style="height: 100px;">
                     <i data-feather="shopping-bag" class="img-fluid"></i>
                  </div>
                  <div class="col-md-8">
                     <div class="card-body">
                        <h5 class="card-title">Sale</h5>
                        <p class="card-text"><strong class="text-muted">{{ \App\Models\Sale::count() }}</strong></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-md-6 col-lg-4">
            <div class="card mb-3" style="max-width: 300px;">
               <div class="row g-0">
                  <div class="col-md-4 d-flex align-items-center justify-content-center" style="height: 100px;">
                     <i data-feather="corner-up-left" class="img-fluid"></i>
                  </div>
                  <div class="col-md-8">
                     <div class="card-body">
                        <h5 class="card-title">Sale Return</h5>
                        <p class="card-text"><strong class="text-muted">{{ \App\Models\SaleReturn::count() }}</strong></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-md-6 col-lg-4">
            <div class="card mb-3" style="max-width: 300px;">
               <div class="row g-0">
                  <div class="col-md-4 d-flex align-items-center justify-content-center" style="height: 100px;">
                     <i data-feather="package" class="img-fluid"></i>
                  </div>
                  <div class="col-md-8">
                     <div class="card-body">
                        <h5 class="card-title">Products</h5>
                        <p class="card-text"><strong class="text-muted">{{ \App\Models\Product::count() }}</strong></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- end row -->
  
</div>
@endsection