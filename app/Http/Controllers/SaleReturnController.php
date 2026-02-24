<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Warehouse;
use App\Models\SaleReturn;
use Illuminate\Http\Request;
use App\Models\SaleReturnItem;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleReturnController extends Controller
{
    public function view(){
        $allData = SaleReturn::orderBy('id','desc')->paginate(5);
        return view('layouts.backend.return-sale.view_return_sale',compact('allData'));
    }

    public function add(){
        $customers = Customer::all();
        $warehouses = Warehouse::all();
        return view('layouts.backend.return-sale.add_return_sale',compact('warehouses','customers'));
    }


    public function store(Request $request) {
        $request->validate([
            'date'        => 'required|date',
            'status'      => 'required',
            'customer_id' => 'required',
        ]);
        
        try {
            DB::beginTransaction();
    
            $grandTotal = 0;
    
            $sales = SaleReturn::create([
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
    
            // Store sales Items & Update Stock
            foreach ($request->products as $productData) {
                $product = Product::findOrFail($productData['id']);
                $netUnitCost = $productData['net_unit_cost'] ?? $product->price;
    
                if ($netUnitCost === null) {
                    throw new \Exception("net_unit_cost is missing for product ID: " . $productData['id']);
                }
    
                $subtotal = ($netUnitCost * $productData['quantity']) - ($productData['discount'] ?? 0);
                $grandTotal += $subtotal;
    
                SaleReturnItem::create([
                    'sale_return_id' => $sales->id,
                    'product_id'    => $productData['id'],
                    'net_unit_cost' => $netUnitCost,
                    'stock'         => $product->product_qty + $productData['quantity'],
                    'quantity'      => $productData['quantity'],
                    'discount'      => $productData['discount'] ?? 0,
                    'subtotal'      => $subtotal,
                ]);
    
                $product->increment('product_qty', $productData['quantity']);
            }
    
            $sales->update(['grand_total' => $grandTotal + $request->shipping - $request->discount]);
    
            DB::commit();
    
            $notification = array(
                'message'    => 'Sale return stored successfully.',
                'alert-type' => 'success'
            );
            return redirect()->route('view_sale_return')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function saleReturnDetails($id){
        $sales = SaleReturn::with(['customer','saleReturnItems.product'])->find($id);
        return view('layouts.backend.return-sale.sale_return_details',compact('sales'));
    }

    public function downloadPdf($id){
        $sales = SaleReturn::with(['customer', 'warehouse', 'saleReturnItems.product'])->findOrFail($id);
        $pdf = PDF::loadView('layouts.backend.return-sale.pdf_sale_return_template', compact('sales'));
        return $pdf->download('sales_'.$id.'.pdf');

        // return view('layouts.backend.return-sale.pdf_sale_return_template', compact('sales'));
    }
    

    public function edit($id)
    {
        $editData = SaleReturn::with('saleReturnItems.product')->findOrFail($id);
        $warehouses = Warehouse::all();
        $customers = Customer::all();
        
        return view('layouts.backend.return-sale.edit_sale_return', compact('editData', 'warehouses', 'customers'));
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

        $sales = SaleReturn::findOrFail($id);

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

        // Delete old sale items
        SaleReturnItem::where('sale_return_id', $sales->id)->delete();

        // Loop through products and insert new sale items
        foreach ($request->products as $product_id => $product) {
            SaleReturnItem::create([
                'sale_return_id' => $sales->id,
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
            'message'    => 'Sale return update successfully.',
            'alert-type' => 'success'
        );
        return redirect()->route('view_sale_return')->with($notification);
    }


    public function delete($id) {
        try {
            DB::beginTransaction();
            $sales = SaleReturn::findOrFail($id);
            $saleItems = SaleReturnItem::where('sale_return_id', $id)->get();
    
            foreach ($saleItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->decrement('product_qty', $item->quantity);
                }
            }
    
            SaleReturnItem::where('sale_return_id', $id)->delete();
            $sales->delete();
    
            DB::commit();
    
            return redirect()->route('view_sale_return')->with([
                'message'    => 'Sale return deleted successfully.',
                'alert-type' => 'success'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('view_sale_return')->with([
                'message'    => 'Error: ' . $e->getMessage(),
                'alert-type' => 'error'
            ]);
        }
    }

}
