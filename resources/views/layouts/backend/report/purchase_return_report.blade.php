@extends('layouts.admin.master')
@section('content')

<div class="page-wrapper">
   <div class="page-content m-2">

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
      </div>
    </div>
    <!-- end count section  -->


      <div class="card">
            <!-- nav start  -->
            <nav class="navbar navbar-expand-lg bg-dark">
                  <div class="container-fluid">
                  <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav">
                        <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('view_report') }}">Purchase</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link purchase-return-tab" href="{{ route('purchase_return_report') }}">Purchase Return</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{ route('sale_report') }}">Sale</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{ route('sale_return_report') }}">Sale Return</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{ route('stock_report') }}">Stock</a>
                        </li>
                        </ul>
                  </div>
                  </div>
            </nav>
            <!-- nav end  -->

         <div class="card-body">
            <div class="table-responsive">
               <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5">
                 
                  <div class="row">
                     <div class="col-sm-12">
                        <table id="example" class="table table-striped table-bordered dataTable" style="width: 100%;" role="grid" aria-describedby="example_info">
                           <thead>
                              <tr role="row">
                                 <th>ID</th>
                                 <th>Date</th>
                                 <th>Supplier</th>
                                 <th>Warehouse</th>
                                 <th>Products</th>
                                 <th>Quantity</th>
                                 <th>Unit Price</th>
                                 <th>Status</th>
                                 <th>Grand Total</th>
                              </tr>
                           </thead>
                           <tbody>
                           @foreach($returnPurchases as $purchase)
                              @foreach($purchase->purchaseItems as $item)
                              <tr>
                                    <td>{{ $purchase->id }}</td>
                                    <td>{{ $purchase->date }}</td>
                                    <td>{{ $purchase->supplier->name ?? 'N/A' }}</td>
                                    <td>{{ $purchase->warehouse->name ?? 'N/A' }}</td>
                                    <td>{{ $item->product->name ?? 'N/A' }}</td>
                                    <td>{{ $item->quantity ?? 'N/A' }}</td>
                                    <td>{{ number_format($item->net_unit_cost, 2) }}</td>
                                    <td>{{ $purchase->status }}</td>
                                    <td>{{ number_format($purchase->grand_total, 2) }}</td>
                              </tr>
                              @endforeach
                            @endforeach
                           </tbody>
                        </table>
                        {{--{{ $allData->links('pagination_link') }}--}}
                     </div>
                  </div>
                 
               </div>
            </div>
         </div>

      </div>
   </div>
</div>


@endsection