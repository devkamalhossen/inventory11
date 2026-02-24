<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use App\Models\PurchaseReturn;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\PurchaseReturnItem;

class PurchaseReturnController extends Controller
{
    public function view(){
        // dd('ok');
        $allData = PurchaseReturn::orderBy('id','desc')->paginate(5);
        return view('layouts.backend.return-purchase.view_return_purchase',compact('allData'));
    }

    public function add(){
        $suppliers = Supplier::all();
        $warehouses = Warehouse::all();
        return view('layouts.backend.return-purchase.add_return_purchase',compact('suppliers','warehouses'));
    }

    public function store(Request $request){

        $request->validate([
            'date' => 'required|date',
            'status' => 'required',
            'supplier_id' => 'required',
        ]);
        
        try {
            DB::beginTransaction();
    
            $grandTotal = 0;
    
            $purchase = PurchaseReturn::create([
                'date'         => $request->date,
                'warehouse_id' => $request->warehouse_id,
                'supplier_id'  => $request->supplier_id,
                'discount'     => $request->discount ?? 0,
                'shipping'     => $request->shipping ?? 0,
                'status'       => $request->status,
                'note'         => $request->note,
                'grand_total'  => 0,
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
    
                PurchaseReturnItem::create([
                    'return_purchase_id'   => $purchase->id,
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
                'message'    => 'Return Purchase stored successfully.',
                'alert-type' => 'success'
            );
            return redirect()->route('view_purchase_return')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function purchaseReturnDetails($id){
        $purchase = PurchaseReturn::with(['supplier','purchaseItems.product'])->find($id);
        return view('layouts.backend.return-purchase.return_purchase_details',compact('purchase'));
    }

    public function downloadPdf($id){
        $purchase = PurchaseReturn::with(['supplier', 'warehouse', 'purchaseItems.product'])->findOrFail($id);
        $pdf = PDF::loadView('layouts.backend.return-purchase.pdf_return_template', compact('purchase'));
        return $pdf->download('purchase_'.$id.'.pdf');

        // return view('layouts.backend.return-purchase.pdf_return_template'', compact('purchase'));
    }

    public function edit($id)
    {
        $editData = PurchaseReturn::with('purchaseItems.product')->findOrFail($id);
        $warehouses = Warehouse::all();
        $suppliers = Supplier::all();
        
        return view('layouts.backend.return-purchase.return_purchase_edit', compact('editData', 'warehouses', 'suppliers'));
    }


    public function update(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'date' => 'required|date',
            'warehouse_id' => 'required|exists:warehouses,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'grand_total' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'shipping' => 'nullable|numeric|min:0',
            'status' => 'required|in:Received,Pending,Ordered',
            'products' => 'required|array',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.net_unit_cost' => 'required|numeric|min:0',
            'products.*.subtotal' => 'required|numeric|min:0',
        ]);
    
        // Begin transaction
        DB::beginTransaction();
    
        try {
            $purchase = PurchaseReturn::findOrFail($id);
    
            // Update purchase details
            $purchase->update([
                'date' => $request->date,
                'warehouse_id' => $request->warehouse_id,
                'supplier_id' => $request->supplier_id,
                'discount' => $request->discount ?? 0,
                'shipping' => $request->shipping ?? 0,
                'status' => $request->status,
                'note' => $request->note,
                'grand_total' => $request->grand_total,
            ]);
    
            // Get old return purchase items
            $oldReturnPurchaseItems = PurchaseReturnItem::where('return_purchase_id', $purchase->id)->get();
    
            // Loop through old return purchase items and increment product quantities
            foreach ($oldReturnPurchaseItems as $oldItem) {
                $product = Product::find($oldItem->product_id);
                if ($product) {
                    $product->increment('product_qty', $oldItem->quantity); // Increment old quantity (reverse the return)
                }
            }
    
            // Delete old return purchase items
            PurchaseReturnItem::where('return_purchase_id', $purchase->id)->delete();
    
            // Loop through new products and insert new return purchase items
            foreach ($request->products as $product_id => $productData) {
                // Create new return purchase item
                PurchaseReturnItem::create([
                    'return_purchase_id' => $purchase->id,
                    'product_id' => $product_id,
                    'net_unit_cost' => $productData['net_unit_cost'],
                    'stock' => $productData['stock'],
                    'quantity' => $productData['quantity'],
                    'discount' => $productData['discount'] ?? 0,
                    'subtotal' => $productData['subtotal'],
                ]);
    
                // Update product stock by decrementing new quantity (apply the return)
                $product = Product::find($product_id);
                if ($product) {
                    $product->decrement('product_qty', $productData['quantity']); // Decrement new quantity
                }
            }
    
            DB::commit();
    
            $notification = [
                'message' => 'Return Purchase updated successfully.',
                'alert-type' => 'success'
            ];
            return redirect()->route('view_purchase_return')->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function delete($id) {
        try {
            DB::beginTransaction();
            $purchase = PurchaseReturn::findOrFail($id);
            $purchaseItems = PurchaseReturnItem::where('return_purchase_id', $id)->get();
    
            foreach ($purchaseItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->increment('product_qty', $item->quantity);
                }
            }
    
            PurchaseReturnItem::where('return_purchase_id', $id)->delete();
            $purchase->delete();
    
            DB::commit();
    
            return redirect()->route('view_purchase_return')->with([
                'message'    => 'Purchase deleted successfully.',
                'alert-type' => 'success'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('view_purchase_return')->with([
                'message'    => 'Error: ' . $e->getMessage(),
                'alert-type' => 'error'
            ]);
        }
    }


}
