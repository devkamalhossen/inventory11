@extends('layouts.admin.master')
@section('content')
<div class="page-wrapper">
   <div class="page-content m-2">
      <!--breadcrumb-->
      <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
         <div class="breadcrumb-title pe-3">Category</div>
         <div class="ps-3">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 p-0">
                  <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">All Category</li>
               </ol>
            </nav>
         </div>
      </div>
      <!--end breadcrumb-->

     <div class="d-flex justify-content-between">
            <h6 class="mb-0 text-uppercase">Category List</h6>
            <a class="mb-0 btn btn-primary btn-sm"
            data-bs-toggle="modal" data-bs-target="#addCategory">Create Product Category</a>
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
                                 <th>Category Name</th>
                                 <th>Category Image</th>
                                 <th>Action</th>
                              </tr>
                           </thead>
                           <tbody>
                              @foreach ($allData as $key => $item)
                                    <tr role="row" class="odd">
                                          <td>{{ $key+1 }}</td>
                                          <td>{{ $item->name }}</td>
                                          <td>        
                                          <img src="{{ asset('storage/' . $item->image) }}" alt="img" width="50px">
                                          </td>
                                          <td>
                                                <a data-bs-toggle="modal" data-bs-target="#editCategory{{$item->id}}" title="edit" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                                                <a href="{{ route('delete_category',$item->id) }}" id="delete" title="delete" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></a>
                                          </td>
                                    </tr>
                                    
                                    <!-- Edit Category Modal -->
                                    <div class="modal fade" id="editCategory{{$item->id}}" tabindex="-1" style="display: none;" aria-hidden="true">
                                          <div class="modal-dialog modal-md modal-dialog-centered">
                                                <div class="modal-content">
                                                      <div class="modal-header">
                                                            <h5 class="modal-title text-dark">Edit Category</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                      </div>
                                                            <form action="{{route('update_category',$item->id)}}" method="post" enctype="multipart/form-data">
                                                                  @csrf

                                                                  <div class="modal-body text-dark">

                                                                  <div class="col-md-12">
                                                                        <label for="name">Category Name</label>
                                                                        <input type="text" name="name" value="{{$item->name}}" id="name" class="form-control">
                                                                  </div>

                                                                  <div class="col-md-12 mt-2">
                                                                  <label for="image">Category Image</label>
                                                                  <input type="file" class="form-control" name="image" id="image" value="{{ $item->image }}">
                                                                  <input type="hidden" name="old_image" value="{{ $item->image }}">
                                                                  @error('image')
                                                                        <span style="color:red">{{ $message }}</span>
                                                                  @enderror
                                                                  </div>

                                                                  <div class="col-md-12 mt-2">
                                                                        <div class="col-sm-3">
                                                                        </div>
                                                                        <div class="col-sm-9">
                                                                        <img id="showImg" src="{{ asset('storage/' . $item->image) }}" alt="img" width="50px">
                                                                        </div>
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


<!-- Add Category Modal -->
<div class="modal fade" id="addCategory" tabindex="-1" style="display: none;" aria-hidden="true">
      <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                  <div class="modal-header">
                        <h5 class="modal-title text-dark">Create Product Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
               <form action="{{ route('store_category') }}" method="post" enctype="multipart/form-data">
                  @csrf
                  <div class="modal-body text-dark">

                    <div class="col-md-12">
                        <label for="name">Category Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter Category Name">
                        @error('name')
                              <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="col-md-12 mt-2">
                        <label for="image">Category Image</label>
                        <input type="file" class="form-control" name="image" id="image" accept=".png, .jpg, .jpeg">
                        @error('image')
                              <span style="color:red">{{ $message }}</span>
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