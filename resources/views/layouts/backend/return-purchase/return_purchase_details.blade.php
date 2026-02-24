@extends('layouts.admin.master')
@section('content')

<div class="content d-flex flex-column flex-column-fluid">
   <div class="d-flex flex-column-fluid">
      <div class="container-fluid my-4">
         <div class="d-md-flex align-items-center justify-content-between">
            <h3 class="mb-0">Return Purchase Details</h3>
            <div class="text-end my-2 mt-md-0">
                <a class="btn btn-outline-primary" href="{{ route('view_purchase_return') }}">Back</a>
            </div>
         </div>
         <div class="card">
            <div class="card-body">
                  <div class="row">
                        <!-- Supplier Info -->
                        <div class="col-md-4">
                              <div class="card">
                                    <div class="card-body">
                                          <div class="card-header bg-light">Supplier Info</div>
                                          <p class="mt-2"><strong>Name:</strong> {{ $purchase->supplier->name }}</p>
                                          <p><strong>Email:</strong> {{ $purchase->supplier->email }}</p>
                                          <p><strong>Phone:</strong> {{ $purchase->supplier->phone }}</p>
                                    </div>
                              </div>
                        </div>

                        <!-- Company Info -->
                        <div class="col-md-4">
                              <div class="card">
                                    <div class="card-body">
                                          <div class="card-header bg-light">Company Info</div>
                                          <p class="mt-2"><strong>Warehouse:</strong> {{ $purchase['warehouse']['name'] }}</p>
                                    </div>
                              </div>
                        </div>

                        <!-- Purchase Info -->
                        <div class="col-md-4">
                              <div class="card">
                                    <div class="card-body">
                                          <div class="card-header bg-light">Purchase Info</div>
                                          <p class="mt-2"><strong>Purchase Date:</strong> {{ $purchase->date }}</p>
                                          <p><strong>Status:</strong> {{ $purchase->status }}</p>
                                          <p><strong>Grand Total:</strong> {{ number_format($purchase->grand_total, 2) }}</p>
                                    </div>
                              </div>
                        </div>
                  </div>

                  <!-- Order Summary -->
                  <div class="row mt-4">
                        <div class="col-md-12">
                              <div class="card">
                                    <div class="card-header bg-light">Order Summary</div>
                                    <div class="card-body">
                                          <table class="table table-bordered">
                                                <thead>
                                                      <tr>
                                                            <th>#</th>
                                                            <th>Product Name</th>
                                                            <th>Quantity</th>
                                                            <th>Net Unit Cost</th>
                                                            <th>Discount</th>
                                                            <th>Subtotal</th>
                                                      </tr>
                                                </thead>
                                                <tbody>
                                                      @foreach($purchase->purchaseItems as $key => $item)
                                                      <tr>
                                                            <td>{{ $key + 1 }}</td>
                                                            <td>{{ $item->product->name }}</td>
                                                            <td>{{ $item->quantity }}</td>
                                                            <td>{{ number_format($item->net_unit_cost, 2) }}</td>
                                                            <td>{{ number_format($item->discount, 2) }}</td>
                                                            <td>{{ number_format($item->subtotal, 2) }}</td>
                                                      </tr>
                                                      @endforeach
                                                </tbody>
                                          </table>
                                    </div>
                              </div>
                        </div>
                  </div>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection
