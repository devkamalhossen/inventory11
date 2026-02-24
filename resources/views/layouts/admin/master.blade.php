<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <title>Dashboard | Point Of Sale</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="description" content="A fully featured admin theme which can be used to point of sale."/>
      <meta name="author" content="kamal"/>
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="csrf-token" content="{{ csrf_token() }}">

      <!-- App favicon -->
      <link rel="shortcut icon" href="{{ asset('backend/assets/images/favicon.png') }}">
      <!-- App css -->
      <link href="{{ asset('backend/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
      <!-- Icons -->
      <link href="{{ asset('backend/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
       <!-- font-awesome -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
      <!-- Toastr CSS -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css">
      <!-- DataTable -->
      <link href="{{ asset('backend/assets/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" />

      <!-- custome css -->
      <link href="{{ asset('backend/assets/css/custome.css') }}" rel="stylesheet"/>

   </head>
   <!-- body start -->
   <body data-menu-color="light" data-sidebar="default">
      <!-- Begin page -->
      <div id="app-layout">
         <!-- Topbar Start -->
          @include('layouts.admin.header')
         <!-- end Topbar -->
         <!-- Left Sidebar Start -->
         @include('layouts.admin.sidebar')
         <!-- Left Sidebar End -->
         <!-- ============================================================== -->
         <!-- Start Page Content here -->
         <!-- ============================================================== -->
         <div class="content-page">
            <div class="content">
               <!-- Start Content-->
               @yield('content')
               <!-- container-fluid -->
            </div>
            <!-- content -->
            <!-- Footer Start -->
            @include('layouts.admin.footer')
            <!-- end Footer -->
         </div>
         <!-- ============================================================== -->
         <!-- End Page content -->
         <!-- ============================================================== -->
      </div>
      <!-- END wrapper -->
      <!-- Vendor -->
      <script src="{{ asset('backend/assets/libs/jquery/jquery.min.js') }}"></script>
      <script src="{{ asset('backend/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
      <script src="{{ asset('backend/assets/libs/simplebar/simplebar.min.js') }}"></script>
      <script src="{{ asset('backend/assets/libs/node-waves/waves.min.js') }}"></script>
      <script src="{{ asset('backend/assets/libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
      <script src="{{ asset('backend/assets/libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
      <script src="{{ asset('backend/assets/libs/feather-icons/feather.min.js') }}"></script>
      <!-- Apexcharts JS -->
      <script src="{{ asset('backend/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
      <!-- for basic area chart -->
      <script src="https://apexcharts.com/samples/assets/stock-prices.js"></script>
      <!-- Widgets Init Js -->
      <script src="{{ asset('backend/assets/js/pages/analytics-dashboard.init.js') }}"></script>
      <!-- App js-->
      <script src="{{ asset('backend/assets/js/app.js') }}"></script>
      <!-- Custome js-->
      <script src="{{ asset('backend/assets/js/custome.js') }}"></script>
       <!-- report by date-range js-->
      <script src="{{ asset('backend/assets/js/date-range.js') }}"></script>
      
      <!-- Toastr JS -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
      <!--Datatable-->
      <script src="{{ asset('backend/assets/datatable/js/jquery.dataTables.min.js') }}"></script>
      <script>
            $(document).ready(function() {
               $('#example').DataTable();
            } );
      </script>


      <script>
         @if(Session::has('message'))
         var type = "{{ Session::get('alert-type','info') }}"
         switch(type){
            case 'info':
            toastr.info("{{ Session::get('message') }}");
            break;
            case 'success':
            toastr.success("{{ Session::get('message') }}");
            break;
            case 'warning':
            toastr.warning("{{ Session::get('message') }}");
            break;
            case 'error':
            toastr.error("{{ Session::get('message') }}");
            break;
         }
         @endif
      </script>

      <!-------Sweet Alert-------->
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
      <script type="text/javascript">
         $(function(){
            $(document).on('click','#delete',function(e){
               e.preventDefault();
               var link = $(this).attr("href");
               Swal.fire({
                  title: 'Are you sure?',
                  text: "Delete this data!",
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#3085d6',
                  cancelButtonColor: '#d33',
                  confirmButtonText: 'Yes, delete it!'
               }).then((result) => {
                  if (result.isConfirmed) {
                     window.location.href = link;
                     Swal.fire(
                     'Deleted!',
                     'Your file has been deleted successfully.',
                     'success'
                     )
                  }
               });
            });
         });
      </script>

      <!--------===Show MultiImage ========------->
      <script> 
         $(document).ready(function(){
         $('#multiImg').on('change', function(){ 
            if (window.File && window.FileReader && window.FileList && window.Blob)
            {
               var data = $(this)[0].files;
                  
               $.each(data, function(index, file){
                     if(/(\.|\/)(gif|jpe?g|png|webp)$/i.test(file.type)){ 
                        var fRead = new FileReader();
                        fRead.onload = (function(file){
                        return function(e) {
                           var img = $('<img/>').addClass('thumb').attr('src', e.target.result) .width(100)
                        .height(80);
                           $('#preview_img').append(img);
                        };
                        })(file);
                        fRead.readAsDataURL(file);
                     }
               });
                  
            }else{
               alert("Your browser doesn't support File API!");
            }
         });
         });
      </script>


   </body>
</html>