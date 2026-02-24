@extends('layouts.admin.master')
@section('content')
<div class="page-wrapper">
   <div class="page-content m-2">
      <!--breadcrumb-->
      <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
         <div class="breadcrumb-title pe-3">Warehouse</div>
         <div class="ps-3">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 p-0">
                  <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">All Warehouse</li>
               </ol>
            </nav>
         </div>
      </div>
      <!--end breadcrumb-->

     <div class="d-flex justify-content-between">
            <h6 class="mb-0 text-uppercase">Warehouse List</h6>
            <a class="mb-0 btn btn-primary btn-sm"
            data-bs-toggle="modal" data-bs-target="#addWarehouse">Create Warehouse</a>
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
                                 <th>Sl</th>
                                 <th> Name</th>
                                 <th> Email</th>
                                 <th> Phone</th>
                                 <th> Country</th>
                                 <th> City</th>
                                 <th>Action</th>
                              </tr>
                           </thead>
                           <tbody>
                              @foreach ($allData as $key => $item)
                                    <tr role="row" class="odd">
                                          <td>{{ $key+1 }}</td>
                                          <td>{{ $item->name }}</td>
                                          <td>{{ $item->email }}</td>
                                          <td>{{ $item->phone }}</td>
                                          <td>{{ $item->country }}</td>
                                          <td>{{ $item->city }}</td>
                                        
                                          <td class="d-flex">
                                                <a data-bs-toggle="modal" data-bs-target="#editWarehouse{{$item->id}}" title="edit" class="btn btn-primary btn-sm me-1"><i class="fa-solid fa-pen-to-square"></i></a>
                                                <a href="{{ route('delete_warehouse',$item->id) }}" id="delete" title="delete" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></a>
                                          </td>
                                    </tr>
                                    
                                    <!-- Edit Warehouse Modal -->
                                    <div class="modal fade" id="editWarehouse{{$item->id}}" tabindex="-1" style="display: none;" aria-hidden="true">
                                          <div class="modal-dialog modal-md modal-dialog-centered">
                                                <div class="modal-content">
                                                      <div class="modal-header">
                                                            <h5 class="modal-title text-dark">Edit Warehouse</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                      </div>
                                                            <form action="{{route('update_warehouse',$item->id)}}" method="post" enctype="multipart/form-data">
                                                                  @csrf

                                                                  <div class="modal-body text-dark">

                                                                  <div class="col-md-12">
                                                                        <label for="name"> Name</label>
                                                                        <input type="text" name="name" value="{{$item->name}}" id="name" class="form-control">
                                                                  </div>

                                                                  <div class="col-md-12 mt-2">
                                                                        <label for="email"> Email</label>
                                                                        <input type="text" name="email" value="{{$item->email}}" id="email" class="form-control">
                                                                  </div>

                                                                  <div class="col-md-12 mt-2">
                                                                        <label for="phone"> Phone</label>
                                                                        <input type="text" name="phone" value="{{$item->phone}}" id="phone" class="form-control">
                                                                  </div>

                                                                  <div class="col-md-12 mt-2">
                                                                        <label for="country"> Country</label>
                                                                        <input type="text" name="country" value="{{$item->country}}" id="country" class="form-control">
                                                                  </div>

                                                                  <div class="col-md-12 mt-2">
                                                                        <label for="city"> City</label>
                                                                        <input type="text" name="city" value="{{$item->city}}" id="city" class="form-control">
                                                                  </div>


                                                                  </div>
                                                                  <div class="modal-footer">
                                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                                        <button type="submit" class="btn btn-dark">Update</button>
                                                                  </div>
                                                            </form>
                                                </div>
                                          </div>
                                    </div>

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


<!-- Add Warehouse Modal -->
<div class="modal fade" id="addWarehouse" tabindex="-1" style="display: none;" aria-hidden="true">
      <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                  <div class="modal-header">
                        <h5 class="modal-title text-dark">Create Warehouse</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
               <form action="{{ route('store_warehouse') }}" method="post" enctype="multipart/form-data">
                  @csrf
                  <div class="modal-body text-dark">

                    <div class="col-md-12">
                        <label for="name"> Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter Warehouse Name">
                        @error('name')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="email"> Email</label>
                        <input type="text" name="email" class="form-control" placeholder="Enter Warehouse email">
                        @error('email')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="phone"> Phone</label>
                        <input type="text" name="phone" class="form-control" placeholder="Enter Warehouse phone">
                        @error('phone')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="country"> Country</label>
                        <input type="text" name="country" class="form-control" placeholder="Enter Warehouse country">
                        @error('country')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="city"> City</label>
                        <input type="text" name="city" class="form-control" placeholder="Enter Warehouse city">
                        @error('city')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                   </div>
                   <div class="modal-footer">
                         <button type="submit" class="btn btn-dark">Save</button>
                         <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                   </div>
               </form>
            </div>
      </div>
</div>


@endsection