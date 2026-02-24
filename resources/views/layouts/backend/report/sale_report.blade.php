@extends('layouts.admin.master')
@section('content')

<div class="page-wrapper">
   <div class="page-content m-2">

   <div class="container">
      <div class="row">
            <div class="col-md-6 col-lg-4">
                  <div class="card mb-3" style="max-width: 300px;">
                  <div class="row g-0">
                        <div class="col-md-4 d-flex align-items-center justify-content-center" style="height: 100px;">
                              <i data-feather="shopping-cart" class="img-fluid"></i>
                        </div>
                        <div class="col-md-8">
                              <div class="card-body">
                              <h5 class="card-title">Purchases</h5>
                              <p class="card-text"><strong class="text-muted">{{ \App\Models\Purchase::count() }}</strong></p>
                              </div>
                        </div>
                  </div>
                  </div>
            </div>

            <div class="col-md-6 col-lg-4">
                  <div class="card mb-3" style="max-width: 300px;">
                  <div class="row g-0">
                        <div class="col-md-4 d-flex align-items-center justify-content-center" style="height: 100px;">
                              <i data-feather="corner-up-left" class="img-fluid"></i>
                        </div>
                        <div class="col-md-8">
                              <div class="card-body">
                              <h5 class="card-title">Purchases Return</h5>
                              <p class="card-text"><strong class="text-muted">{{ \App\Models\PurchaseReturn::count() }}</strong></p>
                              </div>
                        </div>
                  </div>
                  </div>
            </div>

            <div class="col-md-6 col-lg-4">
                  <div class="card mb-3" style="max-width: 300px;">
                  <div class="row g-0">
                        <div class="col-md-4 d-flex align-items-center justify-content-center" style="height: 100px;">
                              <i data-feather="box" class="img-fluid"></i>
                        </div>
                        <div class="col-md-8">
                              <div class="card-body">
                              <h5 class="card-title">Stock</h5>
                              <p class="card-text"><strong class="text-muted">{{ \App\Models\Product::count() }}</strong></p>
                              </div>
                        </div>
                  </div>
                  </div>
            </div>

            <div class="col-md-6 col-lg-4">
                  <div class="card mb-3" style="max-width: 300px;">
                  <div class="row g-0">
                        <div class="col-md-4 d-flex align-items-center justify-content-center" style="height: 100px;">
                              <i data-feather="shopping-bag" class="img-fluid"></i>
                        </div>
                        <div class="col-md-8">
                              <div class="card-body">
                              <h5 class="card-title">Sale</h5>
                              <p class="card-text"><strong class="text-muted">{{ \App\Models\Sale::count() }}</strong></p>
                              </div>
                        </div>
                  </div>
                  </div>
            </div>

            <div class="col-md-6 col-lg-4">
                  <div class="card mb-3" style="max-width: 300px;">
                  <div class="row g-0">
                        <div class="col-md-4 d-flex align-items-center justify-content-center" style="height: 100px;">
                              <i data-feather="corner-up-left" class="img-fluid"></i>
                        </div>
                        <div class="col-md-8">
                              <div class="card-body">
                              <h5 class="card-title">Sale Return</h5>
                              <p class="card-text"><strong class="text-muted">{{ \App\Models\SaleReturn::count() }}</strong></p>
                              </div>
                        </div>
                  </div>
                  </div>
            </div>
      </div>
    </div>
    <!-- end count section  -->


      <div class="card">
            <!-- nav start  -->
            <nav class="navbar navbar-expand-lg bg-dark">
                  <div class="container-fluid">
                        <div class="collapse navbar-collapse" id="navbarNav">
                              <ul class="navbar-nav">
                              <li class="nav-item">
                              <a class="nav-link active" aria-current="page" href="{{ route('view_report') }}">Purchase</a>
                              </li>
                              <li class="nav-item">
                              <a class="nav-link purchase-return-tab" href="{{ route('purchase_return_report') }}">Purchase Return</a>
                              </li>
                              <li class="nav-item">
                              <a class="nav-link" href="{{ route('sale_report') }}">Sale</a>
                              </li>
                              <li class="nav-item">
                              <a class="nav-link" href="{{ route('sale_return_report') }}">Sale Return</a>
                              </li>
                              <li class="nav-item">
                              <a class="nav-link" href="{{ route('stock_report') }}">Stock</a>
                              </li>
                              </ul>
                        </div>
                           <!-- Date Range Filter -->
                        <div class="row">
                              <div class="col-md-12 d-flex align-items-center position-relative">
                              <select id="date-range" class="form-control large-select">
                                    <option value="" selected disabled>Select Date Range</option>
                                    <option value="today">Today</option>
                                    <option value="this_week">This Week</option>
                                    <option value="last_week">Last Week</option>
                                    <option value="this_month">This Month</option>
                                    <option value="last_month">Last Month</option>
                                    <option value="custom">Custom Range</option>
                              </select>
                              <i class="fa-solid fa-calendar-days calendar-icon"></i>
                              </div>
                              <!-- Custom Date Fields (Hidden Initially) -->
                              <div class="dropdown-menu p-3 custom-dropdown position-absolute shadow bg-white">
                                    <label for="custom-start-date">Start Date:</label>
                                    <input type="date" id="custom-start-date" class="form-control mb-2">

                                    <label for="custom-end-date">End Date:</label>
                                    <input type="date" id="custom-end-date" class="form-control mb-2">

                                    <button id="apply-filter" class="btn btn-primary w-100">Apply</button>
                              </div>
                        </div>
                        <!-- End Date Range Filter -->
                  </div>
            </nav>
            <!-- nav end  -->

         <div class="card-body">
            <div class="table-responsive">
               <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5">
                 
                  <div class="row">
                     <div class="col-sm-12">
                        <table id="example" class="table table-striped table-bordered dataTable" style="width: 100%;" role="grid" aria-describedby="example_info">
                           <thead>
                              <tr role="row">
                                 <th>ID</th>
                                 <th>Date</th>
                                 <th>Customer</th>
                                 <th>Warehouse</th>
                                 <th>Status</th>
                                 <th>Paid</th>
                                 <th>Due</th>
                                 <th>Grand Total</th>
                              </tr>
                           </thead>
                           <tbody>
                           @foreach($saleReports as $purchase)
                              <tr>
                                    <td>{{ $purchase->id }}</td>
                                    <td>{{ $purchase->date }}</td>
                                    <td>{{ $purchase->customer->name }}</td>
                                    <td>{{ $purchase->warehouse->name }}</td>
                                    <td>{{ $purchase->status }}</td>
                                    <td>{{ $purchase->paid_amount }}</td>
                                    <td>{{ $purchase->due_amount }}</td>
                                    <td>{{ number_format($purchase->grand_total, 2) }}</td>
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



