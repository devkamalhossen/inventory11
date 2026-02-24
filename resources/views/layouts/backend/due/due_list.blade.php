@extends('layouts.admin.master')
@section('content')
<div class="page-wrapper">
   <div class="page-content m-2">
      <!--breadcrumb-->
      <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
         <div class="breadcrumb-title pe-3">Due</div>
         <div class="ps-3">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 p-0">
                  <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">All Due List</li>
               </ol>
            </nav>
         </div>
      </div>
      <!--end breadcrumb-->

     <div class="d-flex justify-content-between">
            <h6 class="mb-0 text-uppercase">Due List From <strong class="text-danger">Sale</strong></h6>
     </div>
      <div class="card mt-2">
         <div class="card-body">
            <div class="table-responsive">
               <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5">
                  <div class="row">
                     <div class="col-sm-12">
                        <table id="example" class="table table-striped table-bordered dataTable" style="width: 100%;" role="grid" aria-describedby="example_info">
                           <thead>
                              <tr role="row">
                                 <th>Sl:</th>
                                 <th>Customer Name</th>
                                 <th>Warehouse Name</th>
                                 <th>Due Amount</th>
                                 <th>Full Payment</th>
                              </tr>
                           </thead>
                           <tbody>
                           @foreach ($sales as $key => $item)
                                    <tr role="row" class="odd">
                                          <td>{{ $key+1 }}</td>
                                          <td>{{ $item['customer']['name']}} </td>
                                          <td>{{ $item['warehouse']['name']}} </td>
                                          <td>{{ $item->due_amount}}</td>
                                          <td>
                                             <a href="{{ route('edit_sale',$item->id )}}">Payment</a>
                                          </td>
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

      <br>

      <div class="d-flex justify-content-between">
            <h6 class="mb-0 text-uppercase">Due List From <strong class="text-danger">Sale Return</strong></h6>
     </div>
      <div class="card mt-2">
         <div class="card-body">
            <div class="table-responsive">
               <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5">
                  <div class="row">
                     <div class="col-sm-12">
                        <table id="example" class="table table-striped table-bordered dataTable" style="width: 100%;" role="grid" aria-describedby="example_info">
                           <thead>
                              <tr role="row">
                                 <th>Sl:</th>
                                 <th>Customer Name</th>
                                 <th>Warehouse Name</th>
                                 <th>Due Amount</th>
                                 <th>Full Payment</th>
                              </tr>
                           </thead>
                           <tbody>
                           @foreach ($saleReturns as $key => $item)
                                    <tr role="row" class="odd">
                                          <td>{{ $key+1 }}</td>
                                          <td>{{ $item['customer']['name']}} </td>
                                          <td>{{ $item['warehouse']['name']}} </td>
                                          <td>{{ $item->due_amount}}</td>
                                          <td>
                                             <a href="{{ route('edit_sale_return',$item->id )}}">Payment</a>
                                          </td>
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



@endsection