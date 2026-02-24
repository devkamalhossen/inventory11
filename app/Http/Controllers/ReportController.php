<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\SaleReturn;
use Illuminate\Http\Request;
use App\Models\PurchaseReturn;

class ReportController extends Controller
{
        // Due list 
        public function dueList()
        {
            $sales = Sale::with(['customer', 'warehouse'])
            ->select('id', 'customer_id', 'warehouse_id', 'due_amount')
            ->where('due_amount', '>', 0)
            ->get();
    
            $saleReturns = SaleReturn::with(['customer', 'warehouse'])
            ->select('id', 'customer_id', 'warehouse_id', 'due_amount')
            ->where('due_amount', '>', 0)
            ->get();
            
            return view('layouts.backend.due.due_list', compact('sales', 'saleReturns'));
        }
    
        
    
        // start reports section
        public function view(){
            $purchases = Purchase::with(['purchaseItems.product', 'supplier', 'warehouse'])->get();
            return view('layouts.backend.report.view_report',compact('purchases'));
        }
    
        public function purchaseReturnReport()
        {
            $returnPurchases = PurchaseReturn::with(['supplier', 'warehouse', 'purchaseItems.product'])->get();
            return view('layouts.backend.report.purchase_return_report',compact('returnPurchases'));
        }
    
    
        public function saleReport()
        {
            $saleReports = Sale::with(['customer', 'warehouse', 'saleItems.product'])->get();
            return view('layouts.backend.report.sale_report', compact('saleReports'));
        }
    
        public function saleReturnReport()
        {
            $saleReturns = SaleReturn::with(['customer', 'warehouse', 'saleReturnItems.product'])->get();
            return view('layouts.backend.report.sale_return_report', compact('saleReturns'));
        }
    
        // Stock Report
        public function stockReport()
        {
            $products = Product::with('category','warehouse')->get(); 
            return view('layouts.backend.report.stock_report', compact('products'));
        }
    
     
        // date range ways report
        public function filterPurchases(Request $request)
        {
    
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            $query = Purchase::with(['purchaseItems.product', 'supplier', 'warehouse']);
    
            if ($startDate && $endDate) {
                $startDate = Carbon::parse($startDate)->startOfDay();
                $endDate = Carbon::parse($endDate)->endOfDay();
                $query->whereBetween('date', [$startDate, $endDate]);
            }
    
            $purchases = $query->get();
    
            return response()->json(['purchases' => $purchases]);
        }
    
        public function filterSales(Request $request){
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
    
            $query = Sale::with(['saleItems.product', 'customer', 'warehouse']);
    
            if ($startDate && $endDate) {
                $startDate = Carbon::parse($startDate)->startOfDay();
                $endDate = Carbon::parse($endDate)->endOfDay();
                $query->whereBetween('date', [$startDate, $endDate]);
            }
    
            $sales = $query->get();
    
            return response()->json(['sales' => $sales]);
        }
    
    
}
