@extends('layouts.admin.master')
@section('content')

<div class="content d-flex flex-column flex-column-fluid">
   <div class="d-flex flex-column-fluid">
      <div class="container-fluid my-4">
         <div class="d-md-flex align-items-center justify-content-between">
            <h3 class="mb-0">Sales Return Details</h3>
            <div class="text-end my-2 mt-md-0">
                <a class="btn btn-outline-primary" href="{{ route('view_sale_return') }}">Back</a>
            </div>
         </div>
         <div class="card">
            <div class="card-body">
                  <div class="row">
                        <!-- customer Info -->
                        <div class="col-md-4">
                              <div class="card">
                                    <div class="card-body">
                                          <div class="card-header bg-light">Customer Info</div>
                                          <p class="mt-2"><strong>Name:</strong> {{ $sales->customer->name }}</p>
                                          <p><strong>Email:</strong> {{ $sales->customer->email }}</p>
                                          <p><strong>Phone:</strong> {{ $sales->customer->phone }}</p>
                                    </div>
                              </div>
                        </div>

                        <!-- Company Info -->
                        <div class="col-md-4">
                              <div class="card">
                                    <div class="card-body">
                                          <div class="card-header bg-light">Company Info</div>
                                          <p class="mt-2"><strong>Warehouse:</strong> {{ $sales['warehouse']['name'] }}</p>
                                    </div>
                              </div>
                        </div>

                        <!-- sales Info -->
                        <div class="col-md-4">
                              <div class="card">
                                    <div class="card-body">
                                          <div class="card-header bg-light">Sales Info</div>
                                          <p class="mt-2"><strong>Sales Date:</strong> {{ $sales->date }}</p>
                                          <p><strong>Status:</strong> {{ $sales->status }}</p>
                                          <p><strong>Grand Total:</strong> {{ number_format($sales->grand_total, 2) }}</p>
                                          <p><strong>Due Amount:</strong> {{ number_format($sales->due_amount, 2) }}</p>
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
                                                      @foreach($sales->saleReturnItems as $key => $item)
                                                      <tr>
                                                            <td>{{ $key + 1 }}</td>
                                                            <td>{{ $item->product->name }}</td>
                                                            <td>{{ $item->quantity }}</td>
                                                            <td>{{ number_format($item->net_unit_cost, 2) }}</td>
                                                            <td>{{ number_format($item->discount, 2) }}</td>
                                                            <td>{{ number_format($item->subtotal, 2) }}</td>
                                                      </tr>
                                                      @endforeach
                                                      <tr>
                                                            <td colspan="5" style="text-align: right;"><strong>Paid Amount:</strong></td>
                                                            <td>{{ number_format($sales->paid_amount, 2) }}</td>
                                                      </tr>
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
