@extends('layouts.admin.master')
@section('content')

<div class="content d-flex flex-column flex-column-fluid">
   <div class="d-flex flex-column-fluid">
      <div class="container-fluid my-4">
         <div class="d-md-flex align-items-center justify-content-between">
            <h3 class="mb-0">Transfer Details</h3>
            <div class="text-end my-2 mt-md-0">
                <a class="btn btn-outline-primary" href="{{ route('view_transfer') }}">Back</a>
            </div>
         </div>
         <div class="card">
            <div class="card-body">
                  <div class="row">
                        <!-- Transfer Info -->
                        <div class="col-md-4">
                              <div class="card">
                                    <div class="card-body">
                                    <h5 class="card-title">Transfer ID: {{ $transfer->id }}</h5>
                                    <p class="card-text">
                                    <strong>Date:</strong> {{ $transfer->date }}<br>
                                    <strong>Status:</strong> {{ $transfer->status }}<br>
                                    <strong>Notes:</strong> {{ $transfer->note }}<br>
                                    </p>
                                    </div>
                              </div>
                        </div>

                        <!-- Warehouse Info -->
                        <div class="col-md-4">
                              <div class="card">
                                    <div class="card-body">
                                    <h5 class="card-title">From Warehouse</h5>
                                    <p class="card-text">
                                    <strong>Warehouse Name:</strong> {{ $transfer->fromWarehouse->name ?? 'N/A' }}<br>
                                    <strong>Warehouse ID:</strong> {{ $transfer->fromWarehouse->id ?? 'N/A' }}<br>
                                    </p>
                                    </div>
                              </div>
                        </div>

                        <!-- Product Info -->
                        <div class="col-md-4">
                              <div class="card">
                                    <div class="card-body">
                                    <h5 class="card-title">To Warehouse</h5>
                                    <p class="card-text">
                                    <strong>Warehouse Name:</strong> {{ $transfer->toWarehouse->name ?? 'N/A' }}<br>
                                    <strong>Warehouse ID:</strong> {{ $transfer->toWarehouse->id ?? 'N/A' }}<br>
                                    </p>
                                    </div>
                              </div>
                        </div>

                        <!-- Transfer Items -->
                        <div class="col-md-12 mt-4">
                              <div class="card">
                                    <div class="card-body">
                                    <h5 class="card-title">Products</h5>
                                    <table class="table table-bordered">
                                          <thead>
                                                <tr>
                                                      <th>Product Name</th>
                                                      <th>Quantity</th>
                                                      <th>Net Unit Cost</th>
                                                      <th>Discount</th>
                                                      <th>Subtotal</th>
                                                </tr>
                                          </thead>
                                          <tbody>
                                                @php
                                                    $grandTotal = 0; // Initialize grand total
                                                @endphp
                                                @foreach ($transfer->transferItems as $item)
                                                <tr>
                                                      <td>{{ $item->product->name ?? 'N/A' }}</td>
                                                      <td>{{ $item->quantity }}</td>
                                                      <td>{{ number_format($item->net_unit_cost, 2) }}</td>
                                                      <td>{{ number_format($item->discount, 2) }}</td>
                                                      <td>{{ number_format($item->subtotal, 2) }}</td>
                                                </tr>
                                                @php
                                                    $grandTotal += $item->subtotal; // Add to grand total
                                                @endphp
                                                @endforeach
                                                <!-- Grand Total Row -->
                                                <tr style="font-weight: bold; background-color: #f2f2f2;">
                                                      <td colspan="4" style="text-align: right;"><strong>Grand Total</strong></td>
                                                      <td><strong>{{ number_format($grandTotal, 2) }}</strong></td>
                                                </tr>
                                          </tbody>
                                    </table>
                                    </div>
                              </div>
                        </div>
                  </div>
                  <a href="{{ route('view_transfer') }}" class="btn btn-primary mt-4">Back to Transfers</a>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection