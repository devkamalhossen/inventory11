@extends('layouts.admin.master')
@section('content')
<div class="page-wrapper">
   <div class="page-content m-2">
      <!--breadcrumb-->
      <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
         <div class="breadcrumb-title pe-3">Customer</div>
         <div class="ps-3">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 p-0">
                  <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">All Customer</li>
               </ol>
            </nav>
         </div>
      </div>
      <!--end breadcrumb-->

     <div class="d-flex justify-content-between">
            <h6 class="mb-0 text-uppercase">Customer List</h6>
            <a class="mb-0 btn btn-primary btn-sm"
            data-bs-toggle="modal" data-bs-target="#addCustomer">Create Customer</a>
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
                                 <th> Address</th>
                                 <th> DOB</th>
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
                                          <td>{{ Str::limit($item->address, 25) }}</td>
                                          <td>{{ $item->dob }}</td>
                                        
                                          <td class="d-flex">
                                                <a data-bs-toggle="modal" data-bs-target="#editCustomer{{$item->id}}" title="edit" class="btn btn-primary btn-sm me-1"><i class="fa-solid fa-pen-to-square"></i></a>
                                                <a href="{{ route('delete_customer',$item->id) }}" id="delete" title="delete" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></a>
                                          </td>
                                    </tr>
                                    
                                    <!-- Edit Customer Modal -->
                                    <div class="modal fade" id="editCustomer{{$item->id}}" tabindex="-1" style="display: none;" aria-hidden="true">
                                          <div class="modal-dialog modal-md modal-dialog-centered">
                                                <div class="modal-content">
                                                      <div class="modal-header">
                                                            <h5 class="modal-title text-dark">Edit Customer</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                      </div>
                                                            <form action="{{route('update_customer',$item->id)}}" method="post">
                                                                  @csrf

                                                                  <div class="modal-body text-dark">

                                                             <div class="row">
                                                             <div class="col-md-6">
                                                                        <label for="name"> Name</label>
                                                                        <input type="text" name="name" value="{{$item->name}}" id="name" class="form-control">
                                                                  </div>

                                                                  <div class="col-md-6">
                                                                        <label for="email"> Email</label>
                                                                        <input type="text" name="email" value="{{$item->email}}" id="email" class="form-control">
                                                                  </div>
                                                             </div>

                                                               <div class="row">
                                                               <div class="col-md-6 mt-2">
                                                                        <label for="phone"> Phone</label>
                                                                        <input type="text" name="phone" value="{{$item->phone}}" id="phone" class="form-control">
                                                                  </div>

                                                                  <div class="col-md-6 mt-2">
                                                                        <label for="country"> Country</label>
                                                                        <input type="text" name="country" value="{{$item->country}}" id="country" class="form-control">
                                                                  </div>
                                                               </div>

                                                               <div class="row">
                                                               <div class="col-md-6 mt-2">
                                                                        <label for="city"> City</label>
                                                                        <input type="text" name="city" value="{{$item->city}}" id="city" class="form-control">
                                                                  </div>

                                                                  <div class="col-md-6 mt-2">
                                                                        <label for="dob"> DOB</label>
                                                                        <input type="date" name="dob" value="{{$item->dob}}" id="dob" class="form-control">
                                                                  </div>
                                                               </div>

                                                                  <div class="col-md-12 mt-2">
                                                                        <label for="city"> Address</label>
                                                                        <textarea name="address" id="" class="form-control">
                                                                              {{ $item->address }}
                                                                        </textarea>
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


<!-- Add Customer Modal -->
<div class="modal fade" id="addCustomer" tabindex="-1" style="display: none;" aria-hidden="true">
      <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                  <div class="modal-header">
                        <h5 class="modal-title text-dark">Create Customer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
               <form action="{{ route('store_customer') }}" method="post">
                  @csrf
                  <div class="modal-body text-dark">

                   <div class="row">
                   <div class="col-md-6">
                        <label for="name"> Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter Customer Name">
                        @error('name')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email"> Email</label>
                        <input type="text" name="email" class="form-control" placeholder="Enter Customer email">
                        @error('email')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                   </div>

                  <div class="row">
                  <div class="col-md-6 mt-2">
                        <label for="phone"> Phone</label>
                        <input type="text" name="phone" class="form-control" placeholder="Enter Customer phone">
                        @error('phone')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mt-2">
                        <label for="country"> Country</label>
                        <input type="text" name="country" class="form-control" placeholder="Enter Customer country">
                        @error('country')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                  </div>

                 <div class="row">
                 <div class="col-md-6 mt-2">
                        <label for="city"> City</label>
                        <input type="text" name="city" class="form-control" placeholder="Enter Customer city">
                        @error('city')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mt-2">
                        <label for="dob"> DOB </label>
                        <input type="date" name="dob" class="form-control" placeholder="Enter Customer dob">
                        @error('dob')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                 </div>

                 <div class="row">
                 <div class="col-md-12 mt-2">
                        <label for="address"> Address</label>
                        <textarea name="address" id="" class="form-control"></textarea>
                        @error('address')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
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