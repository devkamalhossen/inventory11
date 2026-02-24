@extends('layouts.admin.master')
@section('content')
<div class="page-wrapper">
   <div class="page-content m-2">
      <!--breadcrumb-->
      <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
         <div class="breadcrumb-title pe-3">Transfer</div>
         <div class="ps-3">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 p-0">
                  <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">All Transfer</li>
               </ol>
            </nav>
         </div>
      </div>
      <!--end breadcrumb-->

     <div class="d-flex justify-content-between">
            <h6 class="mb-0 text-uppercase">Transfer List</h6>
            <a href="{{ route('add_transfer') }}" class="mb-0 btn btn-primary btn-sm">Create Transfer</a>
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
                                 <th>SL</th>
                                 <th>Date</th>
                                 <th>From Warehouse</th>
                                 <th>To Warehouse</th>
                                 <th>Product</th>
                                 <th>Stock Transfer</th>
                                 <th>Status</th>
                                 <th>Created On</th>
                                 <th>Action</th>
                              </tr>
                           </thead>
                           <tbody>
                           @foreach ($allData as $key => $item)
                                    <tr role="row" class="odd">
                                          <td>{{ $key+1 }}</td>
                                          <td>{{ \Carbon\Carbon::parse($item->date)->format('Y-m')}}</td>
                                          <td>{{ $item['fromWarehouse']['name']}} </td>
                                          <td>{{ $item['toWarehouse']['name'] }}</td>
                                          <td>    
                                             @foreach ($item->transferItems as $transferItem)
                                                {{ $transferItem->product->name ?? 'N/A' }} ,<br>
                                             @endforeach
                                          </td>
                                          <td>
                                             @foreach ($item->transferItems as $transferItem)
                                             {{ $transferItem->quantity }} ,
                                             @endforeach
                                          </td>
                                          <td>{{ $item->status }}</td>

                                          <td>{{ \Carbon\Carbon::parse($item->created_at)->format('Y-m') }}</td>
                                        
                                          <td class="d-flex">
                                             <div class="btn-group dropstart">
                                             <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                             <i class="fa-solid fa-ellipsis-vertical"></i>
                                             </button>
                                             <ul class="dropdown-menu">
                                                   <li class="my-2">
                                                   <a href="{{ route('details_transfer',$item->id) }}" id="view" title="view">
                                                   <i class="fa fa-eye me-1"></i> View transfer
                                                   </a>
                                                   </li>

                                                   <li class="my-2">
                                                   <a href="{{ route('download_pdf_transfer',$item->id) }}" id="view" title="view">
                                                   <i class="fa fa-eye me-1"></i> Download PDF
                                                   </a>
                                                   </li>
                                                   

                                                   <li class="my-2">
                                                   <a href="{{ route('edit_transfer',$item->id) }}" title="delete">
                                                   <i class="fa-solid fa-pen-to-square me-1"></i> Edit transfer
                                                   </a>
                                                   </li>

                                                   <li class="my-2">
                                                      <a href="{{ route('delete_transfer',$item->id) }}" id="delete" title="delete">
                                                         <i class="fa-solid fa-trash me-1"></i> Delete transfer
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