@extends('layouts.admin.master')
@section('content')
<div class="page-wrapper">
   <div class="page-content m-2">
      <!--breadcrumb-->
      <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
         <div class="breadcrumb-title pe-3">Product</div>
         <div class="ps-3">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 p-0">
                  <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">All Product</li>
               </ol>
            </nav>
         </div>
      </div>
      <!--end breadcrumb-->

     <div class="d-flex justify-content-between">
            <h6 class="mb-0 text-uppercase">Product List</h6>
            <a href="{{ route('add_product') }}" class="mb-0 btn btn-primary btn-sm">Create Product</a>
     </div>
    
      <hr>
      <div class="card">
         <div class="card-body">
            <div class="table-responsive">
               <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5">
                 
                  <div class="row">
                     <div class="col-sm-12">
                        <table id="example" class="table table-striped table-bordered dataTable w-100" role="grid" aria-describedby="example_info">
                           <thead>
                              <tr role="row">
                                 <th>Sl</th>
                                 <th>Product</th>
                                 <th>Name</th>
                                 <th>Warehouse</th>
                                 <th>Code</th>
                                 <th>Brand</th>
                                 <th>Price</th>
                                 <th>In Stock</th>
                                 <th>Created On</th>
                                 <th>Action</th>
                              </tr>
                           </thead>
                           <tbody>
                              @foreach ($allData as $key => $item)
                                    <tr role="row" class="odd">
                                          <td>{{ $key+1 }}</td>
                                          <td>
                                                @php
                                                   $primaryImage = $item->images->first()->image ?? '/upload/noimg.png';
                                                @endphp
                                                <img src="{{ asset('storage/' . $primaryImage) }}" alt="img" width="60px;">
                                          </td>
                                          <td>{{ $item->name }}</td>
                                          <td>{{ $item->warehouse->name }}</td>
                                          <td>{{ $item->code }}</td>
                                          <td>{{ $item['brand']['name'] }}</td>
                                          <td>{{ $item->price }}</td>
                                          {{--<td>
                                             <!-- dynamic stock_alert setup, tahole stock_alert er value set korben 5 ba tar besi. -->
                                             @if($item->product_qty <= $item->stock_alert)
                                                <span class="text-danger">{{ $item->product_qty }} (Low Stock)</span>
                                             @else
                                                {{ $item->product_qty }}
                                             @endif
                                          </td>--}}

                                          <td>
                                             @if($item->product_qty <= 5)
                                                <span class="text-danger">{{ $item->product_qty }} (Low Stock)</span>
                                             @else
                                                {{ $item->product_qty }}
                                             @endif
                                          </td>


                                          <td>{{ \Carbon\Carbon::parse($item->created_at)->format('Y-m') }}</td>
                                        
                                          <td class="d-flex">
                                             <a href="{{ route('details_product',$item->id) }}" title="view" class="btn btn-success btn-sm me-1"><i class="fa fa-eye" aria-hidden="true"></i></a>
                                                <a href="{{ route('edit_product',$item->id) }}" title="edit" class="btn btn-primary btn-sm me-1"><i class="fa-solid fa-pen-to-square"></i></a>
                                                <a href="{{ route('delete_product',$item->id) }}" id="delete" title="delete" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></a>
                                          </td>
                                    </tr>
                              @endforeach
                           </tbody>
                        </table>
                        {{ $allData->links('pagination_link') }}
                     </div>
                  </div>
                 
               </div>
            </div>
         </div>
      </div>
   </div>
</div>



@endsection