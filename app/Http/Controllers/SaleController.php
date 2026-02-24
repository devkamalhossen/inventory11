<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\SaleItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    public function view(){
        $allData = Sale::orderBy('id','desc')->paginate(5);
        return view('layouts.backend.sales.view_sale',compact('allData'));
    }

    public function add(){
        $customers = Customer::all();
        $warehouses = Warehouse::all();
        return view('layouts.backend.sales.add_sale',compact('customers','warehouses'));
    }

    public function store(Request $request){
        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
        ]);
        
        try {
            DB::beginTransaction();
    
            $grandTotal = 0;
    
            $purchase = Sale::create([
                'date'         => $request->date,
                'warehouse_id' => $request->warehouse_id,
                'customer_id'  => $request->customer_id,
                'discount'     => $request->discount ?? 0,
                'shipping'     => $request->shipping ?? 0,
                'status'       => $request->status,
                'note'         => $request->note,
                'grand_total'  => 0,
                'paid_amount'  => $request->paid_amount,
                'due_amount'   => $request->due_amount,
            ]);
    
            // Store Purchase Items & Update Stock
            foreach ($request->products as $productData) {
                $product = Product::findOrFail($productData['id']);
                $netUnitCost = $productData['net_unit_cost'] ?? $product->price;
    
                if ($netUnitCost === null) {
                    throw new \Exception("net_unit_cost is missing for product ID: " . $productData['id']);
                }
    
                $subtotal = ($netUnitCost * $productData['quantity']) - ($productData['discount'] ?? 0);
                $grandTotal += $subtotal;
    
                SaleItem::create([
                    'sale_id'       => $purchase->id,
                    'product_id'    => $productData['id'],
                    'net_unit_cost' => $netUnitCost,
                    'stock'         => $product->product_qty - $productData['quantity'],
                    'quantity'      => $productData['quantity'],
                    'discount'      => $productData['discount'] ?? 0,
                    'subtotal'      => $subtotal,
                ]);
    
                $product->decrement('product_qty', $productData['quantity']);
            }
    
            $purchase->update(['grand_total' => $grandTotal + $request->shipping - $request->discount]);
    
            DB::commit();
    
            $notification = array(
                'message'    => 'Sale stored successfully.',
                'alert-type' => 'success'
            );
            return redirect()->route('view_sale')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function saleDetails($id){
        $sales = Sale::with(['customer','saleItems.product'])->find($id);
        return view('layouts.backend.sales.sale_details',compact('sales'));
    }

    public function downloadPdf($id){
        $sales = Sale::with(['customer', 'warehouse', 'saleItems.product'])->findOrFail($id);
        $pdf = PDF::loadView('layouts.backend.sales.pdf_sale', compact('sales'));
        return $pdf->download('sales_'.$id.'.pdf');

        // return view('layouts.backend.sales.pdf_sale', compact('sales'));
    }

    public function edit($id)
    {
        $editData = Sale::with('saleItems.product')->findOrFail($id);
        $warehouses = Warehouse::all();
        $customers = Customer::all();
        
        return view('layouts.backend.sales.edit_sale', compact('editData', 'warehouses', 'customers'));
    }


    public function update(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'date' => 'required|date',
            'warehouse_id' => 'required|exists:warehouses,id',
            'customer_id' => 'required|exists:customers,id',
            'grand_total' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'shipping' => 'nullable|numeric|min:0',
            'status' => 'required|in:Received,Pending,Ordered',
            'products' => 'required|array',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.net_unit_cost' => 'required|numeric|min:0',
            'products.*.subtotal' => 'required|numeric|min:0',
        ]);

        $sales = Sale::findOrFail($id);

        $sales->update([
            'date' => $request->date,
            'warehouse_id' => $request->warehouse_id,
            'customer_id' => $request->customer_id,
            'discount' => $request->discount ?? 0,
            'shipping' => $request->shipping ?? 0,
            'status' => $request->status,
            'note' => $request->note,
            'grand_total' => $request->grand_total,
            'paid_amount'  => $request->paid_amount,
            'due_amount'   => $request->due_amount,
            'full_paid'   => $request->full_paid,
        ]);

        // Delete old sales items
        SaleItem::where('sale_id', $sales->id)->delete();

        // Loop through products and insert new sales items
        foreach ($request->products as $product_id => $product) {
            SaleItem::create([
                'sale_id' => $sales->id,
                'product_id' => $product_id,
                'net_unit_cost' => $product['net_unit_cost'],
                'stock' => $product['stock'],
                'quantity' => $product['quantity'],
                'discount' => $product['discount'] ?? 0,
                'subtotal' => $product['subtotal'],
            ]);

            // Update product stock
            $productModel = Product::find($product_id);
            if ($productModel) {
                $productModel->product_qty += $product['quantity'];
                $productModel->save();
            }
        }

        $notification = array(
            'message'    => 'Sale update successfully.',
            'alert-type' => 'success'
        );
        return redirect()->route('view_sale')->with($notification);
    }




    public function delete($id) {
        try {
            DB::beginTransaction();
            $sales = Sale::findOrFail($id);
            $saleItems = SaleItem::where('sale_id', $id)->get();
    
            foreach ($saleItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->increment('product_qty', $item->quantity);
                }
            }
    
            SaleItem::where('sale_id', $id)->delete();
            $sales->delete();
    
            DB::commit();
    
            return redirect()->route('view_sale')->with([
                'message'    => 'Sale deleted successfully.',
                'alert-type' => 'success'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('view_sale')->with([
                'message'    => 'Error: ' . $e->getMessage(),
                'alert-type' => 'error'
            ]);
        }
    }

}