<script>
document.getElementById("date-range").addEventListener("change", function () {
    let selectedValue = this.value;
    let today = new Date();
    let startDate, endDate;

    if (selectedValue === "custom") {
        document.querySelector('.custom-dropdown').style.display = "block";
        return;
    } else {
        document.querySelector('.custom-dropdown').style.display = "none";
    }

    switch (selectedValue) {
        case "today":
            startDate = formatDate(today);
            endDate = formatDate(today);
            break;
        case "this_week":
            startDate = formatDate(getWeekStart(today));
            endDate = formatDate(today);
            break;
        case "last_week":
            let lastWeekStart = new Date(getWeekStart(today));
            lastWeekStart.setDate(lastWeekStart.getDate() - 7);
            let lastWeekEnd = new Date(lastWeekStart);
            lastWeekEnd.setDate(lastWeekStart.getDate() + 6);
            startDate = formatDate(lastWeekStart);
            endDate = formatDate(lastWeekEnd);
            break;
        case "this_month":
            startDate = formatDate(new Date(today.getFullYear(), today.getMonth(), 1));
            endDate = formatDate(today);
            break;
        case "last_month":
            let lastMonthStart = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            let lastMonthEnd = new Date(today.getFullYear(), today.getMonth(), 0);
            startDate = formatDate(lastMonthStart);
            endDate = formatDate(lastMonthEnd);
            break;
        default:
            return;
    }

    // Fetch data via AJAX
    fetchFilteredData(startDate, endDate);
});

document.getElementById("apply-filter").addEventListener("click", function () {
    let startDate = document.getElementById("custom-start-date").value;
    let endDate = document.getElementById("custom-end-date").value;

    if (startDate && endDate) {
        fetchFilteredData(startDate, endDate);
    } else {
        alert("Please select both start and end dates.");
    }
});

function fetchFilteredData(startDate, endDate) {
    fetch(`/filter-sales?start_date=${startDate}&end_date=${endDate}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        updateTable(data.sales);
    })
    .catch(error => console.error('Error fetching data:', error));
}

function updateTable(sales) {
    let tbody = document.querySelector("#example tbody");
    tbody.innerHTML = "";

    sales.forEach(sale => {
        if (sale.saleItems && Array.isArray(sale.saleItems)) {
            sale.saleItems.forEach(item => {
                const netUnitCost = item.net_unit_cost ? parseFloat(item.net_unit_cost) : 0;

                let row = `
                    <tr>
                        <td>${sale.id}</td>
                        <td>${sale.date}</td>
                        <td>${sale.customer ? sale.customer.name : 'N/A'}</td>
                        <td>${sale.warehouse ? sale.warehouse.name : 'N/A'}</td>
                        <td>${sale.status}</td>
                        <td>${sale.paid_amount ? parseFloat(sale.paid_amount).toFixed(2) : '0.00'}</td>
                        <td>${sale.due_amount ? parseFloat(sale.due_amount).toFixed(2) : '0.00'}</td>
                        <td>${sale.grand_total ? parseFloat(sale.grand_total).toFixed(2) : '0.00'}</td>
                    </tr>
                `;
                tbody.insertAdjacentHTML('beforeend', row);
            });
        } else {
            let row = `
                <tr>
                    <td>${sale.id}</td>
                    <td>${sale.date}</td>
                    <td>${sale.customer ? sale.customer.name : 'N/A'}</td>
                    <td>${sale.warehouse ? sale.warehouse.name : 'N/A'}</td>
                    <td>${sale.status}</td>
                    <td>${sale.paid_amount ? parseFloat(sale.paid_amount).toFixed(2) : '0.00'}</td>
                    <td>${sale.due_amount ? parseFloat(sale.due_amount).toFixed(2) : '0.00'}</td>
                    <td>${sale.grand_total ? parseFloat(sale.grand_total).toFixed(2) : '0.00'}</td>
                </tr>
            `;
            tbody.insertAdjacentHTML('beforeend', row);
        }
    });
}

function formatDate(date) {
    return date.toISOString().split("T")[0];
}

function getWeekStart(date) {
    let d = new Date(date);
    d.setDate(d.getDate() - d.getDay());
    return d;
}
</script>

@endsection