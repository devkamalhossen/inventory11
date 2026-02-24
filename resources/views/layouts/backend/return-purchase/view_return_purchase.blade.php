@extends('layouts.admin.master')
@section('content')
<div class="page-wrapper">
   <div class="page-content m-2">
      <!--breadcrumb-->
      <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
         <div class="breadcrumb-title pe-3">Create Purchase Return</div>
         <div class="ps-3">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 p-0">
                  <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">All Purchase Return</li>
               </ol>
            </nav>
         </div>
      </div>
      <!--end breadcrumb-->

     <div class="d-flex justify-content-between">
            <h6 class="mb-0 text-uppercase">Return List</h6>
            <a href="{{ route('add_purchase_return') }}" class="mb-0 btn btn-primary btn-sm">Create Purchase Return</a>
     </div>
    
      <hr>
      <div class="card">
         <div class="card-body">
            <div class="table-responsive">
               <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5">
                 
                  <div class="row">
                     <div class="col-sm-12">
                        <table id="example" class="table table-striped table-bordered dataTable" style="width: 100%;" role="grid" aria-describedby="example_info">
                           <thead>
                              <tr role="row">
                                 <th>Reference</th>
                                 <th>Supplier</th>
                                 <th>Warehouse</th>
                                 <th>Status</th>
                                 <th>Grand Total</th>
                                 <th>Payment Type</th>
                                 <th>Created On</th>
                                 <th>Action</th>
                              </tr>
                           </thead>
                           <tbody>
                              @foreach ($allData as $key => $item)
                                 <tr role="row" class="odd">
                                       <td>{{ $key+1 }}</td>
                                       <td>{{ $item['supplier']['name']}} </td>
                                       <td>{{ $item['warehouse']['name'] }}</td>
                                       <td>{{ $item->status }}</td>
                                       <td>TK {{ $item->grand_total }}</td>
                                       <td>Cash</td>

                                       <td>{{ \Carbon\Carbon::parse($item->created_at)->format('Y-m') }}</td>
                                       
                                       <td class="d-flex">
                                          <div class="btn-group dropstart">
                                          <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                          <i class="fa-solid fa-ellipsis-vertical"></i>
                                          </button>
                                          <ul class="dropdown-menu">
                                                <li class="my-2">
                                                <a href="{{ route('details_purchase_return',$item->id) }}" id="view" title="view">
                                                <i class="fa fa-eye me-1"></i> View Purchase
                                                </a>
                                                </li>

                                                <li class="my-2">
                                                <a href="{{ route('download_pdf_return',$item->id) }}" id="view" title="view">
                                                <i class="fa fa-eye me-1"></i> Download PDF
                                                </a>
                                                </li>
                                                

                                                <li class="my-2">
                                                <a href="{{ route('edit_purchase_return',$item->id) }}" title="delete">
                                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Purchase
                                                </a>
                                                </li>

                                                <li class="my-2">
                                                   <a href="{{ route('delete_purchase_return',$item->id) }}" id="delete" title="delete">
                                                      <i class="fa-solid fa-trash me-1"></i> Delete Purchase
                                                   </a>
                                                </li>
                                          </ul>
                                          </div>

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